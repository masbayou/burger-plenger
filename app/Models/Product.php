<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'category',
        'image',
        'status',
        'image_adjustments',
        'is_bestseller',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'image_adjustments' => 'array',
    ];
}
