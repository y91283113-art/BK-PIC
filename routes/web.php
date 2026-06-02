<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChatController;

// ================================
// BLADE ROUTES (Legacy/Fallback)
// ================================

// Redirect Homepage to Login
Route::get('/blade', function () {
    return redirect()->route('login');
});

// Autentikasi (Blade)
Route::get('/blade/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/blade/login', [AuthController::class, 'login']);
Route::get('/blade/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/blade/register', [AuthController::class, 'register']);
Route::post('/blade/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('blade')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/store', [BookingController::class, 'storeWeb'])->name('booking.storeWeb');
    Route::get('/chat/{booking_id}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{booking_id}/update-wa', [ChatController::class, 'updateWa'])->name('chat.update-wa');
});

// ================================
// API FALLBACK
// ================================
Route::get('/', function () {
    return response()->json(['message' => 'BK-PIC Backend API is Running']);
});
