@extends('layouts.admin')

@section('heading', 'Promo Coupons')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-4">
        <p class="text-sm text-stone">Manage percentage and fixed PKR discount codes for storefront checkout.</p>
        <x-button href="{{ route('admin.coupons.create') }}" variant="primary">+ New Coupon</x-button>
    </div>

    <div class="rounded-2xl border border-white/10 bg-surface overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-stone">
                <tr>
                    <th class="px-5 py-3">Code</th>
                    <th class="px-5 py-3">Discount</th>
                    <th class="px-5 py-3">Min Order</th>
                    <th class="px-5 py-3">Usage</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse($coupons as $coupon)
                    <tr>
                        <td class="px-5 py-3.5">
                            <p class="font-mono font-bold text-gold">{{ $coupon->code }}</p>
                            @if($coupon->description)
                                <p class="text-xs text-stone">{{ $coupon->description }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-ivory">{{ $coupon->formattedValue() }}</td>
                        <td class="px-5 py-3.5 text-stone">{{ \App\Models\Order::formatMoney($coupon->min_subtotal_cents) }}</td>
                        <td class="px-5 py-3.5 text-stone">{{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }}</td>
                        <td class="px-5 py-3.5">
                            @if($coupon->is_active && ($coupon->expires_at === null || $coupon->expires_at->isFuture()))
                                <span class="px-2 py-0.5 rounded bg-emerald-950/70 border border-emerald-500/40 text-emerald-300 text-[10px] font-bold uppercase">Active</span>
                            @else
                                <span class="px-2 py-0.5 rounded bg-rose-950/70 border border-rose-500/40 text-rose-300 text-[10px] font-bold uppercase">Inactive</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-3">
                            <a href="{{ route('admin.coupons.edit', $coupon) }}" class="text-gold hover:underline text-xs font-semibold uppercase">Edit</a>
                            <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:underline text-xs font-semibold uppercase cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-stone">No promo coupons created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $coupons->links() }}
</div>
@endsection
