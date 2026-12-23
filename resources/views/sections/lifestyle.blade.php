@php $preview = (bool) ($isHomePreview ?? false); @endphp

<section id="lifestyle" class="py-24 sm:py-32 bg-charcoal/40 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 space-y-14">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <x-section-heading
                eyebrow="04 // Training, Nutrition, Recovery & Prep"
                title="LIFESTYLE"
                subtitle="Inside the daily operating system behind stage-ready symmetry—zero autoplay noise, strictly actionable discipline."
            />
            @if($preview)
                <a href="{{ route('pages.lifestyle') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gold/40 bg-gold/10 text-xs font-semibold uppercase tracking-wider text-gold hover:bg-gold hover:text-obsidian transition whitespace-nowrap self-start md:self-auto">
                    All Articles &rarr;
                </a>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-7 lg:gap-8">
            @forelse($lifestylePosts as $post)
                <article id="lifestyle-{{ $post->slug }}" class="scroll-mt-24 rounded-2xl border border-white/10 bg-surface overflow-hidden flex flex-col hover:border-gold/45 transition">
                    @if($post->image_path)
                        <div class="aspect-[3/2] bg-charcoal overflow-hidden">
                            <img
                                src="{{ $assetResolver->url($post->image_path) }}"
                                alt="{{ $post->title }}"
                                width="1200"
                                height="800"
                                loading="lazy"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    @endif

                    <div class="p-6 sm:p-8 flex-1 flex flex-col justify-between space-y-5">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-3 text-[11px] uppercase tracking-[0.2em]">
                                <span class="px-2.5 py-1 rounded bg-gold/15 border border-gold/35 text-gold font-bold">
                                    {{ $post->pillarLabel() }}
                                </span>
                                <span class="text-stone">{{ $post->read_time_minutes }} min read</span>
                            </div>

                            <h3 class="text-2xl font-bold text-ivory leading-snug">{{ $post->title }}</h3>
                            <p class="text-sm text-gold-bright/90 leading-relaxed">{{ $post->excerpt }}</p>

                            @unless($preview)
                                <div class="text-sm text-stone leading-relaxed space-y-2 pt-3 border-t border-white/10">
                                    {!! nl2br(e($post->body)) !!}
                                </div>
                            @endunless
                        </div>

                        <div class="pt-3 border-t border-white/10 flex flex-wrap items-center justify-between gap-3">
                            @if($preview)
                                <a href="{{ route('pages.lifestyle') }}#lifestyle-{{ $post->slug }}" class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-gold hover:text-gold-bright">
                                    Read Full Guide &rarr;
                                </a>
                            @endif

                            @if($post->video_url)
                                <a href="{{ $post->video_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-stone hover:text-gold-bright">
                                    Watch Breakdown &rarr;
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <p class="text-stone text-sm">Lifestyle articles will appear here once published.</p>
            @endforelse
        </div>

        @if($preview)
            <div class="text-center pt-2">
                <x-button href="{{ route('pages.lifestyle') }}" variant="secondary">
                    View All {{ $totalLifestyleCount ?? $lifestylePosts->count() }} Lifestyle Articles &rarr;
                </x-button>
            </div>
        @endif
    </div>
</section>
