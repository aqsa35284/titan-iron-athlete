@extends('layouts.app')

@section('title', 'Reset Password — TITAN IRON')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="rounded-2xl border border-white/10 bg-surface p-8 space-y-6 gold-border-glow">
        <div class="text-center space-y-1">
            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-gold">Account Recovery</p>
            <h1 class="font-display text-4xl text-ivory tracking-wide">RESET PASSWORD</h1>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Email Address</label>
                <input id="email" name="email" type="email" required value="{{ old('email', $email) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">New Password</label>
                <input id="password" name="password" type="password" required minlength="8" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Confirm New Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <x-button type="submit" variant="primary" class="w-full py-3">Reset Password</x-button>
        </form>
    </div>
</div>
@endsection
