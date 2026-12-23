@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])

@php
    $classes = match ($variant) {
        'secondary' => 'inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg border border-gold/50 bg-charcoal/80 text-ivory hover:bg-gold/15 hover:border-gold-bright font-semibold text-xs uppercase tracking-[0.16em] transition cursor-pointer',
        'ghost' => 'inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-white/15 text-stone hover:text-ivory hover:border-white/30 font-semibold text-xs uppercase tracking-[0.14em] transition cursor-pointer',
        default => 'inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-gradient-to-r from-gold-bright via-gold to-gold-deep text-obsidian hover:brightness-110 font-bold text-xs uppercase tracking-[0.16em] shadow-lg shadow-gold/15 transition cursor-pointer',
    };
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
