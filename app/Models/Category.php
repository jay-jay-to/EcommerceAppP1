<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    // Add $fillable
    protected $fillable = ['name', 'slug'];

    // Add this method
    public function products(): HasMany
    {
        // A Category HAS MANY Products
        return $this->hasMany(Product::class);
    }
}

