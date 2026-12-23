<section id="calculators" class="py-24 sm:py-32 bg-charcoal/40 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 space-y-12" data-calculators>
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <x-section-heading
                eyebrow="06 // Athlete Performance Lab"
                title="PRO FITNESS CALCULATORS"
                subtitle="Dial in your daily calorie, protein, and hydration targets or estimate your 1RM working weights with precision."
            />

            <div class="flex flex-wrap items-center gap-3 self-start lg:self-auto">
                <div class="inline-flex rounded-xl border border-white/15 bg-obsidian p-1 gap-1">
                    <button
                        type="button"
                        data-calc-tab="macros"
                        class="px-4 py-2 rounded-lg text-xs font-semibold uppercase tracking-wider bg-gold text-obsidian transition cursor-pointer"
                    >
                        Macro &amp; TDEE
                    </button>
                    <button
                        type="button"
                        data-calc-tab="onerm"
                        class="px-4 py-2 rounded-lg text-xs font-semibold uppercase tracking-wider text-stone hover:text-ivory transition cursor-pointer"
                    >
                        1RM Strength
                    </button>
                </div>
                @if($isHomePreview ?? false)
                    <a href="{{ route('pages.calculators') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-gold/40 bg-gold/10 text-xs font-semibold uppercase tracking-wider text-gold hover:bg-gold hover:text-obsidian transition whitespace-nowrap">
                        Open Full Lab &rarr;
                    </a>
                @endif
            </div>
        </div>

        {{-- Macro & Calorie (TDEE) Calculator --}}
        <div data-calc-panel="macros" class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-8 items-start">
            <div class="lg:col-span-5 rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
                <h3 class="font-display text-2xl text-gold tracking-wide">YOUR BIOMETRICS</h3>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="macro-gender" class="block text-[11px] font-semibold uppercase tracking-wider text-stone mb-1.5">Gender</label>
                        <select id="macro-gender" data-macro-input="gender" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    <div>
                        <label for="macro-age" class="block text-[11px] font-semibold uppercase tracking-wider text-stone mb-1.5">Age (Years)</label>
                        <input id="macro-age" data-macro-input="age" type="number" min="14" max="90" value="26" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2">
                        <label for="macro-weight" class="block text-[11px] font-semibold uppercase tracking-wider text-stone mb-1.5">Bodyweight</label>
                        <input id="macro-weight" data-macro-input="weight" type="number" min="30" max="250" step="0.5" value="82" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory">
                    </div>
                    <div>
                        <label for="macro-unit" class="block text-[11px] font-semibold uppercase tracking-wider text-stone mb-1.5">Unit</label>
                        <select id="macro-unit" data-macro-input="unit" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory">
                            <option value="kg">kg</option>
                            <option value="lbs">lbs</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="macro-height" class="block text-[11px] font-semibold uppercase tracking-wider text-stone mb-1.5">Height (cm)</label>
                    <input id="macro-height" data-macro-input="height" type="number" min="120" max="240" value="180" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory">
                </div>

                <div>
                    <label for="macro-activity" class="block text-[11px] font-semibold uppercase tracking-wider text-stone mb-1.5">Training Frequency</label>
                    <select id="macro-activity" data-macro-input="activity" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory">
                        <option value="1.375">Light (1&ndash;3 sessions / week)</option>
                        <option value="1.55" selected>Moderate (3&ndash;5 sessions / week)</option>
                        <option value="1.725">Hard (6&ndash;7 sessions / week)</option>
                        <option value="1.9">Athlete / Two-a-days</option>
                    </select>
                </div>

                <div>
                    <label for="macro-goal" class="block text-[11px] font-semibold uppercase tracking-wider text-stone mb-1.5">Physique Goal</label>
                    <select id="macro-goal" data-macro-input="goal" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory">
                        <option value="cut">Fat Loss / Shred (-450 kcal)</option>
                        <option value="recomp" selected>Lean Recomp / Maintain (0 kcal)</option>
                        <option value="bulk">Clean Lean Bulk (+300 kcal)</option>
                    </select>
                </div>
            </div>

            <div class="lg:col-span-7 rounded-2xl border border-gold/30 bg-surface p-6 sm:p-8 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-white/10 pb-5">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold">Daily Target Intake</p>
                        <p class="font-display text-5xl sm:text-6xl text-gold-bright leading-none mt-1">
                            <span data-macro-out="calories">0</span> <span class="text-2xl text-ivory">KCAL</span>
                        </p>
                    </div>
                    <p class="text-xs text-stone">
                        Hydration Target: <strong data-macro-out="water" class="text-ivory">0.0 L</strong> / day
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="rounded-xl border border-white/10 bg-charcoal p-4 space-y-1">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Protein</p>
                        <p class="font-display text-4xl text-ivory leading-none" data-macro-out="protein">0g</p>
                        <p class="text-[11px] text-stone">~<span data-macro-out="protein-meal">0g</span> / meal (4 meals)</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-charcoal p-4 space-y-1">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Carbohydrates</p>
                        <p class="font-display text-4xl text-ivory leading-none" data-macro-out="carbs">0g</p>
                        <p class="text-[11px] text-stone">~<span data-macro-out="carbs-meal">0g</span> / meal (4 meals)</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-charcoal p-4 space-y-1">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Healthy Fats</p>
                        <p class="font-display text-4xl text-ivory leading-none" data-macro-out="fats">0g</p>
                        <p class="text-[11px] text-stone">~<span data-macro-out="fats-meal">0g</span> / meal (4 meals)</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- 1RM (One-Rep Max) Strength Calculator --}}
        <div data-calc-panel="onerm" class="hidden grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-8 items-start">
            <div class="lg:col-span-5 rounded-2xl border border-white/10 bg-surface p-6 space-y-4">
                <h3 class="font-display text-2xl text-gold tracking-wide">WORKING SET INPUT</h3>

                <div>
                    <label for="onerm-lift" class="block text-[11px] font-semibold uppercase tracking-wider text-stone mb-1.5">Compound Lift</label>
                    <select id="onerm-lift" data-onerm-input="lift" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory">
                        <option value="squat">Barbell Squat</option>
                        <option value="deadlift">Conventional Deadlift</option>
                        <option value="bench">Barbell Bench Press</option>
                        <option value="ohp">Overhead Press</option>
                    </select>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2">
                        <label for="onerm-weight" class="block text-[11px] font-semibold uppercase tracking-wider text-stone mb-1.5">Weight Lifted</label>
                        <input id="onerm-weight" data-onerm-input="weight" type="number" min="10" max="1000" step="2.5" value="100" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory">
                    </div>
                    <div>
                        <label for="onerm-unit" class="block text-[11px] font-semibold uppercase tracking-wider text-stone mb-1.5">Unit</label>
                        <select id="onerm-unit" data-onerm-input="unit" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory">
                            <option value="kg">kg</option>
                            <option value="lbs">lbs</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="onerm-reps" class="block text-[11px] font-semibold uppercase tracking-wider text-stone mb-1.5">Repetitions Completed (1&ndash;15)</label>
                    <input id="onerm-reps" data-onerm-input="reps" type="number" min="1" max="15" value="5" class="w-full rounded-lg border border-white/15 bg-charcoal px-3 py-2.5 text-sm text-ivory">
                </div>

                <p class="text-[11px] text-stone leading-relaxed">
                    Estimated using the Epley formula. Always warm up progressively and brace properly under heavy compound loads.
                </p>
            </div>

            <div class="lg:col-span-7 rounded-2xl border border-gold/30 bg-surface p-6 sm:p-8 space-y-6">
                <div class="border-b border-white/10 pb-5">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold">Estimated One-Rep Max</p>
                    <p class="font-display text-5xl sm:text-6xl text-gold-bright leading-none mt-1">
                        <span data-onerm-out="max">0</span> <span data-onerm-out="unit" class="text-2xl text-ivory">KG</span>
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="rounded-xl border border-white/10 bg-charcoal p-4 space-y-1">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Hypertrophy (75%)</p>
                        <p class="font-display text-3xl text-ivory leading-none" data-onerm-out="hypertrophy">0 kg</p>
                        <p class="text-[11px] text-stone">8&ndash;10 controlled reps</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-charcoal p-4 space-y-1">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Strength (85%)</p>
                        <p class="font-display text-3xl text-ivory leading-none" data-onerm-out="strength">0 kg</p>
                        <p class="text-[11px] text-stone">4&ndash;5 heavy reps</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-charcoal p-4 space-y-1">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Peak (92%)</p>
                        <p class="font-display text-3xl text-ivory leading-none" data-onerm-out="peak">0 kg</p>
                        <p class="text-[11px] text-stone">1&ndash;2 top-set reps</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-xs" data-onerm-table></div>

                <div class="pt-4 border-t border-white/10 space-y-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-stone">Recommended Hardware for This Lift</p>
                    <div class="flex flex-wrap gap-2.5" data-onerm-recs></div>
                </div>
            </div>
        </div>
    </div>
</section>
