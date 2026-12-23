<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'description',
        'type',
        'value',
        'min_subtotal_cents',
        'max_uses',
        'used_count',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'integer',
            'min_subtotal_cents' => 'integer',
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function isValidForSubtotal(int $subtotalCents): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->expires_at !== null && $this->expires_at->isPast()) {
            return false;
        }

        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return false;
        }

        return $subtotalCents >= $this->min_subtotal_cents;
    }

    public function calculateDiscountCents(int $subtotalCents): int
    {
        if ($subtotalCents <= 0 || ! $this->isValidForSubtotal($subtotalCents)) {
            return 0;
        }

        if ($this->type === 'percentage') {
            $pct = max(0, min(95, $this->value));

            return min($subtotalCents, (int) round($subtotalCents * ($pct / 100)));
        }

        return min($subtotalCents, max(0, $this->value));
    }

    public function formattedValue(): string
    {
        return $this->type === 'percentage'
            ? $this->value.'% OFF'
            : Order::formatMoney($this->value).' OFF';
    }
}
