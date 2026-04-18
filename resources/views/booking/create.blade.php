@extends('layouts.app')

@section('content')
<div style="max-width: 600px; margin: 0 auto; background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e5e7eb; animation: slideUp 0.5s ease-out;">
    <h2 style="color: var(--primary); margin-bottom: 1.5rem;">Form Booking Konseling</h2>
    
    <form action="{{ route('booking.storeWeb') }}" method="POST">
        @csrf
        <div class="form-group" style="display:flex; gap: 1rem; margin-bottom: 0;">
            <div style="flex:1;">
                <label>Nama Siswa</label>
                <input type="text" class="form-control" value="{{ Auth::user()->siswa->nama ?? Auth::user()->name }}" disabled style="background:#f3f4f6;">
            </div>
            <div style="flex:1;">
                <label>Kelas</label>
                <input type="text" class="form-control" value="{{ Auth::user()->siswa->kelas ?? '-' }}" disabled style="background:#f3f4f6;">
            </div>
        </div>

        <div class="form-group" style="margin-top: 1rem;">
            <label>Nomor Absen</label>
            <input type="number" name="absen" class="form-control" placeholder="Masukkan Nomor Absen Anda" required value="{{ Auth::user()->siswa->absen ?? '' }}">
            <small style="color: #6b7280; font-size: 0.8rem;">* Nomor absen akan tersimpan ke profil Anda otomatis</small>
        </div>

        <div class="form-group">
            <label>Pilih Guru BK / Konselor</label>
            <select name="guru_id" class="form-control" required>
                <option value="">-- Pilih Guru BK --</option>
                @foreach(\App\Models\Guru::all() as $guru)
                    <option value="{{ $guru->id }}">{{ $guru->nama }} - Guru BK</option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label>Tanggal Rencana Konseling</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label>Jam</label>
            <input type="time" name="jam" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Keterangan / Keluhan</label>
            <textarea name="keluhan" class="form-control" rows="4" placeholder="Ceritakan singkat masalah yang ingin dikonsultasikan..." required></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%;">Ajukan Jadwal Konseling</button>
    </form>
</div>
@endsection
