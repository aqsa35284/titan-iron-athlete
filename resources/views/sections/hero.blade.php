<section id="hero" class="relative bg-obsidian border-b border-white/10">
    <div id="hero-pin-wrapper" class="relative h-[calc(100svh-4rem)] sm:h-[calc(100svh-5rem)] min-h-[560px] w-full overflow-hidden">
        <div
            data-hero-sequence="{{ json_encode($heroManifest) }}"
            class="relative w-full h-full flex items-center select-none"
        >
            {{-- Static Poster Fallback (immediately visible; stays active if JS disabled or reduced-motion enabled) --}}
            <img
                data-hero-fallback
                src="{{ $heroManifest['posterUrl'] }}"
                alt="Marcus Vance TITAN IRON 360-degree studio showcase"
                width="960"
                height="540"
                class="absolute inset-0 w-full h-full object-cover object-[68%_center] md:object-contain md:object-right bg-obsidian transition-opacity duration-500"
            >

            {{-- HTML5 Canvas for pinned GSAP ScrollTrigger 360-degree sequence --}}
            <canvas
                data-hero-canvas
                aria-hidden="true"
                class="absolute inset-0 w-full h-full opacity-0 transition-opacity duration-500"
            ></canvas>

            {{-- Cinematic Vignette & Contrast Gradient --}}
            <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-r from-obsidian via-obsidian/70 to-transparent pointer-events-none"></div>
            <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-obsidian via-transparent to-obsidian/40 pointer-events-none"></div>

            {{-- Foreground Editorial Copy & Calls to Action --}}
            <div class="relative z-10 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 sm:py-10 lg:py-12 flex flex-col justify-between h-full">
                <div class="flex items-center justify-between gap-2 sm:gap-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-gold/40 bg-charcoal/80 backdrop-blur text-[10px] sm:text-[11px] font-semibold uppercase tracking-[0.16em] sm:tracking-[0.22em] text-gold whitespace-nowrap">
                        <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-gold shrink-0"></span>
                        <span>360° Scroll Showcase</span>
                        <span class="text-ivory/80 font-mono" data-hero-degree>000°</span>
                    </div>

                    <div data-hero-loading class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full border border-white/15 bg-obsidian/80 text-[10px] sm:text-[11px] text-stone transition-opacity duration-300 whitespace-nowrap">
                        <span class="hidden sm:inline">Preloading Frames</span>
                        <span data-hero-progress class="text-gold font-mono font-semibold">0%</span>
                    </div>
                </div>

                <div class="max-w-2xl space-y-5 sm:space-y-6 my-auto">
                    <p class="text-[11px] sm:text-sm font-semibold uppercase tracking-[0.26em] sm:tracking-[0.32em] text-gold">
                        IFBB Pro Champion &bull; Athlete Brand
                    </p>
                    <h1 class="font-display text-5xl sm:text-7xl lg:text-8xl tracking-wide leading-[0.88] text-ivory">
                        BUILT IN <span class="gold-gradient-text">IRON.</span><br>
                        PROVEN ON STAGE.
                    </h1>
                    <p class="text-sm sm:text-base text-stone max-w-xl leading-relaxed">
                        Scroll down to scrub through the pinned 360° stage-lit physique showcase, explore a decade of competitive championship prep, and equip yourself with official Titan Iron hardware and apparel.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 sm:gap-4 pt-1 sm:pt-2">
                        <x-button href="{{ route('store.index') }}" variant="primary">
                            Shop Official Gear
                        </x-button>
                        <x-button href="{{ route('pages.journey') }}" variant="secondary">
                            Explore My Journey
                        </x-button>
                    </div>

                    <p data-hero-error class="hidden text-xs text-amber-300/90 bg-obsidian/80 border border-amber-500/30 rounded px-3 py-2 max-w-md">
                        Interactive sequence could not load completely. Showing high-contrast static studio poster.
                    </p>
                </div>

                <div class="flex items-end justify-between gap-4 sm:gap-6">
                    <div data-hero-scroll-cue class="flex items-center gap-2.5 sm:gap-3 pr-14 sm:pr-0 text-[10px] sm:text-xs uppercase tracking-[0.14em] sm:tracking-[0.2em] text-stone">
                        <span class="w-6 sm:w-8 h-[1px] bg-gold shrink-0"></span>
                        <span>Scroll down to rotate forward &bull; Scroll up to reverse</span>
                    </div>

                    <div class="hidden sm:block w-44">
                        <div class="h-1 w-full bg-white/10 rounded-full overflow-hidden">
                            <div data-hero-scrub-bar class="h-full w-0 bg-gradient-to-r from-gold-deep via-gold to-gold-bright transition-[width] duration-75"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
