@extends('layouts.app')

@section('title', 'Shipping & Returns — TITAN IRON')

@section('content')
@php
    $flatShipping = \App\Models\Order::formatMoney((int) config('store.shipping_flat_cents', 35000));
    $freeThreshold = \App\Models\Order::formatMoney((int) config('store.free_shipping_threshold_cents', 1500000));
@endphp
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-10">
    <div class="space-y-2 border-b border-white/10 pb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.26em] text-gold">Order Policies</p>
        <h1 class="font-display text-5xl sm:text-6xl text-ivory tracking-wide">SHIPPING &amp; RETURNS</h1>
        <p class="text-sm text-stone">Transparent delivery rates, dispatch timelines, payment verification rules, and 7-day size exchanges across Pakistan.</p>
    </div>

    <div class="space-y-6 text-sm text-stone leading-relaxed">
        <section class="rounded-2xl border border-white/10 bg-surface p-6 space-y-3">
            <h2 class="font-display text-2xl text-gold">1. DISPATCH &amp; DELIVERY RATES (PAKISTAN)</h2>
            <ul class="list-disc pl-5 space-y-1.5 text-ivory/90">
                <li><strong class="text-ivory">Processing Window:</strong> Verified orders dispatch within 24&ndash;48 business hours.</li>
                <li><strong class="text-ivory">Standard Flat Shipping:</strong> {{ $flatShipping }} nationwide.</li>
                <li><strong class="text-ivory">Free Shipping:</strong> Automatically unlocked on order subtotals of <strong class="text-gold-bright">{{ $freeThreshold }}</strong> or more (after promo discounts).</li>
                <li><strong class="text-ivory">Estimated Delivery:</strong> 2&ndash;4 business days for major cities (Lahore, Karachi, Islamabad/Rawalpindi) and 4&ndash;7 business days for other areas.</li>
            </ul>
        </section>

        <section class="rounded-2xl border border-white/10 bg-surface p-6 space-y-3">
            <h2 class="font-display text-2xl text-gold">2. PAYMENT VERIFICATION &amp; COD</h2>
            <p>Orders placed via <strong class="text-ivory">JazzCash, Easypaisa, or NayaPay / Raast</strong> enter <strong class="text-amber-300">Pending Verification</strong> status until our team matches your Transaction ID (TID) and receipt. Orders do not ship until payment is verified. <strong class="text-ivory">Cash on Delivery (COD)</strong> orders are confirmed immediately and proceed straight to packing.</p>
        </section>

        <section class="rounded-2xl border border-white/10 bg-surface p-6 space-y-3">
            <h2 class="font-display text-2xl text-gold">3. 7-DAY SIZE EXCHANGES &amp; RETURNS</h2>
            <ul class="list-disc pl-5 space-y-1.5 text-ivory/90">
                <li>Apparel, belts, and knee sleeves may be exchanged within <strong class="text-ivory">7 days of delivery</strong> if unworn, unwashed, and in original packaging.</li>
                <li>Opened supplements and hygiene-sealed nutrition products are non-returnable unless damaged in transit.</li>
                <li>Defective or incorrect items are replaced at zero extra shipping cost — message us on WhatsApp with photos and your order reference within 48 hours of receipt.</li>
            </ul>
        </section>
    </div>

    <div class="flex flex-wrap gap-3">
        <x-button href="{{ route('orders.track') }}" variant="primary">Track an Order</x-button>
        <x-button href="{{ route('pages.contact') }}" variant="secondary">Contact Support</x-button>
    </div>
</div>
@endsection
