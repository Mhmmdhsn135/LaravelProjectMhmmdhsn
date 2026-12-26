<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'discount_price', 'stock', 'image', 'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // گالری چند عکس
    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    // عکس اصلی (ستون image)
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }
        return asset('storage/' . $this->image);
    }

    // عکس شاخص: اولین عکس گالری، اگر نبود عکس اصلی
    public function getPrimaryImageUrlAttribute(): ?string
    {
        if ($this->images->isNotEmpty()) {
            return $this->images->first()->url;
        }
        return $this->image_url;
    }
    public function getFinalPriceAttribute(): int
    {
        return $this->discount_price && $this->discount_price < $this->price
            ? (int) $this->discount_price
            : (int) $this->price;
    }

    public function getDiscountPercentAttribute(): int
    {
        if ($this->discount_price && $this->discount_price < $this->price && $this->price > 0) {
            return (int) round((($this->price - $this->discount_price) / $this->price) * 100);
        }
        return 0;
    }
}
