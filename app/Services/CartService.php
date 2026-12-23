<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Validation\ValidationException;

class CartService
{
    private const SESSION_KEY = 'cart.items';

    private const COUPON_SESSION_KEY = 'cart.coupon_code';

    public function rawItems(): array
    {
        $items = session(self::SESSION_KEY, []);

        return is_array($items) ? $items : [];
    }

    public function addItem(int $productId, ?int $variantId, int $quantity): void
    {
        if ($quantity < 1 || $quantity > 50) {
            throw ValidationException::withMessages([
                'quantity' => 'Quantity must be between 1 and 50.',
            ]);
        }

        $product = Product::query()->where('is_active', true)->find($productId);
        if (! $product) {
            throw ValidationException::withMessages([
                'product_id' => 'Selected product is no longer available.',
            ]);
        }

        $variant = null;
        if ($variantId !== null) {
            $variant = ProductVariant::query()
                ->where('product_id', $product->id)
                ->where('is_active', true)
                ->find($variantId);

            if (! $variant) {
                throw ValidationException::withMessages([
                    'product_variant_id' => 'Selected product option is invalid or unavailable.',
                ]);
            }
        } elseif ($product->activeVariants()->exists()) {
            $variant = $product->activeVariants()->orderByDesc('stock_quantity')->first();
            $variantId = $variant?->id;
        }

        $itemKey = $this->makeItemKey($product->id, $variantId);
        $items = $this->rawItems();
        $existingQty = isset($items[$itemKey]) ? (int) $items[$itemKey]['quantity'] : 0;
        $newQty = $existingQty + $quantity;

        $availableStock = $product->availableStock($variant);
        if ($availableStock < $newQty) {
            throw ValidationException::withMessages([
                'quantity' => $availableStock > 0
                    ? "Only {$availableStock} unit(s) available in stock."
                    : 'This item is currently out of stock.',
            ]);
        }

        $items[$itemKey] = [
            'product_id' => $product->id,
            'product_variant_id' => $variantId,
            'quantity' => $newQty,
        ];

        session([self::SESSION_KEY => $items]);
    }

    public function updateItem(string $itemKey, int $quantity): void
    {
        $items = $this->rawItems();
        if (! isset($items[$itemKey])) {
            throw ValidationException::withMessages([
                'item' => 'Cart item could not be found.',
            ]);
        }

        if ($quantity <= 0) {
            unset($items[$itemKey]);
            session([self::SESSION_KEY => $items]);

            return;
        }

        if ($quantity > 50) {
            throw ValidationException::withMessages([
                'quantity' => 'Quantity cannot exceed 50 per line item.',
            ]);
        }

        $entry = $items[$itemKey];
        $product = Product::query()->where('is_active', true)->find($entry['product_id']);
        if (! $product) {
            unset($items[$itemKey]);
            session([self::SESSION_KEY => $items]);
            throw ValidationException::withMessages([
                'item' => 'This product is no longer available and was removed.',
            ]);
        }

        $variant = null;
        if (! empty($entry['product_variant_id'])) {
            $variant = ProductVariant::query()
                ->where('product_id', $product->id)
                ->where('is_active', true)
                ->find($entry['product_variant_id']);
            if (! $variant) {
                unset($items[$itemKey]);
                session([self::SESSION_KEY => $items]);
                throw ValidationException::withMessages([
                    'item' => 'This product option is no longer available.',
                ]);
            }
        }

        $availableStock = $product->availableStock($variant);
        if ($availableStock < $quantity) {
            throw ValidationException::withMessages([
                'quantity' => $availableStock > 0
                    ? "Only {$availableStock} unit(s) available in stock."
                    : 'This item is currently out of stock.',
            ]);
        }

        $items[$itemKey]['quantity'] = $quantity;
        session([self::SESSION_KEY => $items]);
    }

