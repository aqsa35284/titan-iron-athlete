@extends('layouts.admin')

@section('heading', $achievement->exists ? 'Edit Achievement' : 'Create Achievement')

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $achievement->exists ? route('admin.achievements.update', $achievement) : route('admin.achievements.store') }}" class="max-w-2xl rounded-2xl border border-white/10 bg-surface p-6 space-y-5">
    @csrf
    @if($achievement->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Title</label>
            <input id="title" name="title" type="text" required value="{{ old('title', $achievement->title) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <div>
            <label for="event_name" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Event Name</label>
            <input id="event_name" name="event_name" type="text" required value="{{ old('event_name', $achievement->event_name) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label for="year" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Year</label>
            <input id="year" name="year" type="number" required value="{{ old('year', $achievement->year) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <div>
            <label for="placement" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Placement</label>
            <input id="placement" name="placement" type="text" required value="{{ old('placement', $achievement->placement) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <div>
            <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Category</label>
            <input id="category" name="category" type="text" required value="{{ old('category', $achievement->category) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
    </div>

    <div>
        <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Description</label>
        <textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">{{ old('description', $achievement->description) }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="evidence_note" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Evidence / Scorecard Ref</label>
            <input id="evidence_note" name="evidence_note" type="text" value="{{ old('evidence_note', $achievement->evidence_note) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <div>
            <label for="image_path" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Relative Image Path (optional if uploading)</label>
            <input id="image_path" name="image_path" type="text" value="{{ old('image_path', $achievement->image_path) }}" placeholder="achievements/pro-title.webp" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
    </div>

    <div class="rounded-xl border border-white/10 bg-charcoal/50 p-4 space-y-2">
        <label for="image_upload" class="block text-xs font-semibold uppercase tracking-wider text-gold">Upload Achievement Image (JPG/PNG/WebP &rarr; Auto 1000&times;700 WebP)</label>
        <input id="image_upload" name="image_upload" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-stone file:mr-3 file:rounded-lg file:border-0 file:bg-gold/20 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-gold hover:file:bg-gold/30">
        @if($achievement->image_path)
            <div class="flex items-center gap-3 pt-1">
                <img src="{{ $assetResolver->url($achievement->image_path) }}" alt="{{ $achievement->title }}" class="w-24 h-16 rounded-lg object-cover border border-white/15 bg-obsidian">
                <span class="text-[11px] font-mono text-stone break-all">{{ $achievement->image_path }}</span>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
        <div>
            <label for="sort_order" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Sort Order</label>
            <input id="sort_order" name="sort_order" type="number" value="{{ old('sort_order', $achievement->sort_order) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <label class="flex items-center gap-2 text-sm text-ivory pt-5">
            <input type="checkbox" name="is_verified" value="1" class="accent-[#C9A24B]" @checked(old('is_verified', $achievement->is_verified))>
            <span>Verified Claim</span>
        </label>
        <label class="flex items-center gap-2 text-sm text-ivory pt-5">
            <input type="checkbox" name="is_published" value="1" class="accent-[#C9A24B]" @checked(old('is_published', $achievement->is_published))>
            <span>Published</span>
        </label>
    </div>

    <div class="flex gap-3 pt-2">
        <x-button type="submit" variant="primary">Save Achievement</x-button>
        <x-button href="{{ route('admin.achievements.index') }}" variant="ghost">Cancel</x-button>
    </div>
</form>
@endsection
