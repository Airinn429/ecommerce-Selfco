@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="space-y-8">
    <!-- HERO CAROUSEL -->
    <div class="relative rounded-2xl overflow-hidden h-[500px]" id="heroCarousel">
        <!-- Slides -->
        <div class="carousel-track h-full relative">
            <!-- Slide 1 -->
            <div class="carousel-slide absolute inset-0 opacity-100 transition-opacity duration-700">
                <img src="{{asset ('images/Banners/hero-banners1.jpg')}}" alt="Banner 1" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-gray-900/80 to-gray-900/20"></div>
                <div class="relative z-10 flex items-center h-full px-12 md:px-24">
                    <div class="max-w-md">
                        <h2 class="text-3xl md:text-5xl font-extrabold text-white leading-tight">Complete Care for Your Best Self</h2>
                        <p class="text-blue-200 text-sm mt-2">Temukan skincare, body care, hair care, dan suplemen untuk mendukung rutinitas self-care harian Anda.</p>
                        <p class="text-gray-400 text-sm line-through mt-4">Rp 350.000</p>
                        <p class="text-4xl md:text-5xl font-black text-teal-400 mt-1">Rp 199.000</p>
                        <a href="{{ route('products.index') }}" class="inline-block mt-8 border border-white/20 text-white text-sm font-semibold rounded-full px-8 py-2 hover:bg-white hover:text-gray-900 transition-colors">Cek Sekarang</a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-slide absolute inset-0 opacity-0 transition-opacity duration-700">
                <img src="{{asset ('images/Banners/hero-banners2.jpg')}}" alt="Banner 2" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-900/80 to-blue-900/20"></div>
                <div class="relative z-10 flex items-center h-full px-12 md:px-24">
                    <div class="max-w-md">
                        <h2 class="text-3xl md:text-5xl font-extrabold text-white leading-tight">Healthy Skin Starts From Within</h2>
                        <p class="text-blue-200 text-sm mt-2"> Lengkapi perawatan Anda dengan collagen, biotin, dan vitamin untuk kulit, rambut, dan kuku yang sehat.</p>
                        <p class="text-gray-400 text-sm line-through mt-4">Rp 420.000</p>
                        <p class="text-4xl md:text-5xl font-black text-teal-400 mt-1"> Rp 249.000</p>
                        <a href="{{ route('products.index') }}" class="inline-block mt-8 border border-white/20 text-white text-sm font-semibold rounded-full px-8 py-2 hover:bg-white hover:text-gray-900 transition-colors">Cek Sekarang</a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-slide absolute inset-0 opacity-0 transition-opacity duration-700">
                <img src="{{asset ('images/Banners/hero-banners3.jpg')}}" alt="Banner 3" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-900/80 to-purple-900/20"></div>
                <div class="relative z-10 flex items-center h-full px-12 md:px-24">
                    <div class="max-w-md">
                        <h2 class="text-3xl md:text-5xl font-extrabold text-white leading-tight">Daily Essentials for Skin, Body & Hair</h2>
                        <p class="text-blue-200 text-sm mt-2">Produk pilihan untuk perawatan menyeluruh dari kepala hingga kaki, untuk pria dan wanita.</p>
                        <p class="text-gray-400 text-sm line-through mt-4">Rp 550.000</p>
                        <p class="text-4xl md:text-5xl font-black text-teal-400 mt-1">Rp 329.000</p>
                        <a href="{{ route('products.index') }}" class="inline-block mt-8 border border-white/20 text-white text-sm font-semibold rounded-full px-8 py-2 hover:bg-white hover:text-gray-900 transition-colors">Cek Sekarang</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Arrows -->
        <button onclick="prevSlide()" class="absolute left-5 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center rounded-full bg-white/20 hover:bg-white/40 text-white transition-all">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </button>
        <button onclick="nextSlide()" class="absolute right-5 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center rounded-full bg-white/20 hover:bg-white/40 text-white transition-all">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </button>

        <!-- Dots -->
        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-2 z-20">
            <button onclick="goToSlide(0)" class="carousel-dot w-2 h-2 rounded-full bg-white/50 transition-all"></button>
            <button onclick="goToSlide(1)" class="carousel-dot w-2 h-2 rounded-full bg-white/50 transition-all"></button>
            <button onclick="goToSlide(2)" class="carousel-dot w-2 h-2 rounded-full bg-white/50 transition-all"></button>
        </div>
    </div>

