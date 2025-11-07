<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // ... $fillable array

    // Add category_id to the $fillable array
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category_id', // Add this
    ];

    // Add this method
    public function category(): BelongsTo
    {
        // A Product BELONGS TO one Category
        return $this->belongsTo(Category::class);
    }
}


