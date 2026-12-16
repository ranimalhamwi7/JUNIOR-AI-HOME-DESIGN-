<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vision extends Model
{
    protected $table = 'visions';

    protected $primaryKey = 'vision_id';

    protected $fillable = [
        'project_id',
        'vision_title',
        'vision_description',
        'vision_image_path',
        'recommended_materials',
    ];

    protected $casts = [
        'recommended_materials' => 'array',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id', 'project_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(VisionImage::class, 'vision_id', 'vision_id');
    }
}
