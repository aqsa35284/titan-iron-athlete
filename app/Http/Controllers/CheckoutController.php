<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService,
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $cart = $this->cartService->summary();
        if (empty($cart['items'])) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty. Add items before proceeding to checkout.');
        }

        return view('checkout.index', [
            'cart' => $cart,
            'user' => $request->user(),
            'wallets' => config('store.wallets', []),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $checkoutData = $request->validated();
        $proofPath = null;

        if ($request->hasFile('payment_proof')) {
            $proofPath = $this->storePaymentProof($request->file('payment_proof'));
            if ($proofPath !== null) {
                $checkoutData['payment_proof_path'] = $proofPath;
            }
        }

        try {
            $order = $this->checkoutService->placeOrder($checkoutData, $request->user());
        } catch (\Throwable $e) {
            if ($proofPath !== null) {
                @unlink(storage_path('app/'.$proofPath));
            }

            throw $e;
        }

        $recent = session('recent_order_references', []);
        if (! is_array($recent)) {
            $recent = [];
        }
        $recent[] = $order->reference;
        session(['recent_order_references' => array_values(array_unique($recent))]);

        return redirect()
            ->route('order.confirmation', ['reference' => $order->reference])
            ->with('success', "Order {$order->reference} placed successfully.");
    }

    public function confirmation(Request $request, string $reference): View
    {
        $order = Order::query()->with('items')->where('reference', $reference)->firstOrFail();

        $user = $request->user();
        $recentRefs = session('recent_order_references', []);
        $hasGuestAccess = is_array($recentRefs) && in_array($order->reference, $recentRefs, true);
        $hasOwnerAccess = $user !== null && ($user->isAdmin() || ($order->user_id !== null && $order->user_id === $user->id));

        if (! $hasGuestAccess && ! $hasOwnerAccess) {
            abort(403, 'You are not authorized to view this order confirmation.');
        }

        return view('checkout.confirmation', [
            'order' => $order,
        ]);
    }

    private function storePaymentProof(\Illuminate\Http\UploadedFile $file): ?string
    {
        $realPath = $file->getRealPath();
        $info = $realPath ? @getimagesize($realPath) : false;
        if (! $info) {
            return null;
        }

        $dir = storage_path('app/private/payment-proofs');
        File::ensureDirectoryExists($dir);
        $filename = 'proof-'.strtolower(Str::random(24)).'.webp';
        $destination = $dir.DIRECTORY_SEPARATOR.$filename;

        if (extension_loaded('gd') && function_exists('imagewebp')) {
            $src = match ($info[2]) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($realPath),
                IMAGETYPE_PNG => @imagecreatefrompng($realPath),
                IMAGETYPE_WEBP => @imagecreatefromwebp($realPath),
                default => null,
            };

            if ($src) {
                imagewebp($src, $destination, 82);
                imagedestroy($src);

                return 'private/payment-proofs/'.$filename;
            }
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $fallbackName = 'proof-'.strtolower(Str::random(24)).'.'.$ext;
        $file->move($dir, $fallbackName);

        return 'private/payment-proofs/'.$fallbackName;
    }
}
