@extends('layouts.app')

@section('title', 'Sign In — TITAN IRON')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="rounded-2xl border border-white/10 bg-surface p-8 space-y-6 gold-border-glow">
        <div class="text-center space-y-1">
            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-gold">Athlete & Customer Access</p>
            <h1 class="font-display text-4xl text-ivory tracking-wide">SIGN IN</h1>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Email Address</label>
                <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Password</label>
                <input id="password" name="password" type="password" required class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
            </div>

            <div class="flex items-center justify-between gap-3 text-xs text-stone">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="remember" value="1" class="accent-[#C9A24B]">
                    <span>Keep me signed in</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-gold hover:text-gold-bright font-medium">Forgot password?</a>
            </div>

            <x-button type="submit" variant="primary" class="w-full py-3">Sign In</x-button>
        </form>

        <div class="pt-4 border-t border-white/10 text-center text-xs text-stone">
            New to Titan Iron?
            <a href="{{ route('register') }}" class="text-gold font-semibold hover:text-gold-bright">Create an account</a>
        </div>
    </div>
</div>
@endsection
