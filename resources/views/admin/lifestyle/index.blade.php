@extends('layouts.admin')

@section('heading', 'Lifestyle Posts')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <p class="text-sm text-stone">Manage training, nutrition, recovery, and behind-the-scenes articles.</p>
        <x-button href="{{ route('admin.lifestyle.create') }}" variant="primary">+ New Post</x-button>
    </div>

    <div class="rounded-2xl border border-white/10 bg-surface overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-stone">
                <tr>
                    <th class="px-5 py-3">Title</th>
                    <th class="px-5 py-3">Pillar</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Index Page</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach($posts as $post)
                    <tr>
                        <td class="px-5 py-3.5 font-semibold text-ivory">{{ $post->title }}</td>
                        <td class="px-5 py-3.5 text-gold text-xs uppercase font-semibold">{{ $post->pillarLabel() }}</td>
                        <td class="px-5 py-3.5 text-xs">{{ $post->is_published ? 'Published' : 'Draft' }}</td>
                        <td class="px-5 py-3.5">
                            <form method="POST" action="{{ route('admin.lifestyle.toggle-featured', $post) }}">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="px-2.5 py-1 rounded-full border text-[11px] font-semibold uppercase tracking-wider transition cursor-pointer {{ $post->is_featured ? 'border-gold/50 bg-gold/15 text-gold-bright hover:bg-gold/25' : 'border-white/15 bg-white/5 text-stone hover:text-ivory hover:border-white/30' }}"
                                >
                                    {{ $post->is_featured ? 'On Index' : 'Hidden' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-3">
                            <a href="{{ route('admin.lifestyle.edit', $post) }}" class="text-gold hover:underline text-xs font-semibold uppercase">Edit</a>
                            <form method="POST" action="{{ route('admin.lifestyle.destroy', $post) }}" class="inline">
                                @csrf @method('DELETE')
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
