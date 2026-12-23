@extends('layouts.admin')

@section('heading', 'Coaching Inquiries')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ route('admin.coaching.index') }}" class="px-3.5 py-2 rounded-lg border {{ $statusFilter === null && ! ($followUpFilter ?? false) ? 'border-gold bg-gold/15 text-gold font-semibold' : 'border-white/15 text-stone hover:text-ivory' }}">
                All ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.coaching.index', ['follow_up' => 'due']) }}" class="px-3.5 py-2 rounded-lg border {{ ($followUpFilter ?? false) ? 'border-amber-400 bg-amber-950/60 text-amber-300 font-semibold' : 'border-amber-500/35 bg-amber-950/20 text-amber-300/90 hover:border-amber-400' }}">
                Due Follow-ups ({{ $counts['due_follow_up'] ?? 0 }})
            </a>
            @foreach(\App\Models\CoachingInquiry::STATUSES as $key => $label)
                <a href="{{ route('admin.coaching.index', ['status' => $key]) }}" class="px-3.5 py-2 rounded-lg border {{ $statusFilter === $key ? 'border-gold bg-gold/15 text-gold font-semibold' : 'border-white/15 text-stone hover:text-ivory' }}">
                    {{ $label }} ({{ $counts[$key] ?? 0 }})
                </a>
            @endforeach
        </div>
    </div>

    <div class="rounded-2xl border border-white/10 bg-surface overflow-hidden">
        @if($inquiries->isEmpty())
            <div class="p-10 text-center text-sm text-stone">
                No coaching inquiries found{{ ($followUpFilter ?? false) ? ' with follow-ups due' : ($statusFilter ? ' with status "' . ucfirst($statusFilter) . '"' : '') }}.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-charcoal text-[11px] uppercase tracking-wider text-stone border-b border-white/10">
                        <tr>
                            <th class="px-5 py-3.5">Athlete</th>
                            <th class="px-5 py-3.5">Package</th>
                            <th class="px-5 py-3.5">Goal & Level</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Follow-up &amp; Notes</th>
                            <th class="px-5 py-3.5">Submitted</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach($inquiries as $inquiry)
                            @php
                                $statusClasses = match ($inquiry->status) {
                                    'new' => 'bg-gold/15 border-gold/40 text-gold-bright',
                                    'contacted' => 'bg-sky-950/70 border-sky-500/40 text-sky-300',
                                    'enrolled' => 'bg-emerald-950/70 border-emerald-500/40 text-emerald-300',
                                    default => 'bg-white/5 border-white/15 text-stone',
                                };
                            @endphp
                            <tr class="hover:bg-white/[0.02]">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-ivory">{{ $inquiry->name }}</p>
                                    <p class="text-xs text-stone">{{ $inquiry->email }} &bull; {{ $inquiry->phone }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-ivory">{{ $inquiry->packageName() }}</p>
                                    <p class="text-xs text-gold">{{ $inquiry->packagePriceFormatted() }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="text-ivory">{{ $inquiry->goalLabel() }}</p>
                                    <p class="text-xs text-stone">{{ $inquiry->experienceLabel() }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full border text-xs font-semibold {{ $statusClasses }}">
                                        {{ $inquiry->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 max-w-[220px]">
                                    @if($inquiry->follow_up_at)
                                        @php $isDue = $inquiry->isFollowUpDue(); @endphp
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold border {{ $isDue ? 'bg-amber-950/60 border-amber-500/40 text-amber-300' : 'bg-white/5 border-white/15 text-ivory' }}">
                                            {{ $inquiry->follow_up_at->format('M d, Y') }}
                                            @if($isDue)
                                                <span>(Due)</span>
                                            @endif
                                        </span>
                                    @else
                                        <span class="text-xs text-stone/60">No date set</span>
                                    @endif
                                    @if($inquiry->admin_notes)
                                        <p class="text-[11px] text-stone truncate mt-1" title="{{ $inquiry->admin_notes }}">{{ \Illuminate\Support\Str::limit($inquiry->admin_notes, 50) }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-xs text-stone whitespace-nowrap">
                                    {{ $inquiry->created_at->format('M d, Y H:i') }}
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ $inquiry->whatsappReplyUrl() }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-lg border border-emerald-500/40 bg-emerald-950/50 text-emerald-300 text-xs font-semibold hover:bg-emerald-900/60 transition">
                                            WhatsApp
                                        </a>
                                        <a href="{{ route('admin.coaching.show', $inquiry) }}" class="px-3 py-1.5 rounded-lg border border-gold/40 text-gold text-xs font-semibold hover:bg-gold hover:text-obsidian transition">
                                            View
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-white/10">
                {{ $inquiries->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
