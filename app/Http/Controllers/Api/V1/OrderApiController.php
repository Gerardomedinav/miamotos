<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\BuildWhatsAppOrderMessageAction;
use App\Actions\CalculatePriceAction;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderApiController extends Controller
{
    public function store(Request $request, CalculatePriceAction $priceAction): JsonResponse
    {
        $validated = $request->validate([
            'idempotency_key' => ['required', 'string', 'max:64'],
            'pricing_mode' => ['required', 'in:minorista,mayorista'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:40'],
            'whatsapp_line' => ['nullable', 'in:line1,line2'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.sku' => ['required', 'string', 'max:64'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $existing = Order::with('items')
            ->where('idempotency_key', $validated['idempotency_key'])
            ->first();

        if ($existing) {
            return response()->json([
                'idempotent_replay' => true,
                'data' => $this->formatOrder($existing),
            ], 200);
        }

        try {
            $order = DB::transaction(function () use ($validated, $priceAction) {
                $skus = collect($validated['items'])->pluck('sku')->map(fn ($s) => strtoupper(trim($s)))->all();

                $products = Product::active()
                    ->whereIn(DB::raw('UPPER(sku)'), $skus)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy(fn (Product $p) => strtoupper($p->sku));

                $itemsData = [];
                $subtotal = 0.0;

                foreach ($validated['items'] as $entry) {
                    $sku = strtoupper(trim($entry['sku']));
                    $qty = (int) $entry['quantity'];
                    $product = $products->get($sku);

                    if (! $product) {
                        throw new RuntimeException("SKU no encontrado: {$sku}");
                    }
                    if ($product->stock < $qty) {
                        throw new RuntimeException("Stock insuficiente para {$sku} (disponible: {$product->stock}).");
                    }

                    $pricing = $priceAction->execute($product, $validated['pricing_mode'], $qty);
                    $product->decrement('stock', $qty);

                    $itemsData[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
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
                $lineKey = $validated['whatsapp_line'] ?? 'line1';

                $order = Order::create([
                    'order_number' => 'MIA-'.now()->format('ymd').'-'.strtoupper(Str::random(4)),
                    'idempotency_key' => $validated['idempotency_key'],
                    'customer_name' => $validated['customer_name'] ?? null,
                    'customer_phone' => $validated['customer_phone'] ?? null,
                    'pricing_mode' => $validated['pricing_mode'],
                    'whatsapp_line' => BuildWhatsAppOrderMessageAction::WHATSAPP_LINES[$lineKey] ?? '5493704825728',
                    'subtotal' => $subtotal,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $taxAmount,
                    'total' => $total,
                    'status' => 'Nuevo',
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($itemsData as $row) {
                    $order->items()->create($row);
                }

                return $order->load('items');
            });
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'idempotent_replay' => false,
            'data' => $this->formatOrder($order),
        ], 201);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatOrder(Order $order): array
    {
        return [
            'order_number' => $order->order_number,
            'idempotency_key' => $order->idempotency_key,
            'status' => $order->status,
            'pricing_mode' => $order->pricing_mode,
            'subtotal' => (float) $order->subtotal,
            'tax_amount' => (float) $order->tax_amount,
            'total' => (float) $order->total,
            'items' => $order->items->map(fn ($i) => [
                'sku' => $i->sku,
                'name' => $i->product_name,
                'quantity' => $i->quantity,
                'unit_price' => (float) $i->unit_price,
                'line_total' => (float) $i->line_total,
            ])->all(),
        ];
    }
}
