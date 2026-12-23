@extends('layouts.app')

@section('title', 'Account Settings — TITAN IRON')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-white/10 pb-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-gold">Customer Account</p>
            <h1 class="font-display text-4xl sm:text-5xl text-ivory mt-1">ACCOUNT SETTINGS</h1>
        </div>
        <x-button href="{{ route('account.orders.index') }}" variant="secondary">Order History</x-button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        <form method="POST" action="{{ route('account.profile.update') }}" class="rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
            @csrf
            @method('PATCH')

            <h2 class="font-display text-2xl text-gold tracking-wide">PROFILE &amp; DEFAULT SHIPPING</h2>

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Full Name</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Email Address</label>
                <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <div>
                <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Phone Number</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <div>
                <label for="shipping_address" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Default Shipping Address</label>
                <textarea id="shipping_address" name="shipping_address" rows="3" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">{{ old('shipping_address', $user->shipping_address) }}</textarea>
            </div>

            <x-button type="submit" variant="primary" class="w-full py-3">Save Profile</x-button>
        </form>

        <form method="POST" action="{{ route('account.password.update') }}" class="rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
            @csrf
            @method('PUT')

            <h2 class="font-display text-2xl text-gold tracking-wide">CHANGE PASSWORD</h2>

            <div>
                <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Current Password</label>
                <input id="current_password" name="current_password" type="password" required class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">New Password</label>
                <input id="password" name="password" type="password" required minlength="8" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Confirm New Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <x-button type="submit" variant="secondary" class="w-full py-3">Update Password</x-button>
        </form>
    </div>
</div>
@endsection
