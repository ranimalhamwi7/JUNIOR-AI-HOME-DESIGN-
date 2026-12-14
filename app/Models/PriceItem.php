<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceItem extends Model
{
    protected $table = 'price_items';

    protected $fillable = [
        'name',
        'name_ar',
        'category',
        'category_ar',
        'unit',
        'min_price',
        'max_price',
        'quality',
        'keywords',
        'is_fallback',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'min_price' => 'decimal:2',
            'max_price' => 'decimal:2',
            'keywords' => 'array',
            'is_fallback' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
