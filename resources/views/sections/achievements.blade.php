@php
    $preview = (bool) ($isHomePreview ?? false);
    $visibleAchievements = $preview ? $achievements->take(3) : $achievements;
@endphp

<section id="achievements" class="py-24 sm:py-32 bg-obsidian border-b border-white/10">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 space-y-14">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <x-section-heading
                eyebrow="03 // Verified Stage Titles & Records"
                title="ACHIEVEMENTS"
                subtitle="Only officially verified competition placements, pro league citations, and documented strength benchmarks are published below."
            />
            <div class="flex flex-wrap items-center gap-4">
                <div class="px-4 py-2 rounded-xl border border-white/10 bg-charcoal text-center">
                    <span class="font-display text-3xl text-gold block leading-none">{{ $achievements->count() }}</span>
                    <span class="text-[10px] uppercase tracking-widest text-stone">Verified Honors</span>
                </div>
                @if($preview)
                    <a href="{{ route('pages.achievements') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gold/40 bg-gold/10 text-xs font-semibold uppercase tracking-wider text-gold hover:bg-gold hover:text-obsidian transition whitespace-nowrap">
                        View All Honors &rarr;
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 lg:gap-8">
            @forelse($visibleAchievements as $achievement)
                <x-achievement-card :achievement="$achievement" :compact="$preview" />
            @empty
                <p class="text-stone text-sm">Verified achievements will appear here.</p>
            @endforelse
        </div>

        @if($preview && $achievements->count() > 3)
            <div class="text-center pt-2">
                <x-button href="{{ route('pages.achievements') }}" variant="secondary">
                    View All {{ $achievements->count() }} Achievements &amp; Details &rarr;
                </x-button>
            </div>
        @endif
    </div>
</section>
