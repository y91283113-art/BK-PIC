<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // 📖 READ ALL
    public function index()
    {
        return response()->json(Siswa::with('user')->get());
    }

    // ➕ CREATE
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required',
            'nama' => 'required',
            'nis' => 'required|unique:siswas',
            'kelas' => 'required'
        ]);

        $siswa = Siswa::create($data);

        return response()->json($siswa, 201);
    }

    // 📖 READ DETAIL
    public function show(string $id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);
        return response()->json($siswa);
    }

    // ✏️ UPDATE
    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->update($request->all());

        return response()->json($siswa);
    }

    // ❌ DELETE
    public function destroy(string $id)
    {
        Siswa::destroy($id);

        return response()->json([
            'message' => 'Data siswa berhasil dihapus'
        ]);
    }
}