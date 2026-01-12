<footer class="bg-gray-900 text-white py-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center gap-2 mb-4">
                    <i class="fas fa-shield-alt text-indigo-400 text-2xl"></i>
                    <span class="text-2xl font-bold">DigitalPay <span class="text-indigo-400">PRO</span></span>
                </div>
                <p class="text-gray-400 mb-6">Solusi keuangan digital terpercaya untuk kebutuhan transaksi harian, investasi, dan pengelolaan keuangan profesional dalam satu genggaman.</p>
                <div class="flex gap-4">
                    <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Layanan</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="{{ route('topup') }}" class="hover:text-indigo-400 transition">Isi Saldo</a></li>
                    <li><a href="{{ route('transfer') }}" class="hover:text-indigo-400 transition">Transfer</a></li>
                    <li><a href="{{ route('analysis') }}" class="hover:text-indigo-400 transition">Analisis Pro</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Dukungan</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="#" class="hover:text-indigo-400 transition">Pusat Bantuan</a></li>
                    <li><a href="#" class="hover:text-indigo-400 transition">Keamanan</a></li>
                    <li><a href="#" class="hover:text-indigo-400 transition">Kontak Kami</a></li>
                </ul>
            </div>
        </div>
        <hr class="border-gray-800 my-8">
        <div class="text-center text-gray-500 text-sm">
            <p>&copy; 2026 DigitalPay Pro. Seluruh hak cipta dilindungi.</p>
        </div>
    </div>
</footer>