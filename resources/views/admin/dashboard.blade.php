@extends('layouts.admin')

@section('heading', 'Dashboard Overview')

@section('content')
<div class="space-y-7">
    {{-- Executive Command Banner --}}
    <div class="relative overflow-hidden rounded-2xl border border-gold/30 bg-gradient-to-br from-surface via-charcoal to-obsidian p-6 sm:p-7">
        <div class="pointer-events-none absolute -top-20 -right-16 h-56 w-56 rounded-full bg-gold/10 blur-3xl"></div>
        <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-950/50 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.2em] text-emerald-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    <span>Command Center Active &bull; {{ now()->format('D, M d, Y') }}</span>
                </div>
                <h2 class="font-display text-3xl sm:text-4xl tracking-wide text-ivory leading-none">
                    WELCOME BACK, <span class="text-gold-bright">{{ strtoupper(\Illuminate\Support\Str::words(auth()->user()->name, 1, '')) }}</span>
                </h2>
                <p class="text-sm text-stone max-w-xl">
                    Track PKR revenue, verify wallet payments, curate your Index Page showcase, and follow up on coaching leads from one console.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gold text-obsidian text-xs font-bold uppercase tracking-wider hover:bg-gold-bright transition">
                    <span>+ Add Product</span>
                </a>
                <a href="{{ route('admin.coupons.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-ivory text-xs font-semibold uppercase tracking-wider hover:border-gold/50 hover:text-gold transition">
                    <span>+ Promo Coupon</span>
                </a>
                <a href="{{ route('admin.lifestyle.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-ivory text-xs font-semibold uppercase tracking-wider hover:border-gold/50 hover:text-gold transition">
                    <span>+ Lifestyle Post</span>
                </a>
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-gold/35 bg-gold/10 text-gold text-xs font-semibold uppercase tracking-wider hover:bg-gold hover:text-obsidian transition">
                    <span>Live Storefront</span>
                    <span aria-hidden="true">&#8599;</span>
                </a>
            </div>
        </div>
    </div>

    {{-- 6-Card Executive KPI Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
        {{-- Authorized Revenue --}}
        <div class="group rounded-2xl border border-gold/25 bg-surface p-5 sm:p-6 flex flex-col justify-between gap-4 hover:border-gold/55 transition">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-stone">Authorized Revenue</p>
                    <p class="font-display text-4xl sm:text-[42px] text-gold-bright mt-2 leading-none">{{ \App\Models\Order::formatMoney($metrics['revenue_cents']) }}</p>
                </div>
                <span class="w-11 h-11 rounded-xl border border-gold/30 bg-gold/10 text-gold flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="pt-3 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs text-stone">
                <span>Paid: <strong class="text-emerald-300">{{ \App\Models\Order::formatMoney($metrics['paid_revenue_cents']) }}</strong></span>
                <span>COD: <strong class="text-ivory">{{ \App\Models\Order::formatMoney($metrics['cod_pending_cents']) }}</strong></span>
            </div>
        </div>

        {{-- Total Orders --}}
        <a href="{{ route('admin.orders.index') }}" class="group rounded-2xl border border-white/10 bg-surface p-5 sm:p-6 flex flex-col justify-between gap-4 hover:border-gold/45 transition">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-stone">Total Orders</p>
                    <p class="font-display text-4xl sm:text-[42px] text-ivory mt-2 leading-none">{{ $metrics['orders_count'] }}</p>
                </div>
                <span class="w-11 h-11 rounded-xl border border-white/10 bg-white/5 text-ivory group-hover:text-gold group-hover:border-gold/30 flex items-center justify-center shrink-0 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </span>
            </div>
            <div class="pt-3 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs text-stone">
                <span>In Progress: <strong class="text-ivory">{{ $metrics['processing_orders_count'] }}</strong></span>
                <span>Delivered: <strong class="text-emerald-300">{{ $metrics['delivered_orders_count'] }}</strong></span>
            </div>
        </a>

        {{-- Pending Verifications --}}
        <a href="{{ route('admin.orders.index', ['payment_status' => 'pending_verification']) }}" class="group rounded-2xl border {{ $metrics['pending_verification_count'] > 0 ? 'border-amber-500/50 bg-amber-950/25' : 'border-white/10 bg-surface' }} p-5 sm:p-6 flex flex-col justify-between gap-4 hover:border-amber-400 transition">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-stone">Pending Verifications</p>
                    <p class="font-display text-4xl sm:text-[42px] {{ $metrics['pending_verification_count'] > 0 ? 'text-amber-300' : 'text-ivory' }} mt-2 leading-none">{{ $metrics['pending_verification_count'] }}</p>
                </div>
                <span class="w-11 h-11 rounded-xl border {{ $metrics['pending_verification_count'] > 0 ? 'border-amber-500/40 bg-amber-950/60 text-amber-300' : 'border-white/10 bg-white/5 text-amber-300/80' }} flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                    </svg>
                </span>
            </div>
            <div class="pt-3 border-t border-white/10 flex items-center justify-between gap-2 text-xs text-stone">
                <span>JazzCash / Easypaisa / NayaPay</span>
                <span class="text-amber-300 font-semibold">Review Queue &rarr;</span>
            </div>
        </a>

        {{-- Active Products --}}
        <a href="{{ route('admin.products.index') }}" class="group rounded-2xl border border-white/10 bg-surface p-5 sm:p-6 flex flex-col justify-between gap-4 hover:border-gold/45 transition">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-stone">Active Products</p>
                    <p class="font-display text-4xl sm:text-[42px] text-ivory mt-2 leading-none">{{ $metrics['products_count'] }}</p>
                </div>
                <span class="w-11 h-11 rounded-xl border border-white/10 bg-white/5 text-gold flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </span>
            </div>
            <div class="pt-3 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs text-stone">
                <span>On Index: <strong class="text-gold-bright">{{ $metrics['featured_products_count'] }}</strong></span>
                <span>{{ $metrics['categories_count'] }} Categories &bull; {{ $metrics['active_coupons_count'] }} Coupons</span>
            </div>
        </a>

        {{-- New Coaching Leads --}}
        <a href="{{ route('admin.coaching.index', ['status' => 'new']) }}" class="group rounded-2xl border {{ $metrics['new_coaching_count'] > 0 ? 'border-gold/50 bg-gold/10' : 'border-white/10 bg-surface' }} p-5 sm:p-6 flex flex-col justify-between gap-4 hover:border-gold transition">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-stone">New Coaching Leads</p>
                    <p class="font-display text-4xl sm:text-[42px] {{ $metrics['new_coaching_count'] > 0 ? 'text-gold-bright' : 'text-ivory' }} mt-2 leading-none">{{ $metrics['new_coaching_count'] }}</p>
                </div>
                <span class="w-11 h-11 rounded-xl border border-gold/30 bg-gold/10 text-gold flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                    </svg>
                </span>
            </div>
            <div class="pt-3 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs text-stone">
                <span>Follow-ups Due: <strong class="{{ $metrics['due_coaching_count'] > 0 ? 'text-amber-300' : 'text-ivory' }}">{{ $metrics['due_coaching_count'] }}</strong></span>
                <span>Total: <strong class="text-ivory">{{ $metrics['total_coaching_count'] }}</strong></span>
            </div>
        </a>

        {{-- Editorial & Reviews --}}
        <a href="{{ route('admin.lifestyle.index') }}" class="group rounded-2xl border border-white/10 bg-surface p-5 sm:p-6 flex flex-col justify-between gap-4 hover:border-gold/45 transition">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-stone">Editorial &amp; Reviews</p>
                    <p class="font-display text-4xl sm:text-[42px] text-ivory mt-2 leading-none">{{ $metrics['journey_count'] + $metrics['achievements_count'] + $metrics['lifestyle_count'] }}</p>
                </div>
                <span class="w-11 h-11 rounded-xl border border-white/10 bg-white/5 text-ivory group-hover:text-gold group-hover:border-gold/30 flex items-center justify-center shrink-0 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </span>
            </div>
            <div class="pt-3 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs text-stone">
                <span>{{ $metrics['journey_count'] }} Journey &bull; {{ $metrics['achievements_count'] }} Honors &bull; {{ $metrics['lifestyle_count'] }} Posts</span>
                <span class="text-gold-bright font-semibold">{{ $metrics['reviews_count'] }} Reviews</span>
            </div>
        </a>
    </div>

    {{-- Index Page Curation & Promo Strip --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('admin.products.index') }}" class="rounded-2xl border border-white/10 bg-charcoal/80 p-5 flex items-center justify-between gap-4 hover:border-gold/45 transition group">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Homepage Store Showcase</p>
                <p class="text-sm text-ivory font-semibold mt-1">{{ $metrics['featured_products_count'] }} of {{ $metrics['products_count'] }} products on Index</p>
            </div>
            <span class="text-xs font-bold uppercase tracking-wider text-stone group-hover:text-gold transition whitespace-nowrap">Curate &rarr;</span>
        </a>

        <a href="{{ route('admin.lifestyle.index') }}" class="rounded-2xl border border-white/10 bg-charcoal/80 p-5 flex items-center justify-between gap-4 hover:border-gold/45 transition group">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Homepage Lifestyle Showcase</p>
                <p class="text-sm text-ivory font-semibold mt-1">{{ $metrics['featured_lifestyle_count'] }} of {{ $metrics['lifestyle_count'] }} articles on Index</p>
            </div>
            <span class="text-xs font-bold uppercase tracking-wider text-stone group-hover:text-gold transition whitespace-nowrap">Curate &rarr;</span>
        </a>

        <a href="{{ route('admin.coupons.index') }}" class="rounded-2xl border border-white/10 bg-charcoal/80 p-5 flex items-center justify-between gap-4 hover:border-gold/45 transition group">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Active Promo Campaigns</p>
                <p class="text-sm text-ivory font-semibold mt-1">{{ $metrics['active_coupons_count'] }} active discount codes</p>
            </div>
            <span class="text-xs font-bold uppercase tracking-wider text-stone group-hover:text-gold transition whitespace-nowrap">Manage &rarr;</span>
        </a>
    </div>

    {{-- 3-Panel Live Operations Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Recent Orders --}}
        <div class="lg:col-span-4 rounded-2xl border border-white/10 bg-surface p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-2xl text-ivory tracking-wide">RECENT ORDERS</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs text-gold uppercase tracking-wider font-semibold hover:text-gold-bright">Manage All &rarr;</a>
            </div>
            @if($recentOrders->isEmpty())
                <div class="flex-1 flex flex-col items-center justify-center rounded-xl border border-dashed border-white/15 bg-charcoal/50 px-5 py-10 text-center space-y-2.5">
                    <span class="w-10 h-10 rounded-full bg-gold/10 text-gold flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </span>
                    <p class="text-sm font-semibold text-ivory">No orders placed yet</p>
                    <p class="text-xs text-stone">New wallet &amp; COD orders will appear here in real time.</p>
                </div>
            @else
                <div class="divide-y divide-white/10 text-sm">
                    @foreach($recentOrders as $order)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-mono font-bold text-gold hover:underline">{{ $order->reference }}</a>
                                <p class="text-xs text-stone truncate">{{ $order->customer_name }} &bull; {{ strtoupper(str_replace('_', ' ', $order->payment_status)) }}</p>
                            </div>
                            <span class="font-semibold text-ivory shrink-0">{{ \App\Models\Order::formatMoney($order->total_cents) }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Coaching Inquiries --}}
        <div class="lg:col-span-4 rounded-2xl border border-white/10 bg-surface p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-2xl text-ivory tracking-wide">COACHING LEADS</h2>
                <a href="{{ route('admin.coaching.index') }}" class="text-xs text-gold uppercase tracking-wider font-semibold hover:text-gold-bright">View All &rarr;</a>
            </div>
            @if($recentCoaching->isEmpty())
                <div class="flex-1 flex flex-col items-center justify-center rounded-xl border border-dashed border-white/15 bg-charcoal/50 px-5 py-10 text-center space-y-2.5">
                    <span class="w-10 h-10 rounded-full bg-gold/10 text-gold flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </span>
                    <p class="text-sm font-semibold text-ivory">No inquiries yet</p>
                    <p class="text-xs text-stone">Applications from <code>/coaching</code> show up here with WhatsApp reply links.</p>
                </div>
            @else
                <div class="divide-y divide-white/10 text-sm">
                    @foreach($recentCoaching as $inquiry)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <a href="{{ route('admin.coaching.show', $inquiry) }}" class="font-semibold text-ivory hover:text-gold truncate block">{{ $inquiry->name }}</a>
                                <p class="text-xs text-stone truncate">{{ $inquiry->packageName() }}</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full border border-gold/35 bg-gold/10 text-[10px] font-bold uppercase tracking-wider text-gold shrink-0">
                                {{ $inquiry->statusLabel() }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Inventory & Stock Health --}}
        <div class="lg:col-span-4 rounded-2xl border border-white/10 bg-surface p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-2xl text-ivory tracking-wide">
                    {{ $lowStockProducts->isNotEmpty() ? 'LOW STOCK WATCH' : 'STOCK HEALTH' }}
                </h2>
                <a href="{{ route('admin.products.index') }}" class="text-xs text-gold uppercase tracking-wider font-semibold hover:text-gold-bright">Catalog &rarr;</a>
            </div>

            @if($lowStockProducts->isNotEmpty())
                <div class="divide-y divide-white/10 text-sm">
                    @foreach($lowStockProducts as $product)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <a href="{{ route('admin.products.edit', $product) }}" class="font-semibold text-ivory hover:text-gold truncate block">{{ $product->name }}</a>
                                <p class="text-xs text-stone">{{ $product->sku }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded bg-amber-950/80 border border-amber-500/40 text-amber-300 text-xs font-semibold shrink-0">
                                {{ $product->stock_quantity }} left
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="inline-flex items-center gap-2 rounded-lg border border-emerald-500/30 bg-emerald-950/40 px-3 py-1.5 text-[11px] font-semibold text-emerald-300 w-fit">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    <span>All catalog items well stocked</span>
                </div>
                <div class="divide-y divide-white/10 text-sm">
                    @foreach($featuredCatalog as $product)
                        @php $pct = min(100, max(12, (int) round(($product->stock_quantity / 60) * 100))); @endphp
                        <div class="py-2.5 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-semibold text-ivory hover:text-gold truncate">{{ $product->name }}</a>
                                <span class="text-[11px] font-mono text-gold-bright shrink-0">{{ $product->stock_quantity }}</span>
                            </div>
                            <div class="h-1.5 w-full rounded-full bg-white/10 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-gold-deep via-gold to-gold-bright" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
