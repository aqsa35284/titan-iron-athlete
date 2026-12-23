<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AccountOrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with('items')
            ->paginate(10);

        return view('account.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function show(string $reference): View
    {
        $order = Order::query()->with('items')->where('reference', $reference)->firstOrFail();

        Gate::authorize('view', $order);

        return view('account.orders.show', [
            'order' => $order,
        ]);
    }
}
