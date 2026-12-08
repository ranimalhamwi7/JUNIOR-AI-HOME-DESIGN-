<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $table = 'products';

    protected $primaryKey = 'product_id';

    protected $fillable = [
        'name',
        'price',
        'description',
        'company_id',
        'product_code',
        'category',
        'image_url',
        'additional_images',
        'product_url',
        'dimensions',
        'color',
        'country',
        'currency',
        'source',
        'search_aliases',
    ];

    protected $casts = [
        'price' => 'float',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(
            Company::class,
            'company_id',
            'company_id'
        );
    }
}