@extends('layouts.app')

@section('title', 'Privacy Policy — TITAN IRON')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-10">
    <div class="space-y-2 border-b border-white/10 pb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.26em] text-gold">Data Protection</p>
        <h1 class="font-display text-5xl sm:text-6xl text-ivory tracking-wide">PRIVACY POLICY</h1>
        <p class="text-sm text-stone">Last updated: {{ date('F Y') }} &bull; How Titan Iron Athletics collects, stores, and protects your information.</p>
    </div>

    <div class="space-y-6 text-sm text-stone leading-relaxed">
        <section class="rounded-2xl border border-white/10 bg-surface p-6 space-y-2.5">
            <h2 class="font-display text-2xl text-gold">1. INFORMATION WE COLLECT</h2>
            <p>When you place an order, create an account, save a wishlist, or submit a coaching inquiry, we collect only the information needed to serve you: name, email address, phone/WhatsApp number, shipping address, order history, and optional coaching details.</p>
        </section>

        <section class="rounded-2xl border border-white/10 bg-surface p-6 space-y-2.5">
            <h2 class="font-display text-2xl text-gold">2. PAYMENT PROOFS &amp; SECURITY</h2>
            <p>Wallet payment screenshots uploaded at checkout are stored in <strong class="text-ivory">private, non-public storage</strong> and are accessible only to authorized administrators over private, non-cached routes (<code class="text-gold">no-store</code>). We never store raw credit or debit card numbers or CVV codes.</p>
        </section>

        <section class="rounded-2xl border border-white/10 bg-surface p-6 space-y-2.5">
            <h2 class="font-display text-2xl text-gold">3. ORDER TRACKING PRIVACY</h2>
            <p>Public order tracking requires a CSRF-protected, rate-limited form submission matching both your order reference and checkout email address. Customer email addresses are not included in tracking URLs, and tracking responses are served with <code class="text-gold">Cache-Control: private, no-store</code>.</p>
        </section>

        <section class="rounded-2xl border border-white/10 bg-surface p-6 space-y-2.5">
            <h2 class="font-display text-2xl text-gold">4. COOKIES, SESSIONS &amp; WISHLIST</h2>
            <p>Essential session cookies keep your shopping bag, applied promo coupon, and guest wishlist working. If you sign in or register, saved guest wishlist items are merged securely into your account.</p>
        </section>

        <section class="rounded-2xl border border-white/10 bg-surface p-6 space-y-2.5">
            <h2 class="font-display text-2xl text-gold">5. YOUR RIGHTS &amp; DELETION REQUESTS</h2>
            <p>You can update your profile and password anytime from your account settings. To request export or deletion of your personal data, email <a href="mailto:support@titaniron.com" class="text-gold hover:underline">support@titaniron.com</a>.</p>
        </section>
    </div>
</div>
@endsection
