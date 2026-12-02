<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentQueryLog extends Model
{
    protected $fillable = [
        'query',
        'moto',
        'results_count',
        'out_of_stock_hit',
        'source',
        'customer_phone',
        'payload',
    ];

    protected function casts(): array
    {
        return [
            'results_count' => 'integer',
            'out_of_stock_hit' => 'boolean',
            'payload' => 'array',
        ];
    }
}
