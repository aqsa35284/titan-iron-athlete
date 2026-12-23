@php
    $coachingPackages = config('store.coaching_packages', []);
    $authUser = auth()->user();
    $selectedPackage = old('package', 'hypertrophy_12w');
@endphp

<section id="coaching" class="py-24 sm:py-32 bg-obsidian">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 space-y-12">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <x-section-heading
                eyebrow="07 // 1-on-1 Athlete Mentorship"
                title="ONLINE COACHING & PREP"
                subtitle="Custom periodization, nutrition macros, posing breakdowns, and direct WhatsApp accountability tailored to your physique."
            />
            @if($isHomePreview ?? false)
                <a href="{{ route('pages.coaching') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gold/40 bg-gold/10 text-xs font-semibold uppercase tracking-wider text-gold hover:bg-gold hover:text-obsidian transition whitespace-nowrap self-start lg:self-auto">
                    Full Coaching Page &rarr;
                </a>
            @endif
        </div>

        {{-- 3 Tier Packages --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-7 lg:gap-8 items-stretch">
            @foreach($coachingPackages as $key => $pkg)
                @php $isFeatured = (bool) ($pkg['featured'] ?? false); @endphp
                <article class="relative rounded-2xl border {{ $isFeatured ? 'border-gold bg-surface shadow-[0_0_40px_rgba(201,162,75,0.12)]' : 'border-white/10 bg-surface/90' }} p-6 sm:p-7 flex flex-col justify-between gap-6">
                    <div class="space-y-5">
                        <div class="flex items-center justify-between gap-3">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-[0.18em] {{ $isFeatured ? 'bg-gold text-obsidian' : 'bg-gold/15 text-gold border border-gold/30' }}">
                                {{ $pkg['badge'] ?? 'COACHING' }}
                            </span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-stone">
                                {{ $pkg['duration'] ?? 'Custom' }}
                            </span>
                        </div>

                        <div>
                            <h3 class="font-display text-3xl text-ivory tracking-wide leading-tight">{{ $pkg['name'] }}</h3>
                            <div class="mt-3 flex items-baseline gap-2">
                                <span class="font-display text-4xl text-gold-bright">{{ \App\Models\Order::formatMoney((int) $pkg['price_cents']) }}</span>
                                <span class="text-xs uppercase tracking-wider text-stone">/ total plan</span>
                            </div>
                        </div>

                        <ul class="space-y-3 pt-4 border-t border-white/10 text-sm text-ivory/90">
                            @foreach(($pkg['features'] ?? []) as $feature)
                                <li class="flex items-start gap-2.5">
                                    <svg class="w-4 h-4 text-gold shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <button
                        type="button"
                        data-select-coaching-package="{{ $key }}"
                        class="w-full py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-[0.16em] transition cursor-pointer {{ $isFeatured ? 'bg-gold text-obsidian hover:bg-gold-bright' : 'border border-gold/45 text-gold hover:bg-gold hover:text-obsidian' }}"
                    >
                        Apply for {{ $pkg['duration'] ?? 'Plan' }}
                    </button>
                </article>
            @endforeach
        </div>

        {{-- Coaching Application Form --}}
        <div class="rounded-2xl border border-white/10 bg-surface p-6 sm:p-8 lg:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-4 space-y-4">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-gold">Limited Monthly Roster</span>
                    <h3 class="font-display text-3xl sm:text-4xl text-ivory tracking-wide leading-none">
                        APPLY FOR 1-ON-1 COACHING
                    </h3>
                    <p class="text-sm text-stone leading-relaxed">
                        Submit your training background and primary goal. We review every athlete profile personally and reach out via WhatsApp within 24 hours to lock in your start date.
                    </p>
                    <div class="rounded-xl border border-gold/25 bg-charcoal p-4 space-y-1.5 text-xs text-stone">
                        <p class="text-ivory font-semibold uppercase tracking-wider">Accepted Payment Methods</p>
                        <p>JazzCash &bull; Easypaisa &bull; NayaPay / Raast &bull; Bank Transfer</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('coaching.store') }}" class="lg:col-span-8 space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="coaching-name" class="block text-xs font-semibold uppercase tracking-wider text-stone">Full Name *</label>
                            <input
                                id="coaching-name"
                                name="name"
                                type="text"
                                required
                                maxlength="150"
                                value="{{ old('name', $authUser?->name) }}"
                                placeholder="Ali Raza"
                                class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory placeholder:text-stone/60 focus:border-gold focus:outline-none"
                            >
                            @error('name') <p class="text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="coaching-email" class="block text-xs font-semibold uppercase tracking-wider text-stone">Email Address *</label>
                            <input
                                id="coaching-email"
                                name="email"
                                type="email"
                                required
                                maxlength="190"
                                value="{{ old('email', $authUser?->email) }}"
                                placeholder="ali@example.com"
                                class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory placeholder:text-stone/60 focus:border-gold focus:outline-none"
                            >
                            @error('email') <p class="text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="coaching-phone" class="block text-xs font-semibold uppercase tracking-wider text-stone">WhatsApp / Phone *</label>
                            <input
                                id="coaching-phone"
                                name="phone"
                                type="text"
                                required
                                maxlength="40"
                                value="{{ old('phone', $authUser?->phone ?? '') }}"
                                placeholder="0300-1234567"
                                class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory placeholder:text-stone/60 focus:border-gold focus:outline-none"
                            >
                            @error('phone') <p class="text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="coaching-package" class="block text-xs font-semibold uppercase tracking-wider text-stone">Selected Package *</label>
                            <select
                                id="coaching-package"
                                name="package"
                                required
                                class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory focus:border-gold focus:outline-none"
                            >
                                @foreach($coachingPackages as $key => $pkg)
                                    <option value="{{ $key }}" @selected($selectedPackage === $key)>
                                        {{ $pkg['name'] }} ({{ \App\Models\Order::formatMoney((int) $pkg['price_cents']) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('package') <p class="text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="coaching-goal" class="block text-xs font-semibold uppercase tracking-wider text-stone">Primary Goal *</label>
                            <select
                                id="coaching-goal"
                                name="goal"
                                required
                                class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory focus:border-gold focus:outline-none"
                            >
                                @foreach(\App\Models\CoachingInquiry::GOALS as $goalKey => $goalLabel)
                                    <option value="{{ $goalKey }}" @selected(old('goal', 'lean_bulk') === $goalKey)>{{ $goalLabel }}</option>
                                @endforeach
                            </select>
                            @error('goal') <p class="text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="coaching-experience" class="block text-xs font-semibold uppercase tracking-wider text-stone">Training Experience *</label>
                            <select
                                id="coaching-experience"
                                name="experience_level"
                                required
                                class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory focus:border-gold focus:outline-none"
                            >
                                @foreach(\App\Models\CoachingInquiry::EXPERIENCE_LEVELS as $expKey => $expLabel)
                                    <option value="{{ $expKey }}" @selected(old('experience_level', 'intermediate') === $expKey)>{{ $expLabel }}</option>
                                @endforeach
                            </select>
                            @error('experience_level') <p class="text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="coaching-stats" class="block text-xs font-semibold uppercase tracking-wider text-stone">Current Stats (Optional)</label>
                        <input
                            id="coaching-stats"
                            name="current_stats"
                            type="text"
                            maxlength="180"
                            value="{{ old('current_stats') }}"
                            placeholder="e.g. 24 yrs, 5'10, 78 kg, training 5 days/week"
                            class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory placeholder:text-stone/60 focus:border-gold focus:outline-none"
                        >
                        @error('current_stats') <p class="text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="coaching-message" class="block text-xs font-semibold uppercase tracking-wider text-stone">Injuries, Timeline or Notes (Optional)</label>
                        <textarea
                            id="coaching-message"
                            name="message"
                            rows="3"
                            maxlength="2000"
                            placeholder="Share your target show date, equipment access, or any prior injuries..."
                            class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory placeholder:text-stone/60 focus:border-gold focus:outline-none"
                        >{{ old('message') }}</textarea>
                        @error('message') <p class="text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                        <p class="text-xs text-stone">No payment is charged now &mdash; onboarding happens after your consultation.</p>
                        <x-button type="submit" variant="primary" class="py-3 px-7 shrink-0">
                            Submit Application
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
