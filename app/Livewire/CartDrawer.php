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

class CartDrawer extends Component
{
    public bool $isOpen = false;

    #[Locked]
    public string $pricingMode = 'minorista';

    #[Validate('nullable|string|max:120')]
    public string $customerName = '';

    #[Validate('required|in:line1,line2')]
    public string $selectedLine = 'line1';

    /** @var array<int, array{product_id: int, quantity: int}> */
    #[Locked]
    public array $cart = [];

    public ?string $whatsappUrl = null;

    public ?string $rateLimitError = null;

    public function mount(): void
    {
        $this->pricingMode = session('pricing_mode', 'minorista');
        $this->cart = session('cart', []);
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
        $this->persistCart();
    }

    public function checkoutWhatsApp(
        CalculatePriceAction $priceAction,
        BuildWhatsAppOrderMessageAction $whatsAppAction
    ): void {
        $this->rateLimitError = null;
        $this->validate();

        $rateKey = 'checkout-whatsapp:'.request()->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            $this->rateLimitError = 'Demasiados intentos. Esperá un minuto antes de generar otro pedido.';

            return;
        }
        RateLimiter::hit($rateKey, 60);

        $computed = $this->computeItems($priceAction);
        if (empty($computed['items'])) {
            return;
        }

        $order = DB::transaction(function () use ($computed) {
            $order = Order::create([
                'order_number' => 'MIA-'.now()->format('ymd').'-'.strtoupper(Str::random(4)),
                'customer_name' => $this->customerName ? trim(strip_tags($this->customerName)) : null,
                'pricing_mode' => $this->pricingMode,
                'whatsapp_line' => BuildWhatsAppOrderMessageAction::WHATSAPP_LINES[$this->selectedLine] ?? '5493704825728',
                'subtotal' => $computed['subtotal'],
                'status' => 'pending_whatsapp',
            ]);

            foreach ($computed['items'] as $item) {
                $order->items()->create([
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'sku' => $item['sku'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);
            }

            return $order;
        });

        $this->whatsappUrl = $whatsAppAction->execute(
            items: $computed['items'],
            pricingMode: $this->pricingMode,
            subtotal: $computed['subtotal'],
            lineKey: $this->selectedLine,
            orderNumber: $order->order_number,
            customerName: $order->customer_name,
        );
    }

    private function persistCart(): void
    {
        $this->whatsappUrl = null;
        session(['cart' => $this->cart]);
        $count = collect($this->cart)->sum('quantity');
        $this->dispatch('cart-updated', count: $count);
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, subtotal: float}
     */
    private function computeItems(CalculatePriceAction $priceAction): array
    {
        if (empty($this->cart)) {
            return ['items' => [], 'subtotal' => 0.0];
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

            $qty = max(1, min((int) $entry['quantity'], $product->stock));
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

        return [
            'items' => $items,
            'subtotal' => round($subtotal, 2),
        ];
    }

    public function render(CalculatePriceAction $priceAction)
    {
        $computed = $this->computeItems($priceAction);

        return view('livewire.cart-drawer', [
            'items' => $computed['items'],
            'subtotal' => $computed['subtotal'],
        ]);
    }
}
