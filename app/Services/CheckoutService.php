<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly PaymentGatewayInterface $paymentGateway,
    ) {}

    public function placeOrder(array $checkoutData, ?User $user = null): Order
    {
        $cartSummary = $this->cartService->summary();
        if (empty($cartSummary['items'])) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart is empty. Add products before checking out.',
            ]);
        }

        $order = DB::transaction(function () use ($cartSummary, $checkoutData, $user): Order {
            $subtotalCents = 0;
            $preparedLines = [];

            foreach ($cartSummary['items'] as $item) {
                /** @var Product|null $product */
                $product = Product::query()
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->find($item['product']->id);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'cart' => "{$item['product']->name} is no longer available.",
                    ]);
                }

                $variant = null;
                if ($item['variant'] !== null) {
                    /** @var ProductVariant|null $variant */
                    $variant = ProductVariant::query()
                        ->where('product_id', $product->id)
                        ->where('is_active', true)
                        ->lockForUpdate()
                        ->find($item['variant']->id);

                    if (! $variant) {
                        throw ValidationException::withMessages([
                            'cart' => "Selected option for {$product->name} is no longer available.",
                        ]);
                    }
                }

                $quantity = (int) $item['quantity'];
                $availableStock = $variant !== null ? $variant->stock_quantity : $product->stock_quantity;

                if ($availableStock < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Insufficient stock for {$product->name}. Available: {$availableStock}.",
                    ]);
                }

                $unitPriceCents = $variant !== null && $variant->price_cents !== null
                    ? $variant->price_cents
                    : $product->price_cents;

                $lineTotalCents = $unitPriceCents * $quantity;
                $subtotalCents += $lineTotalCents;

                $preparedLines[] = [
                    'product' => $product,
                    'variant' => $variant,
                    'quantity' => $quantity,
                    'unit_price_cents' => $unitPriceCents,
                    'line_total_cents' => $lineTotalCents,
                ];
            }

            $coupon = null;
            $discountCents = 0;
            $explicitCode = isset($checkoutData['coupon_code']) && trim((string) $checkoutData['coupon_code']) !== '';
            $rawCode = strtoupper(trim((string) ($explicitCode ? $checkoutData['coupon_code'] : session('cart.coupon_code', ''))));

            if ($rawCode !== '') {
                $coupon = Coupon::query()->where('code', $rawCode)->lockForUpdate()->first();
                if (! $coupon || ! $coupon->isValidForSubtotal($subtotalCents)) {
                    if ($explicitCode) {
                        throw ValidationException::withMessages([
                            'coupon_code' => 'Promo code is invalid, expired, or minimum order subtotal is not met.',
                        ]);
                    }
                    $coupon = null;
                } else {
                    $discountCents = $coupon->calculateDiscountCents($subtotalCents);
                }
            }

            $discountedSubtotal = max(0, $subtotalCents - $discountCents);

            $freeThreshold = (int) config('store.free_shipping_threshold_cents', 1500000);
            $flatShipping = (int) config('store.shipping_flat_cents', 35000);
            $taxRate = (float) config('store.tax_rate', 0.05);

            $shippingCents = $discountedSubtotal >= $freeThreshold ? 0 : $flatShipping;
            $taxCents = (int) round($discountedSubtotal * $taxRate);
            $totalCents = $discountedSubtotal + $shippingCents + $taxCents;

            if ($coupon !== null && $discountCents > 0) {
                $coupon->increment('used_count');
            }

            $normalizedTid = null;
            if (in_array($checkoutData['payment_method'], ['jazzcash', 'easypaisa', 'nayapay'], true)) {
                $normalizedTid = strtoupper(trim((string) ($checkoutData['transaction_id'] ?? '')));
                if ($normalizedTid !== '') {
                    $duplicateTid = Order::query()
                        ->where('payment_method', $checkoutData['payment_method'])
                        ->where('transaction_id', $normalizedTid)
                        ->whereNotIn('order_status', ['cancelled', 'payment_failed'])
                        ->whereNotIn('payment_status', ['failed', 'refunded'])
                        ->lockForUpdate()
                        ->exists();

                    if ($duplicateTid) {
                        throw ValidationException::withMessages([
                            'transaction_id' => 'This Transaction ID (TID) has already been used for another order. Please double-check your payment receipt.',
                        ]);
                    }
                }
            }

            $order = Order::create([
                'reference' => $this->generateUniqueReference(),
                'user_id' => $user?->id,
                'customer_name' => $checkoutData['customer_name'],
                'customer_email' => $checkoutData['customer_email'],
                'customer_phone' => $checkoutData['customer_phone'],
                'shipping_address' => $checkoutData['shipping_address'],
                'shipping_city' => $checkoutData['shipping_city'],
                'shipping_postal_code' => $checkoutData['shipping_postal_code'],
                'shipping_country' => $checkoutData['shipping_country'],
                'currency' => config('store.currency', 'PKR'),
                'subtotal_cents' => $subtotalCents,
                'coupon_code' => $discountCents > 0 ? $coupon?->code : null,
                'discount_cents' => $discountCents,
                'shipping_cents' => $shippingCents,
                'tax_cents' => $taxCents,
                'total_cents' => $totalCents,
                'payment_method' => $checkoutData['payment_method'],
                'payment_status' => 'pending',
                'sender_phone' => $checkoutData['sender_phone'] ?? null,
                'transaction_id' => $normalizedTid,
                'payment_proof_path' => $checkoutData['payment_proof_path'] ?? null,
                'order_status' => 'pending',
                'notes' => $checkoutData['notes'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($preparedLines as $line) {
                /** @var Product $product */
                $product = $line['product'];
                /** @var ProductVariant|null $variant */
                $variant = $line['variant'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => $product->name,
                    'variant_name' => $variant?->name,
                    'sku' => $variant?->sku ?? $product->sku,
                    'unit_price_cents' => $line['unit_price_cents'],
                    'quantity' => $line['quantity'],
                    'line_total_cents' => $line['line_total_cents'],
                ]);

                if ($variant !== null) {
                    $variant->decrement('stock_quantity', $line['quantity']);
                    $product->update([
                        'stock_quantity' => (int) $product->activeVariants()->sum('stock_quantity'),
                    ]);
                } else {
                    $product->decrement('stock_quantity', $line['quantity']);
                }
            }

            $authResult = $this->paymentGateway->authorize($order, [
                'payment_method' => $checkoutData['payment_method'],
                'payment_token' => $checkoutData['payment_token'] ?? 'tok_sandbox_visa_4242',
                'transaction_id' => $normalizedTid,
            ]);

            if ($authResult['payment_status'] === 'failed') {
                throw ValidationException::withMessages([
                    'payment_token' => 'Payment authorization was declined by the sandbox gateway. Please choose another option or retry.',
                ]);
            }

            $order->update([
                'payment_status' => $authResult['payment_status'],
                'order_status' => $authResult['order_status'],
                'payment_reference' => $authResult['payment_reference'],
            ]);

            return $order->load('items');
        });

        $this->cartService->clear();

        return $order;
    }

    private function generateUniqueReference(): string
    {
        do {
            $ref = 'TI-'.now()->format('Y').'-'.strtoupper(Str::random(6));
        } while (Order::query()->where('reference', $ref)->exists());

        return $ref;
    }
}
