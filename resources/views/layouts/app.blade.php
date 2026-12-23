<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TITAN IRON — Pro Bodybuilder Athlete Brand & Official Store')</title>
    <meta name="description" content="@yield('meta_description', 'Official brand, 360-degree physique showcase, competitive journey, achievements, lifestyle, and pro training store of Marcus Vance — TITAN IRON.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-obsidian text-ivory min-h-screen flex flex-col selection:bg-gold selection:text-obsidian">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] bg-gold text-obsidian font-semibold px-4 py-2 rounded">
        Skip to main content
    </a>

    <header class="sticky top-0 z-50 border-b border-white/10 bg-obsidian/90 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-14 sm:h-[76px] flex lg:grid lg:grid-cols-[auto_1fr_auto] items-center justify-between gap-2 sm:gap-4 lg:gap-6">
            <a href="{{ route('home') }}#hero" class="flex items-center gap-2 sm:gap-3 shrink-0 group">
                <span class="w-8 h-8 sm:w-9 sm:h-9 shrink-0 rounded-lg border border-gold/60 bg-charcoal flex items-center justify-center font-display text-lg sm:text-xl text-gold group-hover:border-gold-bright transition">
                    TI
                </span>
                <div>
                    <span class="font-display text-xl sm:text-2xl tracking-wider text-ivory block leading-none whitespace-nowrap">TITAN IRON</span>
                    <span class="hidden sm:block text-[10px] uppercase tracking-[0.26em] text-gold whitespace-nowrap mt-0.5">Marcus Vance Pro</span>
                </div>
            </a>

            <nav aria-label="Primary Navigation" class="hidden lg:flex items-center justify-self-center gap-1 rounded-full border border-white/10 bg-charcoal/80 p-1 text-[11px] font-semibold uppercase tracking-[0.13em] text-stone">
                <a href="{{ route('home') }}" class="px-3 xl:px-3.5 py-1.5 rounded-full transition whitespace-nowrap {{ request()->routeIs('home') ? 'bg-gold/15 text-gold' : 'hover:text-ivory' }}">Home</a>
                <a href="{{ route('store.index') }}" class="px-3 xl:px-3.5 py-1.5 rounded-full transition whitespace-nowrap {{ request()->routeIs('store.*') || request()->routeIs('products.*') ? 'bg-gold text-obsidian' : 'text-gold hover:text-gold-bright' }}">Store</a>
                <a href="{{ route('pages.coaching') }}" class="px-3 xl:px-3.5 py-1.5 rounded-full transition whitespace-nowrap {{ request()->routeIs('pages.coaching') ? 'bg-gold/15 text-gold' : 'hover:text-ivory' }}">Coaching</a>
                <a href="{{ route('pages.calculators') }}" class="px-3 xl:px-3.5 py-1.5 rounded-full transition whitespace-nowrap {{ request()->routeIs('pages.calculators') ? 'bg-gold/15 text-gold' : 'hover:text-ivory' }}">Calculators</a>
                <a href="{{ route('pages.journey') }}" class="px-3 xl:px-3.5 py-1.5 rounded-full transition whitespace-nowrap {{ request()->routeIs('pages.journey') ? 'bg-gold/15 text-gold' : 'hover:text-ivory' }}">Journey</a>
                <a href="{{ route('pages.achievements') }}" class="px-3 xl:px-3.5 py-1.5 rounded-full transition whitespace-nowrap {{ request()->routeIs('pages.achievements') ? 'bg-gold/15 text-gold' : 'hover:text-ivory' }}">Achievements</a>
                <a href="{{ route('pages.lifestyle') }}" class="px-3 xl:px-3.5 py-1.5 rounded-full transition whitespace-nowrap {{ request()->routeIs('pages.lifestyle') ? 'bg-gold/15 text-gold' : 'hover:text-ivory' }}">Lifestyle</a>
            </nav>

            <div class="flex items-center justify-end gap-1.5 sm:gap-2.5 shrink-0">
                <a href="{{ route('wishlist.index') }}" aria-label="Wishlist" class="inline-flex items-center justify-center gap-1 sm:gap-1.5 h-9 px-2 sm:px-2.5 rounded-lg border border-white/10 bg-white/[0.03] hover:border-gold/50 text-xs font-semibold uppercase tracking-wider transition shrink-0 whitespace-nowrap">
                    <svg class="w-4 h-4 text-gold" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                    <span data-nav-wishlist-count class="text-ivory font-bold text-[11px]">{{ $navWishlistCount ?? 0 }}</span>
                </a>

                <a href="{{ route('cart.index') }}" data-cart-drawer-open aria-label="Shopping Bag" class="inline-flex items-center justify-center gap-1.5 sm:gap-2 h-9 px-2.5 sm:px-3 rounded-lg border border-white/10 bg-white/[0.03] hover:border-gold/50 text-xs font-semibold uppercase tracking-wider transition shrink-0 whitespace-nowrap">
                    <svg class="w-4 h-4 text-ivory sm:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span class="hidden sm:inline">Bag</span>
                    <span data-nav-cart-count class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-gold text-obsidian font-bold text-[10px]">
                        {{ $navCartCount ?? 0 }}
                    </span>
                </a>

                <span class="hidden sm:block h-4 w-px bg-white/10" aria-hidden="true"></span>

                @auth
                    <div class="relative hidden sm:block" data-account-dropdown>
                        <button
                            type="button"
                            data-account-toggle
                            aria-expanded="false"
                            class="inline-flex items-center gap-1.5 h-9 px-3 rounded-lg border border-white/10 bg-white/[0.03] text-ivory hover:border-gold/50 text-xs font-semibold uppercase tracking-wider transition whitespace-nowrap cursor-pointer"
                        >
                            <span>{{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') ?: 'Account' }}</span>
                            <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div data-account-menu class="hidden absolute right-0 mt-2 w-56 rounded-xl border border-white/15 bg-charcoal shadow-2xl py-2 z-50">
                            <div class="px-4 py-2.5 border-b border-white/10">
                                <p class="text-xs font-semibold text-ivory truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-stone truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('account.orders.index') }}" class="block px-4 py-2 text-xs font-semibold uppercase tracking-wider text-ivory hover:text-gold hover:bg-white/5">My Orders</a>
                            <a href="{{ route('orders.track') }}" class="block px-4 py-2 text-xs font-semibold uppercase tracking-wider text-ivory hover:text-gold hover:bg-white/5">Track Order</a>
                            <a href="{{ route('account.profile.edit') }}" class="block px-4 py-2 text-xs font-semibold uppercase tracking-wider text-ivory hover:text-gold hover:bg-white/5">Profile Settings</a>
                            <div class="my-1 border-t border-white/10"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold uppercase tracking-wider text-rose-300 hover:bg-white/5 cursor-pointer">Sign Out</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center justify-center h-9 px-3 rounded-lg border border-white/10 bg-white/[0.03] text-xs font-semibold uppercase tracking-wider text-ivory hover:border-gold/50 transition whitespace-nowrap">
                        Sign In
                    </a>
                @endauth

                <button type="button" data-mobile-nav-toggle aria-expanded="false" aria-label="Toggle Menu" class="lg:hidden shrink-0 inline-flex items-center justify-center w-9 h-9 rounded-lg border border-white/10 bg-white/[0.03] text-ivory hover:border-gold/50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <div data-mobile-nav-menu class="hidden lg:hidden border-t border-white/10 bg-charcoal px-4 py-4 space-y-4">
            <nav aria-label="Mobile Navigation" class="space-y-4">
                <div class="grid grid-cols-2 gap-2 text-xs font-semibold uppercase tracking-wider">
                    <a href="{{ route('home') }}" class="px-3.5 py-2.5 rounded-lg border transition {{ request()->routeIs('home') ? 'border-gold/50 bg-gold/15 text-gold' : 'border-white/10 bg-obsidian/40 text-ivory hover:border-gold/40' }}">Home</a>
                    <a href="{{ route('store.index') }}" class="px-3.5 py-2.5 rounded-lg border transition {{ request()->routeIs('store.*') || request()->routeIs('products.*') ? 'border-gold bg-gold text-obsidian' : 'border-gold/35 bg-gold/10 text-gold hover:border-gold' }}">Store</a>
                    <a href="{{ route('pages.coaching') }}" class="px-3.5 py-2.5 rounded-lg border transition {{ request()->routeIs('pages.coaching') ? 'border-gold/50 bg-gold/15 text-gold' : 'border-white/10 bg-obsidian/40 text-ivory hover:border-gold/40' }}">Coaching</a>
                    <a href="{{ route('pages.calculators') }}" class="px-3.5 py-2.5 rounded-lg border transition {{ request()->routeIs('pages.calculators') ? 'border-gold/50 bg-gold/15 text-gold' : 'border-white/10 bg-obsidian/40 text-ivory hover:border-gold/40' }}">Calculators</a>
                    <a href="{{ route('pages.journey') }}" class="px-3.5 py-2.5 rounded-lg border transition {{ request()->routeIs('pages.journey') ? 'border-gold/50 bg-gold/15 text-gold' : 'border-white/10 bg-obsidian/40 text-ivory hover:border-gold/40' }}">Journey</a>
                    <a href="{{ route('pages.achievements') }}" class="px-3.5 py-2.5 rounded-lg border transition {{ request()->routeIs('pages.achievements') ? 'border-gold/50 bg-gold/15 text-gold' : 'border-white/10 bg-obsidian/40 text-ivory hover:border-gold/40' }}">Achievements</a>
                    <a href="{{ route('pages.lifestyle') }}" class="px-3.5 py-2.5 rounded-lg border transition {{ request()->routeIs('pages.lifestyle') ? 'border-gold/50 bg-gold/15 text-gold' : 'border-white/10 bg-obsidian/40 text-ivory hover:border-gold/40' }}">Lifestyle</a>
                    <a href="{{ route('orders.track') }}" class="px-3.5 py-2.5 rounded-lg border transition {{ request()->routeIs('orders.track') ? 'border-gold/50 bg-gold/15 text-gold' : 'border-white/10 bg-obsidian/40 text-ivory hover:border-gold/40' }}">Track Order</a>
                </div>

                <div class="pt-3 border-t border-white/10">
                    @auth
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-4">
                                <a href="{{ route('account.orders.index') }}" class="text-ivory text-xs uppercase tracking-wider font-semibold hover:text-gold">My Orders</a>
                                <a href="{{ route('account.profile.edit') }}" class="text-ivory text-xs uppercase tracking-wider font-semibold hover:text-gold">Profile</a>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-rose-300 text-xs uppercase tracking-wider font-semibold cursor-pointer">Sign Out</button>
                            </form>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-2.5">
                            <a href="{{ route('login') }}" class="text-center px-3.5 py-2.5 rounded-lg border border-white/15 bg-obsidian/40 text-ivory text-xs uppercase tracking-wider font-semibold hover:border-gold/50">Sign In</a>
                            <a href="{{ route('register') }}" class="text-center px-3.5 py-2.5 rounded-lg bg-gold text-obsidian text-xs uppercase tracking-wider font-bold hover:bg-gold-bright">Create Account</a>
                        </div>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        <x-flash-messages />
        @yield('content')
    </main>

    <footer class="border-t border-white/10 bg-charcoal/90 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8">
            <div class="sm:col-span-2 lg:col-span-2 space-y-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded border border-gold/60 bg-obsidian flex items-center justify-center font-display text-lg text-gold">TI</span>
                    <span class="font-display text-2xl tracking-wider text-ivory">TITAN IRON ATHLETICS</span>
                </div>
                <p class="text-sm text-stone max-w-md leading-relaxed">
                    Forged under heavy iron and championship stage lights. Built with Laravel, Blade, HTML5 Canvas, and GSAP ScrollTrigger.
                </p>
                <p class="text-xs text-stone/70 uppercase tracking-widest">
                    Active Asset Mode: <span class="text-gold font-semibold">{{ strtoupper($assetResolver->mode()) }}</span>
                </p>
            </div>
            <div>
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-gold mb-3">Sections</h3>
                <ul class="space-y-2 text-sm text-stone">
                    <li><a href="{{ route('home') }}#hero" class="hover:text-ivory transition">360° Showcase</a></li>
                    <li><a href="{{ route('pages.journey') }}" class="hover:text-ivory transition">My Journey</a></li>
                    <li><a href="{{ route('pages.achievements') }}" class="hover:text-ivory transition">Achievements</a></li>
                    <li><a href="{{ route('pages.lifestyle') }}" class="hover:text-ivory transition">Lifestyle</a></li>
                    <li><a href="{{ route('pages.calculators') }}" class="hover:text-ivory transition">Calculators</a></li>
                    <li><a href="{{ route('pages.coaching') }}" class="hover:text-ivory transition">1-on-1 Coaching</a></li>
                    <li><a href="{{ route('store.index') }}" class="hover:text-ivory transition">Official Store</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-gold mb-3">Commerce & Account</h3>
                <ul class="space-y-2 text-sm text-stone">
                    <li><a href="{{ route('cart.index') }}" class="hover:text-ivory transition">Shopping Bag</a></li>
                    <li><a href="{{ route('wishlist.index') }}" class="hover:text-ivory transition">Saved Wishlist</a></li>
                    <li><a href="{{ route('orders.track') }}" class="hover:text-ivory transition">Track Order</a></li>
                    <li><a href="{{ route('checkout.index') }}" class="hover:text-ivory transition">Checkout</a></li>
                    @auth
                        <li><a href="{{ route('account.orders.index') }}" class="hover:text-ivory transition">Order History</a></li>
                        <li><a href="{{ route('account.profile.edit') }}" class="hover:text-ivory transition">Account Settings</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="hover:text-ivory transition">Customer Sign In</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-ivory transition">Register Account</a></li>
                    @endauth
                </ul>
            </div>
            <div>
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-gold mb-3">Support &amp; Legal</h3>
                <ul class="space-y-2 text-sm text-stone">
                    <li><a href="{{ route('pages.contact') }}" class="hover:text-ivory transition">Contact Us</a></li>
                    <li><a href="{{ route('pages.shipping-returns') }}" class="hover:text-ivory transition">Shipping &amp; Returns</a></li>
                    <li><a href="{{ route('pages.privacy') }}" class="hover:text-ivory transition">Privacy Policy</a></li>
                    <li><a href="{{ route('pages.terms') }}" class="hover:text-ivory transition">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-5 px-4 text-center text-xs text-stone/70">
            &copy; {{ date('Y') }} Titan Iron Athletics. All rights reserved.
        </div>
    </footer>

    <x-cart-drawer />
    <x-whatsapp-float :product="$product ?? null" />
</body>
</html>
