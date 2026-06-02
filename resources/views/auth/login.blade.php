@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <h2 class="auth-brand">BK Digital <br><span style="font-size:1.2rem; font-weight:500; color: #6b7280;">Login</span></h2>
        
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

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label>Email / NIS</label>
                <input type="text" name="login_id" class="form-control" placeholder="Masukan Email atau NIS Anda" required value="{{ old('login_id') }}">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukan Password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 1.1rem; margin-top: 1rem;">Masuk</button>
        </form>
        <div style="text-align:center; margin-top: 1rem;">
            Belum punya akun? <a href="{{ route('register') }}" style="color: #4f46e5; text-decoration: none; font-weight: 600;">Daftar di sini</a>
        </div>
    </div>
</div>
@endsection
