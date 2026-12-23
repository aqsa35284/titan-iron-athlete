@extends('layouts.admin')

@section('heading', $product->exists ? 'Edit Product' : 'Create Product')

@section('content')
<div class="space-y-8 max-w-4xl">
    <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="rounded-2xl border border-white/10 bg-surface p-6 space-y-5">
        @csrf
        @if($product->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Product Name</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $product->name) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>
            <div>
                <label for="category_id" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Category</label>
                <select id="category_id" name="category_id" required class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="slug" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">URL Slug</label>
                <input id="slug" name="slug" type="text" required value="{{ old('slug', $product->slug) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>
            <div>
                <label for="sku" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">SKU</label>
                <input id="sku" name="sku" type="text" required value="{{ old('sku', $product->sku) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="price_dollars" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Price ({{ trim(config('store.currency_symbol', 'Rs.')) }})</label>
                <input id="price_dollars" name="price_dollars" type="number" step="0.01" required value="{{ old('price_dollars', $product->exists ? number_format($product->price_cents / 100, 2, '.', '') : '') }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>
            <div>
                <label for="compare_at_price_dollars" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Compare-at Price ({{ trim(config('store.currency_symbol', 'Rs.')) }})</label>
                <input id="compare_at_price_dollars" name="compare_at_price_dollars" type="number" step="0.01" value="{{ old('compare_at_price_dollars', $product->compare_at_price_cents ? number_format($product->compare_at_price_cents / 100, 2, '.', '') : '') }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>
            <div>
                <label for="stock_quantity" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Base Stock</label>
                <input id="stock_quantity" name="stock_quantity" type="number" min="0" required value="{{ old('stock_quantity', $product->stock_quantity ?? 10) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="featured_image" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Relative Asset Path (optional if uploading)</label>
                <input id="featured_image" name="featured_image" type="text" value="{{ old('featured_image', $product->featured_image) }}" placeholder="products/obsidian-hoodie.webp" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>
            <div>
                <label for="badge" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Badge (Optional)</label>
                <input id="badge" name="badge" type="text" value="{{ old('badge', $product->badge) }}" placeholder="BESTSELLER" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 rounded-xl border border-white/10 bg-charcoal/50 p-4">
            <div class="space-y-2">
                <label for="featured_image_upload" class="block text-xs font-semibold uppercase tracking-wider text-gold">Upload Featured Image (Auto 1000&times;1000 WebP)</label>
                <input id="featured_image_upload" name="featured_image_upload" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-stone file:mr-3 file:rounded-lg file:border-0 file:bg-gold/20 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-gold hover:file:bg-gold/30">
                @if($product->featured_image)
                    <div class="flex items-center gap-3 pt-1">
                        <img src="{{ $assetResolver->url($product->featured_image) }}" alt="{{ $product->name }}" class="w-16 h-16 rounded-lg object-cover border border-white/15 bg-obsidian">
                        <span class="text-[11px] font-mono text-stone break-all">{{ $product->featured_image }}</span>
                    </div>
                @endif
            </div>
            <div class="space-y-2">
                <label for="gallery_uploads" class="block text-xs font-semibold uppercase tracking-wider text-gold">Upload Additional Gallery Images (Up to 6)</label>
                <input id="gallery_uploads" name="gallery_uploads[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-stone file:mr-3 file:rounded-lg file:border-0 file:bg-gold/20 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-gold hover:file:bg-gold/30">
                <p class="text-[11px] text-stone/80">Accepted: JPG, PNG, WebP (max 8MB each). Automatically center-cropped to 1000&times;1000 WebP.</p>
            </div>
        </div>

        <div>
            <label for="short_description" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Short Description</label>
            <input id="short_description" name="short_description" type="text" required value="{{ old('short_description', $product->short_description) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>

        <div>
            <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Full Specifications</label>
            <textarea id="description" name="description" rows="4" required class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
            <div>
                <label for="sort_order" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Sort Order</label>
                <input id="sort_order" name="sort_order" type="number" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>
            <label class="flex items-center gap-2 text-sm text-ivory pt-5">
                <input type="checkbox" name="is_active" value="1" class="accent-[#C9A24B]" @checked(old('is_active', $product->is_active))>
                <span>Active</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-ivory pt-5">
                <input type="checkbox" name="is_featured" value="1" class="accent-[#C9A24B]" @checked(old('is_featured', $product->is_featured))>
                <span>Show on Index Page (Homepage)</span>
            </label>
        </div>

        <div class="border-t border-white/10 pt-5 space-y-3">
            <h3 class="text-xs font-semibold uppercase tracking-widest text-gold">Optional: Add New Variant</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input name="variant_name" type="text" placeholder="Variant Name (e.g. Large / Black)" class="rounded-lg border border-white/15 bg-charcoal px-3 py-2 text-sm text-ivory">
                <input name="variant_sku" type="text" placeholder="Variant SKU" class="rounded-lg border border-white/15 bg-charcoal px-3 py-2 text-sm text-ivory">
                <input name="variant_stock_quantity" type="number" min="0" placeholder="Stock Qty" class="rounded-lg border border-white/15 bg-charcoal px-3 py-2 text-sm text-ivory">
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <x-button type="submit" variant="primary">Save Product</x-button>
            <x-button href="{{ route('admin.products.index') }}" variant="ghost">Back</x-button>
        </div>
    </form>

    @if($product->exists && $product->images->isNotEmpty())
        <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
            <h2 class="font-display text-2xl text-ivory">PRODUCT GALLERY IMAGES</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($product->images as $img)
                    <div class="rounded-xl border border-white/10 bg-charcoal p-2.5 space-y-2">
                        <img src="{{ $assetResolver->url($img->image_path) }}" alt="{{ $img->alt_text ?? $product->name }}" class="w-full aspect-square object-cover rounded-lg">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] font-mono text-stone truncate">{{ basename($img->image_path) }}</span>
                            <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $img]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] text-rose-400 hover:underline uppercase font-semibold cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($product->exists && $product->variants->isNotEmpty())
        <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
            <h2 class="font-display text-2xl text-ivory">EXISTING VARIANTS</h2>
            <div class="divide-y divide-white/10 text-sm">
                @foreach($product->variants as $variant)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-ivory">{{ $variant->name }}</p>
                            <p class="text-xs text-stone font-mono">{{ $variant->sku }} &bull; Stock: {{ $variant->stock_quantity }} &bull; {{ $variant->formattedPrice() }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-400 hover:underline uppercase font-semibold cursor-pointer">Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
