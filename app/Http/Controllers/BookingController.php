<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Konseling;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // 📖 READ ALL
    public function index()
    {
        return response()->json(Booking::with(['siswa', 'guru'])->get());
    }

    // ➕ CREATE BOOKING (oleh siswa)
    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required',
            'guru_id' => 'required',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'keluhan' => 'required'
        ]);

        $booking = Booking::create($data);

        return response()->json($booking, 201);
    }

    // 📖 DETAIL
    public function show(string $id)
    {
        return response()->json(Booking::with(['siswa', 'guru'])->findOrFail($id));
    }

    // ✏️ UPDATE (ACC / TOLAK oleh guru)
    public function update(Request $request, string $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update($request->all());

        // 🔥 LOGIC UTAMA BK
        if ($request->status == 'diterima') {

            // CEK biar gak double masuk
            $sudahAda = Konseling::query()->where('siswa_id', $booking->siswa_id)
                ->where('tanggal', $booking->tanggal)
                ->exists();

            if (!$sudahAda) {
                Konseling::create([
                    'siswa_id' => $booking->siswa_id,
                    'guru_id' => $booking->guru_id,
                    'keluhan' => $booking->keluhan,
                    'tanggal' => $booking->tanggal,
                ]);
            }
        }

        return response()->json($booking);
    }

    // ❌ DELETE
    public function destroy(string $id)
    {
        Booking::destroy($id);

        return response()->json([
            'message' => 'Booking berhasil dihapus'
        ]);
    }

    // ==========================================
    // METODE UNTUK TAMPILAN WEB FULLSTACK
    // ==========================================

    public function create()
    {
        return view('booking.create');
    }

    public function storeWeb(Request $request)
    {
        $data = $request->validate([
            'guru_id' => 'required',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'keluhan' => 'required',
            'absen' => 'nullable|numeric'
        ]);

        $siswa = \App\Models\Siswa::query()->where('user_id', \Illuminate\Support\Facades\Auth::id())->first();
        
        if(!$siswa) {
            return back()->withErrors(['message' => 'Akun Siswa tidak ditemukan di database.']);
        }

        if ($request->filled('absen')) {
            $siswa->update(['absen' => $request->absen]);
        }

        $bookingData = $data;
        unset($bookingData['absen']);

        $bookingData['siswa_id'] = $siswa->id;
        $bookingData['status'] = 'pending';

        Booking::create($bookingData);

        return redirect()->route('dashboard')->with('success', 'Booking Konseling Berhasil Diajukan!');
    }
}