@extends('layouts.app')

@section('title', 'Kelola Stok Produk')

@section('content')
<div class="py-6 space-y-8">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">Kelola Stok Produk</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Pantau ketersediaan stok bouquet bunga secara berkala.</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-8 shadow-sm">
        <div class="overflow-x-auto mb-6">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-700 text-xs font-bold text-gray-400 uppercase tracking-wider">
                        <th class="py-4 px-4">Gambar</th>
                        <th class="py-4 px-4">Nama Produk</th>
                        <th class="py-4 px-4">Kategori</th>
                        <th class="py-4 px-4">Harga</th>
                        <th class="py-4 px-4 text-center">Stok Sisa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50 text-sm font-medium">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-900/20 transition-colors">
                        <td class="py-4 px-4">
                            <div class="w-12 h-12 bg-gray-50 rounded-lg overflow-hidden">
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            </div>
                        </td>
                        <td class="py-4 px-4 font-bold text-gray-900 dark:text-white">{{ $product->name }}</td>
                        <td class="py-4 px-4 text-gray-500 dark:text-gray-400 text-xs">
                            <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-md font-bold">
                                {{ $product->category->name ?? 'No Category' }}
                            </span>
                        </td>
                        <td class="py-4 px-4 font-bold text-gray-900 dark:text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="py-4 px-4 text-center">
                            @if($product->stock <= 5)
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-red-500/10 text-red-500">Sisa {{ $product->stock }} (Kritis)</span>
                            @else
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-green-500/10 text-green-500">{{ $product->stock }} Pcs</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-400 font-medium italic">Data bouquet bunga kosong di database.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection