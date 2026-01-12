@extends('layouts.app')

@section('title', 'Dashboard Pro')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">Halo, Pengguna Pro! 👋</h2>
            <p class="text-gray-500">Pantau dan kelola aset digital Anda dengan fitur eksklusif.</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-md flex items-center gap-4 border-l-4 border-indigo-600">
            <div class="bg-indigo-100 p-3 rounded-full">
                <i class="fas fa-wallet text-indigo-600 text-xl"></i>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-bold">Total Saldo</p>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($balance, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <a href="{{ route('topup') }}" class="pro-card bg-white p-6 rounded-xl hover:bg-indigo-50 transition-all group">
            <i class="fas fa-plus-circle text-3xl text-indigo-600 mb-4"></i>
            <h3 class="font-bold text-gray-800">Isi Saldo</h3>
            <p class="text-sm text-gray-500">Top up instan berbagai metode.</p>
        </a>
        
        <a href="{{ route('transfer') }}" class="pro-card bg-white p-6 rounded-xl hover:bg-indigo-50 transition-all">
            <i class="fas fa-paper-plane text-3xl text-indigo-600 mb-4"></i>
            <h3 class="font-bold text-gray-800">Transfer Prioritas</h3>
            <p class="text-sm text-gray-500">Kirim dana instan 24/7.</p>
        </a>

        <a href="{{ route('analysis') }}" class="pro-card bg-white p-6 rounded-xl hover:bg-indigo-50 transition-all">
            <i class="fas fa-chart-pie text-3xl text-indigo-600 mb-4"></i>
            <h3 class="font-bold text-gray-800">Analisis Pro</h3>
            <p class="text-sm text-gray-500">Laporan pengeluaran mendalam.</p>
        </a>

        <a href="{{ route('autopay') }}" class="pro-card bg-white p-6 rounded-xl hover:bg-indigo-50 transition-all">
            <i class="fas fa-magic text-3xl text-indigo-600 mb-4"></i>
            <h3 class="font-bold text-gray-800">Bayar Otomatis</h3>
            <p class="text-sm text-gray-500">Jadwalkan tagihan rutin Anda.</p>
        </a>
    </div>

    <div class="bg-indigo-900 rounded-2xl p-8 text-white relative overflow-hidden shadow-2xl">
        <div class="relative z-10">
            <h3 class="text-2xl font-bold mb-2 text-indigo-200 underline">Insight Keuangan</h3>
            <p class="text-lg">{{ $analysis }}</p>
        </div>
        <i class="fas fa-rocket absolute right-10 bottom-[-20px] text-9xl text-indigo-800 opacity-50"></i>
    </div>
</div>

<script>// Fungsi untuk mengambil data saldo terbaru dari server
async function fetchUserData() {
    const response = await fetch("{{ route('api.user.data') }}");
    return await response.json();
}

async function handleChat() {
    const userText = document.getElementById('chatInput').value.toLowerCase();
    const chatBox = document.getElementById('chatBox');
    const userData = await fetchUserData(); // Ambil data nyata

    let botResponse = "Maaf, saya tidak mengerti. Coba tanya 'Berapa saldo saya?'";

    if (userText.includes('saldo')) {
        const formattedBalance = new Intl.NumberFormat('id-ID', { 
            style: 'currency', 
            currency: 'IDR' 
        }).format(userData.balance);
        
        botResponse = `Halo ${userData.name}, saldo Anda saat ini adalah ${formattedBalance}.`;
    } 
    else if (userText.includes('fitur pro')) {
        botResponse = "Sebagai pengguna Pro, Anda memiliki akses ke Analisis Keuangan dan Kunci Dana.";
    }

    // Tampilkan di UI
    chatBox.innerHTML += `<p class="text-sm"><b>Anda:</b> ${userText}</p>`;
    chatBox.innerHTML += `<p class="text-sm text-indigo-600"><b>Bot:</b> ${botResponse}</p>`;
    document.getElementById('chatInput').value = '';
}</script>
@endsection