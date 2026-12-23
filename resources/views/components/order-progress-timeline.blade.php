@props(['order'])

@php
    $statusStep = match ($order->order_status) {
        'pending' => 1,
        'confirmed', 'processing' => 2,
        'shipped' => 3,
        'delivered' => 4,
        default => 0,
    };
    $isAborted = in_array($order->order_status, ['cancelled', 'payment_failed'], true);
    $steps = [
        1 => ['title' => 'Order Placed', 'desc' => 'Received in our system'],
        2 => ['title' => 'Processing', 'desc' => 'Verified & packing gear'],
        3 => ['title' => 'Shipped', 'desc' => 'Handed to courier'],
        4 => ['title' => 'Delivered', 'desc' => 'Arrived at destination'],
    ];

    $paymentBanner = match ($order->payment_status) {
        'pending_verification' => [
            'classes' => 'border-amber-500/40 bg-amber-950/35 text-amber-200',
            'label' => 'Payment Verification Pending',
            'detail' => "Your {$order->paymentMethodLabel()} transfer is awaiting manual verification by our team. Once confirmed, your order moves to Processing.",
        ],
        'paid' => [
            'classes' => 'border-emerald-500/40 bg-emerald-950/30 text-emerald-200',
            'label' => 'Payment Verified',
            'detail' => $order->payment_verified_at
                ? "Verified on {$order->payment_verified_at->format('M d, Y H:i')} via {$order->paymentMethodLabel()}."
                : "Payment received and confirmed via {$order->paymentMethodLabel()}.",
        ],
        'pending_cod' => [
            'classes' => 'border-gold/40 bg-gold/10 text-gold-bright',
            'label' => 'Cash on Delivery Confirmed',
            'detail' => 'No advance payment required — please keep exact cash ready when the courier arrives.',
        ],
        'failed' => [
            'classes' => 'border-rose-500/40 bg-rose-950/40 text-rose-200',
            'label' => 'Payment Rejected / Failed',
            'detail' => $order->payment_verification_note ?: 'Your payment could not be verified. Please contact support with your order reference.',
        ],
        'refunded' => [
            'classes' => 'border-sky-500/40 bg-sky-950/35 text-sky-200',
            'label' => 'Payment Refunded',
            'detail' => 'This order has been refunded and closed.',
        ],
        default => [
            'classes' => 'border-white/15 bg-charcoal text-stone',
            'label' => strtoupper(str_replace('_', ' ', (string) $order->payment_status)),
            'detail' => "Payment method: {$order->paymentMethodLabel()}.",
        ],
    };
@endphp

<div class="space-y-5">
    <div class="rounded-xl border p-4 space-y-1 {{ $paymentBanner['classes'] }}">
        <p class="text-xs font-bold uppercase tracking-[0.16em]">{{ $paymentBanner['label'] }}</p>
        <p class="text-xs opacity-90 leading-relaxed">{{ $paymentBanner['detail'] }}</p>
    </div>

    @if($isAborted)
        <div class="rounded-xl border border-rose-500/40 bg-rose-950/50 p-4 text-sm text-rose-200 space-y-1.5">
            <p>This order is marked as <strong>{{ strtoupper(str_replace('_', ' ', $order->order_status)) }}</strong>. If you believe this is an error, please contact support with your reference number.</p>
            @if($order->payment_status === 'failed' && $order->payment_verification_note)
                <p class="text-xs text-rose-100/90">Reason: {{ $order->payment_verification_note }}</p>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3.5">
            @foreach($steps as $num => $step)
                @php $done = $statusStep >= $num; @endphp
                <div class="rounded-xl border p-4 space-y-1.5 {{ $done ? 'border-gold/60 bg-gold/10' : 'border-white/10 bg-charcoal/70 opacity-60' }}">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold {{ $done ? 'bg-gold text-obsidian' : 'bg-white/10 text-stone' }}">
                            {{ $done ? '✓' : $num }}
                        </span>
                        <span class="text-xs font-bold uppercase tracking-wider {{ $done ? 'text-ivory' : 'text-stone' }}">{{ $step['title'] }}</span>
                    </div>
                    <p class="text-[11px] text-stone pl-8">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>
