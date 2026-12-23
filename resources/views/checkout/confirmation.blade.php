@extends('layouts.app')

@section('title', 'Order Confirmed ' . $order->reference . ' — TITAN IRON')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-8">
    @php
        $badge = match ($order->payment_status) {
            'pending_verification' => ['classes' => 'bg-amber-950/70 border-amber-500/40 text-amber-300', 'label' => 'Payment Verification Pending'],
            'pending_cod' => ['classes' => 'bg-gold/15 border-gold/40 text-gold-bright', 'label' => 'Order Confirmed (COD)'],
            'failed' => ['classes' => 'bg-rose-950/70 border-rose-500/40 text-rose-300', 'label' => 'Payment Rejected'],
            default => ['classes' => 'bg-emerald-950 border-emerald-500/40 text-emerald-300', 'label' => 'Payment Verified'],
        };
    @endphp
    <div class="rounded-2xl border border-gold/40 bg-surface p-8 text-center space-y-4">
        <span class="inline-flex px-3 py-1 rounded-full border text-xs font-bold uppercase tracking-widest {{ $badge['classes'] }}">
            {{ $badge['label'] }}
        </span>
        <h1 class="font-display text-5xl text-ivory tracking-wide">THANK YOU, {{ strtoupper($order->customer_name) }}</h1>
        <p class="text-sm text-stone">
            Order Reference: <span class="text-gold-bright font-mono font-bold">{{ $order->reference }}</span>
            &bull; Placed {{ $order->placed_at->format('M d, Y H:i') }}
        </p>
        <div class="flex flex-wrap justify-center gap-3 pt-2 text-xs uppercase tracking-wider">
            <span class="px-3 py-1.5 rounded-lg bg-charcoal border border-white/15 text-ivory">
                Order Status: <strong class="text-gold">{{ strtoupper($order->order_status) }}</strong>
            </span>
            <span class="px-3 py-1.5 rounded-lg bg-charcoal border border-white/15 text-ivory">
                Payment:
                <strong class="{{ $order->payment_status === 'pending_verification' ? 'text-amber-300' : 'text-emerald-400' }}">
                    {{ strtoupper(str_replace('_', ' ', $order->payment_status)) }}
                </strong>
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-2 text-sm">
            <h2 class="font-display text-2xl text-gold tracking-wide mb-2">SHIPPING DESTINATION</h2>
            <p class="font-semibold text-ivory">{{ $order->customer_name }}</p>
            <p class="text-stone">{{ $order->customer_email }} &bull; {{ $order->customer_phone }}</p>
            <p class="text-stone">{{ $order->shipping_address }}</p>
            <p class="text-stone">{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}</p>
            <p class="text-stone">{{ $order->shipping_country }}</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-2 text-sm">
            <h2 class="font-display text-2xl text-gold tracking-wide mb-2">PAYMENT SUMMARY</h2>
            <p class="text-stone">Method: <span class="text-ivory font-medium">{{ $order->paymentMethodLabel() }}</span></p>
            <p class="text-stone">Reference: <span class="text-ivory font-mono">{{ $order->payment_reference }}</span></p>
            @if($order->transaction_id)
                <p class="text-stone">Transaction ID (TID): <span class="text-gold-bright font-mono">{{ $order->transaction_id }}</span></p>
            @endif
            @if($order->payment_status === 'pending_verification')
                <p class="text-xs text-amber-300 bg-amber-950/50 border border-amber-500/30 rounded-lg px-3 py-2 mt-2">
                    Our team will verify your {{ $order->paymentMethodLabel() }} transfer shortly and update your order to Processing.
                </p>
            @elseif($order->payment_status === 'failed' && $order->payment_verification_note)
                <p class="text-xs text-rose-200 bg-rose-950/50 border border-rose-500/40 rounded-lg px-3 py-2 mt-2">
                    Verification Note: {{ $order->payment_verification_note }}
                </p>
            @endif
            <dl class="space-y-1.5 pt-3 border-t border-white/10">
                <div class="flex justify-between text-stone"><dt>Subtotal</dt><dd class="text-ivory">{{ \App\Models\Order::formatMoney($order->subtotal_cents) }}</dd></div>
                @if($order->discount_cents > 0)
                    <div class="flex justify-between text-emerald-400"><dt>Discount ({{ $order->coupon_code }})</dt><dd class="font-semibold">&minus; {{ \App\Models\Order::formatMoney($order->discount_cents) }}</dd></div>
                @endif
                <div class="flex justify-between text-stone"><dt>Shipping</dt><dd class="text-ivory">{{ $order->shipping_cents === 0 ? 'FREE' : \App\Models\Order::formatMoney($order->shipping_cents) }}</dd></div>
                <div class="flex justify-between text-stone"><dt>Tax</dt><dd class="text-ivory">{{ \App\Models\Order::formatMoney($order->tax_cents) }}</dd></div>
                <div class="flex justify-between font-bold text-ivory pt-2 border-t border-white/10"><dt>Total</dt><dd class="text-gold-bright">{{ \App\Models\Order::formatMoney($order->total_cents) }}</dd></div>
            </dl>
        </div>
    </div>

    <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
        <h2 class="font-display text-2xl text-ivory tracking-wide">DELIVERY &amp; VERIFICATION PROGRESS</h2>
        <x-order-progress-timeline :order="$order" />
    </div>

    <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
        <h2 class="font-display text-2xl text-ivory tracking-wide">ORDER ITEMS</h2>
        <div class="divide-y divide-white/10">
            @foreach($order->items as $item)
                <div class="py-3 flex justify-between items-center gap-4 text-sm">
                    <div>
                        <p class="font-semibold text-ivory">{{ $item->product_name }}</p>
                        <p class="text-xs text-stone">{{ $item->variant_name ?? 'Standard' }} &bull; SKU {{ $item->sku }} &times; {{ $item->quantity }}</p>
                    </div>
                    <span class="font-bold text-ivory">{{ \App\Models\Order::formatMoney($item->line_total_cents) }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex flex-wrap justify-center gap-4">
        <x-button href="{{ route('orders.track', ['reference' => $order->reference]) }}" variant="primary">Track Order Status</x-button>
        <x-button href="{{ route('home') }}#store" variant="secondary">Back to Store</x-button>
        @auth
            <x-button href="{{ route('account.orders.index') }}" variant="ghost">View Order History</x-button>
        @endauth
    </div>
</div>
@endsection
