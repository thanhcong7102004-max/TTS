<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'image',
        'thumbnail'
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Get all images for this product
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * Boot method to handle model events
     */
    protected static function boot()
    {
        parent::boot();

        // Delete images when product is deleted (cascade handled by DB)
        static::deleting(function ($product) {
            // Delete old single image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            if ($product->thumbnail) {
                Storage::disk('public')->delete($product->thumbnail);
            }
            
            // Delete all product images
            foreach ($product->images as $image) {
                if ($image->image) {
                    Storage::disk('public')->delete($image->image);
                }
                if ($image->thumbnail) {
                    Storage::disk('public')->delete($image->thumbnail);
                }
            }
        });
    }
}
