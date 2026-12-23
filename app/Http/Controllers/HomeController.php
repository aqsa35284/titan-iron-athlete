<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Category;
use App\Models\JourneyEntry;
use App\Models\LifestylePost;
use App\Models\Product;
use App\Services\AssetResolver;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request, AssetResolver $assetResolver): View
    {
        $journeyEntries = JourneyEntry::query()->published()->get();
        $achievements = Achievement::query()->approved()->get();
        $totalLifestyleCount = LifestylePost::query()->where('is_published', true)->count();
        $lifestylePosts = LifestylePost::query()->published()->featured()->get();
        $hasStoreQuery = $request->hasAny(['category', 'q', 'sort', 'in_stock', 'min_price', 'max_price']);

        return view('home', array_merge([
            'heroManifest' => $assetResolver->heroManifest(),
            'journeyEntries' => $journeyEntries,
            'achievements' => $achievements,
            'lifestylePosts' => $lifestylePosts,
            'totalLifestyleCount' => $totalLifestyleCount,
        ], self::buildStoreData($request, ! $hasStoreQuery)));
    }

    /**
     * Shared catalog query builder for both the homepage store section and /store page.
     *
     * @return array<string, mixed>
     */
    public static function buildStoreData(Request $request, bool $onlyFeatured = false): array
    {
        $selectedCategory = trim($request->string('category')->toString());
        $searchQuery = mb_substr(trim($request->string('q')->toString()), 0, 100);
        $sort = $request->string('sort')->toString();
        $allowedSorts = ['featured', 'price_asc', 'price_desc', 'newest'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'featured';
        }
        $inStockOnly = $request->boolean('in_stock');
        $minPriceInput = trim($request->string('min_price')->toString());
        $maxPriceInput = trim($request->string('max_price')->toString());
        $minPrice = is_numeric($minPriceInput) && (float) $minPriceInput >= 0 ? (float) $minPriceInput : null;
        $maxPrice = is_numeric($maxPriceInput) && (float) $maxPriceInput >= 0 ? (float) $maxPriceInput : null;

        $categories = Category::query()->active()->get();
        $totalActiveProducts = Product::query()->where('is_active', true)->count();

        $productsQuery = Product::query()
            ->with(['category', 'activeVariants'])
            ->withCount('approvedReviews')
            ->withAvg('approvedReviews', 'rating')
            ->where('is_active', true)
            ->when($onlyFeatured, fn ($query) => $query->where('is_featured', true));

        if ($selectedCategory !== '') {
            $productsQuery->whereHas('category', function ($query) use ($selectedCategory): void {
                $query->where('slug', $selectedCategory);
            });
        }

        if ($searchQuery !== '') {
            $like = '%'.$searchQuery.'%';
            $productsQuery->where(function ($query) use ($like): void {
                $query->where('name', 'like', $like)
                    ->orWhere('short_description', 'like', $like)
                    ->orWhere('sku', 'like', $like)
                    ->orWhere('badge', 'like', $like);
            });
        }

        if ($minPrice !== null) {
            $productsQuery->where('price_cents', '>=', (int) round($minPrice * 100));
        }

        if ($maxPrice !== null) {
            $productsQuery->where('price_cents', '<=', (int) round($maxPrice * 100));
        }

        if ($inStockOnly) {
            $productsQuery->where(function ($query): void {
                $query->whereHas('activeVariants', function ($variantQuery): void {
                    $variantQuery->where('stock_quantity', '>', 0);
                })->orWhere(function ($plainQuery): void {
                    $plainQuery->whereDoesntHave('activeVariants')
                        ->where('stock_quantity', '>', 0);
                });
            });
        }

        match ($sort) {
            'price_asc' => $productsQuery->orderBy('price_cents')->orderBy('id'),
            'price_desc' => $productsQuery->orderByDesc('price_cents')->orderBy('id'),
            'newest' => $productsQuery->orderByDesc('id'),
            default => $productsQuery->orderBy('sort_order')->orderBy('id'),
        };

        return [
            'categories' => $categories,
            'products' => $productsQuery->get(),
            'totalActiveProducts' => $totalActiveProducts,
            'selectedCategory' => $selectedCategory,
            'filters' => [
                'q' => $searchQuery,
                'sort' => $sort,
                'in_stock' => $inStockOnly,
                'min_price' => $minPrice !== null ? (string) $minPriceInput : '',
                'max_price' => $maxPrice !== null ? (string) $maxPriceInput : '',
            ],
        ];
    }
}
