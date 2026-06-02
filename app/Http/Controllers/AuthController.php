<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login_id' => 'required',
            'password' => 'required'
        ]);

        $login_id = $request->login_id;
        $password = $request->password;

        // Cek jika input adalah numeric (asumsi NIS)
        if (is_numeric($login_id)) {
            $siswa = \App\Models\Siswa::query()->where('nis', $login_id)->first();
            if ($siswa && $siswa->user) {
                if (Auth::attempt(['email' => $siswa->user->email, 'password' => $password])) {
                    $request->session()->regenerate();
                    return redirect()->intended('dashboard');
                }
            }
        } else {
            // Jika bukan NIS, asumsikan Email
            if (Auth::attempt(['email' => $login_id, 'password' => $password])) {
                $request->session()->regenerate();
                return redirect()->intended('dashboard');
            }
        }

        return back()->withErrors([
            'login_id' => 'Kombinasi Email/NIS dan Password salah.',
        ])->withInput($request->only('login_id'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|numeric|unique:siswas,nis',
            'kelas' => 'required|string|max:50',
            'jurusan' => 'nullable|string|max:50',
            'password' => 'required|string|min:6|confirmed'
        ]);

        $user = User::create([
            'name' => $request->nama,
            'email' => $request->nis,
            'password' => Hash::make($request->password),
            'role' => 'siswa'
        ]);

        Siswa::create([
            'user_id' => $user->id,
            'nama' => $request->nama,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan ?? '',
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan login menggunakan NIS dan password Anda.');
    }
}
