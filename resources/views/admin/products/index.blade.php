@extends('layouts.admin')

@section('heading', 'Products & Variants')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <p class="text-sm text-stone">Manage store catalog, stock levels, and size/color variants.</p>
        <x-button href="{{ route('admin.products.create') }}" variant="primary">+ New Product</x-button>
    </div>

    <div class="rounded-2xl border border-white/10 bg-surface overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-stone">
                <tr>
                    <th class="px-5 py-3">Product</th>
                    <th class="px-5 py-3">Category</th>
                    <th class="px-5 py-3">Price</th>
                    <th class="px-5 py-3">Stock</th>
                    <th class="px-5 py-3">Variants</th>
                    <th class="px-5 py-3">Index Page</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach($products as $product)
                    <tr>
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-ivory">{{ $product->name }}</p>
                            <p class="text-xs text-stone font-mono">{{ $product->sku }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-stone">{{ $product->category?->name }}</td>
                        <td class="px-5 py-3.5 font-semibold text-gold-bright">{{ $product->formattedPrice() }}</td>
                        <td class="px-5 py-3.5 text-ivory">{{ $product->availableStock() }}</td>
                        <td class="px-5 py-3.5 text-stone">{{ $product->variants->count() }}</td>
                        <td class="px-5 py-3.5">
                            <form method="POST" action="{{ route('admin.products.toggle-featured', $product) }}">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="px-2.5 py-1 rounded-full border text-[11px] font-semibold uppercase tracking-wider transition cursor-pointer {{ $product->is_featured ? 'border-gold/50 bg-gold/15 text-gold-bright hover:bg-gold/25' : 'border-white/15 bg-white/5 text-stone hover:text-ivory hover:border-white/30' }}"
                                >
                                    {{ $product->is_featured ? 'On Index' : 'Hidden' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-3">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-gold hover:underline text-xs font-semibold uppercase">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline">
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

    {{ $products->links() }}
</div>
@endsection
