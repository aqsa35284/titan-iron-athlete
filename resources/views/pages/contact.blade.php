@extends('layouts.app')

@section('title', 'Contact Us — TITAN IRON')

@section('content')
@php
    $waNumber = preg_replace('/\D+/', '', (string) config('store.whatsapp_number', '923001234567')) ?? '923001234567';
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Assalam o Alaikum Titan Iron! I need help with my order or coaching.');
@endphp
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-10">
    <div class="space-y-2 border-b border-white/10 pb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.26em] text-gold">Athlete Support</p>
        <h1 class="font-display text-5xl sm:text-6xl text-ivory tracking-wide">CONTACT US</h1>
        <p class="text-sm text-stone max-w-2xl">Need help with sizing, wallet payment verification, order dispatch, or 1-on-1 coaching? Reach our team directly through the channels below.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="rounded-2xl border border-emerald-500/35 bg-surface p-6 space-y-3">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-300">WhatsApp Support</p>
            <h2 class="font-display text-3xl text-ivory">FASTEST REPLY</h2>
            <p class="text-sm text-stone">Message us with your order reference (<code class="text-gold">TI-2026-XXXXXX</code>) or sizing question.</p>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold uppercase tracking-wider transition">
                Chat on WhatsApp
            </a>
        </div>

        <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-3">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-gold">Email Support</p>
            <h2 class="font-display text-3xl text-ivory">SUPPORT@TITANIRON.COM</h2>
            <p class="text-sm text-stone">Ideal for wholesale inquiries, gym equipment orders, or privacy requests.</p>
            <a href="mailto:support@titaniron.com" class="inline-flex items-center px-4 py-2.5 rounded-lg border border-gold/45 text-gold text-xs font-bold uppercase tracking-wider hover:bg-gold hover:text-obsidian transition">
                Send Email
            </a>
        </div>

        <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-3">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-gold">Support Hours</p>
            <h2 class="font-display text-3xl text-ivory">MON &ndash; SAT</h2>
            <p class="text-sm text-stone">10:00 AM &ndash; 8:00 PM PKT</p>
            <p class="text-xs text-stone">Sunday inquiries are answered first thing Monday morning.</p>
        </div>
    </div>

    <div class="rounded-2xl border border-white/10 bg-surface p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h3 class="font-display text-2xl text-ivory">LOOKING FOR AN EXISTING ORDER OR COACHING?</h3>
            <p class="text-sm text-stone">Check your live fulfillment timeline or submit a 1-on-1 training application online.</p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <x-button href="{{ route('orders.track') }}" variant="secondary">Track Order</x-button>
            <x-button href="{{ route('home') }}#coaching" variant="primary">Apply for Coaching</x-button>
        </div>
    </div>
</div>
@endsection
