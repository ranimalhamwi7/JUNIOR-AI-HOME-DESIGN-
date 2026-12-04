<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Engineer extends Model
{
    protected $table = 'engineers';

    protected $primaryKey = 'engineer_id';

    protected $fillable = [
        'specialization',
        'experience_years',
        'portfolio_images',
        'portfolio_description',
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}