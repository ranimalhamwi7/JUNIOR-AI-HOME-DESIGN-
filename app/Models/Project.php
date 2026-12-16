<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    protected $table = 'projects';

    protected $primaryKey = 'project_id';

    protected $fillable = [
        'budget',
        'project_goal',
        'service_type',
        'status',
        'recommended_materials',
        'recommended_companies',
        'recommended_engineers',
        'house_id',
        'client_id',
    ];

    // Project belongs to one client
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id', 'client_id');
    }

    // Project belongs to one house
    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class, 'house_id', 'house_id');
    }
     public function proposals(): HasMany
{
    return $this->hasMany(
        Proposal::class,
        'project_id',
        'project_id'
    );
}
public function costEstimation(): HasMany
{
    return $this->hasMany(
        CostEstimation::class,
        'project_id',
        'project_id'
    );
}
public function designs(): HasMany
{
    return $this->hasMany(
        Design::class,
        'project_id',
        'project_id'
    );
}
public function engineers(): BelongsToMany
{
    return $this->belongsToMany(
        Engineer::class,
        'engineer_project',
        'project_id',
        'engineer_id',
        'project_id',
        'engineer_id'
    )->withTimestamps();
}

public function vision(): HasOne
{
    return $this->hasOne(
        Vision::class,
        'project_id',
        'project_id'
    );
}

}
