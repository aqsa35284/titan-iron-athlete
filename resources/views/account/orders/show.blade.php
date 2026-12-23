@extends('layouts.app')

@section('title', 'Order ' . $order->reference . ' — TITAN IRON')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-gold">Order Detail</p>
            <h1 class="font-display text-4xl text-ivory">{{ $order->reference }}</h1>
            <p class="text-xs text-stone mt-1">Placed {{ $order->placed_at->format('M d, Y H:i') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <x-button href="{{ route('orders.track', ['reference' => $order->reference]) }}" variant="secondary">Track Live Status</x-button>
            <a href="{{ route('account.orders.index') }}" class="text-xs font-semibold uppercase tracking-wider text-gold hover:text-gold-bright">
                &larr; All Orders
            </a>
        </div>
    </div>

    <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
        <h2 class="font-display text-2xl text-ivory tracking-wide">DELIVERY &amp; PAYMENT STATUS</h2>
        <x-order-progress-timeline :order="$order" />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-1.5 text-sm">
            <h2 class="font-display text-2xl text-gold mb-2">SHIPPING ADDRESS</h2>
            <p class="text-ivory font-semibold">{{ $order->customer_name }}</p>
            <p class="text-stone">{{ $order->shipping_address }}</p>
            <p class="text-stone">{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}</p>
            <p class="text-stone">{{ $order->shipping_country }}</p>
            @if($order->customer_phone)
                <p class="text-xs text-stone pt-1">Phone: {{ $order->customer_phone }}</p>
            @endif
        </div>

        <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-2 text-sm">
            <h2 class="font-display text-2xl text-gold mb-2">PAYMENT SUMMARY</h2>
            <p class="text-stone">Method: <strong class="text-ivory">{{ $order->paymentMethodLabel() }}</strong></p>
            @if($order->transaction_id)
                <p class="text-stone">Transaction ID: <span class="font-mono text-gold-bright">{{ $order->transaction_id }}</span></p>
            @endif
            <dl class="space-y-1.5 pt-3 border-t border-white/10">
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
                <div class="flex justify-between font-bold text-base text-ivory pt-2 border-t border-white/10">
                    <dt>Total</dt>
                    <dd class="text-gold-bright">{{ \App\Models\Order::formatMoney($order->total_cents) }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="rounded-2xl border border-white/10 bg-surface p-6 divide-y divide-white/10">
        @foreach($order->items as $item)
            <div class="py-3 flex justify-between items-center text-sm">
                <div>
                    <p class="font-semibold text-ivory">{{ $item->product_name }}</p>
                    <p class="text-xs text-stone">{{ $item->variant_name ?? 'Standard' }} &bull; Qty {{ $item->quantity }}</p>
                </div>
                <span class="font-bold text-ivory">{{ \App\Models\Order::formatMoney($item->line_total_cents) }}</span>
            </div>
        @endforeach
    </div>
</div>
@endsection
