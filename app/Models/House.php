<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class House extends Model
{
    protected $table = 'houses';

    protected $primaryKey = 'house_id';

    protected $fillable = [
        // Old Fields
        'area',
        'number_of_rooms',
        'location',
        'house_condition',
        'floor_type',
        'house_direction',
        'images',

        // New Fields
        'finishing_status',
        'city',
        'preferred_style',
        'address',
        'latitude',
        'longitude',

        // Relationship
        'client_id',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id', 'client_id');
    }
}