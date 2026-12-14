<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $table = 'clients';

    protected $primaryKey = 'client_id';

    protected $fillable = [
    'city',
    'preferred_style',
    'user_id',
];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function houses(): HasMany
    {
        return $this->hasMany(House::class, 'client_id', 'client_id');
    }
    public function projects(): HasMany
{
    return $this->hasMany(Project::class, 'client_id', 'client_id');
}
public function costEstimations(): HasMany
{
    return $this->hasMany(
        CostEstimation::class,
        'client_id',
        'client_id'
    );
}
}