<?php

namespace App\Livewire;

use App\Actions\BuildWhatsAppOrderMessageAction;
use App\Actions\CalculatePriceAction;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use RuntimeException;

class CartDrawer extends Component
{
    public bool $isOpen = false;

    #[Locked]
    public string $pricingMode = 'minorista';

    #[Locked]
    public string $idempotencyKey = '';

    #[Validate('nullable|string|max:120')]
    public string $customerName = '';

    #[Validate('required|in:line1,line2')]
    public string $selectedLine = 'line1';

    /** @var array<int, array{product_id: int, quantity: int}> */
    #[Locked]
    public array $cart = [];

    public ?string $whatsappUrl = null;

    public ?string $rateLimitError = null;

    public ?string $stockError = null;

    public function mount(): void
    {
        $this->pricingMode = session('pricing_mode', 'minorista');
        $this->cart = session('cart', []);
        $this->idempotencyKey = session('cart_idempotency_key', (string) Str::uuid());
        session(['cart_idempotency_key' => $this->idempotencyKey]);
    }

    #[On('open-cart')]
    public function open(): void
    {
        $this->isOpen = true;
    }

    #[On('pricing-mode-updated')]
    public function syncPricingMode(string $mode): void
    {
        $this->pricingMode = in_array($mode, ['minorista', 'mayorista'], true) ? $mode : 'minorista';
        $this->whatsappUrl = null;
        $this->rotateIdempotencyKey();
    }

    #[On('add-to-cart')]
    public function addItem(int $productId): void
    {
        $product = Product::active()->find($productId);
        if (! $product || $product->stock < 1) {
            return;
        }

        $currentQty = $this->cart[$productId]['quantity'] ?? 0;
        if ($currentQty < $product->stock) {
            $this->cart[$productId] = [
                'product_id' => $product->id,
                'quantity' => $currentQty + 1,
            ];
        }

        $this->persistCart();
        $this->isOpen = true;
    }

    public function updateQuantity(int $productId, int $delta): void
    {
        if (! isset($this->cart[$productId])) {
            return;
        }

        $product = Product::active()->find($productId);
        if (! $product) {
            unset($this->cart[$productId]);
            $this->persistCart();

            return;
        }

        $newQty = $this->cart[$productId]['quantity'] + $delta;
        if ($newQty <= 0) {
            unset($this->cart[$productId]);
        } else {
            $this->cart[$productId]['quantity'] = min($newQty, $product->stock);
        }

        $this->persistCart();
    }

    public function removeItem(int $productId): void
    {
        unset($this->cart[$productId]);
        $this->persistCart();
    }

    public function clearCart(): void
    {
        $this->cart = [];
        $this->whatsappUrl = null;
        $this->stockError = null;
        $this->persistCart();
    }

