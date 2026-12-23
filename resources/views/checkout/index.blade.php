@extends('layouts.app')

@section('title', 'Checkout — TITAN IRON')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <div class="border-b border-white/10 pb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-gold">Secure Server-Verified Checkout</p>
            <h1 class="font-display text-4xl sm:text-5xl text-ivory mt-1">COMPLETE YOUR ORDER</h1>
        </div>
        <a href="{{ route('cart.index') }}" class="text-xs font-semibold uppercase tracking-wider text-gold hover:text-gold-bright">
            &larr; Edit Gear Bag
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <form method="POST" enctype="multipart/form-data" action="{{ route('checkout.store') }}" class="lg:col-span-2 space-y-8 rounded-2xl border border-white/10 bg-surface p-6 sm:p-8">
            @csrf

            <div class="space-y-4">
                <h2 class="font-display text-2xl text-gold tracking-wide">1. CONTACT & SHIPPING DETAILS</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="customer_name" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Full Name</label>
                        <input id="customer_name" name="customer_name" type="text" required value="{{ old('customer_name', $user?->name) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                    </div>
                    <div>
                        <label for="customer_email" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Email Address</label>
                        <input id="customer_email" name="customer_email" type="email" required value="{{ old('customer_email', $user?->email) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="customer_phone" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Phone Number</label>
                        <input id="customer_phone" name="customer_phone" type="text" required value="{{ old('customer_phone', $user?->phone) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                    </div>
                    <div>
                        <label for="shipping_country" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Country</label>
                        <input id="shipping_country" name="shipping_country" type="text" required value="{{ old('shipping_country', 'Pakistan') }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                    </div>
                </div>

                <div>
                    <label for="shipping_address" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Street Address</label>
                    <input id="shipping_address" name="shipping_address" type="text" required value="{{ old('shipping_address', $user?->shipping_address) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="shipping_city" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">City</label>
                        <input id="shipping_city" name="shipping_city" type="text" required value="{{ old('shipping_city') }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                    </div>
                    <div>
                        <label for="shipping_postal_code" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Postal Code</label>
                        <input id="shipping_postal_code" name="shipping_postal_code" type="text" required value="{{ old('shipping_postal_code') }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                    </div>
                </div>

                <div>
                    <label for="checkout_coupon_code" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Promo / Discount Code (Optional)</label>
                    <input id="checkout_coupon_code" name="coupon_code" type="text" value="{{ old('coupon_code', $cart['coupon_code'] ?? '') }}" placeholder="TITAN10, GYM20, or IRON1000" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory font-mono uppercase">
                    @if(($cart['discount_cents'] ?? 0) > 0)
                        <p class="mt-2 inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-emerald-500/40 bg-emerald-950/50 text-xs font-semibold text-emerald-300">
                            Applied: {{ $cart['coupon_code'] }} &mdash; Saving {{ \App\Models\Order::formatMoney($cart['discount_cents']) }}
                        </p>
                    @endif
                </div>

                <div>
                    <label for="notes" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Delivery Notes (Optional)</label>
                    <textarea id="notes" name="notes" rows="2" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">{{ old('notes') }}</textarea>
                </div>
            </div>

            @php
                $selectedMethod = old('payment_method', 'jazzcash');
                $isWalletSelected = in_array($selectedMethod, ['jazzcash', 'easypaisa', 'nayapay'], true);
                $initialWallet = $wallets[$isWalletSelected ? $selectedMethod : 'jazzcash'] ?? reset($wallets);
            @endphp

            <div class="space-y-4 border-t border-white/10 pt-6">
                <h2 class="font-display text-2xl text-gold tracking-wide">2. PAYMENT METHOD (PKR)</h2>
                <p class="text-xs text-stone">Pay instantly via JazzCash, Easypaisa, NayaPay / Raast, choose Cash on Delivery, or test the Sandbox Card flow.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <label class="p-4 rounded-xl border border-white/15 bg-charcoal cursor-pointer has-[:checked]:border-gold has-[:checked]:bg-gold/10 space-y-1 transition">
                        <div class="flex items-center gap-2">
                            <input type="radio" name="payment_method" value="jazzcash" data-payment-radio class="accent-[#C9A24B]" @checked($selectedMethod === 'jazzcash')>
                            <span class="font-semibold text-sm text-ivory">JazzCash</span>
                        </div>
                        <p class="text-[11px] text-stone pl-6">Mobile wallet / *786# transfer + TID verify.</p>
                    </label>

                    <label class="p-4 rounded-xl border border-white/15 bg-charcoal cursor-pointer has-[:checked]:border-gold has-[:checked]:bg-gold/10 space-y-1 transition">
                        <div class="flex items-center gap-2">
                            <input type="radio" name="payment_method" value="easypaisa" data-payment-radio class="accent-[#C9A24B]" @checked($selectedMethod === 'easypaisa')>
                            <span class="font-semibold text-sm text-ivory">Easypaisa</span>
                        </div>
                        <p class="text-[11px] text-stone pl-6">Easypaisa app transfer + TID verify.</p>
                    </label>

                    <label class="p-4 rounded-xl border border-white/15 bg-charcoal cursor-pointer has-[:checked]:border-gold has-[:checked]:bg-gold/10 space-y-1 transition">
                        <div class="flex items-center gap-2">
                            <input type="radio" name="payment_method" value="nayapay" data-payment-radio class="accent-[#C9A24B]" @checked($selectedMethod === 'nayapay')>
                            <span class="font-semibold text-sm text-ivory">NayaPay / Raast</span>
                        </div>
                        <p class="text-[11px] text-stone pl-6">NayaPay ID or instant Raast IBAN.</p>
                    </label>

                    <label class="p-4 rounded-xl border border-white/15 bg-charcoal cursor-pointer has-[:checked]:border-gold has-[:checked]:bg-gold/10 space-y-1 transition">
                        <div class="flex items-center gap-2">
                            <input type="radio" name="payment_method" value="cod" data-payment-radio class="accent-[#C9A24B]" @checked($selectedMethod === 'cod')>
                            <span class="font-semibold text-sm text-ivory">Cash on Delivery</span>
                        </div>
                        <p class="text-[11px] text-stone pl-6">Pay cash when courier delivers.</p>
                    </label>

                    <label class="p-4 rounded-xl border border-white/15 bg-charcoal cursor-pointer has-[:checked]:border-gold has-[:checked]:bg-gold/10 space-y-1 transition">
                        <div class="flex items-center gap-2">
                            <input type="radio" name="payment_method" value="sandbox_card" data-payment-radio class="accent-[#C9A24B]" @checked($selectedMethod === 'sandbox_card')>
                            <span class="font-semibold text-sm text-ivory">Card (Sandbox)</span>
                        </div>
                        <p class="text-[11px] text-stone pl-6">Simulated tokenized card testing.</p>
                    </label>
                </div>

                {{-- Dynamic Wallet Instructions & Verification Fields --}}
                <div
                    data-wallet-panel
                    data-wallets="{{ json_encode($wallets) }}"
                    class="{{ $isWalletSelected ? '' : 'hidden' }} rounded-xl border border-gold/40 bg-charcoal/80 p-5 space-y-4"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-3">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-gold" data-wallet-label>{{ $initialWallet['label'] ?? 'Wallet' }} Transfer Details</p>
                            <p class="text-sm font-semibold text-ivory mt-1">
                                Title: <span data-wallet-title class="text-gold-bright">{{ $initialWallet['account_title'] ?? '' }}</span>
                            </p>
                            <p class="text-sm font-mono text-ivory mt-0.5" data-wallet-number>{{ $initialWallet['account_number'] ?? '' }}</p>
                        </div>
                        <button type="button" data-copy-wallet class="px-3 py-2 rounded-lg border border-gold/40 bg-gold/10 text-xs font-semibold uppercase tracking-wider text-gold hover:bg-gold hover:text-obsidian transition cursor-pointer shrink-0">
                            Copy Number
                        </button>
                    </div>

                    <p class="text-xs text-stone leading-relaxed">
                        Send exact total <strong class="text-gold-bright">{{ \App\Models\Order::formatMoney($cart['total_cents']) }}</strong>.
                        <span data-wallet-instructions>{{ $initialWallet['instructions'] ?? '' }}</span>
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="sender_phone" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Sender Account / Mobile #</label>
                            <input id="sender_phone" name="sender_phone" type="text" value="{{ old('sender_phone') }}" placeholder="03XX-XXXXXXX" class="w-full rounded-lg border border-white/15 bg-obsidian px-3.5 py-2.5 text-sm text-ivory">
                        </div>
                        <div>
                            <label for="transaction_id" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Transaction ID (TID)</label>
                            <input id="transaction_id" name="transaction_id" type="text" value="{{ old('transaction_id') }}" placeholder="e.g. 042188991234" class="w-full rounded-lg border border-white/15 bg-obsidian px-3.5 py-2.5 text-sm text-ivory font-mono">
                        </div>
                    </div>

                    <div>
                        <label for="payment_proof" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Payment Screenshot (Optional — JPG/PNG/WebP, max 5MB)</label>
                        <input id="payment_proof" name="payment_proof" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-stone file:mr-3 file:rounded-lg file:border-0 file:bg-gold/20 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-gold hover:file:bg-gold/30">
                    </div>
                </div>

                {{-- Sandbox Card Token Selector --}}
                <div data-sandbox-panel class="{{ $selectedMethod === 'sandbox_card' ? '' : 'hidden' }}">
                    <label for="payment_token" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Sandbox Gateway Token</label>
                    <select id="payment_token" name="payment_token" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                        <option value="tok_sandbox_visa_4242">tok_sandbox_visa_4242 (Simulate Approved Visa)</option>
                        <option value="tok_sandbox_mastercard_5555">tok_sandbox_mastercard_5555 (Simulate Approved Mastercard)</option>
                        <option value="tok_sandbox_decline">tok_sandbox_decline (Test Declined Card Handling)</option>
                    </select>
                </div>
            </div>

            <x-button type="submit" variant="primary" class="w-full py-4 text-sm">
                Place Order &bull; {{ \App\Models\Order::formatMoney($cart['total_cents']) }}
            </x-button>
        </form>

        <aside class="rounded-2xl border border-gold/30 bg-surface p-6 space-y-5">
            <h2 class="font-display text-2xl text-ivory tracking-wide">ITEMS IN BAG</h2>
            <ul class="divide-y divide-white/10">
                @foreach($cart['items'] as $line)
                    <li class="py-3 flex justify-between gap-3 text-sm">
                        <div>
                            <p class="font-medium text-ivory">{{ $line['product']->name }}</p>
                            <p class="text-xs text-stone">
                                {{ $line['variant']?->name ?? 'Standard' }} &times; {{ $line['quantity'] }}
                            </p>
                        </div>
                        <span class="font-semibold text-ivory shrink-0">{{ \App\Models\Order::formatMoney($line['line_total_cents']) }}</span>
                    </li>
                @endforeach
            </ul>

            <dl class="space-y-2 text-sm border-t border-white/10 pt-4">
                <div class="flex justify-between text-stone">
                    <dt>Subtotal</dt>
                    <dd class="text-ivory">{{ \App\Models\Order::formatMoney($cart['subtotal_cents']) }}</dd>
                </div>
                @if(($cart['discount_cents'] ?? 0) > 0)
                    <div class="flex justify-between text-emerald-400">
                        <dt>Discount ({{ $cart['coupon_code'] }})</dt>
                        <dd class="font-semibold">&minus; {{ \App\Models\Order::formatMoney($cart['discount_cents']) }}</dd>
                    </div>
                @endif
                <div class="flex justify-between text-stone">
                    <dt>Shipping</dt>
                    <dd class="text-ivory">{{ $cart['shipping_cents'] === 0 ? 'FREE' : \App\Models\Order::formatMoney($cart['shipping_cents']) }}</dd>
                </div>
                <div class="flex justify-between text-stone">
                    <dt>Tax</dt>
                    <dd class="text-ivory">{{ \App\Models\Order::formatMoney($cart['tax_cents']) }}</dd>
                </div>
                <div class="flex justify-between text-base font-bold text-ivory border-t border-white/10 pt-3">
                    <dt>Total Due</dt>
                    <dd class="text-gold-bright">{{ \App\Models\Order::formatMoney($cart['total_cents']) }}</dd>
                </div>
            </dl>

            <div class="rounded-xl border border-white/10 bg-charcoal/80 p-4 space-y-2 text-xs text-stone leading-relaxed">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-gold">Payment &amp; Delivery Flow</p>
                <p><strong class="text-amber-300">Wallet Transfers:</strong> JazzCash / Easypaisa / NayaPay orders start as <strong>Pending Verification</strong> &rarr; move to <strong>Processing</strong> once verified &rarr; <strong>Shipped</strong> &rarr; <strong>Delivered</strong>.</p>
                <p><strong class="text-ivory">Cash on Delivery:</strong> Confirmed immediately and routed straight to dispatch (24&ndash;48 hours).</p>
            </div>
        </aside>
    </div>
</div>
@endsection
