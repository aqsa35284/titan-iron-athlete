<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService) {}

    public function index(): View
    {
        return view('cart.index', [
            'cart' => $this->cartService->summary(),
        ]);
    }

    public function json(): JsonResponse
    {
        return response()->json($this->cartService->jsonPayload());
    }

    public function store(AddCartItemRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $this->cartService->addItem(
            (int) $validated['product_id'],
            isset($validated['product_variant_id']) ? (int) $validated['product_variant_id'] : null,
            (int) $validated['quantity']
        );

        if ($request->expectsJson()) {
            return response()->json($this->cartService->jsonPayload('Item added to your Titan Iron gear bag.'));
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Item added to your Titan Iron gear bag.');
    }

    public function update(UpdateCartItemRequest $request, string $item): RedirectResponse|JsonResponse
    {
        $this->cartService->updateItem($item, (int) $request->validated('quantity'));

        if ($request->expectsJson()) {
            return response()->json($this->cartService->jsonPayload('Cart updated.'));
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cart updated.');
    }

    public function destroy(Request $request, string $item): RedirectResponse|JsonResponse
    {
        $this->cartService->removeItem($item);

        if ($request->expectsJson()) {
            return response()->json($this->cartService->jsonPayload('Item removed from your cart.'));
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Item removed from your cart.');
    }

    public function applyCoupon(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'coupon_code' => ['required', 'string', 'max:40'],
        ]);

        $coupon = $this->cartService->applyCoupon($validated['coupon_code']);
        $message = "Promo code {$coupon->code} applied ({$coupon->formattedValue()}).";

        if ($request->expectsJson()) {
            return response()->json($this->cartService->jsonPayload($message));
        }

        return back()->with('success', $message);
    }

    public function removeCoupon(Request $request): RedirectResponse|JsonResponse
    {
        $this->cartService->removeCoupon();

        if ($request->expectsJson()) {
            return response()->json($this->cartService->jsonPayload('Promo code removed.'));
        }

        return back()->with('success', 'Promo code removed.');
    }
}
