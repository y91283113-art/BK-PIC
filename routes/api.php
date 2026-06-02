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
// 🔐 AUTH API (Token Login & Register)
// =========================
Route::post('/register', function (Request $request) {
    $request->validate([
        'nama' => 'required|string|max:255',
        'nis' => 'required|numeric|unique:siswas,nis',
        'kelas' => 'required|string|max:50',
        'jurusan' => 'nullable|string|max:50',
        'password' => 'required|string|min:6'
    ]);

    // Bikin User
    $user = \App\Models\User::create([
        'name' => $request->nama,
        'email' => $request->nis, // Kita simpan NIS di kolom email juga agar tidak null jika schema butuh
        'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        'role' => 'siswa'
    ]);

    // Bikin Siswa Profile
    $siswa = \App\Models\Siswa::create([
        'user_id' => $user->id,
        'nama' => $request->nama,
        'nis' => $request->nis,
        'kelas' => $request->kelas,
        'jurusan' => $request->jurusan ?? '',
    ]);

    // Buat token otomatis login
    $token = $user->createToken('bk-token')->plainTextToken;
    $user->load('siswa');

    return response()->json([
        'token' => $token,
        'user' => $user,
        'message' => 'Pendaftaran berhasil!'
    ], 201);
});
Route::post('/login', function (Request $request) {
    $request->validate([
        'login_id' => 'required',
        'password' => 'required'
    ]);

    $login_id = $request->login_id;
    $password = $request->password;
    $user = null;

    // Cek apakah NIS (angka) atau Email
    if (is_numeric($login_id)) {
        $siswa = \App\Models\Siswa::where('nis', $login_id)->first();
        if ($siswa && $siswa->user) {
            $user = $siswa->user;
        }
    } else {
        $user = \App\Models\User::where('email', $login_id)->first();
    }

    if (!$user || !\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
        return response()->json(['message' => 'Kombinasi Email/NIS dan Password salah.'], 401);
    }

    // Hapus token lama & buat token baru
    $user->tokens()->delete();
    $token = $user->createToken('bk-token')->plainTextToken;

    // Load relasi
    $user->load('siswa', 'guru');

    return response()->json([
        'token' => $token,
        'user' => $user
    ]);
});

Route::post('/logout', function (Request $request) {
    $request->user()->currentAccessToken()->delete();
    return response()->json(['message' => 'Berhasil logout']);
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    $user = $request->user();
    $user->load('siswa', 'guru');
    return $user;
});

// =========================
// 📊 DASHBOARD API
// =========================
Route::middleware('auth:sanctum')->get('/dashboard', function (Request $request) {
    $user = $request->user();
    $user->load('siswa', 'guru');

    $bookings = collect();
    $sesiHariIni = 0;

    if ($user->role === 'siswa' && $user->siswa) {
        $bookings = \App\Models\Booking::with('guru', 'chats')
            ->where('siswa_id', $user->siswa->id)
            ->orderBy('tanggal', 'desc')->get();
    } elseif ($user->role === 'guru' && $user->guru) {
        $bookings = \App\Models\Booking::with('siswa', 'chats')
            ->where('guru_id', $user->guru->id)
            ->orderBy('tanggal', 'desc')->get();
    } elseif ($user->role === 'admin') {
        $bookings = \App\Models\Booking::with('siswa', 'guru', 'chats')
            ->orderBy('tanggal', 'desc')->get();
    }

    $sesiHariIni = $bookings->filter(function ($b) {
        return $b->tanggal && $b->tanggal->format('Y-m-d') === now()->format('Y-m-d') && $b->status === 'diterima';
    })->count();

    return response()->json([
        'user' => $user,
        'bookings' => $bookings,
        'sesiHariIni' => $sesiHariIni
    ]);
});

// =========================
// 💬 CHAT / WA API
// =========================
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/chat/{booking_id}', function ($booking_id, Request $request) {
        $booking = \App\Models\Booking::with('siswa.user', 'guru.user')->findOrFail($booking_id);
        $user = $request->user();

        return response()->json(['booking' => $booking]);
    });

    Route::post('/chat/{booking_id}/update-wa', function ($booking_id, Request $request) {
        $request->validate(['no_hp' => 'required|string|max:20']);
        $booking = \App\Models\Booking::findOrFail($booking_id);
        $user = $request->user();

        if ($user->role === 'guru' && $user->guru) {
            $user->guru->update(['no_hp' => $request->no_hp]);
        } elseif ($user->role === 'admin') {
            $guru = \App\Models\Guru::find($booking->guru_id);
            if ($guru) $guru->update(['no_hp' => $request->no_hp]);
        }

        return response()->json(['message' => 'Nomor WhatsApp berhasil disimpan!']);
    });

    // Booking store dari Vue
    Route::post('/booking/store', function (Request $request) {
        $data = $request->validate([
            'guru_id' => 'required',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'keluhan' => 'required',
            'absen' => 'nullable|numeric'
        ]);

        $user = $request->user();
        $siswa = \App\Models\Siswa::where('user_id', $user->id)->first();

        if (!$siswa) {
            return response()->json(['message' => 'Akun Siswa tidak ditemukan.'], 404);
        }

        if ($request->filled('absen')) {
            $siswa->update(['absen' => $request->absen]);
        }

        $booking = \App\Models\Booking::create([
            'siswa_id' => $siswa->id,
            'guru_id' => $data['guru_id'],
            'tanggal' => $data['tanggal'],
            'jam' => $data['jam'],
            'keluhan' => $data['keluhan'],
            'status' => 'pending'
        ]);

        return response()->json(['message' => 'Booking berhasil diajukan!', 'booking' => $booking], 201);
    });
});

// =========================
// 📦 GROUP API BK (CRUD)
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