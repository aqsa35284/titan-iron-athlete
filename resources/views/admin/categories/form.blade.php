@extends('layouts.admin')

@section('heading', $category->exists ? 'Edit Category' : 'Create Category')

@section('content')
<form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="max-w-2xl rounded-2xl border border-white/10 bg-surface p-6 space-y-5">
    @csrf
    @if($category->exists) @method('PUT') @endif

    <div>
        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Name</label>
        <input id="name" name="name" type="text" required value="{{ old('name', $category->name) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
    </div>

    <div>
        <label for="slug" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Slug</label>
        <input id="slug" name="slug" type="text" required value="{{ old('slug', $category->slug) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
    </div>

    <div>
        <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Description</label>
        <textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">{{ old('description', $category->description) }}</textarea>
    </div>

    <div class="grid grid-cols-2 gap-4 items-center">
        <div>
            <label for="sort_order" class="block text-xs font-semibold uppercase tracking-wider text-stone mb-1.5">Sort Order</label>
            <input id="sort_order" name="sort_order" type="number" value="{{ old('sort_order', $category->sort_order) }}" class="w-full rounded-lg border border-white/15 bg-charcoal px-3.5 py-2.5 text-sm text-ivory">
        </div>
        <label class="flex items-center gap-2 text-sm text-ivory pt-5">
            <input type="checkbox" name="is_active" value="1" class="accent-[#C9A24B]" @checked(old('is_active', $category->is_active))>
            <span>Active on storefront</span>
        </label>
    </div>

    <div class="flex gap-3 pt-2">
        <x-button type="submit" variant="primary">Save Category</x-button>
        <x-button href="{{ route('admin.categories.index') }}" variant="ghost">Cancel</x-button>
    </div>
</form>
@endsection
