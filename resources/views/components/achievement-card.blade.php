@props(['achievement', 'compact' => false])

<article id="achievement-{{ $achievement->id }}" class="scroll-mt-24 rounded-2xl border border-white/10 bg-surface p-6 flex flex-col justify-between gap-4 hover:border-gold/45 transition">
    <div class="space-y-4">
        @if($achievement->image_path)
            <div class="aspect-[10/7] rounded-xl overflow-hidden bg-charcoal border border-white/5">
                <img
                    src="{{ $assetResolver->url($achievement->image_path) }}"
                    alt="{{ $achievement->title }}"
                    width="1000"
                    height="700"
                    loading="lazy"
                    class="w-full h-full object-cover"
                >
            </div>
        @endif

        <div class="flex items-center justify-between gap-3">
            <span class="px-2.5 py-1 rounded-full bg-gold/15 border border-gold/40 text-gold text-[11px] font-bold uppercase tracking-wider">
                {{ $achievement->year }}
            </span>
            <span class="text-[11px] font-semibold uppercase tracking-widest text-emerald-400">
                Verified Honor
            </span>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-gold-bright">{{ $achievement->placement }}</p>
            <h3 class="mt-1 text-xl font-bold text-ivory">{{ $achievement->title }}</h3>
            <p class="text-xs text-stone mt-0.5">{{ $achievement->event_name }} &middot; {{ $achievement->category }}</p>
        </div>

        @if($achievement->description)
            <p class="text-sm text-stone leading-relaxed {{ $compact ? 'line-clamp-2' : '' }}">{{ $achievement->description }}</p>
        @endif
    </div>

    @if($compact)
        <div class="pt-3 border-t border-white/10">
            <a href="{{ route('pages.achievements') }}#achievement-{{ $achievement->id }}" class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-gold hover:text-gold-bright transition">
                View Details &rarr;
            </a>
        </div>
    @elseif($achievement->evidence_note)
        <div class="pt-3 border-t border-white/10 text-[11px] text-stone/80 uppercase tracking-wider">
            Record: {{ $achievement->evidence_note }}
        </div>
    @endif
</article>
