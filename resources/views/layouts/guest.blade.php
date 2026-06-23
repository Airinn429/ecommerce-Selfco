<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SelfCo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-gray-50">
    <div class="flex min-h-screen">
        
        {{-- LEFT: Branding & Background Section (Hidden on Mobile) --}}
        <div class="relative hidden w-0 flex-1 overflow-hidden lg:block">
            {{-- Background Image --}}
            <img class="absolute inset-0 h-full w-full object-cover" 
                 src="https://images.unsplash.com/photo-1631730486572-226d1f595b68?q=80&w=1075&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                 alt="SelfCo Beauty & Wellness">
            
            {{-- Gradient Overlay --}}
            <div class="absolute inset-0 bg-gradient-to-tr from-blue-900/90 to-purple-900/40"></div>

            {{-- Content --}}
            <div class="relative z-10 flex h-full flex-col p-12 text-white">
                <div class="flex items-center gap-2 text-2xl font-bold tracking-tight">
                    <span class="bg-white text-blue-600 px-2 py-1 rounded-lg">SC</span>
                    SelfCo
                </div>

                <div class="mt-auto max-w-xl">
                    <h1 class="text-5xl font-extrabold leading-tight">
                        Care for Your <span class="text-blue-400">Best Self</span>
                    </h1>
                    <p class="mt-6 text-lg text-gray-200">
                         Temukan skincare, makeup, body care, hair care, nail care,
                        dan beauty supplements terbaik untuk merawat diri Anda setiap hari.
                    </p>

                    {{-- Stats --}}
                    <div class="mt-12 grid grid-cols-3 gap-8 border-t border-white/20 pt-8">
                        <div>
                            <p class="text-3xl font-bold">10K+</p>
                            <p class="mt-1 text-sm text-gray-300 font-medium">Pelanggan Aktif</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold">5K+</p>
                            <p class="mt-1 text-sm text-gray-300 font-medium">Produk Tersedia</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold">99%</p>
                            <p class="mt-1 text-sm text-gray-300 font-medium">Rating Positif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Form Section --}}
        <div class="flex flex-1 flex-col justify-center px-6 py-12 lg:flex-none lg:px-20 xl:px-24 bg-white">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                
                {{-- Mobile Logo (Visible only on Mobile) --}}
                <div class="lg:hidden mb-10 flex items-center gap-2">
                    <div class="h-10 w-10 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">SC</div>
                    <span class="text-2xl font-bold text-gray-900">SelfCo</span>
                </div>

                {{-- Slot Content (Form Login/Register) --}}
                <main>
                    {{ $slot }}
                </main>

                {{-- Footer --}}
                <footer class="mt-16 border-t pt-8">
                    <p class="text-sm text-gray-500 text-center lg:text-left">
                        © {{ date('Y') }} <span class="font-semibold">SelfCo</span>. 
                        <span class="block sm:inline text-gray-400">Hak cipta dilindungi.</span>
                    </p>
                </footer>
            </div>
        </div>

    </div>
</body>
</html>