@extends('layouts.app')

@section('title', 'Saved Wishlist — TITAN IRON')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-white/10 pb-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-gold">Saved Gear</p>
            <h1 class="font-display text-4xl sm:text-5xl text-ivory mt-1">MY WISHLIST</h1>
        </div>
        <x-button href="{{ route('home') }}#store" variant="secondary">Explore Store</x-button>
    </div>

    @guest
        @if($products->isNotEmpty())
            <div class="rounded-xl border border-gold/35 bg-gold/10 px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                <p class="text-ivory/90">
                    These <strong class="text-gold-bright">{{ $products->count() }}</strong> saved item(s) are stored in your browser session.
                    <strong class="text-ivory">Sign in or register</strong> to automatically merge them into your permanent account wishlist.
                </p>
                <a href="{{ route('login') }}" class="text-xs font-bold uppercase tracking-wider text-gold-bright hover:underline whitespace-nowrap">
                    Sign In &amp; Merge &rarr;
                </a>
            </div>
        @endif
    @endguest

    @if($products->isEmpty())
        <div class="rounded-2xl border border-white/10 bg-surface p-12 text-center space-y-4">
            <h2 class="font-display text-3xl text-ivory">NO SAVED ITEMS YET</h2>
            <p class="text-sm text-stone max-w-md mx-auto">Tap the heart icon on any gym product to save your favorites here for quick access later.</p>
            <div class="pt-2">
                <x-button href="{{ route('home') }}#store" variant="primary">Browse Official Gear</x-button>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
                @php
                    $defaultVariant = $product->activeVariants->firstWhere('stock_quantity', '>', 0)
                        ?? $product->activeVariants->first();
                    $inStock = $product->isInStock();
                @endphp
                <article data-wishlist-card class="rounded-2xl border border-white/10 bg-surface overflow-hidden flex flex-col justify-between">
                    <div>
                        <a href="{{ route('products.show', $product->slug) }}" class="block aspect-square bg-charcoal overflow-hidden">
                            <img
                                src="{{ $assetResolver->url($product->featured_image) }}"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover hover:scale-105 transition duration-500"
                            >
                        </a>
                        <div class="p-5 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-gold">
                                    {{ $product->category?->name ?? 'Official Gear' }}
                                </span>
                                <span class="text-[11px] font-semibold {{ $inStock ? 'text-emerald-400' : 'text-rose-400' }}">
                                    {{ $inStock ? 'In Stock' : 'Out of Stock' }}
                                </span>
                            </div>

                            <a href="{{ route('products.show', $product->slug) }}" class="block font-display text-2xl text-ivory hover:text-gold transition leading-tight">
                                {{ $product->name }}
                            </a>

                            <div class="flex items-baseline gap-2.5">
                                <span class="text-lg font-bold text-gold-bright">{{ $product->formattedPrice() }}</span>
                                @if($product->formattedCompareAtPrice())
                                    <span class="text-xs text-stone line-through">{{ $product->formattedCompareAtPrice() }}</span>
                                @endif
                            </div>

                            @if($product->activeVariants->isNotEmpty())
                                <div>
                                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-stone mb-1">Select Option / Size</label>
                                    <select
                                        data-wishlist-variant-select
                                        onchange="this.closest('[data-wishlist-card]').querySelectorAll('input[name=product_variant_id]').forEach(function (el) { el.value = this.value; }, this);"
                                        class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2 text-xs text-ivory focus:border-gold focus:outline-none"
                                    >
                                        @foreach($product->activeVariants as $variant)
                                            <option value="{{ $variant->id }}" @selected($defaultVariant?->id === $variant->id) @disabled($variant->stock_quantity <= 0)>
                                                {{ $variant->name }} — {{ $variant->formattedPrice() }}{{ $variant->stock_quantity <= 0 ? ' (Out of stock)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="px-5 pb-5 space-y-2.5">
                        <div class="grid grid-cols-2 gap-2.5">
                            <form method="POST" action="{{ route('cart.items.store') }}" data-ajax-cart-form>
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                @if($defaultVariant)
                                    <input type="hidden" name="product_variant_id" value="{{ $defaultVariant->id }}">
                                @endif
                                <input type="hidden" name="quantity" value="1">
                                <button
                                    type="submit"
                                    @disabled(! $inStock)
                                    class="w-full py-2.5 px-3 rounded-lg bg-gold text-obsidian text-[11px] font-bold uppercase tracking-wider hover:bg-gold-bright transition disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                                >
                                    Add to Bag
                                </button>
                            </form>

                            <form method="POST" action="{{ route('wishlist.move-to-cart', $product) }}">
                                @csrf
                                @if($defaultVariant)
                                    <input type="hidden" name="product_variant_id" value="{{ $defaultVariant->id }}">
                                @endif
                                <button
                                    type="submit"
                                    @disabled(! $inStock)
                                    class="w-full py-2.5 px-3 rounded-lg border border-gold/45 bg-gold/10 text-gold text-[11px] font-bold uppercase tracking-wider hover:bg-gold hover:text-obsidian transition disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                                >
                                    Move to Bag
                                </button>
                            </form>
                        </div>

                        <button
                            type="button"
                            data-wishlist-toggle
                            data-product-id="{{ $product->id }}"
                            data-wishlist-url="{{ route('wishlist.toggle', $product) }}"
                            aria-pressed="true"
                            class="w-full py-2 rounded-lg border border-white/10 text-[11px] font-semibold uppercase tracking-wider text-stone hover:text-rose-300 hover:border-rose-500/40 transition cursor-pointer"
                        >
                            Remove from Wishlist
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
