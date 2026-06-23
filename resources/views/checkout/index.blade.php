@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="py-6">
    <div class="flex items-center gap-3 mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">Checkout</h1>
        <span class="bg-teal-500/10 text-teal-600 dark:bg-teal-500/20 dark:text-teal-400 py-1 px-3 rounded-full text-sm font-bold">
            Informasi Pengiriman
        </span>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutform">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- KIRI: Form Pengiriman --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-8 shadow-sm">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 bg-teal-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-teal-500/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Alamat Pengiriman</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 dark:text-gray-300">Nama Penerima</label>
                            <input type="text" value="{{ Auth::user()->name }}" disabled class="w-full px-5 py-3.5 rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 text-gray-400 font-bold focus:ring-0 cursor-not-allowed">
                        </div>
                      <tr class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                    <td class="py-4 px-4 font-medium">{{ $idx + 1 }}</td>
                    <td class="py-4 px-4">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="py-4 px-4 font-medium text-gray-900 dark:textwhite">{{ $order->invoice_number }}</td>
                    <td class="py-4 px-4">{{ $order->user->name }}</td>
                    <td class="py-4 px-4 text-right font-semibold text-emerald600 dark:text-emerald-400">{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-12 text-center text-gray-500">Tidak ada transaksi selesai pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if(count($orders) > 0)
            <tfoot>
                <tr class="font-bold bg-gray-50 dark:bg-gray-700/50">
                    <td colspan="4" class="py-4 px-4 text-right text-gray-700 dark:text-gray-300">TOTAL KESELURUHAN:</td>
                    <td class="py-4 px-4 text-right text-teal-600 dark:textteal-400 text-lg">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
</div>
</div>
@endsection

                {{-- Daftar Barang --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-8 shadow-sm">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Barang yang Dipesan</h3>
                    <div class="space-y-4">
                        @foreach($cart->items as $item)
                            <div class="flex items-center gap-4 py-4 border-b border-gray-50 dark:border-gray-700 last:border-0">
                                <div class="w-16 h-16 bg-gray-50 dark:bg-gray-900 rounded-lg overflow-hidden shrink-0">
                                    <img src="{{ $item->product->image ?? 'https://via.placeholder.com/150' }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-bold text-gray-900 dark:text-white truncate">{{ $item->product->name }}</h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 font-bold">
                                        {{ $item->quantity }}x <span class="text-teal-500">Rp {{ number_format($item->product->price, 0, ',', '.') }}</span>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-gray-900 dark:text-white">
                                        Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- KANAN: Sidebar Summary --}}
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-8 shadow-sm sticky top-8">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Ringkasan Belanja</h2>

                    <div class="space-y-4 mb-6 text-sm">
                        <div class="flex justify-between text-gray-600 dark:text-gray-400">
                            <span>Total Harga ({{ $cart->items->count() }} barang)</span>
                            <span class="font-bold text-gray-900 dark:text-white">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600 dark:text-gray-400">
                            <span>Biaya Pengiriman</span>
                            <span class="font-bold text-green-500">GRATIS</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 dark:border-gray-700 pt-6 mb-8">
                        <div class="flex justify-between items-end">
                            <span class="text-base font-bold text-gray-900 dark:text-white">Total Tagihan</span>
                            <span class="text-2xl font-black text-teal-500">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="w-full flex justify-center items-center py-4 bg-teal-500 hover:bg-teal-600 active:bg-teal-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-teal-500/25 gap-2">
                        BAYAR SEKARANG
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>

                    <div class="mt-8 flex items-start gap-3 p-4 bg-teal-50/50 dark:bg-teal-500/5 rounded-xl border border-teal-100 dark:border-teal-500/10">
                        <svg class="w-5 h-5 text-teal-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <p class="text-[11px] text-gray-500 dark:text-gray-400 leading-tight font-medium">Transaksi aman. Data pribadi Anda dijamin kerahasiaannya oleh enkripsi SSL.</p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection