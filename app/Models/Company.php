<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $table = 'companies';

    protected $primaryKey = 'company_id';

    protected $fillable = [
        'company_name',
        'description',
        'rating',
        'portfolio_images',
        'user_id',
        'search_aliases',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(
            Product::class,
            'company_id',
            'company_id'
        );
    }
    public function proposals(): HasMany
{
    return $this->hasMany(
        Proposal::class,
        'company_id',
        'company_id'
    );
}
}