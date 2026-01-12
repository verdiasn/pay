@extends('layouts.app')

@section('title', 'Fitur Unggulan Pro')

@section('content')
<div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Fitur Eksklusif DigitalPay Pro</h2>
        <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="p-6 border rounded-xl">
                <h3 class="text-xl font-bold mb-2">Analisis Keuangan</h3>
                <p class="text-gray-500">Pantau grafik pengeluaran Anda secara mendalam dan otomatis.</p>
            </div>
            <div class="p-6 border rounded-xl">
                <h3 class="text-xl font-bold mb-2">Prioritas Transfer</h3>
                <p class="text-gray-500">Antrean khusus untuk transfer dana super cepat tanpa hambatan.</p>
            </div>
            <div class="p-6 border rounded-xl">
                <h3 class="text-xl font-bold mb-2">AI Chatbot Assistant</h3>
                <p class="text-gray-500">Tanyakan saldo dan riwayat transaksi langsung pada asisten pintar kami.</p>
            </div>
        </div>
    </div>
</div>
@endsection