{{-- ========== FEATURES ========== --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

    {{-- Feature 1: Gratis Ongkir --}}
    <div class="flex items-center gap-4 p-5 rounded-2xl border border-gray-100 bg-white shadow-sm transition-all hover:shadow-md">
        <span class="shrink-0 w-11 h-11 flex items-center justify-center rounded-xl bg-pink-50 text-pink-500">
            <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
	<path d="M0 0h24v24H0z" fill="none" />
	<path fill="currentColor" fill-rule="evenodd" d="M2 2a1 1 0 0 0-1 1v14c0 1.354.897 2.498 2.129 2.872a3 3 0 0 0 5.7.128h6.342a3 3 0 0 0 5.7-.128A3 3 0 0 0 23 17v-4a5 5 0 0 0-5-5h-4V3a1 1 0 0 0-1-1zm13.171 16H14v-8h4a3 3 0 0 1 3 3v4a1 1 0 0 1-.293.707a3 3 0 0 0-5.536.293m-9.878.293a1 1 0 1 1 1.414 1.414a1 1 0 0 1-1.414-1.414M17 19a1 1 0 1 1 2 0a1 1 0 0 1-2 0" clip-rule="evenodd" />
</svg>

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 012-2h10a2 2 0 012 2v8a2 2 0 01-2 2H7a2 2 0 01-2-2v-8z" />
            </svg>
        </span>

        <div>
            <p class="text-sm font-bold text-gray-900">Gratis Ongkir</p>
            <p class="text-xs text-gray-400 font-medium">
                Pengiriman gratis minimal pembelian Rp 100.000
            </p>
        </div>
    </div>

    {{-- Feature 2: Diskon --}}
    <div class="flex items-center gap-4 p-5 rounded-2xl border border-gray-100 bg-white shadow-sm transition-all hover:shadow-md">
        <span class="shrink-0 w-11 h-11 flex items-center justify-center rounded-xl bg-purple-50 text-purple-500">
            <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
	<path d="M0 0h24v24H0z" fill="none" />
	<path fill="currentColor" d="M12.79 21L3 11.21v2c0 .53.21 1.04.59 1.41l7.79 7.79c.78.78 2.05.78 2.83 0l6.21-6.21c.78-.78.78-2.05 0-2.83z" />
	<path fill="currentColor" d="M11.38 17.41c.78.78 2.05.78 2.83 0l6.21-6.21c.78-.78.78-2.05 0-2.83L12.63.58A2.04 2.04 0 0 0 11.21 0H5C3.9 0 3 .9 3 2v6.21c0 .53.21 1.04.59 1.41zM7.25 3a1.25 1.25 0 1 1 0 2.5a1.25 1.25 0 0 1 0-2.5" />
</svg>

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
        </span>

        <div>
            <p class="text-sm font-bold text-gray-900">Diskon Hingga 35%</p>
            <p class="text-xs text-gray-400 font-medium">
                Diskon spesial untuk produk-produk terlaris
            </p>
        </div>
    </div>

    {{-- Feature 3: Voucer --}}
    <div class="flex items-center gap-4 p-5 rounded-2xl border border-gray-100 bg-white shadow-sm transition-all hover:shadow-md">
        <span class="shrink-0 w-11 h-11 flex items-center justify-center rounded-xl bg-blue-50 text-blue-500">
            <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
	<path d="M0 0h24v24H0z" fill="none" />
	<path fill="currentColor" d="M4 4a2 2 0 0 0-2 2v4a2 2 0 0 1 2 2a2 2 0 0 1-2 2v4a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-4a2 2 0 0 1-2-2a2 2 0 0 1 2-2V6a2 2 0 0 0-2-2zm11.5 3L17 8.5L8.5 17L7 15.5zm-6.69.04c.98 0 1.77.79 1.77 1.77a1.77 1.77 0 0 1-1.77 1.77c-.98 0-1.77-.79-1.77-1.77a1.77 1.77 0 0 1 1.77-1.77m6.38 6.38c.98 0 1.77.79 1.77 1.77a1.77 1.77 0 0 1-1.77 1.77c-.98 0-1.77-.79-1.77-1.77a1.77 1.77 0 0 1 1.77-1.77" />
</svg>

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </span>

        <div>
            <p class="text-sm font-bold text-gray-900">Voucher Eksklusif</p>
            <p class="text-xs text-gray-400 font-medium">
                Klaim voucher khusus untuk belanja lebih hemat
            </p>
        </div>
    </div>

</div>


</div>

    
        <!-- Tambahkan fitur lainnya sesuai gambar modul -->
    </div>

    <!-- CATEGORY PILLS -->
    <div class="flex gap-3 overflow-x-auto pb-2">
        <button class="px-4 py-1.5 text-xs font-semibold rounded-full bg-orange-500 text-white">Semua Produk</button>
        <button class="px-4 py-1.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600 hover:bg-teal-500 hover:text-white transition-all">Makeup</button>
        <button class="px-4 py-1.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600 hover:bg-teal-500 hover:text-white transition-all">Skincare</button>
        <button class="px-4 py-1.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600 hover:bg-teal-500 hover:text-white transition-all">Bodycare</button>
        <button class="px-4 py-1.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600 hover:bg-teal-500 hover:text-white transition-all">Haircare</button>
        <button class="px-4 py-1.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600 hover:bg-teal-500 hover:text-white transition-all">Nailscare</button>
        <button class="px-4 py-1.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600 hover:bg-teal-500 hover:text-white transition-all">Suplement</button>
    </div>

    <!-- PRODUCT GRID -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($featuredProducts as $item)
            @include('components.product-card', ['product' => $item])
        @endforeach
    </div>
</div>

<script>
    //slider
    </script>
<!-- CAROUSEL JS -->
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');
    let autoSlideTimer;

    function goToSlide(index) {
        slides.forEach((s, i) => {
            s.style.opacity = i === index ? '1' : '0';
        });
        dots.forEach((d, i) => {
            d.classList.toggle('bg-white', i === index);
            d.classList.toggle('bg-white/50', i !== index);
            d.classList.toggle('w-4', i === index);
            d.classList.toggle('w-2', i !== index);
        });
        currentSlide = index;
        resetAutoSlide();
    }

    function nextSlide() {
        goToSlide((currentSlide + 1) % slides.length);
    }

    function prevSlide() {
        goToSlide((currentSlide - 1 + slides.length) % slides.length);
    }

    function resetAutoSlide() {
        clearInterval(autoSlideTimer);
        autoSlideTimer = setInterval(nextSlide, 5000);
    }

    goToSlide(0);
</script>
@endsection