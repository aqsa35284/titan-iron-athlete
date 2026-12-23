@extends('layouts.admin')

@section('heading', 'Achievements & Records')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <p class="text-sm text-stone">Only achievements marked both Verified and Published appear publicly.</p>
        <x-button href="{{ route('admin.achievements.create') }}" variant="primary">+ New Achievement</x-button>
    </div>

    <div class="rounded-2xl border border-white/10 bg-surface overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-stone">
                <tr>
                    <th class="px-5 py-3">Year</th>
                    <th class="px-5 py-3">Title</th>
                    <th class="px-5 py-3">Placement</th>
                    <th class="px-5 py-3">Verification</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach($achievements as $achievement)
                    <tr>
                        <td class="px-5 py-3.5 text-gold font-bold">{{ $achievement->year }}</td>
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-ivory">{{ $achievement->title }}</p>
                            <p class="text-xs text-stone">{{ $achievement->event_name }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-ivory">{{ $achievement->placement }}</td>
                        <td class="px-5 py-3.5 text-xs">
                            {{ $achievement->is_verified && $achievement->is_published ? 'Verified & Live' : 'Hidden / Unverified' }}
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-3">
                            <a href="{{ route('admin.achievements.edit', $achievement) }}" class="text-gold hover:underline text-xs font-semibold uppercase">Edit</a>
                            <form method="POST" action="{{ route('admin.achievements.destroy', $achievement) }}" class="inline">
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
