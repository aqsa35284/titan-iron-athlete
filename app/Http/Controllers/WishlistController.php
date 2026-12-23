<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use App\Services\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function __construct(
        private readonly WishlistService $wishlistService,
        private readonly CartService $cartService,
    ) {}

    public function index(): View
    {
        return view('wishlist.index', [
            'products' => $this->wishlistService->products(),
        ]);
    }

    public function toggle(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $wishlisted = $this->wishlistService->toggle($product);
        $message = $wishlisted
            ? "{$product->name} saved to your wishlist."
            : "{$product->name} removed from your wishlist.";

        if ($request->expectsJson()) {
            return response()->json([
                'wishlisted' => $wishlisted,
                'count' => $this->wishlistService->count(),
                'product_id' => $product->id,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function moveToCart(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $validated = $request->validate([
            'product_variant_id' => ['nullable', 'integer'],
        ]);

        $product->loadMissing('activeVariants');
        $variantId = isset($validated['product_variant_id']) ? (int) $validated['product_variant_id'] : null;

        if ($variantId === null && $product->activeVariants->isNotEmpty()) {
            $firstInStock = $product->activeVariants->firstWhere('stock_quantity', '>', 0)
                ?? $product->activeVariants->first();
            $variantId = $firstInStock?->id;
        }

        $this->cartService->addItem($product->id, $variantId, 1);

        if ($this->wishlistService->has($product->id)) {
            $this->wishlistService->toggle($product);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', "{$product->name} moved from your wishlist to your gear bag.");
    }
}
