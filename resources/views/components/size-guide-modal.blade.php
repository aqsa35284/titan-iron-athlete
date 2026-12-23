<div
    data-size-guide-modal
    role="dialog"
    aria-modal="true"
    aria-labelledby="size-guide-title"
    class="fixed inset-0 z-[95] hidden items-center justify-center p-4"
>
    <div data-size-guide-backdrop class="fixed inset-0 bg-black/80 backdrop-blur-sm"></div>

    <div class="relative z-10 w-full max-w-2xl rounded-2xl border border-gold/40 bg-charcoal shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between gap-4 px-6 py-5 border-b border-white/10 bg-surface">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-gold">Titan Iron Sizing</p>
                <h2 id="size-guide-title" class="font-display text-3xl text-ivory tracking-wide leading-none mt-1">SIZE & FIT GUIDE</h2>
            </div>
            <button
                type="button"
                data-size-guide-close
                aria-label="Close size guide"
                class="w-9 h-9 rounded-lg border border-white/15 bg-charcoal text-stone hover:text-ivory hover:border-gold/60 flex items-center justify-center transition cursor-pointer"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="px-6 pt-5 border-b border-white/10 bg-surface/60 flex gap-2 overflow-x-auto" role="tablist" aria-label="Sizing categories">
            <button type="button" role="tab" data-size-guide-tab="apparel" class="px-4 py-2.5 text-xs font-bold uppercase tracking-wider border-b-2 border-gold text-gold whitespace-nowrap cursor-pointer transition">
                Apparel (Hoodies / Tees)
            </button>
            <button type="button" role="tab" data-size-guide-tab="belts" class="px-4 py-2.5 text-xs font-bold uppercase tracking-wider border-b-2 border-transparent text-stone hover:text-ivory whitespace-nowrap cursor-pointer transition">
                13mm Lever Belts
            </button>
            <button type="button" role="tab" data-size-guide-tab="sleeves" class="px-4 py-2.5 text-xs font-bold uppercase tracking-wider border-b-2 border-transparent text-stone hover:text-ivory whitespace-nowrap cursor-pointer transition">
                7mm Knee Sleeves
            </button>
        </div>

        <div class="p-6 space-y-5 max-h-[70vh] overflow-y-auto">
            {{-- Apparel Panel --}}
            <div data-size-guide-panel="apparel" class="space-y-4">
                <p class="text-xs text-stone leading-relaxed">
                    Athletic oversized drop-shoulder cut. Stay true to size for a relaxed pump-cover fit, or size down one for a closer taper.
                </p>
                <div class="overflow-x-auto rounded-xl border border-white/10">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-surface text-[11px] uppercase tracking-wider text-gold">
                            <tr>
                                <th class="px-4 py-3">Size</th>
                                <th class="px-4 py-3">Chest (in)</th>
                                <th class="px-4 py-3">Length (in)</th>
                                <th class="px-4 py-3">Weight Range (kg)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10 text-ivory">
                            <tr><td class="px-4 py-3 font-bold">M</td><td class="px-4 py-3">40 &ndash; 42"</td><td class="px-4 py-3">28.0"</td><td class="px-4 py-3 text-stone">65 &ndash; 76 kg</td></tr>
                            <tr><td class="px-4 py-3 font-bold">L</td><td class="px-4 py-3">42 &ndash; 44"</td><td class="px-4 py-3">29.0"</td><td class="px-4 py-3 text-stone">76 &ndash; 88 kg</td></tr>
                            <tr><td class="px-4 py-3 font-bold">XL</td><td class="px-4 py-3">44 &ndash; 47"</td><td class="px-4 py-3">30.0"</td><td class="px-4 py-3 text-stone">88 &ndash; 102 kg</td></tr>
                            <tr><td class="px-4 py-3 font-bold">2XL</td><td class="px-4 py-3">47 &ndash; 50"</td><td class="px-4 py-3">31.0"</td><td class="px-4 py-3 text-stone">102+ kg</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Lever Belts Panel --}}
            <div data-size-guide-panel="belts" class="hidden space-y-4">
                <p class="text-xs text-stone leading-relaxed">
                    Measure snugly around your navel (not your pants waist) while slightly bracing your core. All Titan 13mm lever belts include a full adjustment range.
                </p>
                <div class="overflow-x-auto rounded-xl border border-white/10">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-surface text-[11px] uppercase tracking-wider text-gold">
                            <tr>
                                <th class="px-4 py-3">Belt Size</th>
                                <th class="px-4 py-3">Waist (in)</th>
                                <th class="px-4 py-3">Waist (cm)</th>
                                <th class="px-4 py-3">Recommended</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10 text-ivory">
                            <tr><td class="px-4 py-3 font-bold">S</td><td class="px-4 py-3">26 &ndash; 31"</td><td class="px-4 py-3">66 &ndash; 79 cm</td><td class="px-4 py-3 text-stone">Lean / Lightweight</td></tr>
                            <tr><td class="px-4 py-3 font-bold">M</td><td class="px-4 py-3">30 &ndash; 35"</td><td class="px-4 py-3">76 &ndash; 89 cm</td><td class="px-4 py-3 text-stone">Standard Athletic</td></tr>
                            <tr><td class="px-4 py-3 font-bold">L</td><td class="px-4 py-3">34 &ndash; 39"</td><td class="px-4 py-3">86 &ndash; 99 cm</td><td class="px-4 py-3 text-stone">Most Popular</td></tr>
                            <tr><td class="px-4 py-3 font-bold">XL</td><td class="px-4 py-3">38 &ndash; 43"</td><td class="px-4 py-3">97 &ndash; 109 cm</td><td class="px-4 py-3 text-stone">Heavyweight Bulk</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Knee Sleeves Panel --}}
            <div data-size-guide-panel="sleeves" class="hidden space-y-4">
                <p class="text-xs text-stone leading-relaxed">
                    Measure the circumference directly around the center of your kneecap with your leg straight. Between sizes? Pick tighter for competition rebound, or larger for comfort.
                </p>
                <div class="overflow-x-auto rounded-xl border border-white/10">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-surface text-[11px] uppercase tracking-wider text-gold">
                            <tr>
                                <th class="px-4 py-3">Size</th>
                                <th class="px-4 py-3">Knee Joint (cm)</th>
                                <th class="px-4 py-3">Knee Joint (in)</th>
                                <th class="px-4 py-3">Fit Profile</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10 text-ivory">
                            <tr><td class="px-4 py-3 font-bold">S</td><td class="px-4 py-3">31 &ndash; 34 cm</td><td class="px-4 py-3">12.2 &ndash; 13.4"</td><td class="px-4 py-3 text-stone">Snug Support</td></tr>
                            <tr><td class="px-4 py-3 font-bold">M</td><td class="px-4 py-3">34 &ndash; 37 cm</td><td class="px-4 py-3">13.4 &ndash; 14.5"</td><td class="px-4 py-3 text-stone">Standard Compression</td></tr>
                            <tr><td class="px-4 py-3 font-bold">L</td><td class="px-4 py-3">37 &ndash; 40 cm</td><td class="px-4 py-3">14.5 &ndash; 15.7"</td><td class="px-4 py-3 text-stone">Powerlifting Grade</td></tr>
                            <tr><td class="px-4 py-3 font-bold">XL</td><td class="px-4 py-3">40 &ndash; 43 cm</td><td class="px-4 py-3">15.7 &ndash; 17.0"</td><td class="px-4 py-3 text-stone">Heavy Quads / Calves</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pt-2 flex flex-wrap items-center justify-between gap-3 text-xs text-stone">
                <span>Unsure about your exact fit? Message our support team on WhatsApp for quick sizing help.</span>
                <button type="button" data-size-guide-close class="px-4 py-2 rounded-lg border border-gold/40 text-gold font-semibold uppercase tracking-wider hover:bg-gold hover:text-obsidian transition cursor-pointer">
                    Got It
                </button>
            </div>
        </div>
    </div>
</div>
