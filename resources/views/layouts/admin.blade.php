<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Console — TITAN IRON')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-obsidian text-ivory min-h-screen flex">
    <aside class="w-64 shrink-0 border-r border-white/10 bg-charcoal hidden lg:flex flex-col justify-between p-6">
        <div class="space-y-8">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="w-9 h-9 rounded border border-gold/60 bg-obsidian flex items-center justify-center font-display text-xl text-gold">TI</span>
                <div>
                    <span class="font-display text-xl tracking-wider block leading-none">TITAN ADMIN</span>
                    <span class="text-[10px] uppercase tracking-[0.22em] text-gold block">Command Center</span>
                </div>
            </a>

            <nav aria-label="Admin Navigation" class="space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-gold/15 text-gold font-semibold border border-gold/30' : 'text-stone hover:text-ivory hover:bg-white/5' }}">Dashboard</a>
                <div class="pt-3 pb-1 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-stone/60">Ecommerce</div>
                <a href="{{ route('admin.products.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-gold/15 text-gold font-semibold border border-gold/30' : 'text-stone hover:text-ivory hover:bg-white/5' }}">Products & Variants</a>
                <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-gold/15 text-gold font-semibold border border-gold/30' : 'text-stone hover:text-ivory hover:bg-white/5' }}">Categories</a>
                <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-gold/15 text-gold font-semibold border border-gold/30' : 'text-stone hover:text-ivory hover:bg-white/5' }}">Orders</a>
                <a href="{{ route('admin.coupons.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.coupons.*') ? 'bg-gold/15 text-gold font-semibold border border-gold/30' : 'text-stone hover:text-ivory hover:bg-white/5' }}">Promo Coupons</a>
                <a href="{{ route('admin.coaching.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.coaching.*') ? 'bg-gold/15 text-gold font-semibold border border-gold/30' : 'text-stone hover:text-ivory hover:bg-white/5' }}">Coaching Inquiries</a>
                <div class="pt-3 pb-1 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-stone/60">Editorial CMS</div>
                <a href="{{ route('admin.journey.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.journey.*') ? 'bg-gold/15 text-gold font-semibold border border-gold/30' : 'text-stone hover:text-ivory hover:bg-white/5' }}">My Journey</a>
                <a href="{{ route('admin.achievements.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.achievements.*') ? 'bg-gold/15 text-gold font-semibold border border-gold/30' : 'text-stone hover:text-ivory hover:bg-white/5' }}">Achievements</a>
                <a href="{{ route('admin.lifestyle.index') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.lifestyle.*') ? 'bg-gold/15 text-gold font-semibold border border-gold/30' : 'text-stone hover:text-ivory hover:bg-white/5' }}">Lifestyle Posts</a>
            </nav>
        </div>

        <div class="space-y-3 border-t border-white/10 pt-5">
            <a href="{{ route('home') }}" class="block text-center px-3 py-2 rounded-lg border border-white/15 text-xs font-semibold uppercase tracking-wider hover:border-gold/60 transition">
                View Live Storefront
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full px-3 py-2 rounded-lg bg-white/5 text-xs font-semibold uppercase tracking-wider text-stone hover:text-ivory transition cursor-pointer">
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="border-b border-white/10 bg-charcoal/70 px-6 py-4 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <h1 class="font-display text-2xl tracking-wide text-ivory">@yield('heading', 'Admin Console')</h1>
                <span class="hidden sm:inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wider bg-emerald-950/50 text-emerald-300 border border-emerald-500/30">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    <span>Storefront Online</span>
                </span>
            </div>
            <div class="flex items-center gap-3 text-xs text-stone">
                <span class="w-8 h-8 rounded-full border border-gold/40 bg-gold/15 text-gold font-bold flex items-center justify-center uppercase">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
                <span class="hidden sm:inline font-medium text-ivory">{{ auth()->user()->name }}</span>
                <a href="{{ route('home') }}" class="lg:hidden px-3 py-1.5 rounded border border-white/15 text-ivory">Storefront</a>
            </div>
        </header>

        <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full mx-auto">
            <x-flash-messages />
            @yield('content')
        </main>
    </div>
</body>
</html>
