@extends('layouts.admin')

@section('heading', 'Order ' . $order->reference)

@section('content')
<div class="space-y-6 max-w-4xl">
    <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold uppercase tracking-wider text-gold">&larr; Back to Orders</a>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-2 text-sm">
            <h2 class="font-display text-2xl text-gold">CUSTOMER & SHIPPING</h2>
            <p class="text-ivory font-semibold">{{ $order->customer_name }}</p>
            <p class="text-stone">{{ $order->customer_email }} &bull; {{ $order->customer_phone }}</p>
            <p class="text-stone">{{ $order->shipping_address }}</p>
            <p class="text-stone">{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}, {{ $order->shipping_country }}</p>
        </div>

        <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
            @csrf
            @method('PATCH')
            <h2 class="font-display text-2xl text-gold">UPDATE FULFILLMENT</h2>
            <div>
                <label for="order_status" class="block text-xs uppercase tracking-wider text-stone mb-1">Order Status</label>
                <select id="order_status" name="order_status" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2 text-sm text-ivory">
                    @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'payment_failed'] as $st)
                        <option value="{{ $st }}" @selected($order->order_status === $st)>{{ strtoupper($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="payment_status" class="block text-xs uppercase tracking-wider text-stone mb-1">Payment Status</label>
                <select id="payment_status" name="payment_status" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2 text-sm text-ivory">
                    @foreach(['pending', 'pending_cod', 'pending_verification', 'paid', 'failed', 'refunded'] as $pst)
                        <option value="{{ $pst }}" @selected($order->payment_status === $pst)>{{ strtoupper(str_replace('_', ' ', $pst)) }}</option>
                    @endforeach
                </select>
            </div>
            @if($order->stock_restored_at)
                <p class="text-xs font-medium text-amber-300 bg-amber-950/50 border border-amber-500/30 rounded-lg px-3 py-2">
                    Inventory restored on {{ $order->stock_restored_at->format('M d, Y H:i') }}.
                </p>
            @endif
            <x-button type="submit" variant="primary">Save Status</x-button>
        </form>
    </div>

    @if($order->isWalletPayment() || $order->transaction_id || $order->payment_proof_path)
        <div class="rounded-2xl border border-gold/40 bg-surface p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="space-y-1.5">
                    <h2 class="font-display text-2xl text-gold">WALLET VERIFICATION ({{ strtoupper($order->paymentMethodLabel()) }})</h2>
                    <p class="text-xs text-stone">
                        Sender: <span class="text-ivory font-mono">{{ $order->sender_phone ?: 'N/A' }}</span>
                        &bull; TID: <span class="text-gold-bright font-mono font-bold">{{ $order->transaction_id ?: 'N/A' }}</span>
                        &bull; Ref: <span class="text-ivory font-mono">{{ $order->payment_reference }}</span>
                    </p>
                    @if($order->payment_verified_at)
                        <p class="text-xs font-medium {{ $order->payment_status === 'paid' ? 'text-emerald-300' : 'text-rose-300' }}">
                            Reviewed by {{ $order->paymentVerifier?->name ?? 'Admin' }} on {{ $order->payment_verified_at->format('M d, Y H:i') }}
                        </p>
                    @endif
                    @if($order->payment_verification_note)
                        <p class="text-xs text-ivory/90 bg-charcoal border border-white/10 rounded-lg px-3 py-2">
                            Note: {{ $order->payment_verification_note }}
                        </p>
                    @endif
                </div>
            </div>

            @if($order->payment_status !== 'paid' && $order->stock_restored_at === null)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-3 border-t border-white/10">
                    <form method="POST" action="{{ route('admin.orders.verify-payment', $order) }}" class="space-y-3 rounded-xl border border-emerald-500/30 bg-emerald-950/20 p-4">
                        @csrf
                        <label for="verify_note" class="block text-xs font-semibold uppercase tracking-wider text-emerald-300">Approve Transfer</label>
                        <input id="verify_note" name="payment_verification_note" type="text" maxlength="500" placeholder="Optional note (e.g. Verified in JazzCash portal)" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2 text-xs text-ivory">
                        <x-button type="submit" variant="primary" class="w-full">Verify Payment &amp; Mark Processing</x-button>
                    </form>

                    <form method="POST" action="{{ route('admin.orders.reject-payment', $order) }}" class="space-y-3 rounded-xl border border-rose-500/30 bg-rose-950/20 p-4">
                        @csrf
                        <label for="reject_note" class="block text-xs font-semibold uppercase tracking-wider text-rose-300">Reject Transfer &amp; Restore Stock</label>
                        <input id="reject_note" name="payment_verification_note" type="text" required minlength="4" maxlength="500" placeholder="Reason (e.g. TID not found / amount mismatch)" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2 text-xs text-ivory">
                        <button type="submit" class="w-full px-4 py-2.5 rounded-lg border border-rose-500/50 bg-rose-600/80 hover:bg-rose-600 text-white text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                            Reject Payment &amp; Restore Stock
                        </button>
                    </form>
                </div>
            @endif

            @if($order->payment_proof_path)
                <div class="pt-2 space-y-2">
                    <p class="text-xs uppercase tracking-wider text-stone">Uploaded Payment Screenshot (Private &bull; Admin Only)</p>
                    <a href="{{ route('admin.orders.payment-proof', $order) }}" target="_blank" rel="noopener noreferrer" class="inline-block rounded-xl overflow-hidden border border-white/15 hover:border-gold transition">
                        <img src="{{ route('admin.orders.payment-proof', $order) }}" alt="Payment proof for {{ $order->reference }}" class="max-h-72 object-contain bg-charcoal">
                    </a>
                </div>
            @endif
        </div>
    @endif

    <div class="rounded-2xl border border-white/10 bg-surface p-6 space-y-3">
        <h2 class="font-display text-2xl text-ivory">
            LINE ITEMS ({{ \App\Models\Order::formatMoney($order->total_cents) }})
            @if($order->discount_cents > 0)
                <span class="text-xs font-sans font-semibold text-emerald-400 ml-2">Coupon {{ $order->coupon_code }}: &minus;{{ \App\Models\Order::formatMoney($order->discount_cents) }}</span>
            @endif
        </h2>
        <div class="divide-y divide-white/10 text-sm">
            @foreach($order->items as $item)
                <div class="py-3 flex justify-between">
                    <div>
                        <p class="font-semibold text-ivory">{{ $item->product_name }}</p>
                        <p class="text-xs text-stone">{{ $item->variant_name ?? 'Standard' }} &bull; SKU {{ $item->sku }} &times; {{ $item->quantity }}</p>
                    </div>
                    <span class="font-bold text-ivory">{{ \App\Models\Order::formatMoney($item->line_total_cents) }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
