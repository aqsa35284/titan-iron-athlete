@php
    $preview = (bool) ($isHomePreview ?? false);
    $storeRoute = $storeRouteName ?? 'home';
    $storeHash = $storeRoute === 'home' ? '#store' : '';
    $preservedFilters = array_filter([
        'q' => $filters['q'] ?? '',
        'sort' => ($filters['sort'] ?? 'featured') !== 'featured' ? $filters['sort'] : '',
        'in_stock' => ! empty($filters['in_stock']) ? '1' : '',
        'min_price' => $filters['min_price'] ?? '',
        'max_price' => $filters['max_price'] ?? '',
    ], fn ($v) => $v !== '' && $v !== null);

    $hasActiveFilter = $selectedCategory !== '' || ! empty($preservedFilters);
    $compactHomeStore = $preview && ! $hasActiveFilter;
@endphp

<section id="store" class="py-24 sm:py-32 bg-obsidian border-b border-white/10">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 space-y-10">
        <div class="space-y-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <x-section-heading
                    eyebrow="05 // Official Athlete Merchandise & Gear"
                    title="THE TITAN STORE"
                    subtitle="Approved heavyweight apparel, gym equipment, lifting hardware, and performance formulas in PKR — JazzCash, Easypaisa, NayaPay & COD accepted."
                />
                @if($preview)
                    <a href="{{ route('store.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gold/40 bg-gold/10 text-xs font-semibold uppercase tracking-wider text-gold hover:bg-gold hover:text-obsidian transition whitespace-nowrap self-start md:self-auto">
                        Open Full Store &rarr;
                    </a>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="{{ $compactHomeStore ? route('store.index') : route($storeRoute, $preservedFilters) . $storeHash }}"
                    class="px-4 py-2 rounded-lg text-xs font-semibold uppercase tracking-wider border transition {{ $selectedCategory === '' ? 'bg-gold text-obsidian border-gold' : 'border-white/15 bg-charcoal text-stone hover:text-ivory' }}"
                >
                    All Gear
                </a>
                @foreach($categories as $category)
                    <a
                        href="{{ $compactHomeStore ? route('store.index', ['category' => $category->slug]) : route($storeRoute, array_merge(['category' => $category->slug], $preservedFilters)) . $storeHash }}"
                        class="px-4 py-2 rounded-lg text-xs font-semibold uppercase tracking-wider border transition {{ $selectedCategory === $category->slug ? 'bg-gold text-obsidian border-gold' : 'border-white/15 bg-charcoal text-stone hover:text-ivory' }}"
                    >
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>

        @unless($compactHomeStore)
        {{-- Search, Price Range, In-Stock Filter & Sort Bar --}}
        <form method="GET" action="{{ route($storeRoute) }}{{ $storeHash }}" class="rounded-2xl border border-white/10 bg-surface p-5 sm:p-6 space-y-4">
            @if($selectedCategory !== '')
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                <div class="lg:col-span-4">
                    <label for="store-search" class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-stone mb-1.5">Search Gear</label>
                    <input
                        id="store-search"
                        name="q"
                        type="search"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="Dumbbells, hoodie, belt, whey..."
                        class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory placeholder:text-stone/60"
                    >
                </div>

                <div class="lg:col-span-2">
                    <label for="store-min-price" class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-stone mb-1.5">Min (Rs.)</label>
                    <input
                        id="store-min-price"
                        name="min_price"
                        type="number"
                        min="0"
                        step="100"
                        value="{{ $filters['min_price'] ?? '' }}"
                        placeholder="0"
                        class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory placeholder:text-stone/60"
                    >
                </div>

                <div class="lg:col-span-2">
                    <label for="store-max-price" class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-stone mb-1.5">Max (Rs.)</label>
                    <input
                        id="store-max-price"
                        name="max_price"
                        type="number"
                        min="0"
                        step="100"
                        value="{{ $filters['max_price'] ?? '' }}"
                        placeholder="40000"
                        class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory placeholder:text-stone/60"
                    >
                </div>

                <div class="lg:col-span-2">
                    <label for="store-sort" class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-stone mb-1.5">Sort By</label>
                    <select id="store-sort" name="sort" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory">
                        <option value="featured" @selected(($filters['sort'] ?? 'featured') === 'featured')>Featured</option>
                        <option value="price_asc" @selected(($filters['sort'] ?? 'featured') === 'price_asc')>Price: Low to High</option>
                        <option value="price_desc" @selected(($filters['sort'] ?? 'featured') === 'price_desc')>Price: High to Low</option>
                        <option value="newest" @selected(($filters['sort'] ?? 'featured') === 'newest')>Newest</option>
                    </select>
                </div>

                <div class="lg:col-span-2 flex items-center gap-2">
                    <x-button type="submit" variant="primary" class="w-full py-2.5">Filter</x-button>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-white/5 text-xs">
                <div class="flex flex-wrap items-center gap-4">
                    <label class="inline-flex items-center gap-2 text-ivory cursor-pointer">
                        <input type="checkbox" name="in_stock" value="1" class="accent-[#C9A24B]" @checked(! empty($filters['in_stock']))>
                        <span>In Stock Only</span>
                    </label>
                    @if($hasActiveFilter)
                        <a href="{{ route($storeRoute) }}{{ $storeHash }}" class="text-gold hover:text-gold-bright font-semibold uppercase tracking-wider">
                            Reset All Filters
                        </a>
                    @endif
                </div>

                <p class="text-stone">
                    Showing <strong class="text-ivory">{{ $products->count() }}</strong> of <strong class="text-ivory">{{ $totalActiveProducts }}</strong> gear items
                </p>
            </div>
        </form>
        @endunless

        @if($products->isEmpty())
            <div class="max-w-xl mx-auto rounded-2xl border border-white/10 bg-surface p-10 text-center space-y-3">
                <p class="text-ivory font-semibold">No products match your current search or filters.</p>
                <x-button href="{{ route($storeRoute) }}{{ $storeHash }}" variant="secondary">View All Products</x-button>
            </div>
        @else
            <div class="card-grid-centered">
                @foreach($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @endif

        @if($preview && ! $hasActiveFilter)
            <div class="text-center pt-4">
                <x-button href="{{ route('store.index') }}" variant="secondary">
                    View All {{ $totalActiveProducts }} Products in Store &rarr;
                </x-button>
            </div>
        @endif
    </div>
</section>
