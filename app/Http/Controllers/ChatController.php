<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function show($booking_id)
    {
        $booking = Booking::with('siswa.user', 'guru.user', 'chats.pengirim')->findOrFail($booking_id);
        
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

    public function store(Request $request, $booking_id)
    {
        $request->validate([
            'isi_pesan' => 'required|string'
        ]);

        $booking = Booking::findOrFail($booking_id);
        
        Chat::create([
            'booking_id' => $booking->id,
            'pengirim_id' => Auth::id(),
            'isi_pesan' => $request->isi_pesan,
        ]);

        return back();
    }
}
