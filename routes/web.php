<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;

// Redirect Homepage to Login
Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChatController;

// Rute yang butuh Login
Route::middleware('auth')->group(function () {
    
    // Dashboard (Bisa diakses Admin/Guru/Siswa)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Booking Konseling (Cuma untuk Siswa, tapi divalidasi manual bisa lewat UI dulu)
    Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/store', [BookingController::class, 'storeWeb'])->name('booking.storeWeb');

    // Chat Konselor (Dinamis berdasarkan sesi Booking)
    Route::get('/chat/{booking_id}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{booking_id}', [ChatController::class, 'store'])->name('chat.store');
});
