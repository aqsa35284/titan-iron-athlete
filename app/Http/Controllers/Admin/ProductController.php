<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Services\AdminImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->with(['category', 'variants'])
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(12);

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'sort_order' => 0, 'featured_image' => 'products/obsidian-hoodie.webp']),
            'categories' => $categories,
        ]);
    }

    public function store(ProductRequest $request, AdminImageUploadService $uploader): RedirectResponse
    {
        $data = $this->extractProductPayload($request, $uploader);
        $product = Product::create($data);

        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => $product->featured_image,
            'alt_text' => $product->name,
            'sort_order' => 1,
        ]);

        $this->storeGalleryUploads($request, $product, $uploader);
        $this->maybeCreateInlineVariant($request, $product);

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', "Product '{$product->name}' created.");
    }

    public function edit(Product $product): View
    {
        $product->load(['variants', 'images']);
        $categories = Category::query()->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product, AdminImageUploadService $uploader): RedirectResponse
    {
        $data = $this->extractProductPayload($request, $uploader, $product);
        $product->update($data);

        if ($request->hasFile('featured_image_upload')) {
            $firstImage = $product->images()->orderBy('sort_order')->first();
            if ($firstImage !== null) {
                $firstImage->update([
                    'image_path' => $product->featured_image,
                    'alt_text' => $product->name,
                ]);
            } else {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $product->featured_image,
                    'alt_text' => $product->name,
                    'sort_order' => 1,
                ]);
            }
        }

        $this->storeGalleryUploads($request, $product, $uploader);
        $this->maybeCreateInlineVariant($request, $product);

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', "Product '{$product->name}' updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Product '{$name}' deleted.");
    }

    public function toggleFeatured(Product $product): RedirectResponse
    {
        $next = ! $product->is_featured;
        $product->update(['is_featured' => $next]);

        $message = $next
            ? "'{$product->name}' is now shown on the Index Page."
            : "'{$product->name}' is now hidden from the Index Page (still visible on /store).";

        return back()->with('success', $message);
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);
        $image->delete();

        return back()->with('success', 'Gallery image removed.');
    }

    public function destroyVariant(Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_unless($variant->product_id === $product->id, 404);
        $variant->delete();

        if ($product->variants()->exists()) {
            $product->update(['stock_quantity' => (int) $product->activeVariants()->sum('stock_quantity')]);
        }

        return back()->with('success', 'Variant deleted.');
    }

    private function extractProductPayload(Request $request, AdminImageUploadService $uploader, ?Product $existing = null): array
    {
        $validated = $request->validated();

        if ($request->hasFile('featured_image_upload')) {
            $featuredImage = $uploader->storeWebp(
                $request->file('featured_image_upload'),
                'products',
                1000,
                1000,
                $validated['slug'] ?: $validated['name'],
            );
        } else {
            $rawPath = ltrim((string) ($validated['featured_image'] ?? ''), '/');
            $featuredImage = $rawPath !== '' ? $rawPath : (string) ($existing?->featured_image ?? '');
        }

        return [
            'category_id' => (int) $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'sku' => $validated['sku'],
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'price_cents' => (int) round(((float) $validated['price_dollars']) * 100),
            'compare_at_price_cents' => isset($validated['compare_at_price_dollars']) && $validated['compare_at_price_dollars'] !== ''
                ? (int) round(((float) $validated['compare_at_price_dollars']) * 100)
                : null,
            'stock_quantity' => (int) $validated['stock_quantity'],
            'featured_image' => $featuredImage,
            'badge' => ! empty($validated['badge']) ? $validated['badge'] : null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function storeGalleryUploads(Request $request, Product $product, AdminImageUploadService $uploader): void
    {
        if (! $request->hasFile('gallery_uploads')) {
            return;
        }

        $nextOrder = ((int) $product->images()->max('sort_order')) + 1;
        foreach ($request->file('gallery_uploads') as $file) {
            $path = $uploader->storeWebp($file, 'products', 1000, 1000, $product->slug.'-gallery');
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'alt_text' => $product->name,
                'sort_order' => $nextOrder++,
            ]);
        }
    }

    private function maybeCreateInlineVariant(Request $request, Product $product): void
    {
        $variantName = trim((string) $request->input('variant_name', ''));
        $variantSku = trim((string) $request->input('variant_sku', ''));

        if ($variantName === '' || $variantSku === '') {
            return;
        }

        ProductVariant::create([
            'product_id' => $product->id,
            'name' => $variantName,
            'sku' => $variantSku,
            'size' => $request->input('variant_size') ?: null,
            'color' => $request->input('variant_color') ?: null,
            'price_cents' => $request->filled('variant_price_dollars')
                ? (int) round(((float) $request->input('variant_price_dollars')) * 100)
                : null,
            'stock_quantity' => (int) $request->input('variant_stock_quantity', 0),
            'is_active' => true,
        ]);

        $product->update([
            'stock_quantity' => (int) $product->activeVariants()->sum('stock_quantity'),
        ]);
    }
}
