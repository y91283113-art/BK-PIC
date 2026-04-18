<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $bookings = collect();
        $pesanBelumDibaca = 0; // Default placeholder for now
        $sesiHariIni = 0; // Default placeholder
        
        if ($user->role === 'siswa') {
            $siswa = $user->siswa;
            if ($siswa) {
                // Fetch bookings for this student
                $bookings = Booking::with('guru', 'chats')->where('siswa_id', $siswa->id)->orderBy('tanggal', 'desc')->get();
                $sesiHariIni = $bookings->where('tanggal', now()->format('Y-m-d'))->where('status', 'diterima')->count();
            }
        } elseif ($user->role === 'guru') {
            $guru = $user->guru;
            if ($guru) {
                $bookings = Booking::with('siswa', 'chats')->where('guru_id', $guru->id)->orderBy('tanggal', 'desc')->get();
                $sesiHariIni = $bookings->where('tanggal', now()->format('Y-m-d'))->where('status', 'diterima')->count();
            }
        } elseif ($user->role === 'admin') {
            $bookings = Booking::with('siswa', 'guru', 'chats')->orderBy('tanggal', 'desc')->get();
            $sesiHariIni = $bookings->where('tanggal', now()->format('Y-m-d'))->where('status', 'diterima')->count();
        }

        return view('dashboard.index', compact('user', 'bookings', 'pesanBelumDibaca', 'sesiHariIni'));
    }
}
