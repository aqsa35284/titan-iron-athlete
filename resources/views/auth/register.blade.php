@extends('layouts.app')

@section('title', 'Create Account — TITAN IRON')

@section('content')
<div class="max-w-lg mx-auto px-4 py-14">
    <div class="rounded-2xl border border-white/10 bg-surface p-8 space-y-6 gold-border-glow">
        <div class="text-center space-y-1">
            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-gold">Join Titan Iron</p>
            <h1 class="font-display text-4xl text-ivory tracking-wide">CREATE ACCOUNT</h1>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Full Name</label>
                <input id="name" name="name" type="text" required value="{{ old('name') }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Email Address</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <div>
                <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Phone (Optional)</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <div>
                <label for="shipping_address" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Default Shipping Address (Optional)</label>
                <input id="shipping_address" name="shipping_address" type="text" value="{{ old('shipping_address') }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Password</label>
                    <input id="password" name="password" type="password" required class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                </div>
            </div>

            <x-button type="submit" variant="primary" class="w-full py-3">Create Account</x-button>
        </form>

        <div class="pt-4 border-t border-white/10 text-center text-xs text-stone">
            Already registered?
            <a href="{{ route('login') }}" class="text-gold font-semibold hover:text-gold-bright">Sign in here</a>
        </div>
    </div>
</div>
@endsection
