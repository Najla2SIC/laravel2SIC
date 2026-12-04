<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\VerifikasiController;

// Halaman Publik
Route::get('/', [PublicController::class, 'beranda'])->name('beranda');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Pelanggan (Wajib Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [ReservasiController::class, 'dashboard'])->name('pelanggan.dashboard');
    Route::get('/reservasi/buat', [ReservasiController::class, 'create'])->name('reservasi.create');
    Route::post('/reservasi/simpan', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi/pembayaran/{kode}', [ReservasiController::class, 'pembayaran'])->name('reservasi.pembayaran');
    Route::post('/reservasi/upload-bukti/{id}', [ReservasiController::class, 'uploadBukti'])->name('reservasi.upload');
    Route::get('/reservasi-saya', [ReservasiController::class, 'riwayat'])->name('reservasi.riwayat');
});

// Halaman Admin (Ruang Pengelola)
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('layanan', LayananController::class);
    Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::put('/verifikasi/{id}', [VerifikasiController::class, 'updateStatus'])->name('verifikasi.update');

    // Modul Add-on, Stylist, Ulasan, dan Laporan
    Route::get('/addon', [DashboardController::class, 'addon'])->name('addon.index');
    Route::post('/addon', [DashboardController::class, 'storeAddon'])->name('addon.store');
    Route::delete('/addon/{id}', [DashboardController::class, 'destroyAddon'])->name('addon.destroy');

    Route::get('/stylist', [DashboardController::class, 'stylist'])->name('stylist.index');
    Route::post('/stylist', [DashboardController::class, 'storeStylist'])->name('stylist.store');
    Route::delete('/stylist/{id}', [DashboardController::class, 'destroyStylist'])->name('stylist.destroy');

    Route::get('/ulasan', [DashboardController::class, 'ulasan'])->name('ulasan.index');
    Route::get('/laporan', [DashboardController::class, 'laporan'])->name('laporan.index');
});