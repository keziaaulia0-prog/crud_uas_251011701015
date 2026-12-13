<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KamarHotelController;
use Illuminate\Support\Facades\Route;

//frontend(akses publik)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kamar', [HomeController::class, 'kamar'])->name('kamar.daftar');
Route::get('/kamar/{kamar}', [HomeController::class, 'show'])->name('kamar.detail');
Route::get('/fasilitas', [HomeController::class, 'fasilitas'])->name('fasilitas');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');

//autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// backend(login & logout)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Report PDF (harus di atas resource supaya tidak dianggap {kamar})
    Route::get('/kamar/pdf', [KamarHotelController::class, 'exportPdf'])->name('kamar.pdf');
    Route::get('/kamar/{kamar}/pdf', [KamarHotelController::class, 'exportPdfById'])->name('kamar.pdf.detail');

    // Ubah status langsung dari halaman detail
    Route::patch('/kamar/{kamar}/status', [KamarHotelController::class, 'updateStatus'])->name('kamar.status');

    Route::resource('kamar', KamarHotelController::class);
});