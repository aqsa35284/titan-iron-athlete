@extends('layouts.admin')

@section('heading', $entry->exists ? 'Edit Journey Milestone' : 'Create Journey Milestone')

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $entry->exists ? route('admin.journey.update', $entry) : route('admin.journey.store') }}" class="max-w-2xl rounded-2xl border border-white/10 bg-surface p-6 space-y-5">
    @csrf
    @if($entry->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="year" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Year</label>
            <input id="year" name="year" type="text" required value="{{ old('year', $entry->year) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <div>
            <label for="milestone_metric" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Milestone Metric</label>
            <input id="milestone_metric" name="milestone_metric" type="text" value="{{ old('milestone_metric', $entry->milestone_metric) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
    </div>

    <div>
        <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Title</label>
        <input id="title" name="title" type="text" required value="{{ old('title', $entry->title) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
    </div>

    <div>
        <label for="subtitle" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Subtitle</label>
        <input id="subtitle" name="subtitle" type="text" value="{{ old('subtitle', $entry->subtitle) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
    </div>

    <div>
        <label for="body" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Story Body</label>
        <textarea id="body" name="body" rows="4" required class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">{{ old('body', $entry->body) }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="image_path" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Relative Image Path (optional if uploading)</label>
            <input id="image_path" name="image_path" type="text" value="{{ old('image_path', $entry->image_path) }}" placeholder="journey/origin-2016.webp" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <div>
            <label for="sort_order" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Sort Order</label>
            <input id="sort_order" name="sort_order" type="number" value="{{ old('sort_order', $entry->sort_order) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
    </div>

    <div class="rounded-xl border border-white/10 bg-charcoal/50 p-4 space-y-2">
        <label for="image_upload" class="block text-xs font-semibold uppercase tracking-wider text-gold">Upload Milestone Image (JPG/PNG/WebP &rarr; Auto 1200&times;800 WebP)</label>
        <input id="image_upload" name="image_upload" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-stone file:mr-3 file:rounded-lg file:border-0 file:bg-gold/20 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-gold hover:file:bg-gold/30">
        @if($entry->image_path)
            <div class="flex items-center gap-3 pt-1">
                <img src="{{ $assetResolver->url($entry->image_path) }}" alt="{{ $entry->title }}" class="w-24 h-16 rounded-lg object-cover border border-white/15 bg-obsidian">
                <span class="text-[11px] font-mono text-stone break-all">{{ $entry->image_path }}</span>
            </div>
        @endif
    </div>

    <label class="flex items-center gap-2 text-sm text-ivory">
        <input type="checkbox" name="is_published" value="1" class="accent-[#C9A24B]" @checked(old('is_published', $entry->is_published))>
        <span>Published on storefront</span>
    </label>

    <div class="flex gap-3 pt-2">
        <x-button type="submit" variant="primary">Save Milestone</x-button>
        <x-button href="{{ route('admin.journey.index') }}" variant="ghost">Cancel</x-button>
    </div>
</form>
@endsection
