<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\CalculatePriceAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreQuoteRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class QuoteApiController extends Controller
{
    public function store(StoreQuoteRequest $request, CalculatePriceAction $priceAction): JsonResponse
    {
        $validated = $request->validated();

        $skus = collect($validated['items'])
            ->pluck('sku')
            ->map(fn (string $s): string => strtoupper(trim($s)))
            ->all();

        $products = Product::active()
            ->whereIn('sku', $skus)
            ->get()
            ->keyBy('sku');

        $lines = [];
        $subtotal = 0.0;

        foreach ($validated['items'] as $entry) {
            $sku = strtoupper(trim($entry['sku']));
            $product = $products->get($sku);
            if (! $product) {
                return response()->json(['message' => "SKU no encontrado: {$sku}"], 422);
            }

            $qty = (int) $entry['quantity'];
            $pricing = $priceAction->execute($product, $validated['pricing_mode'], $qty);

            $lines[] = [
                'sku' => $product->sku,
                'name' => $product->name,
                'quantity' => $qty,
                'in_stock' => $product->stock >= $qty,
                'available_stock' => $product->stock,
                'unit_price' => $pricing['unit_price'],
                'line_total' => $pricing['line_total'],
            ];

            $subtotal += $pricing['line_total'];
        }

        $subtotal = round($subtotal, 2);
        $taxRate = config('store.tax_enabled') ? (float) config('store.tax_rate', 0.21) : 0.0;
        $taxAmount = round($subtotal * $taxRate, 2);

        return response()->json([
            'quote_number' => 'COT-'.now()->format('ymd').'-'.strtoupper(Str::random(4)),
            'customer_name' => $validated['customer_name'] ?? 'Cliente WhatsApp',
            'pricing_mode' => $validated['pricing_mode'],
            'currency' => 'ARS',
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'total' => round($subtotal + $taxAmount, 2),
            'valid_until' => now()->addHours(48)->toIso8601String(),
            'items' => $lines,
        ]);
    }
}
