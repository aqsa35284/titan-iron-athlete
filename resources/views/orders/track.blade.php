@extends('layouts.app')

@section('title', 'Track Your Order — TITAN IRON')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <div class="text-center space-y-2">
        <p class="text-xs font-semibold uppercase tracking-[0.26em] text-gold">Live Dispatch Lookup</p>
        <h1 class="font-display text-5xl sm:text-6xl text-ivory tracking-wide">TRACK YOUR ORDER</h1>
        <p class="text-sm text-stone max-w-lg mx-auto">Enter your Titan Iron order reference (e.g. <code class="text-gold">TI-2026-XXXXXX</code>) and checkout email address to check your fulfillment timeline.</p>
    </div>

    <form method="POST" action="{{ route('orders.track.lookup') }}" class="rounded-2xl border border-white/10 bg-surface p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
        @csrf
        <div class="sm:col-span-5">
            <label for="track-reference" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Order Reference</label>
            <input id="track-reference" name="reference" type="text" required value="{{ old('reference', $reference) }}" placeholder="TI-2026-XXXXXX" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory font-mono uppercase">
        </div>
        <div class="sm:col-span-5">
            <label for="track-email" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Order Email Address</label>
            <input id="track-email" name="email" type="email" required value="{{ old('email', $email) }}" placeholder="you@example.com" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <div class="sm:col-span-2">
            <x-button type="submit" variant="primary" class="w-full py-2.5">Track</x-button>
        </div>
    </form>

    @if($notFound)
        <div class="rounded-2xl border border-rose-500/40 bg-rose-950/40 p-6 text-center text-sm text-rose-200">
            No order found matching reference <strong class="font-mono">{{ $reference }}</strong> and that email address. Please double-check your confirmation email.
        </div>
    @endif

    @if($order)
        @php
            $statusStep = match ($order->order_status) {
                'pending' => 1,
                'confirmed', 'processing' => 2,
                'shipped' => 3,
                'delivered' => 4,
                default => 0,
            };
            $isAborted = in_array($order->order_status, ['cancelled', 'payment_failed'], true);
            $steps = [
                1 => ['title' => 'Order Placed', 'desc' => 'Received in our system'],
                2 => ['title' => 'Processing', 'desc' => 'Verified & packing gear'],
                3 => ['title' => 'Shipped', 'desc' => 'Handed to courier'],
                4 => ['title' => 'Delivered', 'desc' => 'Arrived at destination'],
            ];
        @endphp

        <div class="rounded-2xl border border-gold/40 bg-surface p-6 sm:p-8 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-white/10 pb-5">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold">Order Reference</p>
                    <h2 class="font-mono text-2xl font-bold text-ivory mt-0.5">{{ $order->reference }}</h2>
                    <p class="text-xs text-stone mt-1">Placed {{ $order->placed_at->format('M d, Y H:i') }} &bull; {{ $order->shipping_city }}, {{ $order->shipping_country }}</p>
                </div>
                <div class="flex flex-wrap gap-2 text-xs uppercase tracking-wider">
                    <span class="px-3 py-1.5 rounded-lg border border-white/15 bg-charcoal text-ivory">
                        Order: <strong class="{{ $isAborted ? 'text-rose-400' : 'text-gold' }}">{{ str_replace('_', ' ', $order->order_status) }}</strong>
                    </span>
                    <span class="px-3 py-1.5 rounded-lg border border-white/15 bg-charcoal text-ivory">
                        Payment: <strong class="{{ $order->payment_status === 'pending_verification' ? 'text-amber-300' : ($order->payment_status === 'paid' ? 'text-emerald-400' : 'text-gold') }}">{{ str_replace('_', ' ', $order->payment_status) }}</strong>
                    </span>
                </div>
            </div>

            <x-order-progress-timeline :order="$order" />

            <div class="border-t border-white/10 pt-5 space-y-3">
                <h3 class="font-display text-2xl text-ivory">ITEMS &amp; SUMMARY</h3>
                <div class="divide-y divide-white/10 text-sm">
                    @foreach($order->items as $item)
                        <div class="py-2.5 flex justify-between gap-4">
                            <div>
                                <p class="font-semibold text-ivory">{{ $item->product_name }}</p>
                                <p class="text-xs text-stone">{{ $item->variant_name ?? 'Standard' }} &times; {{ $item->quantity }}</p>
                            </div>
                            <span class="font-bold text-ivory">{{ \App\Models\Order::formatMoney($item->line_total_cents) }}</span>
                        </div>
                    @endforeach
                </div>
                <dl class="border-t border-white/10 pt-3 space-y-1.5 text-sm">
                    <div class="flex justify-between text-stone">
                        <dt>Subtotal</dt>
                        <dd class="text-ivory">{{ \App\Models\Order::formatMoney($order->subtotal_cents) }}</dd>
                    </div>
                    @if($order->discount_cents > 0)
                        <div class="flex justify-between text-emerald-400">
                            <dt>Coupon Discount ({{ $order->coupon_code }})</dt>
                            <dd class="font-semibold">&minus; {{ \App\Models\Order::formatMoney($order->discount_cents) }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between text-stone">
                        <dt>Shipping</dt>
                        <dd class="text-ivory">{{ $order->shipping_cents === 0 ? 'FREE' : \App\Models\Order::formatMoney($order->shipping_cents) }}</dd>
                    </div>
                    <div class="flex justify-between text-stone">
                        <dt>Tax</dt>
                        <dd class="text-ivory">{{ \App\Models\Order::formatMoney($order->tax_cents) }}</dd>
                    </div>
                    <div class="flex flex-wrap justify-between items-center gap-3 pt-2 border-t border-white/10">
                        <span class="text-stone">Method: <strong class="text-ivory">{{ $order->paymentMethodLabel() }}</strong></span>
                        <span class="text-base font-bold text-gold-bright">Total: {{ \App\Models\Order::formatMoney($order->total_cents) }}</span>
                    </div>
                </dl>
            </div>
        </div>
    @endif
</div>
@endsection
