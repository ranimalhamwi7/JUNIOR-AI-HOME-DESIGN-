<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CostEstimationItem extends Model
{
    protected $table = 'cost_estimation_items';

    protected $fillable = [
        'estimation_id',
        'price_item_id',
        'name',
        'category',
        'unit',
        'quantity',
        'min_unit_price',
        'max_unit_price',
        'min_total_price',
        'max_total_price',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'min_unit_price' => 'decimal:2',
            'max_unit_price' => 'decimal:2',
            'min_total_price' => 'decimal:2',
            'max_total_price' => 'decimal:2',
        ];
    }

    public function estimation(): BelongsTo
    {
        return $this->belongsTo(
            CostEstimation::class,
            'estimation_id',
            'estimation_id'
        );
    }

    public function priceItem(): BelongsTo
    {
        return $this->belongsTo(
            PriceItem::class,
            'price_item_id'
        );
    }
}