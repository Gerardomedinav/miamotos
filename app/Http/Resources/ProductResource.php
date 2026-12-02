<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Product */
class ProductResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'sku' => $this->sku,
            'oem_code' => $this->oem_code,
            'name' => $this->name,
            'category' => $this->whenLoaded('category', fn () => $this->category?->name),
            'quality' => $this->quality,
            'retail_price' => (float) $this->retail_price,
            'wholesale_price' => (float) $this->wholesale_price,
            'wholesale_min_qty' => $this->wholesale_min_qty,
            'stock' => $this->stock,
            'in_stock' => $this->stock > 0,
            'url' => route('products.show', $this->slug),
            'compatibilities' => $this->whenLoaded('bikeModels', fn () => $this->bikeModels->map(fn ($m) => [
                'brand' => $m->brand->name,
                'model' => $m->name,
                'displacement_cc' => $m->displacement_cc,
            ])->all()),
        ];
    }
}
