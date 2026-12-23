@extends('layouts.admin')

@section('heading', $coupon->exists ? 'Edit Coupon' : 'Create Coupon')

@section('content')
<form method="POST" action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" class="max-w-2xl rounded-2xl border border-white/10 bg-surface p-6 space-y-5">
    @csrf
    @if($coupon->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="code" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Promo Code</label>
            <input id="code" name="code" type="text" required value="{{ old('code', $coupon->code) }}" placeholder="TITAN10" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory font-mono uppercase">
        </div>
        <div>
            <label for="type" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Discount Type</label>
            <select id="type" name="type" required class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                <option value="percentage" @selected(old('type', $coupon->type) === 'percentage')>Percentage (%)</option>
                <option value="fixed" @selected(old('type', $coupon->type) === 'fixed')>Fixed Amount (Rs.)</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label for="value_input" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Value (% or Rs.)</label>
            <input id="value_input" name="value_input" type="number" step="0.01" required value="{{ old('value_input', $coupon->exists ? ($coupon->type === 'percentage' ? $coupon->value : number_format($coupon->value / 100, 2, '.', '')) : 10) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <div>
            <label for="min_subtotal_pkr" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Min Subtotal (Rs.)</label>
            <input id="min_subtotal_pkr" name="min_subtotal_pkr" type="number" step="0.01" min="0" value="{{ old('min_subtotal_pkr', $coupon->exists ? number_format($coupon->min_subtotal_cents / 100, 2, '.', '') : 0) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <div>
            <label for="max_uses" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Max Uses (Optional)</label>
            <input id="max_uses" name="max_uses" type="number" min="1" value="{{ old('max_uses', $coupon->max_uses) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
    </div>

    <div>
        <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Description</label>
        <input id="description" name="description" type="text" value="{{ old('description', $coupon->description) }}" placeholder="10% off orders above Rs. 3,000" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
        <div>
            <label for="expires_at" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Expires At (Optional)</label>
            <input id="expires_at" name="expires_at" type="date" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d')) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <label class="flex items-center gap-2 text-sm text-ivory pt-5">
            <input type="checkbox" name="is_active" value="1" class="accent-[#C9A24B]" @checked(old('is_active', $coupon->is_active))>
            <span>Active</span>
        </label>
    </div>

    <div class="flex gap-3 pt-2">
        <x-button type="submit" variant="primary">Save Coupon</x-button>
        <x-button href="{{ route('admin.coupons.index') }}" variant="ghost">Cancel</x-button>
    </div>
</form>
@endsection
