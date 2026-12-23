<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'images', 'activeVariants', 'approvedReviews'])
            ->loadCount('approvedReviews')
            ->loadAvg('approvedReviews', 'rating');

        $relatedProducts = Product::query()
            ->with(['category', 'activeVariants'])
            ->withCount('approvedReviews')
            ->withAvg('approvedReviews', 'rating')
            ->active()
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->limit(3)
            ->get();

        if ($relatedProducts->count() < 3) {
            $extra = Product::query()
                ->with(['category', 'activeVariants'])
                ->withCount('approvedReviews')
                ->withAvg('approvedReviews', 'rating')
                ->active()
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $relatedProducts->pluck('id'))
                ->limit(3 - $relatedProducts->count())
                ->get();

            $relatedProducts = $relatedProducts->concat($extra);
        }

        return view('products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
