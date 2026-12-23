@extends('layouts.admin')

@section('heading', $post->exists ? 'Edit Lifestyle Post' : 'Create Lifestyle Post')

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.lifestyle.update', $post) : route('admin.lifestyle.store') }}" class="max-w-2xl rounded-2xl border border-white/10 bg-surface p-6 space-y-5">
    @csrf
    @if($post->exists) @method('PUT') @endif

    <div>
        <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Title</label>
        <input id="title" name="title" type="text" required value="{{ old('title', $post->title) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="slug" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Slug</label>
            <input id="slug" name="slug" type="text" required value="{{ old('slug', $post->slug) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <div>
            <label for="pillar" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Pillar</label>
            <select id="pillar" name="pillar" required class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
                @foreach($pillars as $key => $label)
                    <option value="{{ $key }}" @selected(old('pillar', $post->pillar) === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label for="excerpt" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Excerpt</label>
        <textarea id="excerpt" name="excerpt" rows="2" required class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">{{ old('excerpt', $post->excerpt) }}</textarea>
    </div>

    <div>
        <label for="body" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Article Content</label>
        <textarea id="body" name="body" rows="5" required class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">{{ old('body', $post->body) }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label for="read_time_minutes" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Read Time (min)</label>
            <input id="read_time_minutes" name="read_time_minutes" type="number" min="1" required value="{{ old('read_time_minutes', $post->read_time_minutes) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <div>
            <label for="image_path" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Relative Image Path (optional if uploading)</label>
            <input id="image_path" name="image_path" type="text" value="{{ old('image_path', $post->image_path) }}" placeholder="lifestyle/training.webp" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <div>
            <label for="sort_order" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Sort Order</label>
            <input id="sort_order" name="sort_order" type="number" value="{{ old('sort_order', $post->sort_order) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
    </div>

    <div class="rounded-xl border border-white/10 bg-charcoal/50 p-4 space-y-2">
        <label for="image_upload" class="block text-xs font-semibold uppercase tracking-wider text-gold">Upload Post Image (JPG/PNG/WebP &rarr; Auto 1200&times;800 WebP)</label>
        <input id="image_upload" name="image_upload" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-stone file:mr-3 file:rounded-lg file:border-0 file:bg-gold/20 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-gold hover:file:bg-gold/30">
        @if($post->image_path)
            <div class="flex items-center gap-3 pt-1">
                <img src="{{ $assetResolver->url($post->image_path) }}" alt="{{ $post->title }}" class="w-24 h-16 rounded-lg object-cover border border-white/15 bg-obsidian">
                <span class="text-[11px] font-mono text-stone break-all">{{ $post->image_path }}</span>
            </div>
        @endif
    </div>

    <div>
        <label for="video_url" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Optional Video URL (No autoplay audio)</label>
        <input id="video_url" name="video_url" type="url" value="{{ old('video_url', $post->video_url) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
    </div>

    <div class="flex flex-wrap items-center gap-6">
        <label class="flex items-center gap-2 text-sm text-ivory">
            <input type="checkbox" name="is_published" value="1" class="accent-[#C9A24B]" @checked(old('is_published', $post->is_published))>
            <span>Published on storefront</span>
        </label>
        <label class="flex items-center gap-2 text-sm text-ivory">
            <input type="checkbox" name="is_featured" value="1" class="accent-[#C9A24B]" @checked(old('is_featured', $post->is_featured))>
            <span>Show on Index Page (Homepage)</span>
        </label>
    </div>

    <div class="flex gap-3 pt-2">
        <x-button type="submit" variant="primary">Save Post</x-button>
        <x-button href="{{ route('admin.lifestyle.index') }}" variant="ghost">Cancel</x-button>
    </div>
</form>
@endsection
