<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CostEstimation extends Model
{
    protected $table = 'cost_estimations';

    protected $primaryKey = 'estimation_id';

    protected $fillable = [
        'painting_cost',
        'renovation_cost',
        'furnishing_cost',
        'design_cost',
        'total_cost',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(
            Project::class,
            'project_id',
            'project_id'
        );
    }
}