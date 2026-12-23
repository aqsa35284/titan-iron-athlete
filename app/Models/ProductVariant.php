<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'sku',
        'size',
        'color',
        'price_cents',
        'stock_quantity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_cents' => 'integer',
            'stock_quantity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function effectivePriceCents(): int
    {
        return $this->price_cents ?? $this->product->price_cents;
    }

    public function formattedPrice(): string
    {
        return Order::formatMoney($this->effectivePriceCents());
    }
}
