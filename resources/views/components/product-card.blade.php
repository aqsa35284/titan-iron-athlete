@props(['product'])

@php
    $inStock = $product->isInStock();
    $comparePrice = $product->formattedCompareAtPrice();
    $isWishlisted = in_array($product->id, $wishlistedProductIds ?? [], true);
    $reviewCount = (int) ($product->approved_reviews_count ?? 0);
    $avgRating = $reviewCount > 0 ? round((float) ($product->approved_reviews_avg_rating ?? 0), 1) : 0;
@endphp

<article class="group rounded-2xl border border-white/10 bg-surface overflow-hidden flex flex-col justify-between hover:border-gold/50 transition duration-300">
    <div>
        <div class="relative aspect-square bg-charcoal overflow-hidden">
            <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-full">
                <img
                    src="{{ $assetResolver->url($product->featured_image) }}"
                    alt="{{ $product->name }}"
                    width="1000"
                    height="1000"
                    loading="lazy"
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                >
            </a>

            @if($product->badge)
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded bg-obsidian/90 border border-gold/50 text-[10px] font-bold uppercase tracking-widest text-gold pointer-events-none">
                    {{ $product->badge }}
                </span>
            @endif

            <button
                type="button"
                data-wishlist-toggle
                data-product-id="{{ $product->id }}"
                data-wishlist-url="{{ route('wishlist.toggle', $product) }}"
                aria-label="Toggle wishlist for {{ $product->name }}"
                aria-pressed="{{ $isWishlisted ? 'true' : 'false' }}"
                class="absolute top-3 right-3 w-9 h-9 rounded-full bg-obsidian/85 backdrop-blur border {{ $isWishlisted ? 'border-gold/60 text-gold' : 'border-white/15 text-stone hover:text-ivory hover:border-gold/50' }} flex items-center justify-center transition cursor-pointer"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="{{ $isWishlisted ? 'currentColor' : 'none' }}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                </svg>
            </button>

            @unless($inStock)
                <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded bg-rose-950/90 border border-rose-400/40 text-[10px] font-bold uppercase tracking-widest text-rose-200 pointer-events-none">
                    Sold Out
                </span>
            @endunless
        </div>

        <div class="p-5 sm:p-6 space-y-2.5">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-gold">
                    {{ $product->category?->name ?? 'Gear' }}
                </p>
                @if($reviewCount > 0)
                    <span class="inline-flex items-center gap-1 text-[11px] text-gold-bright font-semibold">
                        <span aria-hidden="true">&#9733;</span>
                        <span>{{ number_format($avgRating, 1) }}</span>
                        <span class="text-stone font-normal">({{ $reviewCount }})</span>
                    </span>
                @endif
            </div>
            <h3 class="text-lg font-semibold text-ivory leading-snug">
                <a href="{{ route('products.show', $product->slug) }}" class="hover:text-gold-bright transition">
                    {{ $product->name }}
                </a>
            </h3>
            <p class="text-xs text-stone line-clamp-2 leading-relaxed">
                {{ $product->short_description }}
            </p>
        </div>
    </div>

    <div class="px-5 sm:px-6 pb-5 sm:pb-6 pt-4 flex items-center justify-between gap-3 border-t border-white/5 mt-auto">
        <div class="flex items-baseline gap-2 min-w-0">
            <span class="text-base sm:text-lg font-bold text-ivory whitespace-nowrap">{{ $product->formattedPrice() }}</span>
            @if($comparePrice)
                <span class="text-xs text-stone line-through whitespace-nowrap">{{ $comparePrice }}</span>
            @endif
        </div>

        <div class="flex items-center gap-2 shrink-0">
            @if($inStock)
                <form method="POST" action="{{ route('cart.items.store') }}" data-quick-add-form>
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-gold/40 bg-gold/10 text-[11px] font-bold uppercase tracking-wider text-gold hover:bg-gold hover:text-obsidian transition cursor-pointer">
                        + Bag
                    </button>
                </form>
            @endif
            <a href="{{ route('products.show', $product->slug) }}" class="inline-flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-stone hover:text-gold-bright transition">
                View
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</article>
