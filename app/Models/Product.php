<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'price', 'original_price', 'stock', 'image',
        'images', 'sold', 'rating', 'reviews_count',
        'is_active', 'is_featured',
    ];

    protected $casts = [
        'images'         => 'array',
        'is_active'      => 'boolean',
        'is_featured'    => 'boolean',
        'price'          => 'decimal:2',
        'original_price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getDiscountPercentAttribute(): int
    {
        if ($this->original_price && $this->original_price > $this->price) {
            return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
        }
        return 0;
    }

    public function getFormattedPriceAttribute(): string
    {
        return '₱' . number_format($this->price, 2);
    }

    public function getFormattedOriginalPriceAttribute(): string
    {
        return $this->original_price ? '₱' . number_format($this->original_price, 2) : '';
    }
}
