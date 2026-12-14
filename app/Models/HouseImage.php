<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HouseImage extends Model
{
    protected $table = 'house_images';

    protected $primaryKey = 'image_id';

    protected $fillable = [
        'house_id',
        'image_path',
        'property_condition'
    ];

    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class, 'house_id', 'house_id');
    }
}