    public function removeItem(string $itemKey): void
    {
        $items = $this->rawItems();
        unset($items[$itemKey]);
        session([self::SESSION_KEY => $items]);
    }

    public function applyCoupon(string $rawCode): Coupon
    {
        $code = strtoupper(trim($rawCode));
        if ($code === '') {
            throw ValidationException::withMessages([
                'coupon_code' => 'Please enter a promo code.',
            ]);
        }

        $coupon = Coupon::query()->where('code', $code)->first();
        if (! $coupon || ! $coupon->is_active) {
            throw ValidationException::withMessages([
                'coupon_code' => "Promo code '{$code}' is invalid or inactive.",
            ]);
        }

        if ($coupon->expires_at !== null && $coupon->expires_at->isPast()) {
            throw ValidationException::withMessages([
                'coupon_code' => "Promo code '{$code}' has expired.",
            ]);
        }

        if ($coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses) {
            throw ValidationException::withMessages([
                'coupon_code' => "Promo code '{$code}' has reached its usage limit.",
            ]);
        }

        $subtotalCents = $this->calculateSubtotalOnly();
        if ($subtotalCents < $coupon->min_subtotal_cents) {
            $minFormatted = Order::formatMoney($coupon->min_subtotal_cents);
            throw ValidationException::withMessages([
                'coupon_code' => "Promo code '{$code}' requires a minimum subtotal of {$minFormatted}.",
            ]);
        }

        session([self::COUPON_SESSION_KEY => $coupon->code]);

        return $coupon;
    }

    public function removeCoupon(): void
    {
        session()->forget(self::COUPON_SESSION_KEY);
    }

    public function clear(): void
    {
        session()->forget([self::SESSION_KEY, self::COUPON_SESSION_KEY]);
    }

    /**
     * Re-queries live DB prices & stock on every call. Never trusts client totals.
     */
    public function summary(): array
    {
        $rawItems = $this->rawItems();
        $resolvedItems = [];
        $subtotalCents = 0;
        $totalCount = 0;
        $dirtySession = false;

        foreach ($rawItems as $key => $entry) {
            $product = Product::query()->with('category')->where('is_active', true)->find($entry['product_id'] ?? 0);
            if (! $product) {
                unset($rawItems[$key]);
                $dirtySession = true;

                continue;
            }

            $variant = null;
            if (! empty($entry['product_variant_id'])) {
                $variant = ProductVariant::query()
                    ->where('product_id', $product->id)
                    ->where('is_active', true)
                    ->find($entry['product_variant_id']);

                if (! $variant) {
                    unset($rawItems[$key]);
                    $dirtySession = true;

                    continue;
                }
            }

            $quantity = max(1, min(50, (int) ($entry['quantity'] ?? 1)));
            $unitPriceCents = $product->effectivePriceCents($variant);
            $lineTotalCents = $unitPriceCents * $quantity;
            $availableStock = $product->availableStock($variant);

            $subtotalCents += $lineTotalCents;
            $totalCount += $quantity;

            $resolvedItems[] = [
                'key' => $key,
                'product' => $product,
                'variant' => $variant,
                'sku' => $variant?->sku ?? $product->sku,
                'quantity' => $quantity,
                'unit_price_cents' => $unitPriceCents,
                'line_total_cents' => $lineTotalCents,
                'available_stock' => $availableStock,
                'in_stock' => $availableStock >= $quantity,
            ];
        }

        if ($dirtySession) {
            session([self::SESSION_KEY => $rawItems]);
        }

        $activeCoupon = null;
        $discountCents = 0;
        $sessionCode = (string) session(self::COUPON_SESSION_KEY, '');
        if ($sessionCode !== '' && $subtotalCents > 0) {
            $coupon = Coupon::query()->where('code', strtoupper($sessionCode))->first();
            if ($coupon && $coupon->isValidForSubtotal($subtotalCents)) {
                $activeCoupon = $coupon;
                $discountCents = $coupon->calculateDiscountCents($subtotalCents);
            }
        }

        $discountedSubtotal = max(0, $subtotalCents - $discountCents);

        $freeThreshold = (int) config('store.free_shipping_threshold_cents', 1500000);
        $flatShipping = (int) config('store.shipping_flat_cents', 35000);
        $taxRate = (float) config('store.tax_rate', 0.05);

        $shippingCents = ($subtotalCents === 0 || $discountedSubtotal >= $freeThreshold) ? 0 : $flatShipping;
        $taxCents = (int) round($discountedSubtotal * $taxRate);
        $totalCents = $discountedSubtotal + $shippingCents + $taxCents;
        $freeShippingRemaining = $discountedSubtotal > 0 ? max(0, $freeThreshold - $discountedSubtotal) : $freeThreshold;

        return [
            'items' => $resolvedItems,
            'item_count' => $totalCount,
            'subtotal_cents' => $subtotalCents,
            'coupon' => $activeCoupon,
            'coupon_code' => $activeCoupon?->code,
            'discount_cents' => $discountCents,
            'shipping_cents' => $shippingCents,
            'tax_cents' => $taxCents,
            'total_cents' => $totalCents,
            'free_shipping_threshold_cents' => $freeThreshold,
            'free_shipping_remaining_cents' => $freeShippingRemaining,
        ];
    }

