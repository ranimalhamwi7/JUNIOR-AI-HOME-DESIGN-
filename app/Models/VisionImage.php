<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisionImage extends Model
{
    protected $table = 'vision_images';

    protected $primaryKey = 'vision_image_id';

    protected $fillable = [
        'vision_id',
        'room_id',
        'room_description',
        'recommended_materials',
        'image_path',
        'image_type',
    ];

    protected $casts = [
        'recommended_materials' => 'array',
    ];

    public function vision(): BelongsTo
    {
        return $this->belongsTo(Vision::class, 'vision_id', 'vision_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id', 'room_id');
    }
}
