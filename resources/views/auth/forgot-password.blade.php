@extends('layouts.app')

@section('title', 'Forgot Password — TITAN IRON')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="rounded-2xl border border-white/10 bg-surface p-8 space-y-6 gold-border-glow">
        <div class="text-center space-y-1">
            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-gold">Account Recovery</p>
            <h1 class="font-display text-4xl text-ivory tracking-wide">FORGOT PASSWORD</h1>
            <p class="text-xs text-stone pt-1">Enter your email address and we will send you a password reset link.</p>
        </div>

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Email Address</label>
                <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <x-button type="submit" variant="primary" class="w-full py-3">Send Reset Link</x-button>
        </form>

        <div class="pt-4 border-t border-white/10 text-center text-xs text-stone">
            Remembered your password?
            <a href="{{ route('login') }}" class="text-gold font-semibold hover:text-gold-bright">Back to Sign In</a>
        </div>
    </div>
</div>
@endsection
