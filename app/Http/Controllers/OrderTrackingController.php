<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class OrderTrackingController extends Controller
{
    public function index(Request $request): Response
    {
        $reference = strtoupper(trim($request->string('reference')->toString()));
        $order = null;

        if ($reference !== '') {
            $candidate = Order::query()->with('items')->where('reference', $reference)->first();
            $recentRefs = session('recent_order_references', []);
            $hasSessionAccess = is_array($recentRefs) && in_array($reference, $recentRefs, true);
            $user = $request->user();
            $hasOwnerAccess = $user !== null && $candidate !== null && ($user->isAdmin() || $candidate->user_id === $user->id);

            if ($candidate !== null && ($hasSessionAccess || $hasOwnerAccess)) {
                $order = $candidate;
            }
        }

        $response = response()->view('orders.track', [
            'order' => $order,
            'reference' => $reference,
            'email' => '',
            'notFound' => false,
        ]);

        if ($order !== null) {
            $response->headers->set('Cache-Control', 'private, no-store, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
        }

        return $response;
    }

    public function lookup(Request $request): Response
    {
        $validated = $request->validate([
            'reference' => ['required', 'string', 'min:4', 'max:40'],
            'email' => ['required', 'email:rfc', 'max:190'],
        ]);

        $reference = strtoupper(trim($validated['reference']));
        $email = strtolower(trim($validated['email']));

        $order = Order::query()
            ->with('items')
            ->where('reference', $reference)
            ->first();

        $matched = $order !== null && hash_equals(strtolower($order->customer_email), $email);

        return response()
            ->view('orders.track', [
                'order' => $matched ? $order : null,
                'reference' => $reference,
                'email' => $email,
                'notFound' => ! $matched,
            ])
            ->withHeaders([
                'Cache-Control' => 'private, no-store, max-age=0',
                'Pragma' => 'no-cache',
            ]);
    }
}
