<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CostEstimation extends Model
{
    protected $table = 'cost_estimations';

    protected $primaryKey = 'estimation_id';

    protected $fillable = [
        'client_id',
        'project_id',
        'painting_cost',
        'renovation_cost',
        'furnishing_cost',
        'design_cost',
        'total_cost',
        'min_total_cost',
        'max_total_cost',
        'exchange_rate',
        'min_total_syp',
        'max_total_syp',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(
            Client::class,
            'client_id',
            'client_id'
        );
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(
            Project::class,
            'project_id',
            'project_id'
        );
    }

    public function items(): HasMany
    {
        return $this->hasMany(
            CostEstimationItem::class,
            'estimation_id',
            'estimation_id'
        );
    }
}