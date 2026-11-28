<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BikeModel extends Model
{
    protected $fillable = [
        'brand_id',
        'name',
        'slug',
        'displacement_cc',
        'year_from',
        'year_to',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'displacement_cc' => 'integer',
            'year_from' => 'integer',
            'year_to' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_compatibilities')
            ->withPivot('notes')
            ->withTimestamps();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('name');
    }

    public function getFullLabelAttribute(): string
    {
        $years = $this->year_from
            ? ($this->year_to ? "{$this->year_from}-{$this->year_to}" : "{$this->year_from}+")
            : '';

        return trim("{$this->brand->name} {$this->name} {$this->displacement_cc}cc {$years}");
    }
}
