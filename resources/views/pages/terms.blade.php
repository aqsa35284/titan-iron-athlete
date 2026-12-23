@extends('layouts.app')

@section('title', 'Terms of Service — TITAN IRON')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-10">
    <div class="space-y-2 border-b border-white/10 pb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.26em] text-gold">Store Agreement</p>
        <h1 class="font-display text-5xl sm:text-6xl text-ivory tracking-wide">TERMS OF SERVICE</h1>
        <p class="text-sm text-stone">Last updated: {{ date('F Y') }} &bull; Terms governing purchases, promo codes, wallet payments, and coaching programs.</p>
    </div>

    <div class="space-y-6 text-sm text-stone leading-relaxed">
        <section class="rounded-2xl border border-white/10 bg-surface p-6 space-y-2.5">
            <h2 class="font-display text-2xl text-gold">1. PRICING, CURRENCY &amp; TAX</h2>
            <p>All prices are listed in Pakistani Rupees (PKR / Rs.). Applicable tax and shipping charges are calculated server-side during checkout before your order is placed. Promo codes are validated at checkout and may have minimum order thresholds or expiry dates.</p>
        </section>

        <section class="rounded-2xl border border-white/10 bg-surface p-6 space-y-2.5">
            <h2 class="font-display text-2xl text-gold">2. WALLET PAYMENTS &amp; TID VERIFICATION</h2>
            <p>Each mobile wallet Transaction ID (TID) may only be used for one active order. Duplicate, altered, or unverifiable TIDs will be rejected, the order will be marked as payment failed, and reserved inventory will automatically return to stock.</p>
        </section>

        <section class="rounded-2xl border border-white/10 bg-surface p-6 space-y-2.5">
            <h2 class="font-display text-2xl text-gold">3. AVAILABILITY &amp; CANCELLATIONS</h2>
            <p>Inventory is reserved when an order is placed. If an item becomes unavailable due to a stock error, we will contact you promptly via phone/WhatsApp to offer an alternative or full refund. Unshipped orders can be cancelled by contacting support before dispatch.</p>
        </section>

        <section class="rounded-2xl border border-white/10 bg-surface p-6 space-y-2.5">
            <h2 class="font-display text-2xl text-gold">4. 1-ON-1 COACHING DISCLAIMER</h2>
            <p>Titan Iron coaching plans provide educational fitness and nutrition guidance tailored to the information you submit. Submitting a coaching inquiry does not charge your account; enrollment begins only after consultation and confirmation. Always consult a qualified physician before beginning an intense training or diet regimen.</p>
        </section>
    </div>

    <div class="flex flex-wrap gap-3">
        <x-button href="{{ route('pages.shipping-returns') }}" variant="secondary">Shipping &amp; Returns</x-button>
        <x-button href="{{ route('pages.privacy') }}" variant="secondary">Privacy Policy</x-button>
    </div>
</div>
@endsection
