@extends('layouts.admin')

@section('heading', 'Coaching Inquiry #' . $inquiry->id)

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('admin.coaching.index') }}" class="text-xs font-semibold uppercase tracking-wider text-stone hover:text-gold transition">
            &larr; Back to Coaching Inquiries
        </a>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ $inquiry->whatsappReplyUrl() }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold uppercase tracking-wider transition">
                Reply on WhatsApp
            </a>
            <form method="POST" action="{{ route('admin.coaching.destroy', $inquiry) }}" onsubmit="return confirm('Delete this coaching inquiry permanently?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 rounded-lg border border-rose-500/40 text-rose-300 text-xs font-semibold uppercase tracking-wider hover:bg-rose-950/60 transition cursor-pointer">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 rounded-2xl border border-white/10 bg-surface p-6 space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-white/10">
                <div>
                    <h2 class="font-display text-3xl text-ivory tracking-wide">{{ $inquiry->name }}</h2>
                    <p class="text-xs text-stone mt-1">Submitted {{ $inquiry->created_at->format('M d, Y \a\t H:i') }}</p>
                </div>
                <span class="px-3 py-1 rounded-full border border-gold/40 bg-gold/15 text-gold-bright text-xs font-bold uppercase tracking-wider">
                    {{ $inquiry->statusLabel() }}
                </span>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                <div>
                    <dt class="text-[11px] uppercase tracking-wider text-stone">Email</dt>
                    <dd class="text-ivory font-medium mt-1">{{ $inquiry->email }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] uppercase tracking-wider text-stone">WhatsApp / Phone</dt>
                    <dd class="text-ivory font-medium mt-1">{{ $inquiry->phone }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] uppercase tracking-wider text-stone">Selected Package</dt>
                    <dd class="text-gold font-semibold mt-1">{{ $inquiry->packageName() }} ({{ $inquiry->packagePriceFormatted() }})</dd>
                </div>
                <div>
                    <dt class="text-[11px] uppercase tracking-wider text-stone">Primary Goal</dt>
                    <dd class="text-ivory font-medium mt-1">{{ $inquiry->goalLabel() }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] uppercase tracking-wider text-stone">Experience Level</dt>
                    <dd class="text-ivory font-medium mt-1">{{ $inquiry->experienceLabel() }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] uppercase tracking-wider text-stone">Current Stats</dt>
                    <dd class="text-ivory font-medium mt-1">{{ $inquiry->current_stats ?: 'Not provided' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] uppercase tracking-wider text-stone">Next Follow-up Date</dt>
                    <dd class="mt-1">
                        @if($inquiry->follow_up_at)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded border text-xs font-semibold {{ $inquiry->isFollowUpDue() ? 'bg-amber-950/60 border-amber-500/40 text-amber-300' : 'bg-white/5 border-white/15 text-ivory' }}">
                                {{ $inquiry->follow_up_at->format('M d, Y') }}
                                @if($inquiry->isFollowUpDue())
                                    <span>&bull; Due</span>
                                @endif
                            </span>
                        @else
                            <span class="text-stone">Not scheduled</span>
                        @endif
                    </dd>
                </div>
            </dl>

            <div class="pt-4 border-t border-white/10 space-y-2">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-gold">Athlete Notes / Message</h3>
                <p class="text-sm text-ivory/90 leading-relaxed whitespace-pre-line">{{ $inquiry->message ?: 'No additional notes provided.' }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.coaching.update', $inquiry) }}" class="lg:col-span-5 rounded-2xl border border-white/10 bg-surface p-6 space-y-5">
            @csrf
            @method('PATCH')

            <h3 class="font-display text-2xl text-gold tracking-wide">MANAGE STATUS, FOLLOW-UP &amp; NOTES</h3>

            <div class="space-y-1.5">
                <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-stone">Inquiry Status</label>
                <select id="status" name="status" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory focus:border-gold focus:outline-none">
                    @foreach(\App\Models\CoachingInquiry::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected(old('status', $inquiry->status) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <p class="text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="follow_up_at" class="block text-xs font-semibold uppercase tracking-wider text-stone">Follow-up Date</label>
                <input
                    id="follow_up_at"
                    name="follow_up_at"
                    type="date"
                    value="{{ old('follow_up_at', $inquiry->follow_up_at?->format('Y-m-d')) }}"
                    class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory focus:border-gold focus:outline-none"
                >
                @error('follow_up_at') <p class="text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-1.5">
                <label for="admin_notes" class="block text-xs font-semibold uppercase tracking-wider text-stone">Internal Coach Notes</label>
                <textarea id="admin_notes" name="admin_notes" rows="5" placeholder="Follow-up call summary, start date, payment reference..." class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory placeholder:text-stone/60 focus:border-gold focus:outline-none">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
                @error('admin_notes') <p class="text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-lg bg-gold text-obsidian text-xs font-bold uppercase tracking-[0.16em] hover:bg-gold-bright transition cursor-pointer">
                Save Update
            </button>
        </form>
    </div>
</div>
@endsection