    public function jsonPayload(string $message = ''): array
    {
        $summary = $this->summary();
        $resolver = app(AssetResolver::class);

        $items = array_map(static function (array $line) use ($resolver): array {
            return [
                'key' => $line['key'],
                'name' => $line['product']->name,
                'url' => route('products.show', $line['product']->slug),
                'image_url' => $resolver->url($line['product']->featured_image),
                'variant_name' => $line['variant']?->name,
                'quantity' => $line['quantity'],
                'available_stock' => $line['available_stock'],
                'unit_price_formatted' => Order::formatMoney($line['unit_price_cents']),
                'line_total_formatted' => Order::formatMoney($line['line_total_cents']),
            ];
        }, $summary['items']);

        return [
            'message' => $message,
            'item_count' => $summary['item_count'],
            'items' => $items,
            'subtotal_formatted' => Order::formatMoney($summary['subtotal_cents']),
            'discount_cents' => $summary['discount_cents'],
            'discount_formatted' => Order::formatMoney($summary['discount_cents']),
            'coupon_code' => $summary['coupon_code'],
            'shipping_formatted' => $summary['shipping_cents'] === 0 ? 'FREE' : Order::formatMoney($summary['shipping_cents']),
            'tax_formatted' => Order::formatMoney($summary['tax_cents']),
            'total_formatted' => Order::formatMoney($summary['total_cents']),
            'free_shipping_remaining_cents' => $summary['free_shipping_remaining_cents'],
            'free_shipping_remaining_formatted' => Order::formatMoney($summary['free_shipping_remaining_cents']),
        ];
    }

    public function itemCount(): int
    {
        return array_sum(array_map(
            static fn (array $entry): int => max(0, (int) ($entry['quantity'] ?? 0)),
            $this->rawItems()
        ));
    }

    private function calculateSubtotalOnly(): int
    {
        $subtotal = 0;
        foreach ($this->rawItems() as $entry) {
            $product = Product::query()->where('is_active', true)->find($entry['product_id'] ?? 0);
            if (! $product) {
                continue;
            }
            $variant = ! empty($entry['product_variant_id'])
                ? ProductVariant::query()->where('product_id', $product->id)->where('is_active', true)->find($entry['product_variant_id'])
                : null;
            $qty = max(1, min(50, (int) ($entry['quantity'] ?? 1)));
            $subtotal += $product->effectivePriceCents($variant) * $qty;
        }

        return $subtotal;
    }

    private function makeItemKey(int $productId, ?int $variantId): string
    {
        return $productId.'-'.($variantId ?? 0);
    }
}
