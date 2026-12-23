@php $preview = (bool) ($isHomePreview ?? false); @endphp

<section id="lifestyle" class="py-14 sm:py-16 lg:py-20 bg-charcoal/40 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 space-y-8 sm:space-y-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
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

        @if($lifestylePosts->isEmpty())
            <p class="text-stone text-sm text-center">Lifestyle articles will appear here once published.</p>
        @else
            <div class="card-grid-centered">
                @foreach($lifestylePosts as $post)
                    <article id="lifestyle-{{ $post->slug }}" class="scroll-mt-24 rounded-2xl border border-white/10 bg-surface overflow-hidden flex flex-col hover:border-gold/45 transition">
                        @if($post->image_path)
                            <div class="h-44 sm:h-48 lg:h-52 bg-charcoal overflow-hidden">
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

                        <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between space-y-3.5">
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between gap-3 text-[10px] uppercase tracking-[0.18em]">
                                    <span class="px-2 py-0.5 rounded bg-gold/15 border border-gold/35 text-gold font-bold">
                                        {{ $post->pillarLabel() }}
                                    </span>
                                    <span class="text-stone">{{ $post->read_time_minutes }} min read</span>
                                </div>

                                <h3 class="text-lg sm:text-xl font-bold text-ivory leading-snug">{{ $post->title }}</h3>
                                <p class="text-xs sm:text-sm text-gold-bright/90 leading-relaxed {{ $preview ? 'line-clamp-2' : '' }}">{{ $post->excerpt }}</p>

                                @unless($preview)
                                    <div class="text-xs sm:text-sm text-stone leading-relaxed space-y-2 pt-2.5 border-t border-white/10">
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
                @endforeach
            </div>
        @endif

        @if($preview)
            <div class="text-center pt-1">
                <x-button href="{{ route('pages.lifestyle') }}" variant="secondary">
                    View All {{ $totalLifestyleCount ?? $lifestylePosts->count() }} Lifestyle Articles &rarr;
                </x-button>
            </div>
        @endif
    </div>
</section>
