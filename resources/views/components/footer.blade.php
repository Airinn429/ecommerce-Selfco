<footer class="bg-white dark:bg-gray-900 border-t border-gray-100 dark:border-gray-800 mt-12 transition-colors duration-300">
    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-1">
                <div class="flex items-center gap-2 mb-3">
                    <img src="{{ asset('images/LOGO.jpg') }}"alt="SelfCo Logo"class="h-13 w-auto">
                    <span class="font-bold text-lg text-gray-800 dark:text-white">SelfCo</span>
                </div>
                <p class="text-xs text-gray-400 leading-relaxed">
                    Beauty & Wellness Store
                </p>
            </div>
            
            <div>
                <h4 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Belanja</h4>
                <ul class="space-y-2 text-sm text-gray-500 dark:text-gray-400">
                    <li><a href="#" class="hover:text-teal-500 transition-colors">Skincare</a></li>
                    <li><a href="#" class="hover:text-teal-500 transition-colors">Makeup</a></li>
                    <li><a href="#" class="hover:text-teal-500 transition-colors">Body Care</a></li>
                    <li><a href="#" class="hover:text-teal-500 transition-colors">Hairs Care</a></li>
                    <li><a href="#" class="hover:text-teal-500 transition-colors">Nails Care</a></li>
                    <li><a href="#" class="hover:text-teal-500 transition-colors">Beauty Supplements</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Bantuan</h4>
                <ul class="space-y-2 text-sm text-gray-500 dark:text-gray-400">
                    <li><a href="#" class="hover:text-teal-500 transition-colors">Kontak Kami</a></li>
                    <li><a href="#" class="hover:text-teal-500 transition-colors">FAQ</a></li>
                    <li><a href="#" class="hover:text-teal-500 transition-colors">Kebijakan Retur</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Informasi</h4>
                <ul class="space-y-2 text-sm text-gray-500 dark:text-gray-400">
                    <li><a href="#" class="hover:text-teal-500 transition-colors">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-teal-500 transition-colors">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-teal-500 transition-colors">Kebijakan Privasi</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-800 text-center">
            <p class="text-xs text-gray-400">&copy; {{ date('Y') }} SelfCo. Hak cipta dilindungi undang-undang.</p>
        </div>
    </div>
</footer>