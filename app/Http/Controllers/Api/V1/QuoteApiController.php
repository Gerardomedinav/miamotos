<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\CalculatePriceAction;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QuoteApiController extends Controller
{
    public function store(Request $request, CalculatePriceAction $priceAction): JsonResponse
    {
        $validated = $request->validate([
            'pricing_mode' => ['required', 'in:minorista,mayorista'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.sku' => ['required', 'string', 'max:64'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $skus = collect($validated['items'])->pluck('sku')->map(fn ($s) => strtoupper(trim($s)))->all();
        $products = Product::active()
            ->whereIn(DB::raw('UPPER(sku)'), $skus)
            ->get()
            ->keyBy(fn (Product $p) => strtoupper($p->sku));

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
