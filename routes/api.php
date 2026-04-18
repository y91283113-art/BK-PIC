<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\KonselingController;

// =========================
// 🔥 TEST API
// =========================
Route::get('/test', function () {
    return response()->json([
        'message' => 'API BK jalan 🚀'
    ]);
});

// =========================
// 🔐 AUTH (optional)
// =========================
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// =========================
// 📦 GROUP API BK
// =========================
Route::prefix('bk')->group(function () {

    // 📋 SISWA
    Route::apiResource('siswa', SiswaController::class);

    // 🧑‍🏫 GURU
    Route::apiResource('guru', GuruController::class);

    // 📅 BOOKING
    Route::apiResource('booking', BookingController::class);

    // 💬 KONSELING
    Route::apiResource('konseling', KonselingController::class);
});