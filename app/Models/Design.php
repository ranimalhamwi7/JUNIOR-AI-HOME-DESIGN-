<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Design extends Model
{
    protected $table = 'designs';

    protected $primaryKey = 'design_id';

    protected $fillable = [
        'design_type',
        'design_image',
        'model_3d',
        'generated_date',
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