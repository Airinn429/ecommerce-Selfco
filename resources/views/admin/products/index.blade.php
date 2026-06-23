@extends('layouts.app')

@section('title', 'Kelola Stok Produk')

@section('content')

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            Kelola Stok Produk
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Daftar semua produk beserta informasi stok saat ini.
        </p>
    </div>

    <button
        class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-sm flex items-center gap-2 cursor-not-allowed opacity-50"
        disabled
        title="Fitur ini akan dibangun pada praktikum berikutnya"
    >
        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-4 w-4"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
        >
            <path
                stroke-linecap="round"
                strokelinejoin="round"
                stroke-width="2"
                d="M12 4v16m8-8H4"
            />
        </svg>

        Tambah Produk
    </button>
</div>

<div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl border bordergray-100 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 uppercase text-xs font-semibold">
                    <th class="py-4 px-6">Produk</th>
                    <th class="py-4 px-6">Harga</th>
                    <th class="py-4 px-6 text-center">Stok</th>
                    <th class="py-4 px-6 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="text-gray-600 dark:text-gray-300 text-sm divide-y divide-gray-100 dark:divide-gray-700">
                                @forelse($products as $product)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                @if($product->image)
                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="w-10 h-10 rounded object-cover"
                                    >
                                @else
                                    <div class="w-10 h-10 rounded bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-400">
                                        <svg
                                            class="h-5 w-5"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-22l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-22H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                            />
                                        </svg>
                                    </div>
                                @endif

                                <span class="font-medium text-gray-900 dark:text-white">
                                    {{ $product->name }}
                                </span>
                            </div>
                        </td>

                        <td class="py-4 px-6 font-medium text-gray-900 dark:text-white">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <td class="py-4 px-6 text-center">
                            <span
                                class="px-2.5 py-1 text-xs font-semibold rounded-full
                                {{ $product->stock > 5
                                    ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
                                    : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400' }}"
                            >
                                {{ $product->stock }}
                            </span>
                        </td>

                        <td class="py-4 px-6 text-center">
                            <button
                                class="text-teal-500 hover:text-teal-700 dark:text-teal-400 hover:underline text-sm font-medium cursor-not-allowed opacity-50"
                                title="Fitur edit di praktikum berikutnya"
                                disabled
                            >
                                Edit Stok
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td
                            colspan="4"
                            class="py-10 text-center text-gray-500 dark:text-gray-400"
                        >
                            Belum ada produk tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $products->links() }}
</div>
@endsection