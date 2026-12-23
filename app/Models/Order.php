<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'reference',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'shipping_country',
        'currency',
        'subtotal_cents',
        'coupon_code',
        'discount_cents',
        'shipping_cents',
        'tax_cents',
        'total_cents',
        'payment_method',
        'payment_status',
        'payment_reference',
        'sender_phone',
        'transaction_id',
        'payment_proof_path',
        'payment_verified_at',
        'payment_verified_by',
        'payment_verification_note',
        'order_status',
        'notes',
        'placed_at',
        'stock_restored_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal_cents' => 'integer',
            'discount_cents' => 'integer',
            'shipping_cents' => 'integer',
            'tax_cents' => 'integer',
            'total_cents' => 'integer',
            'placed_at' => 'datetime',
            'stock_restored_at' => 'datetime',
            'payment_verified_at' => 'datetime',
        ];
    }

    public function shouldRestoreStock(): bool
    {
        return in_array($this->order_status, ['cancelled', 'payment_failed'], true)
            || in_array($this->payment_status, ['refunded', 'failed'], true);
    }

    public function isWalletPayment(): bool
    {
        return in_array($this->payment_method, ['jazzcash', 'easypaisa', 'nayapay'], true);
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'jazzcash' => 'JazzCash',
            'easypaisa' => 'Easypaisa',
            'nayapay' => 'NayaPay / Raast',
            'cod' => 'Cash on Delivery',
            'sandbox_card' => 'Card (Sandbox)',
            default => strtoupper(str_replace('_', ' ', (string) $this->payment_method)),
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paymentVerifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'payment_verified_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function formatMoney(int $cents): string
    {
        $currency = strtoupper((string) config('store.currency', 'PKR'));
        $symbol = (string) config('store.currency_symbol', $currency === 'PKR' ? 'Rs. ' : '$');
        $decimals = ($currency === 'PKR' && $cents % 100 === 0) ? 0 : 2;

        return $symbol.number_format($cents / 100, $decimals);
    }
}
