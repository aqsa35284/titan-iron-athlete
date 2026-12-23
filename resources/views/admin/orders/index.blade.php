@extends('layouts.admin')

@section('heading', 'Orders')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.orders.index', ['payment_status' => 'pending_verification']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider border {{ ($paymentStatus ?? '') === 'pending_verification' ? 'bg-amber-400 text-obsidian border-amber-400' : 'border-amber-500/40 bg-amber-950/40 text-amber-300 hover:bg-amber-900/50' }}">
            Pending Verification ({{ $pendingVerificationCount ?? 0 }})
        </a>
        @foreach(['' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'] as $key => $label)
            <a href="{{ route('admin.orders.index', $key !== '' ? ['status' => $key] : []) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider border {{ ($paymentStatus ?? '') === '' && $status === $key ? 'bg-gold text-obsidian border-gold' : 'border-white/15 bg-charcoal text-stone hover:text-ivory' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="rounded-2xl border border-white/10 bg-surface overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-stone">
                <tr>
                    <th class="px-5 py-3">Reference</th>
                    <th class="px-5 py-3">Customer</th>
                    <th class="px-5 py-3">Order Status</th>
                    <th class="px-5 py-3">Payment</th>
                    <th class="px-5 py-3">Total</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse($orders as $order)
                    <tr>
                        <td class="px-5 py-3.5 font-mono font-bold text-gold">{{ $order->reference }}</td>
                        <td class="px-5 py-3.5">
                            <p class="text-ivory font-medium">{{ $order->customer_name }}</p>
                            <p class="text-xs text-stone">{{ $order->customer_email }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs uppercase">{{ $order->order_status }}</td>
                        <td class="px-5 py-3.5 text-xs uppercase">
                            <span class="block {{ $order->payment_status === 'pending_verification' ? 'text-amber-300 font-semibold' : 'text-gold' }}">
                                {{ str_replace('_', ' ', $order->payment_status) }}
                            </span>
                            <span class="text-[10px] text-stone">{{ $order->paymentMethodLabel() }}</span>
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-ivory">{{ \App\Models\Order::formatMoney($order->total_cents) }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-gold hover:underline text-xs font-semibold uppercase">Manage</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-stone">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $orders->links() }}
</div>
@endsection
