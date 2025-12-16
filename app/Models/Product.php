<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'price',
        'rating',
        'description',
        'image',
        'price_s',
        'price_m',
        'price_l',
        'stock' 
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Boot method to automatically generate slug
     */
    protected static function booted()
    {
        static::creating(function ($product) {
            if (empty($product->slug)) {
                // Membuat slug dari nama produk
                $product->slug = Str::slug($product->name);
            }
        });
    }
}
