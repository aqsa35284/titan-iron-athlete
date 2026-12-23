@extends('layouts.app')

@section('title', $product->name . ' — TITAN IRON Store')
@section('meta_description', $product->short_description)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">
    <nav aria-label="Breadcrumb" class="text-[11px] sm:text-xs uppercase tracking-[0.14em] sm:tracking-[0.18em] text-stone flex flex-wrap items-center gap-x-2 gap-y-1 leading-relaxed">
        <a href="{{ route('home') }}" class="hover:text-gold transition">Home</a>
        <span>/</span>
        <a href="{{ route('store.index') }}" class="hover:text-gold transition">Store</a>
        @if($product->category)
            <span>/</span>
            <a href="{{ route('store.index', ['category' => $product->category->slug]) }}" class="hover:text-gold transition">{{ $product->category->name }}</a>
        @endif
        <span>/</span>
        <span class="text-ivory">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-start">
        {{-- Product Gallery --}}
        <div class="space-y-4">
            <div class="aspect-square rounded-2xl overflow-hidden border border-white/10 bg-surface">
                <img
                    data-product-main-image
                    src="{{ $assetResolver->url($product->featured_image) }}"
                    alt="{{ $product->name }}"
                    width="1000"
                    height="1000"
                    class="w-full h-full object-cover"
                >
            </div>

            @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-3">
                    @foreach($product->images as $idx => $img)
                        <button
                            type="button"
                            data-product-thumb
                            data-image-src="{{ $assetResolver->url($img->image_path) }}"
                            data-image-alt="{{ $img->alt_text ?? $product->name }}"
                            class="aspect-square rounded-xl overflow-hidden border {{ $idx === 0 ? 'border-gold ring-1 ring-gold' : 'border-white/15' }} bg-charcoal cursor-pointer transition"
                        >
                            <img src="{{ $assetResolver->url($img->image_path) }}" alt="{{ $img->alt_text ?? $product->name }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Product Info & Add to Cart --}}
        <div class="space-y-6">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <span class="text-xs font-semibold uppercase tracking-[0.22em] text-gold">{{ $product->category?->name ?? 'Official Gear' }}</span>
                    @if($product->badge)
                        <span class="px-2.5 py-0.5 rounded bg-gold/15 border border-gold/40 text-[10px] font-bold uppercase tracking-widest text-gold">{{ $product->badge }}</span>
                    @endif
                </div>
                <h1 class="font-display text-4xl sm:text-5xl tracking-wide text-ivory leading-none">{{ $product->name }}</h1>
                <p class="text-xs text-stone">SKU: {{ $product->sku }}</p>
            </div>

            <div class="flex items-baseline gap-3 pb-4 border-b border-white/10">
                <span data-product-price-display class="text-3xl font-bold text-ivory">{{ $product->formattedPrice() }}</span>
                @if($product->formattedCompareAtPrice())
                    <span class="text-lg text-stone line-through">{{ $product->formattedCompareAtPrice() }}</span>
                @endif
            </div>

            <p class="text-sm sm:text-base text-ivory/90 leading-relaxed">{{ $product->short_description }}</p>

            <form method="POST" action="{{ route('cart.items.store') }}" data-ajax-cart-form class="space-y-6 rounded-2xl border border-white/10 bg-surface p-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                @php
                    $slugLower = strtolower($product->slug . ' ' . ($product->category?->slug ?? ''));
                    $defaultSizeTab = str_contains($slugLower, 'belt') ? 'belts' : (str_contains($slugLower, 'knee') || str_contains($slugLower, 'sleeve') ? 'sleeves' : 'apparel');
                    $waNumber = preg_replace('/\D+/', '', (string) config('store.whatsapp_number', '923001234567')) ?? '923001234567';
                    $initialVariant = $product->activeVariants->first();
                    $initialWaMsg = 'Assalam o Alaikum Titan Iron! I want to order: ' . $product->name
                        . ($initialVariant ? ' (' . $initialVariant->name . ' - ' . $initialVariant->formattedPrice() . ')' : ' (' . $product->formattedPrice() . ')');
                    $initialWaUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($initialWaMsg);
                @endphp

                @if($product->activeVariants->isNotEmpty())
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-3">
                            <span class="block text-xs font-semibold uppercase tracking-[0.18em] text-gold">Select Option / Size</span>
                            <button
                                type="button"
                                data-size-guide-open="{{ $defaultSizeTab }}"
                                class="text-xs font-semibold text-gold-bright hover:underline underline-offset-4 cursor-pointer"
                            >
                                Size &amp; Fit Guide
                            </button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach($product->activeVariants as $idx => $variant)
                                <label class="relative flex items-center justify-between gap-3 p-3 rounded-xl border border-white/15 bg-charcoal hover:border-gold/50 cursor-pointer has-[:checked]:border-gold has-[:checked]:bg-gold/10 transition">
                                    <div class="flex items-center gap-2.5">
                                        <input
                                            type="radio"
                                            name="product_variant_id"
                                            value="{{ $variant->id }}"
                                            data-variant-radio
                                            data-variant-name="{{ $variant->name }}"
                                            data-variant-price="{{ $variant->formattedPrice() }}"
                                            data-variant-stock="{{ $variant->stock_quantity }}"
                                            class="accent-[#C9A24B]"
                                            @checked($idx === 0)
                                        >
                                        <span class="text-sm font-medium text-ivory">{{ $variant->name }}</span>
                                    </div>
                                    <span class="text-xs font-semibold text-gold">{{ $variant->formattedPrice() }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="flex justify-end">
                        <button
                            type="button"
                            data-size-guide-open="{{ $defaultSizeTab }}"
                            class="text-xs font-semibold text-gold-bright hover:underline underline-offset-4 cursor-pointer"
                        >
                            Size &amp; Fit Guide
                        </button>
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                    <div class="w-full sm:w-32 space-y-1.5">
                        <label for="quantity" class="block text-xs font-semibold uppercase tracking-[0.18em] text-stone">Quantity</label>
                        <input
                            id="quantity"
                            name="quantity"
                            type="number"
                            min="1"
                            max="50"
                            value="1"
                            class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory"
                        >
                    </div>

                    <div class="flex-1 flex gap-2.5">
                        <x-button
                            type="submit"
                            variant="primary"
                            data-add-to-cart-btn
                            class="flex-1 py-3.5"
                            :disabled="! $product->isInStock()"
                        >
                            {{ $product->isInStock() ? 'Add to Gear Bag' : 'Currently Out of Stock' }}
                        </x-button>

                        @php $detailWishlisted = in_array($product->id, $wishlistedProductIds ?? [], true); @endphp
                        <button
                            type="button"
                            data-wishlist-toggle
                            data-product-id="{{ $product->id }}"
                            data-wishlist-url="{{ route('wishlist.toggle', $product) }}"
                            aria-pressed="{{ $detailWishlisted ? 'true' : 'false' }}"
                            class="px-4 py-3.5 rounded-lg border {{ $detailWishlisted ? 'border-gold/60 text-gold' : 'border-white/15 text-stone hover:text-ivory hover:border-gold/50' }} bg-charcoal inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider transition cursor-pointer shrink-0"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="{{ $detailWishlisted ? 'currentColor' : 'none' }}">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                            </svg>
                            <span data-wishlist-label>{{ $detailWishlisted ? 'Saved' : 'Save' }}</span>
                        </button>
                    </div>
                </div>

                <p data-product-stock-display class="text-xs font-medium {{ $product->isInStock() ? 'text-emerald-400' : 'text-rose-400' }}">
                    @if($product->isInStock())
                        {{ $product->availableStock() }} in stock &mdash; Ships within 24&ndash;48 hours
                    @else
                        Out of stock
                    @endif
                </p>

                <div class="pt-3 border-t border-white/10">
                    <a
                        href="{{ $initialWaUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        data-product-whatsapp
                        data-wa-number="{{ $waNumber }}"
                        data-product-name="{{ $product->name }}"
                        class="w-full inline-flex items-center justify-center gap-2.5 px-4 py-3 rounded-xl border border-emerald-500/40 bg-emerald-950/50 hover:bg-emerald-900/60 text-emerald-300 text-xs font-bold uppercase tracking-[0.14em] transition"
                    >
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.59 5.96L.06 24l6.3-1.65a11.87 11.87 0 0 0 5.7 1.45h.01c6.55 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42zM12.06 21.8h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.27c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 6.99 2.9a9.82 9.82 0 0 1 2.9 7c0 5.45-4.44 9.89-9.9 9.89zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.48-1.75-1.65-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35z"/>
                        </svg>
                        <span>Quick Order / Ask on WhatsApp</span>
                    </a>
                </div>
            </form>

            <div class="space-y-3 pt-2">
                <h2 class="text-xs font-semibold uppercase tracking-[0.2em] text-gold">Specifications & Construction</h2>
                <div class="text-sm text-stone leading-relaxed space-y-3">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>
        </div>
    </div>

    {{-- Verified Customer Reviews & Star Ratings --}}
    @php
        $reviewCount = (int) ($product->approved_reviews_count ?? $product->approvedReviews->count());
        $avgRating = $reviewCount > 0 ? round((float) ($product->approved_reviews_avg_rating ?? $product->approvedReviews->avg('rating')), 1) : 0;
    @endphp
    <section id="reviews" class="pt-10 border-t border-white/10 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <x-section-heading eyebrow="Athlete Feedback" title="CUSTOMER REVIEWS" />
            <div class="rounded-xl border border-gold/35 bg-surface px-4 py-3 flex items-center gap-3">
                <span class="font-display text-3xl text-gold-bright leading-none">{{ $reviewCount > 0 ? number_format($avgRating, 1) : 'NEW' }}</span>
                <div class="text-xs">
                    <div class="text-gold tracking-wider">
                        @for($s = 1; $s <= 5; $s++)
                            <span>{{ $s <= round($avgRating) ? '★' : '☆' }}</span>
                        @endfor
                    </div>
                    <p class="text-stone">{{ $reviewCount }} {{ $reviewCount === 1 ? 'review' : 'reviews' }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 space-y-4">
                @forelse($product->approvedReviews as $review)
                    <article class="rounded-2xl border border-white/10 bg-surface p-5 space-y-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="font-semibold text-sm text-ivory">{{ $review->reviewer_name }}</span>
                                @if($review->is_verified_purchase)
                                    <span class="px-2 py-0.5 rounded bg-emerald-950/70 border border-emerald-500/40 text-[10px] font-bold uppercase tracking-wider text-emerald-300">
                                        Verified Buyer
                                    </span>
                                @endif
                            </div>
                            <span class="text-gold text-sm tracking-wider" aria-label="{{ $review->rating }} out of 5 stars">
                                @for($s = 1; $s <= 5; $s++)
                                    <span>{{ $s <= $review->rating ? '★' : '☆' }}</span>
                                @endfor
                            </span>
                        </div>
                        @if($review->title)
                            <h3 class="text-sm font-semibold text-gold-bright">{{ $review->title }}</h3>
                        @endif
                        <p class="text-sm text-stone leading-relaxed">{{ $review->comment }}</p>
                        <p class="text-[11px] text-stone/70">{{ $review->created_at->format('M d, Y') }}</p>
                    </article>
                @empty
                    <div class="rounded-2xl border border-white/10 bg-surface p-8 text-center text-sm text-stone">
                        No reviews yet for this product. Be the first to share your training feedback.
                    </div>
                @endforelse
            </div>

            <div class="lg:col-span-5 rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
                <h3 class="font-display text-2xl text-gold tracking-wide">WRITE A REVIEW</h3>

                @auth
                    <form method="POST" action="{{ route('products.reviews.store', $product->slug) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="review-rating" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Star Rating</label>
                            <select id="review-rating" name="rating" required class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                                <option value="5">5 Stars &mdash; Championship Grade</option>
                                <option value="4">4 Stars &mdash; Solid Quality</option>
                                <option value="3">3 Stars &mdash; Average</option>
                                <option value="2">2 Stars &mdash; Below Expectations</option>
                                <option value="1">1 Star &mdash; Poor</option>
                            </select>
                        </div>

                        <div>
                            <label for="review-title" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Headline (Optional)</label>
                            <input id="review-title" name="title" type="text" maxlength="160" placeholder="Great fit & grip..." class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                        </div>

                        <div>
                            <label for="review-comment" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Your Feedback</label>
                            <textarea id="review-comment" name="comment" rows="4" required minlength="8" placeholder="Share how this gear performs during your workouts..." class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory"></textarea>
                        </div>

                        <x-button type="submit" variant="primary" class="w-full py-3">Publish Review</x-button>
                    </form>
                @else
                    <p class="text-sm text-stone leading-relaxed">Sign in with your Titan Iron account to leave a review and get a Verified Buyer badge on purchased items.</p>
                    <x-button href="{{ route('login') }}" variant="secondary" class="w-full py-3">Sign In to Review</x-button>
                @endauth
            </div>
        </div>
    </section>

    @if($relatedProducts->isNotEmpty())
        <section class="pt-10 border-t border-white/10 space-y-8">
            <x-section-heading eyebrow="Complete the Kit" title="RELATED GEAR" />
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedProducts as $related)
                    <x-product-card :product="$related" />
                @endforeach
            </div>
        </section>
    @endif
</div>

<x-size-guide-modal />
@endsection
