<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    // 📖 READ ALL
    public function index()
    {
        return response()->json(Guru::with('user')->get());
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
    public function show(string $id)
    {
        $guru = Guru::with('user')->findOrFail($id);
        return response()->json($guru);
    }

    // ✏️ UPDATE
    public function update(Request $request, string $id)
    {
        $guru = Guru::findOrFail($id);

        $guru->update($request->all());

        return response()->json($guru);
    }

    // ❌ DELETE
    public function destroy(string $id)
    {
        Guru::destroy($id);

        return response()->json([
            'message' => 'Data guru berhasil dihapus'
        ]);
    }
}