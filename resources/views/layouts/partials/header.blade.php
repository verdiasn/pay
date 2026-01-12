<header class="bg-white sticky top-0 z-50 shadow-md">
    <nav class="container mx-auto px-4 py-4 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <i class="fas fa-shield-alt text-indigo-600 text-2xl"></i>
            <h1 class="text-2xl font-bold text-indigo-600">DigitalPay <span class="text-sm font-light text-gray-400">PRO</span></h1>
        </div>
        
        <div class="flex items-center gap-6">
            <a href="{{ route('dashboard.pro') }}" class="text-gray-600 hover:text-indigo-600 font-semibold">Dashboard</a>
            <a href="{{ route('pro.features') }}" class="text-gray-600 hover:text-indigo-600 font-semibold">Fitur</a>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                    Keluar
                </button>
            </form>
        </div>
    </nav>
</header>