<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:160'],
            'comment' => ['required', 'string', 'min:8', 'max:1200'],
        ]);

        $user = $request->user();

        $isVerifiedPurchase = Order::query()
            ->where(function ($query) use ($user): void {
                $query->where('user_id', $user->id)
                    ->orWhere('customer_email', $user->email);
            })
            ->whereNotIn('order_status', ['cancelled', 'payment_failed'])
            ->whereHas('items', function ($itemQuery) use ($product): void {
                $itemQuery->where('product_id', $product->id);
            })
            ->exists();

        ProductReview::updateOrCreate(
            [
                'product_id' => $product->id,
                'user_id' => $user->id,
            ],
            [
                'reviewer_name' => $user->name,
                'rating' => (int) $validated['rating'],
                'title' => $validated['title'] ?? null,
                'comment' => $validated['comment'],
                'is_verified_purchase' => $isVerifiedPurchase,
                'is_approved' => true,
            ]
        );

        return redirect()
            ->to(route('products.show', $product->slug).'#reviews')
            ->with('success', 'Thank you! Your review has been published.');
    }
}
