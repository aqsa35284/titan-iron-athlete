@extends('layouts.app')

@section('title', 'My Order History — TITAN IRON')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-white/10 pb-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-gold">Customer Account</p>
            <h1 class="font-display text-4xl sm:text-5xl text-ivory mt-1">ORDER HISTORY</h1>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <x-button href="{{ route('account.profile.edit') }}" variant="ghost">Account Settings</x-button>
            <x-button href="{{ route('home') }}#store" variant="secondary">Shop More Gear</x-button>
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="rounded-2xl border border-white/10 bg-surface p-10 text-center space-y-3">
            <p class="text-ivory font-semibold">You have not placed any orders yet.</p>
            <x-button href="{{ route('home') }}#store" variant="primary">Explore Store</x-button>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                @php
                    $paymentBadgeClasses = match ($order->payment_status) {
                        'paid' => 'bg-emerald-950/60 border-emerald-500/40 text-emerald-300',
                        'pending_verification' => 'bg-amber-950/60 border-amber-500/40 text-amber-300',
                        'failed' => 'bg-rose-950/60 border-rose-500/40 text-rose-300',
                        'pending_cod' => 'bg-gold/10 border-gold/35 text-gold-bright',
                        default => 'bg-white/5 border-white/15 text-stone',
                    };
                    $step = match ($order->order_status) {
                        'pending' => 1,
                        'confirmed', 'processing' => 2,
                        'shipped' => 3,
                        'delivered' => 4,
                        default => 0,
                    };
                @endphp
                <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="font-mono font-bold text-gold-bright">{{ $order->reference }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold uppercase tracking-wider bg-charcoal border border-white/15 text-ivory">
                                    {{ strtoupper(str_replace('_', ' ', $order->order_status)) }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold uppercase tracking-wider border {{ $paymentBadgeClasses }}">
                                    {{ strtoupper(str_replace('_', ' ', $order->payment_status)) }}
                                </span>
                                @if($order->discount_cents > 0)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-950/50 border border-emerald-500/35 text-emerald-300">
                                        Coupon {{ $order->coupon_code }} (&minus;{{ \App\Models\Order::formatMoney($order->discount_cents) }})
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-stone">
                                Placed {{ $order->placed_at->format('M d, Y H:i') }} &bull; {{ $order->items->sum('quantity') }} item(s) &bull; {{ $order->paymentMethodLabel() }}
                            </p>
                        </div>

                        <div class="flex items-center gap-5">
                            <span class="text-lg font-bold text-ivory">{{ \App\Models\Order::formatMoney($order->total_cents) }}</span>
                            <x-button href="{{ route('account.orders.show', $order->reference) }}" variant="ghost">
                                View Details
                            </x-button>
                        </div>
                    </div>

                    @if($step > 0)
                        <div class="space-y-1.5 pt-2 border-t border-white/10">
                            <div class="grid grid-cols-4 gap-2">
                                @foreach([1 => 'Placed', 2 => 'Processing', 3 => 'Shipped', 4 => 'Delivered'] as $n => $lbl)
                                    <div class="space-y-1">
                                        <div class="h-1.5 rounded-full {{ $step >= $n ? 'bg-gold' : 'bg-white/10' }}"></div>
                                        <p class="text-[10px] uppercase tracking-wider {{ $step >= $n ? 'text-gold font-semibold' : 'text-stone/60' }}">{{ $lbl }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
