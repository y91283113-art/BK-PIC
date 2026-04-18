<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // 📖 READ ALL
    public function index()
    {
        return Siswa::all();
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

        return Siswa::create($data);
    }

    // 📖 READ DETAIL
    public function show($id)
    {
        return Siswa::findOrFail($id);
    }

    // ✏️ UPDATE
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->update($request->all());

        return $siswa;
    }

    // ❌ DELETE
    public function destroy($id)
    {
        return Siswa::destroy($id);
    }
}