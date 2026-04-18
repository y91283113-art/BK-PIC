<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    // 📖 READ ALL
    public function index()
    {
        return Guru::all();
    }

    // ➕ CREATE
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required',
            'nama' => 'required',
            'nip' => 'required|unique:gurus'
        ]);

        return Guru::create($data);
    }

    // 📖 DETAIL
    public function show($id)
    {
        return Guru::findOrFail($id);
    }

    // ✏️ UPDATE
    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $guru->update($request->all());

        return $guru;
    }

    // ❌ DELETE
    public function destroy($id)
    {
        return Guru::destroy($id);
    }
}