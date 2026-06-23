@extends('layouts.app')

@section('title', $product['name'])

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- Breadcrumb --}}
    <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li>
                <a href="{{ route('home') }}" class="hover:text-teal-500 transition-colors">
                    Beranda
                </a>
            </li>

            <li>
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5l7 7-7 7" />
                    </svg>
                    <a href="{{ route('products.index') }}"
                        class="hover:text-teal-500 transition-colors">
                        Produk
                    </a>
                </div>
            </li>

            <li>
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="text-gray-400 truncate max-w-[150px] md:max-w-none">
                        {{ $product['name'] }}
                    </span>
                </div>
            </li>
        </ol>
    </nav>

    {{-- Card Detail Produk --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6 md:p-8 lg:p-10">

            {{-- LEFT: Gambar Produk --}}
            <div class="space-y-4">
                <div class="aspect-square bg-gray-50 rounded-xl overflow-hidden border border-gray-100">
                    <img src="{{ $product['image'] }}"
                        alt="{{ $product['name'] }}"
                        class="w-full h-full object-cover">
                </div>

                {{-- Thumbnail --}}
                <div class="grid grid-cols-4 gap-4">
                    <div
                        class="aspect-square rounded-lg border-2 border-teal-500 overflow-hidden cursor-pointer">
                        <img src="{{ $product['image'] }}"
                            alt="Thumbnail"
                            class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            {{-- RIGHT: Detail Produk --}}
            <div class="flex flex-col">

                {{-- Header Produk --}}
                <div class="mb-6 border-b border-gray-100 pb-6">
                    <p class="text-xs font-bold text-teal-500 tracking-wider uppercase mb-2">
                        {{ $product['category'] }}
                    </p>

                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 leading-tight mb-4">
                        {{ $product['name'] }}
                    </h1>

                    {{-- Rating Dummy --}}
                    <div class="flex items-center gap-4 mb-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-yellow-400"
                                fill="currentColor"
                                viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921
                                    1.902 0l1.07 3.292a1 1 0 00.95.69h3.462
                                    c.969 0 1.371 1.24.588 1.81l-2.8 2.034
                                    a1 1 0 00-.364 1.118l1.07 3.292
                                    c.3.921-.755 1.688-1.54 1.118l-2.8-2.034
                                    a1 1 0 00-1.175 0l-2.8 2.034
                                    c-.784.57-1.838-.197-1.539-1.118l1.07-3.292
                                    a1 1 0 00-.364-1.118L2.98 8.72
                                    c-.783-.57-.38-1.81.588-1.81h3.461
                                    a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>

                            <span class="ml-1 text-sm font-bold text-gray-700">4.9</span>
                            <span class="ml-1 text-xs text-gray-400">(128 ulasan)</span>
                        </div>

                        <span class="text-gray-300">|</span>

                        <div class="text-sm">
                            <span class="text-gray-500">Terjual</span>
                            <span class="font-bold text-gray-700 ml-1">450+</span>
                        </div>
                    </div>

                    {{-- Harga --}}
                    <p class="text-4xl font-black text-teal-500">
                        Rp {{ number_format($product['price'], 0, ',', '.') }}
                    </p>
                </div>

                {{-- Spesifikasi --}}
                <div class="mb-8">
                    <h3 class="text-sm font-bold text-gray-900 mb-3">
                        Spesifikasi Utama:
                    </h3>

                    <ul class="space-y-2 text-sm text-gray-600">
                        @foreach($product['specifications'] as $key => $value)
                            <li class="flex items-start">
                                <svg class="w-4 h-4 text-teal-500 mr-2 mt-0.5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>

                                <div>
                                    <span class="font-semibold text-gray-800">
                                        {{ $key }}:
                                    </span>
                                    {{ $value }}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Form Add To Cart --}}
                <div class="mt-auto pt-6 border-t border-gray-100">
                    <form action="{{ route('cart.store') }}"
                        method="POST"
                        class="flex flex-col sm:flex-row gap-4">
                        @csrf

                        <input type="hidden"
                            name="product_id"
                            value="{{ $product['id'] }}">

                        {{-- Quantity --}}
                        <div
                            class="flex items-center border border-gray-200 rounded-xl overflow-hidden bg-white w-32 shrink-0">
                            <button type="button"
                                class="px-3 py-3.5 text-gray-500 hover:text-teal-500 hover:bg-gray-50 transition"
                                onclick="document.getElementById('qty').value = Math.max(1, parseInt(document.getElementById('qty').value) - 1)">
                                −
                            </button>

                            <input type="number"
                                id="qty"
                                name="quantity"
                                value="1"
                                min="1"
                                max="{{ $product['stock'] }}"
                                readonly
                                class="w-full text-center text-sm font-bold border-none ring-0 focus:ring-0 p-0">

                            <button type="button"
                                class="px-3 py-3.5 text-gray-500 hover:text-teal-500 hover:bg-gray-50 transition"
                                onclick="document.getElementById('qty').value = Math.min({{ $product['stock'] }}, parseInt(document.getElementById('qty').value) + 1)">
                                +
                            </button>
                        </div>

                        {{-- Tombol Tambah ke Keranjang --}}
                        <button type="submit"
                            class="flex-1 flex items-center justify-center gap-2 bg-teal-500 hover:bg-teal-600 text-white font-bold px-6 py-3.5 rounded-xl transition-all shadow-lg shadow-teal-500/25">
                            <svg class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l2.293
                                    2.293c-.63.63-.184 1.707.707 1.707H17" />
                            </svg>
                            Tambah ke Keranjang
                        </button>
                    </form>

                    {{-- Info Stok --}}
                    <p class="text-xs text-gray-400 mt-3 flex items-center gap-1">
                        <svg class="w-4 h-4 text-green-500"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Stok tersedia:
                        <span class="font-bold text-gray-700">
                            {{ $product['stock'] }} unit
                        </span>
                    </p>
                </div>
            </div>
        </div>

        {{-- Deskripsi Produk --}}
        <div class="border-t border-gray-100 p-6 md:p-10">
            <h2 class="text-xl font-bold text-gray-900 mb-4">
                Deskripsi Produk
            </h2>

            <div class="prose max-w-none text-gray-600 text-sm md:text-base leading-relaxed">
                <p>{{ $product['description'] }}</p>
            </div>
        </div>
    </div>
</div>
@endsection