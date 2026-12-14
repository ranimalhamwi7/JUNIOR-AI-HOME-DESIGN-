<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class House extends Model
{
    protected $table = 'houses';

    protected $primaryKey = 'house_id';

    protected $fillable = [
        'area',
        'number_of_rooms',
        'location',
        'house_condition',
        'floor_type',
        'house_direction',
        'finishing_status',
        'city',
        'preferred_style',
        'address',
        'latitude',
        'longitude',
        'location_name',
        'property_condition',
        'north_direction',
        'client_id',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id', 'client_id');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'house_id', 'house_id');
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class, 'house_id', 'house_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(HouseImage::class, 'house_id', 'house_id');
    }
}
