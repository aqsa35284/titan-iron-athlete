<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderStatusRequest;
use App\Models\Order;
use App\Services\OrderInventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $paymentStatus = $request->string('payment_status')->toString();
        $pendingVerificationCount = Order::query()->where('payment_status', 'pending_verification')->count();

        $orders = Order::query()
            ->withCount('items')
            ->when($status !== '', fn ($q) => $q->where('order_status', $status))
            ->when($paymentStatus !== '', fn ($q) => $q->where('payment_status', $paymentStatus))
            ->orderByDesc('placed_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'status' => $status,
            'paymentStatus' => $paymentStatus,
            'pendingVerificationCount' => $pendingVerificationCount,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'user', 'paymentVerifier']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(OrderStatusRequest $request, Order $order, OrderInventoryService $inventoryService): RedirectResponse
    {
        $validated = $request->validated();

        if (
            $order->isWalletPayment()
            && in_array($validated['order_status'], ['shipped', 'delivered'], true)
            && $validated['payment_status'] !== 'paid'
        ) {
            return back()->withErrors([
                'order_status' => 'Verify wallet payment (mark as Paid) before shipping or delivering this order.',
            ]);
        }

        if ($validated['payment_status'] === 'paid' && $order->payment_verified_at === null) {
            $validated['payment_verified_at'] = now();
            $validated['payment_verified_by'] = $request->user()?->id;
        }

        $restored = DB::transaction(function () use ($validated, $order, $inventoryService): bool {
            $order->update($validated);

            return $inventoryService->syncInventoryForOrder($order);
        });

        $message = $restored
            ? "Order {$order->reference} updated and item stock restored."
            : "Order {$order->reference} updated.";

        return back()->with('success', $message);
    }

    public function verifyPayment(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_verification_note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($order->stock_restored_at !== null) {
            return back()->with('error', 'Cannot verify payment after stock was already restored. Ask the customer to place a new order.');
        }

        DB::transaction(function () use ($order, $request, $validated): void {
            $nextOrderStatus = in_array($order->order_status, ['pending', 'confirmed'], true)
                ? 'processing'
                : $order->order_status;

            $order->update([
                'payment_status' => 'paid',
                'order_status' => $nextOrderStatus,
                'payment_verified_at' => now(),
                'payment_verified_by' => $request->user()?->id,
                'payment_verification_note' => $validated['payment_verification_note'] ?? null,
            ]);
        });

        return back()->with('success', "Payment verified for {$order->reference}. Order is now processing.");
    }

    public function rejectPayment(Request $request, Order $order, OrderInventoryService $inventoryService): RedirectResponse
    {
        $validated = $request->validate([
            'payment_verification_note' => ['required', 'string', 'min:4', 'max:500'],
        ]);

        $restored = DB::transaction(function () use ($order, $request, $validated, $inventoryService): bool {
            $order->update([
                'payment_status' => 'failed',
                'order_status' => 'payment_failed',
                'payment_verified_at' => now(),
                'payment_verified_by' => $request->user()?->id,
                'payment_verification_note' => $validated['payment_verification_note'],
            ]);

            return $inventoryService->syncInventoryForOrder($order);
        });

        $message = "Payment rejected for {$order->reference}".($restored ? ' and item stock restored.' : '.');

        return back()->with('success', $message);
    }

    public function paymentProof(Order $order): BinaryFileResponse
    {
        if (! $order->payment_proof_path) {
            abort(404);
        }

        $filename = basename($order->payment_proof_path);
        $privatePath = storage_path('app/private/payment-proofs/'.$filename);
        $legacyPublicPath = public_path('uploads/payment-proofs/'.$filename);

        if (is_file($privatePath)) {
            $fullPath = $privatePath;
        } elseif (is_file($legacyPublicPath)) {
            $fullPath = $legacyPublicPath;
        } else {
            abort(404);
        }

        return response()->file($fullPath, [
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
