<?php

namespace App\Actions;

use App\Models\Product;

class CalculatePriceAction
{
    /**
     * Resolve effective unit price, wholesale eligibility, and line total.
     *
     * @return array{unit_price: float, line_total: float, is_wholesale_applied: bool, savings_percent: int}
     */
    public function execute(Product $product, string $pricingMode, int $quantity = 1): array
    {
        $quantity = max(1, $quantity);
        $retail = (float) $product->retail_price;
        $wholesale = (float) $product->wholesale_price;

        $isWholesale = $pricingMode === 'mayorista' || $quantity >= $product->wholesale_min_qty;
        $unitPrice = $isWholesale ? $wholesale : $retail;

        $savingsPercent = $retail > 0
            ? (int) round((($retail - $wholesale) / $retail) * 100)
            : 0;

        return [
            'unit_price' => $unitPrice,
            'line_total' => round($unitPrice * $quantity, 2),
            'is_wholesale_applied' => $isWholesale,
            'savings_percent' => max(0, $savingsPercent),
        ];
    }
}
