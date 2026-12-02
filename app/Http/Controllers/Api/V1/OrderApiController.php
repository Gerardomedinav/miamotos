<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\BuildWhatsAppOrderMessageAction;
use App\Actions\CalculatePriceAction;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderApiController extends Controller
{
    public function store(StoreOrderRequest $request, CalculatePriceAction $priceAction): JsonResponse
    {
        $validated = $request->validated();

        $existing = Order::with('items')
            ->where('idempotency_key', $validated['idempotency_key'])
            ->first();

        if ($existing) {
            return response()->json([
                'idempotent_replay' => true,
                'data' => (new OrderResource($existing))->resolve($request),
            ], 200);
        }

        try {
            $order = DB::transaction(function () use ($validated, $priceAction): Order {
                $skus = collect($validated['items'])
                    ->pluck('sku')
                    ->map(fn (string $s): string => strtoupper(trim($s)))
                    ->all();

                $products = Product::active()
                    ->whereIn('sku', $skus)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('sku');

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
                    'status' => OrderStatus::New->value,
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
            'data' => (new OrderResource($order))->resolve($request),
        ], 201);
    }
}
