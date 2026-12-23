@extends('layouts.admin')

@section('heading', 'Categories')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <p class="text-sm text-stone">Organize storefront gear into clean athlete collections.</p>
        <x-button href="{{ route('admin.categories.create') }}" variant="primary">+ New Category</x-button>
    </div>

    <div class="rounded-2xl border border-white/10 bg-surface overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-stone">
                <tr>
                    <th class="px-5 py-3">Name</th>
                    <th class="px-5 py-3">Slug</th>
                    <th class="px-5 py-3">Products</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach($categories as $category)
                    <tr>
                        <td class="px-5 py-3.5 font-semibold text-ivory">{{ $category->name }}</td>
                        <td class="px-5 py-3.5 font-mono text-xs text-stone">{{ $category->slug }}</td>
                        <td class="px-5 py-3.5 text-stone">{{ $category->products_count }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 rounded text-xs {{ $category->is_active ? 'bg-emerald-950 text-emerald-300' : 'bg-white/10 text-stone' }}">
                                {{ $category->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-3">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-gold hover:underline text-xs font-semibold uppercase">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:underline text-xs font-semibold uppercase cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
