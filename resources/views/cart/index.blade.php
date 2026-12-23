@extends('layouts.app')

@section('title', 'Shopping Bag — TITAN IRON')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-white/10 pb-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-gold">Titan Iron Commerce</p>
            <h1 class="font-display text-4xl sm:text-5xl text-ivory mt-1">YOUR GEAR BAG</h1>
        </div>
        <a href="{{ route('home') }}#store" class="text-xs font-semibold uppercase tracking-wider text-gold hover:text-gold-bright">
            &larr; Continue Shopping
        </a>
    </div>

    @if(empty($cart['items']))
        <div class="rounded-2xl border border-white/10 bg-surface p-12 text-center space-y-4">
            <h2 class="font-display text-3xl text-ivory">YOUR BAG IS EMPTY</h2>
            <p class="text-sm text-stone max-w-md mx-auto">Explore championship-grade lifting belts, heavyweight apparel, and clean performance formulas in the store.</p>
            <div class="pt-2">
                <x-button href="{{ route('home') }}#store" variant="primary">Browse Official Store</x-button>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <div class="lg:col-span-2 space-y-4">
                @foreach($cart['items'] as $line)
                    <div class="rounded-2xl border border-white/10 bg-surface p-5 flex flex-col sm:flex-row gap-5 items-start sm:items-center justify-between">
                        <div class="flex items-center gap-4">
                            <a href="{{ route('products.show', $line['product']->slug) }}" class="w-20 h-20 rounded-xl overflow-hidden bg-charcoal border border-white/10 shrink-0">
                                <img src="{{ $assetResolver->url($line['product']->featured_image) }}" alt="{{ $line['product']->name }}" class="w-full h-full object-cover">
                            </a>
                            <div class="space-y-1">
                                <a href="{{ route('products.show', $line['product']->slug) }}" class="font-semibold text-ivory hover:text-gold transition">
                                    {{ $line['product']->name }}
                                </a>
                                @if($line['variant'])
                                    <p class="text-xs text-gold">{{ $line['variant']->name }}</p>
                                @endif
                                <p class="text-xs text-stone">
                                    {{ \App\Models\Order::formatMoney($line['unit_price_cents']) }} each &bull; SKU: {{ $line['sku'] }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 w-full sm:w-auto justify-between sm:justify-end">
                            <form method="POST" action="{{ route('cart.items.update', $line['key']) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="qty-{{ $line['key'] }}" class="sr-only">Quantity</label>
                                <input
                                    id="qty-{{ $line['key'] }}"
                                    type="number"
                                    name="quantity"
                                    min="0"
                                    max="50"
                                    value="{{ $line['quantity'] }}"
                                    class="w-16 rounded-lg border border-white/15 bg-charcoal px-2.5 py-1.5 text-sm text-ivory text-center"
                                >
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-white/15 text-xs font-semibold uppercase tracking-wider text-stone hover:text-ivory hover:border-gold/50 cursor-pointer">
                                    Update
                                </button>
                            </form>

                            <div class="text-right min-w-[76px]">
                                <span class="font-bold text-ivory">{{ \App\Models\Order::formatMoney($line['line_total_cents']) }}</span>
                            </div>

                            <form method="POST" action="{{ route('cart.items.destroy', $line['key']) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 uppercase tracking-wider font-semibold cursor-pointer">
                                    Remove
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="rounded-2xl border border-gold/30 bg-surface p-6 space-y-5">
                <h2 class="font-display text-2xl text-ivory tracking-wide">ORDER SUMMARY</h2>

                @if($cart['free_shipping_remaining_cents'] > 0)
                    <div class="rounded-xl bg-charcoal border border-white/10 p-3 text-xs text-stone">
                        Add <span class="text-gold font-semibold">{{ \App\Models\Order::formatMoney($cart['free_shipping_remaining_cents']) }}</span> more for complimentary express shipping.
                    </div>
                @else
                    <div class="rounded-xl bg-emerald-950/50 border border-emerald-500/30 p-3 text-xs text-emerald-300">
                        Complimentary shipping unlocked on this order.
                    </div>
                @endif

                {{-- Promo Code Form --}}
                <div class="border-t border-white/10 pt-4 space-y-2.5">
                    @if(! empty($cart['coupon_code']))
                        <div class="flex items-center justify-between gap-2 rounded-lg border border-emerald-500/40 bg-emerald-950/40 px-3 py-2 text-xs">
                            <span class="text-emerald-300 font-semibold font-mono">{{ $cart['coupon_code'] }} applied</span>
                            <form method="POST" action="{{ route('cart.coupon.destroy') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-300 hover:underline uppercase font-semibold cursor-pointer">Remove</button>
                            </form>
                        </div>
                    @else
                        <form method="POST" action="{{ route('cart.coupon.store') }}" class="flex gap-2">
                            @csrf
                            <input type="text" name="coupon_code" placeholder="Promo code (e.g. TITAN10)" class="flex-1 min-w-0 rounded-lg border border-white/15 bg-charcoal px-3 py-2 text-xs text-ivory font-mono uppercase">
                            <button type="submit" class="px-3.5 py-2 rounded-lg border border-gold/40 bg-gold/15 text-gold text-xs font-semibold uppercase tracking-wider hover:bg-gold hover:text-obsidian transition cursor-pointer">Apply</button>
                        </form>
                        <p class="text-[10px] text-stone/80">Try: <code class="text-gold">TITAN10</code>, <code class="text-gold">GYM20</code>, or <code class="text-gold">IRON1000</code></p>
                    @endif
                </div>

                <dl class="space-y-3 text-sm border-t border-white/10 pt-4">
                    <div class="flex justify-between text-stone">
                        <dt>Subtotal ({{ $cart['item_count'] }} items)</dt>
                        <dd class="text-ivory font-medium">{{ \App\Models\Order::formatMoney($cart['subtotal_cents']) }}</dd>
                    </div>
                    @if(($cart['discount_cents'] ?? 0) > 0)
                        <div class="flex justify-between text-emerald-400">
                            <dt>Discount ({{ $cart['coupon_code'] }})</dt>
                            <dd class="font-semibold">&minus; {{ \App\Models\Order::formatMoney($cart['discount_cents']) }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between text-stone">
                        <dt>Shipping</dt>
                        <dd class="text-ivory font-medium">{{ $cart['shipping_cents'] === 0 ? 'FREE' : \App\Models\Order::formatMoney($cart['shipping_cents']) }}</dd>
                    </div>
                    <div class="flex justify-between text-stone">
                        <dt>Estimated Tax ({{ round((float) config('store.tax_rate', 0.05) * 100) }}%)</dt>
                        <dd class="text-ivory font-medium">{{ \App\Models\Order::formatMoney($cart['tax_cents']) }}</dd>
                    </div>
                    <div class="flex justify-between text-base font-bold text-ivory border-t border-white/10 pt-3">
                        <dt>Total</dt>
                        <dd class="text-gold-bright">{{ \App\Models\Order::formatMoney($cart['total_cents']) }}</dd>
                    </div>
                </dl>

                <x-button href="{{ route('checkout.index') }}" variant="primary" class="w-full py-3.5">
                    Proceed to Checkout
                </x-button>
                <p class="text-[11px] text-center text-stone">
                    All totals & inventory are recalculated securely on the server at checkout.
                </p>
            </aside>
        </div>
    @endif
</div>
@endsection
