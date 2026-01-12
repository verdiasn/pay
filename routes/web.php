<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// 1. HALAMAN PUBLIK
Route::get('/', [PageController::class, 'beranda'])->name('home');
Route::get('/pro-features', [PageController::class, 'proFeatures'])->name('pro.features');

// 2. GRUP AUTENTIKASI
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::get('/register', 'showRegister')->name('register');
    Route::get('/forgot-password', 'showForgot')->name('password.request');
    Route::post('/logout', 'logout')->name('logout');
});

// 3. DASHBOARD (DIBUKA SEMENTARA - TANPA MIDDLEWARE)
// Pindahkan ke sini agar tidak diarahkan ke login secara otomatis
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/pro', [DashboardController::class, 'proIndex'])->name('dashboard.pro');
Route::get('/topup', [DashboardController::class, 'topup'])->name('topup');
Route::get('/transfer-priority', [DashboardController::class, 'transfer'])->name('transfer');
Route::get('/analysis', [DashboardController::class, 'analysis'])->name('analysis');
Route::get('/lock-funds', [DashboardController::class, 'lockFunds'])->name('lock.funds');
Route::get('/autopay', [DashboardController::class, 'autopay'])->name('autopay');

// 4. GRUP PEMROSESAN (Tetap di dalam grup jika perlu perlindungan nanti)
Route::middleware(['auth'])->group(function () {
    Route::post('/topup/process', [DashboardController::class, 'processTopup'])->name('topup.process');
    Route::get('/api/user-data', [DashboardController::class, 'getUserData'])->name('api.user.data');
});