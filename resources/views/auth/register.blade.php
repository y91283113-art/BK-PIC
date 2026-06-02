@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <h2 class="auth-brand">✨ BK Digital <br><span style="font-size:1.2rem; font-weight:500; color: #6b7280;">Daftar Akun</span></h2>
        
        @if(session('success'))
            <div style="background: #22c55e; color: white; padding: 0.8rem; border-radius: 0.5rem; margin-bottom: 1rem; text-align:center;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: var(--danger); color: white; padding: 0.8rem; border-radius: 0.5rem; margin-bottom: 1rem; text-align:center;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" required value="{{ old('nama') }}">
            </div>

            <div class="form-group">
                <label>Nomor Induk Siswa (NIS)</label>
                <input type="text" name="nis" class="form-control" placeholder="Contoh: 12345" required value="{{ old('nis') }}">
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 1" required value="{{ old('kelas') }}">
            </div>

            <div class="form-group">
                <label>Jurusan</label>
                <input type="text" name="jurusan" class="form-control" placeholder="Contoh: TJKT" required value="{{ old('jurusan') }}">
                <small style="display:block; margin-top:0.5rem; color:#6b7280;">Ketik jurusan kamu, misal TJKT, KIMIA, MESIN, TKR, DKV, TOI.</small>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Buat password rahasia" required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 1.1rem; margin-top: 1rem;">Daftar</button>
        </form>

        <div style="text-align:center; margin-top: 1rem;">
            Sudah punya akun? <a href="{{ route('login') }}" style="color: #4f46e5; text-decoration: none; font-weight: 600;">Masuk di sini</a>
        </div>
    </div>
</div>
@endsection
