@extends('layouts.admin')

@section('heading', 'My Journey Milestones')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <p class="text-sm text-stone">Manage athlete biography milestones displayed on the homepage timeline.</p>
        <x-button href="{{ route('admin.journey.create') }}" variant="primary">+ New Milestone</x-button>
    </div>

    <div class="rounded-2xl border border-white/10 bg-surface overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-stone">
                <tr>
                    <th class="px-5 py-3">Year</th>
                    <th class="px-5 py-3">Title</th>
                    <th class="px-5 py-3">Metric</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach($entries as $entry)
                    <tr>
                        <td class="px-5 py-3.5 font-display text-2xl text-gold">{{ $entry->year }}</td>
                        <td class="px-5 py-3.5 font-semibold text-ivory">{{ $entry->title }}</td>
                        <td class="px-5 py-3.5 text-xs text-stone">{{ $entry->milestone_metric }}</td>
                        <td class="px-5 py-3.5 text-xs">{{ $entry->is_published ? 'Published' : 'Draft' }}</td>
                        <td class="px-5 py-3.5 text-right space-x-3">
                            <a href="{{ route('admin.journey.edit', $entry) }}" class="text-gold hover:underline text-xs font-semibold uppercase">Edit</a>
                            <form method="POST" action="{{ route('admin.journey.destroy', $entry) }}" class="inline">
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
