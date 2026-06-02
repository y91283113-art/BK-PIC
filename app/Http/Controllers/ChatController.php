<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function show(string $booking_id)
    {
        $booking = Booking::with('siswa.user', 'guru.user')->findOrFail($booking_id);
        
        // Authorization: Ensure only the involved siswa, guru, or admin can access
        $user = Auth::user();
        $canAccess = false;
        
        if ($user->role === 'admin') {
            $canAccess = true;
        } elseif ($user->role === 'siswa' && $user->siswa && $user->siswa->id === $booking->siswa_id) {
            $canAccess = true;
        } elseif ($user->role === 'guru' && $user->guru && $user->guru->id === $booking->guru_id) {
            $canAccess = true;
        }

        if (!$canAccess) {
            abort(403, 'Unauthorized access to this chat.');
        }

        if ($booking->status !== 'diterima' && $user->role !== 'admin') {
            return redirect()->route('dashboard')->withErrors('Sesi chat belum atau tidak disetujui.');
        }

        return view('chat.index', compact('booking'));
    }

    public function updateWa(Request $request, string $booking_id)
    {
        $request->validate([
            'no_hp' => 'required|string|max:20'
        ]);

        $booking = Booking::findOrFail($booking_id);
        $user = Auth::user();

        // Hanya guru pemilik booking atau admin yang bisa update
        if ($user->role === 'guru' && $user->guru) {
            $user->guru->update(['no_hp' => $request->no_hp]);
        } elseif ($user->role === 'admin') {
            $guru = Guru::find($booking->guru_id);
            if ($guru) {
                $guru->update(['no_hp' => $request->no_hp]);
            }
        }

        return back()->with('success', 'Nomor WhatsApp berhasil disimpan! Siswa sekarang dapat melihat nomor WA Anda.');
    }
}
