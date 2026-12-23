<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'price_cents',
        'compare_at_price_cents',
        'stock_quantity',
        'featured_image',
        'badge',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_cents' => 'integer',
            'compare_at_price_cents' => 'integer',
            'stock_quantity' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function activeVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->latest();
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->where('is_approved', true)->latest();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function effectivePriceCents(?ProductVariant $variant = null): int
    {
        if ($variant !== null && $variant->price_cents !== null) {
            return $variant->price_cents;
        }

        return $this->price_cents;
    }

    public function availableStock(?ProductVariant $variant = null): int
    {
        if ($variant !== null) {
            return max(0, $variant->stock_quantity);
        }

        if ($this->relationLoaded('activeVariants')) {
            if ($this->activeVariants->isNotEmpty()) {
                return max(0, (int) $this->activeVariants->sum('stock_quantity'));
            }

            return max(0, (int) $this->stock_quantity);
        }

        if ($this->activeVariants()->exists()) {
            return max(0, (int) $this->activeVariants()->sum('stock_quantity'));
        }

        return max(0, $this->stock_quantity);
    }

    public function isInStock(?ProductVariant $variant = null): bool
    {
        return $this->availableStock($variant) > 0;
    }

    public function formattedPrice(?ProductVariant $variant = null): string
    {
        return Order::formatMoney($this->effectivePriceCents($variant));
    }

    public function formattedCompareAtPrice(): ?string
    {
        if ($this->compare_at_price_cents === null || $this->compare_at_price_cents <= $this->price_cents) {
            return null;
        }

        return Order::formatMoney($this->compare_at_price_cents);
    }
}
