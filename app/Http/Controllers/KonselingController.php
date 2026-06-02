<?php

namespace App\Http\Controllers;

use App\Models\Konseling;
use Illuminate\Http\Request;

class KonselingController extends Controller
{
    // 📖 READ ALL
    public function index()
    {
        return response()->json(Konseling::with(['siswa', 'guru'])->get());
    }

    // ➕ CREATE
    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required',
            'guru_id' => 'required',
            'keluhan' => 'required',
            'solusi' => 'nullable',
            'tanggal' => 'required|date'
        ]);

        $konseling = Konseling::create($data);

        return response()->json($konseling, 201);
    }

    // 📖 DETAIL
    public function show(string $id)
    {
        $konseling = Konseling::with(['siswa', 'guru'])->findOrFail($id);
        return response()->json($konseling);
    }

    // ✏️ UPDATE
    public function update(Request $request, string $id)
    {
        $konseling = Konseling::findOrFail($id);

        $data = $request->validate([
            'keluhan' => 'sometimes|required',
            'solusi' => 'nullable',
            'tanggal' => 'sometimes|required|date'
        ]);

        $konseling->update($data);

        return response()->json($konseling);
    }

    // ❌ DELETE
    public function destroy(string $id)
    {
        Konseling::destroy($id);

        return response()->json([
            'message' => 'Data konseling berhasil dihapus'
        ]);
    }
}