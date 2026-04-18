<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class KonselingController extends Controller
{
    // 📖 READ ALL
    public function index()
    {
        return response()->json(Guru::all());
    }

    // ➕ CREATE
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required',
            'nama' => 'required',
            'nip' => 'required|unique:gurus'
        ]);

        $guru = Guru::create($data);

        return response()->json($guru, 201);
    }

    // 📖 DETAIL
    public function show($id)
    {
        $guru = Guru::findOrFail($id);
        return response()->json($guru);
    }

    // ✏️ UPDATE
    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $data = $request->validate([
            'nama' => 'sometimes|required',
            'nip' => 'sometimes|required|unique:gurus,nip,' . $id
        ]);

        $guru->update($data);

        return response()->json($guru);
    }

    // ❌ DELETE
    public function destroy($id)
    {
        Guru::destroy($id);

        return response()->json([
            'message' => 'Data guru berhasil dihapus'
        ]);
    }
}