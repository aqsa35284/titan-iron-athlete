@props(['eyebrow', 'title', 'subtitle' => null, 'align' => 'left'])

<div class="{{ $align === 'center' ? 'text-center mx-auto max-w-2xl' : 'max-w-2xl' }}">
    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-gold mb-2">{{ $eyebrow }}</p>
    <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl tracking-wide text-ivory leading-[0.95]">{{ $title }}</h2>
    @if($subtitle)
        <p class="mt-4 text-sm sm:text-base text-stone leading-relaxed">{{ $subtitle }}</p>
    @endif
</div>
