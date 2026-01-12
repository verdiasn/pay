@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="bg-gradient-to-r from-indigo-600 to-purple-700 py-20 text-white">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">Masa Depan Pembayaran Digital</h1>
            <p class="text-xl mb-10 opacity-90">Kelola keuangan, transfer instan, dan analisis pengeluaran dalam satu aplikasi cerdas.</p>
            <div class="flex flex-col md:flex-row justify-center gap-4">
                <a href="{{ route('login') }}" class="bg-white text-indigo-600 px-8 py-3 rounded-full font-bold hover:bg-gray-100 transition shadow-lg">
                    Masuk ke Akun
                </a>
                <a href="{{ route('register') }}" class="bg-indigo-500 text-white border border-indigo-300 px-8 py-3 rounded-full font-bold hover:bg-indigo-400 transition shadow-lg">
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm text-center">
                    <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-bolt text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Transfer Instan</h3>
                    <p class="text-gray-500">Kirim dana ke siapapun dalam hitungan detik dengan biaya rendah.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm text-center">
                    <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shield-alt text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Keamanan Berlapis</h3>
                    <p class="text-gray-500">Data dan dana Anda dilindungi oleh sistem enkripsi standar bank.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm text-center">
                    <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-chart-line text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Analisis Pro</h3>
                    <p class="text-gray-500">Dapatkan laporan mendalam tentang kebiasaan finansial Anda.</p>
                </div>
            </div>
        </div>
    </section>
@endsection