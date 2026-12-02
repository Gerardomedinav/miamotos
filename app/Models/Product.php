<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'sku',
        'oem_code',
        'name',
        'slug',
        'description',
        'quality',
        'retail_price',
        'wholesale_price',
        'wholesale_min_qty',
        'stock',
        'image_path',
        'gallery',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'retail_price' => 'decimal:2',
            'wholesale_price' => 'decimal:2',
            'wholesale_min_qty' => 'integer',
            'stock' => 'integer',
            'gallery' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function bikeModels(): BelongsToMany
    {
        return $this->belongsToMany(BikeModel::class, 'product_compatibilities')
            ->withPivot('notes')
            ->withTimestamps();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $term).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('name', 'like', $like)
                ->orWhere('sku', 'like', $like)
                ->orWhere('oem_code', 'like', $like)
                ->orWhere('description', 'like', $like);
        });
    }

    public function scopeForBike(Builder $query, ?int $brandId = null, ?int $modelId = null, ?int $cc = null): Builder
    {
        if (! $brandId && ! $modelId && ! $cc) {
            return $query;
        }

        return $query->whereHas('bikeModels', function (Builder $q) use ($brandId, $modelId, $cc) {
            if ($modelId) {
                $q->where('bike_models.id', $modelId);
            }
            if ($brandId) {
                $q->where('bike_models.brand_id', $brandId);
            }
            if ($cc) {
                $q->where('bike_models.displacement_cc', $cc);
            }
        });
    }
}
