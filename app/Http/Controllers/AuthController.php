<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            $siswa = \App\Models\Siswa::where('nis', $login_id)->first();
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
        ])->onlyInput('login_id');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
