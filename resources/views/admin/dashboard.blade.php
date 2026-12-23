@extends('layouts.admin')

@section('heading', 'Dashboard Overview')

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <div class="rounded-2xl border border-white/10 bg-surface p-5">
            <p class="text-xs uppercase tracking-widest text-stone">Authorized Revenue</p>
            <p class="font-display text-3xl text-gold-bright mt-2">{{ \App\Models\Order::formatMoney($metrics['revenue_cents']) }}</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-surface p-5">
            <p class="text-xs uppercase tracking-widest text-stone">Total Orders</p>
            <p class="font-display text-4xl text-ivory mt-2">{{ $metrics['orders_count'] }}</p>
        </div>
        <a href="{{ route('admin.orders.index', ['payment_status' => 'pending_verification']) }}" class="rounded-2xl border {{ ($metrics['pending_verification_count'] ?? 0) > 0 ? 'border-amber-500/50 bg-amber-950/30' : 'border-white/10 bg-surface' }} p-5 hover:border-amber-400 transition block">
            <p class="text-xs uppercase tracking-widest text-stone">Pending Verifications</p>
            <p class="font-display text-4xl {{ ($metrics['pending_verification_count'] ?? 0) > 0 ? 'text-amber-300' : 'text-ivory' }} mt-2">{{ $metrics['pending_verification_count'] ?? 0 }}</p>
        </a>
        <div class="rounded-2xl border border-white/10 bg-surface p-5">
            <p class="text-xs uppercase tracking-widest text-stone">Active Products</p>
            <p class="font-display text-4xl text-ivory mt-2">{{ $metrics['products_count'] }}</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-surface p-5">
            <p class="text-xs uppercase tracking-widest text-stone">Editorial Items</p>
            <p class="font-display text-4xl text-ivory mt-2">{{ $metrics['journey_count'] + $metrics['achievements_count'] + $metrics['lifestyle_count'] }}</p>
        </div>
        <a href="{{ route('admin.coaching.index', ['status' => 'new']) }}" class="rounded-2xl border {{ ($metrics['new_coaching_count'] ?? 0) > 0 ? 'border-gold/50 bg-gold/10' : 'border-white/10 bg-surface' }} p-5 hover:border-gold transition block">
            <p class="text-xs uppercase tracking-widest text-stone">New Coaching Leads</p>
            <p class="font-display text-4xl {{ ($metrics['new_coaching_count'] ?? 0) > 0 ? 'text-gold-bright' : 'text-ivory' }} mt-2">{{ $metrics['new_coaching_count'] ?? 0 }}</p>
        </a>
    </div>

    <div class="rounded-2xl border border-gold/30 bg-surface p-6 space-y-2">
        <h2 class="font-display text-2xl text-gold">SINGLE-SETTING ASSET SWITCHING</h2>
        <p class="text-sm text-stone">
            Current <code class="text-gold-bright">ASSET_MODE</code>: <strong class="text-ivory">{{ $assetMode }}</strong>
            &bull; Hero Frame Count: <strong class="text-ivory">{{ $heroManifest['frameCount'] }}</strong>
            &bull; Serving from <code class="text-ivory">public/assets/{{ $assetMode }}/</code>
        </p>
        <p class="text-xs text-stone/80">
            When real athlete photography &amp; extracted 360° frames are placed in <code class="text-ivory">public/assets/real/</code>, set <code class="text-gold">ASSET_MODE=real</code> in <code class="text-ivory">.env</code> and run <code class="text-ivory">php artisan config:cache</code>.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl text-ivory">RECENT ORDERS</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs text-gold uppercase tracking-wider font-semibold">Manage All &rarr;</a>
            </div>
            @if($recentOrders->isEmpty())
                <p class="text-sm text-stone">No orders placed yet.</p>
            @else
                <div class="divide-y divide-white/10 text-sm">
                    @foreach($recentOrders as $order)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-mono font-bold text-gold hover:underline">{{ $order->reference }}</a>
                                <p class="text-xs text-stone">{{ $order->customer_name }} &bull; {{ strtoupper($order->order_status) }}</p>
                            </div>
                            <span class="font-semibold text-ivory">{{ \App\Models\Order::formatMoney($order->total_cents) }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl text-ivory">LOW STOCK WATCH</h2>
                <a href="{{ route('admin.products.index') }}" class="text-xs text-gold uppercase tracking-wider font-semibold">Catalog &rarr;</a>
            </div>
            @if($lowStockProducts->isEmpty())
                <p class="text-sm text-stone">All catalog items are well stocked.</p>
            @else
                <div class="divide-y divide-white/10 text-sm">
                    @foreach($lowStockProducts as $product)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <a href="{{ route('admin.products.edit', $product) }}" class="font-semibold text-ivory hover:text-gold">{{ $product->name }}</a>
                                <p class="text-xs text-stone">{{ $product->sku }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded bg-amber-950/80 border border-amber-500/40 text-amber-300 text-xs font-semibold">
                                {{ $product->stock_quantity }} left
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
