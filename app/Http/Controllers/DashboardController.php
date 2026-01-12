<?php

namespace App\Http\Controllers;

// WAJIB: Import Request untuk memproses data form
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Dashboard Standar
     */
    public function index() {
        $data = [
            'balance' => 500000,
            'user_type' => 'Standard'
        ];
        return view('user.dashboard', $data);
    }

    /**
     * Dashboard PRO (Premium)
     */
    public function proIndex() {
        $data = [
            'balance' => 12500000,
            'user_type' => 'Pro',
            'analysis' => 'Pengeluaran Anda turun 15% bulan ini'
        ];
        return view('user.index-pro', $data);
    }

    /**
     * Menampilkan Halaman Fitur (GET)
     */
    public function topup() { return view('user.topup'); }
    public function transfer() { return view('user.transfer-priority'); }
    public function analysis() { return view('pro.analysis'); }
    public function lockFunds() { return view('pro.lock-funds'); }
    public function autopay() { return view('pro.autopay'); }

    /**
     * Memproses Top Up (POST)
     */
    public function processTopup(Request $request) {
        // 1. Validasi: Pastikan input adalah angka dan minimal 10.000
        $request->validate([
            'amount' => 'required|numeric|min:10000',
        ]);

        // 2. Simulasi Simpan ke Database
        $amount = $request->amount;

        // 3. Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->route('dashboard.pro')
            ->with('success', 'Top up sebesar Rp ' . number_format($amount, 0, ',', '.') . ' berhasil diproses!');
    }

    public function getUserData() {
    // Di aplikasi nyata, kita ambil dari Auth::user()->balance
    // Untuk saat ini kita gunakan data simulasi yang konsisten
    return response()->json([
        'name' => 'Pengguna Pro',
        'balance' => 12500000,
        'user_type' => 'Pro'
    ]);
}
}