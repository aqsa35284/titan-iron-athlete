@php $preview = (bool) ($isHomePreview ?? false); @endphp

<section id="journey" class="py-24 sm:py-32 bg-charcoal/40 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 space-y-14 sm:space-y-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <x-section-heading
                eyebrow="02 // Athlete Biography & Timeline"
                title="MY JOURNEY"
                subtitle="From 4:45 AM garage iron sessions to earning an IFBB Pro Card and building an independent performance brand."
            />
            <div class="flex flex-wrap items-center gap-4">
                <div class="text-xs uppercase tracking-[0.2em] text-gold border-l-2 border-gold pl-4 py-1">
                    10+ Years of Competitive Prep
                </div>
                @if($preview)
                    <a href="{{ route('pages.journey') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gold/40 bg-gold/10 text-xs font-semibold uppercase tracking-wider text-gold hover:bg-gold hover:text-obsidian transition whitespace-nowrap">
                        Full Timeline &rarr;
                    </a>
                @endif
            </div>
        </div>

        @if($preview)
            @if($journeyEntries->isEmpty())
                <p class="text-stone text-sm text-center">Journey milestones will appear here once published.</p>
            @else
                <div class="card-grid-centered">
                    @foreach($journeyEntries->take(3) as $entry)
                        <article class="rounded-2xl border border-white/10 bg-surface overflow-hidden flex flex-col hover:border-gold/45 transition">
                            @if($entry->image_path)
                                <div class="aspect-[4/3] bg-charcoal overflow-hidden">
                                    <img
                                        src="{{ $assetResolver->url($entry->image_path) }}"
                                        alt="{{ $entry->title }}"
                                        width="1200"
                                        height="800"
                                        loading="lazy"
                                        class="w-full h-full object-cover hover:scale-105 transition duration-500"
                                    >
                                </div>
                            @endif
                            <div class="p-6 space-y-3 flex-1 flex flex-col">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="font-display text-3xl text-gold leading-none">{{ $entry->year }}</span>
                                    @if($entry->milestone_metric)
                                        <span class="px-2.5 py-0.5 rounded-full border border-gold/35 bg-gold/10 text-[10px] font-semibold uppercase tracking-wider text-gold-bright">
                                            {{ $entry->milestone_metric }}
                                        </span>
                                    @endif
                                </div>
                                <h3 class="text-xl font-bold text-ivory leading-snug">{{ $entry->title }}</h3>
                                <p class="text-sm text-stone leading-relaxed line-clamp-3">{{ $entry->body }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        @elseif($journeyEntries->count() === 1)
            @php $entry = $journeyEntries->first(); @endphp
            <article class="max-w-3xl mx-auto rounded-2xl border border-white/10 bg-surface overflow-hidden gold-border-glow">
                @if($entry->image_path)
                    <img
                        src="{{ $assetResolver->url($entry->image_path) }}"
                        alt="{{ $entry->title }}"
                        width="1200"
                        height="800"
                        loading="lazy"
                        class="w-full aspect-[3/2] object-cover"
                    >
                @endif
                <div class="p-6 sm:p-8 space-y-3 text-center">
                    <div class="inline-flex items-center justify-center gap-3">
                        <span class="font-display text-4xl sm:text-5xl text-gold leading-none">{{ $entry->year }}</span>
                        @if($entry->milestone_metric)
                            <span class="px-3 py-1 rounded-full border border-gold/40 bg-gold/10 text-[11px] font-semibold uppercase tracking-wider text-gold-bright">
                                {{ $entry->milestone_metric }}
                            </span>
                        @endif
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold text-ivory">{{ $entry->title }}</h3>
                    @if($entry->subtitle)
                        <p class="text-sm font-medium text-gold/90">{{ $entry->subtitle }}</p>
                    @endif
                    <p class="text-sm sm:text-base text-stone leading-relaxed max-w-2xl mx-auto">
                        {{ $entry->body }}
                    </p>
                </div>
            </article>
        @else
            <div class="relative space-y-12 before:hidden lg:before:block before:absolute before:left-1/2 before:top-0 before:bottom-0 before:w-px before:bg-gradient-to-b before:from-gold/60 before:via-white/15 before:to-transparent">
                @forelse($journeyEntries as $index => $entry)
                    @php $isEven = $index % 2 === 0; @endphp
                    <article class="relative grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                        <div class="{{ $isEven ? 'lg:pr-10' : 'lg:order-2 lg:pl-10' }}">
                            <div class="rounded-2xl border border-white/10 bg-surface overflow-hidden gold-border-glow">
                                @if($entry->image_path)
                                    <img
                                        src="{{ $assetResolver->url($entry->image_path) }}"
                                        alt="{{ $entry->title }}"
                                        width="1200"
                                        height="800"
                                        loading="lazy"
                                        class="w-full aspect-[3/2] object-cover"
                                    >
                                @endif
                            </div>
                        </div>

                        <div class="{{ $isEven ? 'lg:pl-10' : 'lg:order-1 lg:pr-10 lg:text-right' }} space-y-3">
                            <div class="inline-flex items-center gap-3 {{ $isEven ? '' : 'lg:flex-row-reverse' }}">
                                <span class="font-display text-4xl sm:text-5xl text-gold leading-none">{{ $entry->year }}</span>
                                @if($entry->milestone_metric)
                                    <span class="px-3 py-1 rounded-full border border-gold/40 bg-gold/10 text-[11px] font-semibold uppercase tracking-wider text-gold-bright">
                                        {{ $entry->milestone_metric }}
                                    </span>
                                @endif
                            </div>
                            <h3 class="text-2xl sm:text-3xl font-bold text-ivory">{{ $entry->title }}</h3>
                            @if($entry->subtitle)
                                <p class="text-sm font-medium text-gold/90">{{ $entry->subtitle }}</p>
                            @endif
                            <p class="text-sm sm:text-base text-stone leading-relaxed">
                                {{ $entry->body }}
                            </p>
                        </div>
                    </article>
                @empty
                    <p class="text-stone text-sm text-center">Journey milestones will appear here once published.</p>
                @endforelse
            </div>
        @endif
    </div>
</section>