    public function checkoutWhatsApp(
        CalculatePriceAction $priceAction,
        BuildWhatsAppOrderMessageAction $whatsAppAction
    ): void {
        $this->rateLimitError = null;
        $this->stockError = null;
        $this->validate();

        $rateKey = 'checkout-whatsapp:'.request()->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 15)) {
            $this->rateLimitError = 'Demasiados intentos. Esperá un minuto antes de generar otro pedido.';

            return;
        }
        RateLimiter::hit($rateKey, 60);

        if (empty($this->cart)) {
            return;
        }

        try {
            $result = DB::transaction(function () use ($priceAction) {
                $existingOrder = Order::with('items')
                    ->where('idempotency_key', $this->idempotencyKey)
                    ->first();

                if ($existingOrder) {
                    $existingItems = $existingOrder->items->map(fn ($item) => [
                        'name' => $item->product_name,
                        'sku' => $item->sku,
                        'quantity' => $item->quantity,
                        'unit_price' => (float) $item->unit_price,
                        'line_total' => (float) $item->line_total,
                    ])->all();

                    return [
                        'order' => $existingOrder,
                        'items' => $existingItems,
                        'subtotal' => (float) $existingOrder->subtotal,
                        'tax_amount' => (float) $existingOrder->tax_amount,
                        'total' => (float) $existingOrder->total,
                    ];
                }

                $lockedProducts = Product::active()
                    ->whereIn('id', array_keys($this->cart))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $items = [];
                $subtotal = 0.0;

                foreach ($this->cart as $productId => $entry) {
                    $product = $lockedProducts->get($productId);
                    $qty = max(1, (int) ($entry['quantity'] ?? 1));

                    if (! $product || $product->stock < $qty) {
                        $name = $product ? $product->name : "#{$productId}";
                        throw new RuntimeException("Stock insuficiente para {$name}.");
                    }

                    $pricing = $priceAction->execute($product, $this->pricingMode, $qty);
                    $product->decrement('stock', $qty);

                    $items[] = [
                        'product_id' => $product->id,
                        'name' => $product->name,
                        'sku' => $product->sku,
                        'quantity' => $qty,
                        'unit_price' => $pricing['unit_price'],
                        'line_total' => $pricing['line_total'],
                    ];

                    $subtotal += $pricing['line_total'];
                }

                $subtotal = round($subtotal, 2);
                $taxRate = config('store.tax_enabled') ? (float) config('store.tax_rate', 0.21) : 0.0;
                $taxAmount = round($subtotal * $taxRate, 2);
                $total = round($subtotal + $taxAmount, 2);

                $order = Order::create([
                    'order_number' => 'MIA-'.now()->format('ymd').'-'.strtoupper(Str::random(4)),
                    'idempotency_key' => $this->idempotencyKey,
                    'customer_name' => $this->customerName ? trim(strip_tags($this->customerName)) : null,
                    'pricing_mode' => $this->pricingMode,
                    'whatsapp_line' => BuildWhatsAppOrderMessageAction::WHATSAPP_LINES[$this->selectedLine] ?? '5493704825728',
                    'subtotal' => $subtotal,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $taxAmount,
                    'total' => $total,
                    'status' => 'pending_whatsapp',
                ]);

                foreach ($items as $item) {
                    $order->items()->create([
                        'product_id' => $item['product_id'],
                        'product_name' => $item['name'],
                        'sku' => $item['sku'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'line_total' => $item['line_total'],
                    ]);
                }

                return [
                    'order' => $order,
                    'items' => $items,
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'total' => $total,
                ];
            });
        } catch (RuntimeException $e) {
            $this->stockError = $e->getMessage();

            return;
        }

        $this->whatsappUrl = $whatsAppAction->execute(
            items: $result['items'],
            pricingMode: $this->pricingMode,
            subtotal: $result['subtotal'],
            lineKey: $this->selectedLine,
            orderNumber: $result['order']->order_number,
            customerName: $result['order']->customer_name,
            taxAmount: $result['tax_amount'],
            total: $result['total'],
            taxLabel: config('store.tax_label', 'IVA (21%)'),
        );
    }

    private function persistCart(): void
    {
        $this->whatsappUrl = null;
        $this->stockError = null;
        $this->rotateIdempotencyKey();
        session(['cart' => $this->cart]);
        $count = collect($this->cart)->sum('quantity');
        $this->dispatch('cart-updated', count: $count);
    }

    private function rotateIdempotencyKey(): void
    {
        $this->idempotencyKey = (string) Str::uuid();
        session(['cart_idempotency_key' => $this->idempotencyKey]);
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, subtotal: float, tax_amount: float, total: float}
     */
    private function computeItems(CalculatePriceAction $priceAction): array
    {
        if (empty($this->cart)) {
            return ['items' => [], 'subtotal' => 0.0, 'tax_amount' => 0.0, 'total' => 0.0];
        }

        $products = Product::active()
            ->whereIn('id', array_keys($this->cart))
            ->get()
            ->keyBy('id');

        $items = [];
        $subtotal = 0.0;

        foreach ($this->cart as $productId => $entry) {
            $product = $products->get($productId);
            if (! $product) {
                continue;
            }

            $qty = max(1, min((int) $entry['quantity'], max(1, $product->stock)));
            $pricing = $priceAction->execute($product, $this->pricingMode, $qty);

            $items[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'stock' => $product->stock,
                'quantity' => $qty,
                'unit_price' => $pricing['unit_price'],
                'line_total' => $pricing['line_total'],
                'is_wholesale_applied' => $pricing['is_wholesale_applied'],
            ];

            $subtotal += $pricing['line_total'];
        }

        $subtotal = round($subtotal, 2);
        $taxRate = config('store.tax_enabled') ? (float) config('store.tax_rate', 0.21) : 0.0;
        $taxAmount = round($subtotal * $taxRate, 2);

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total' => round($subtotal + $taxAmount, 2),
        ];
    }

    public function render(CalculatePriceAction $priceAction)
    {
        $computed = $this->computeItems($priceAction);

        return view('livewire.cart-drawer', [
            'items' => $computed['items'],
            'subtotal' => $computed['subtotal'],
            'taxAmount' => $computed['tax_amount'],
            'total' => $computed['total'],
            'taxLabel' => config('store.tax_label', 'IVA (21%)'),
            'taxEnabled' => (bool) config('store.tax_enabled', true),
        ]);
    }
}
