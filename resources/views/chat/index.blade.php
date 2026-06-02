@extends('layouts.app')

@section('content')
<div style="max-width: 600px; margin: 0 auto; animation: slideUp 0.5s ease-out;">

    {{-- Header Info Booking --}}
    <div style="background: white; padding: 1.5rem; border-radius: 1rem; border: 1px solid #e5e7eb; margin-bottom: 1.5rem;">
        <h2 style="color: var(--primary); margin-bottom: 0.5rem;">📋 Detail Sesi Konseling</h2>
        <table style="width: 100%; font-size: 0.95rem;">
            <tr><td style="padding: 4px 0; color: #6b7280; width: 130px;">Siswa</td><td><strong>{{ $booking->siswa->nama ?? '-' }}</strong></td></tr>
            <tr><td style="padding: 4px 0; color: #6b7280;">Guru BK</td><td><strong>{{ $booking->guru->nama ?? '-' }}</strong></td></tr>
            <tr><td style="padding: 4px 0; color: #6b7280;">Tanggal</td><td>{{ $booking->tanggal->format('d/m/Y') }} ({{ $booking->jam }})</td></tr>
            <tr><td style="padding: 4px 0; color: #6b7280;">Keluhan</td><td>{{ $booking->keluhan }}</td></tr>
            <tr>
                <td style="padding: 4px 0; color: #6b7280;">Status</td>
                <td>
                    <span style="background: {{ $booking->status == 'diterima' ? '#10b981' : ($booking->status == 'ditolak' ? '#ef4444' : '#f59e0b') }}; color: white; padding: 0.2rem 0.6rem; border-radius: 0.5rem; font-size: 0.85rem;">
                        {{ ucfirst($booking->status) }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    {{-- KONTEN UTAMA: Tergantung role --}}

    @if(Auth::user()->role === 'siswa')
        {{-- ============================== --}}
        {{-- TAMPILAN UNTUK SISWA           --}}
        {{-- ============================== --}}
        <div style="background: white; padding: 2rem; border-radius: 1rem; border: 1px solid #e5e7eb; text-align: center;">
            @if($booking->guru && $booking->guru->no_hp)
                <div style="font-size: 3rem; margin-bottom: 0.5rem;">📱</div>
                <h3 style="color: var(--dark); margin-bottom: 0.5rem;">Nomor WhatsApp Guru BK</h3>
                <p style="color: #6b7280; margin-bottom: 1.5rem;">Guru BK <strong>{{ $booking->guru->nama }}</strong> telah memberikan nomor WhatsApp untuk konseling lanjutan:</p>

                <div style="background: #f0fdf4; border: 2px solid #10b981; border-radius: 1rem; padding: 1.5rem; margin-bottom: 1.5rem;">
                    <span style="font-size: 1.8rem; font-weight: 700; color: #065f46; letter-spacing: 1px;">{{ $booking->guru->no_hp }}</span>
                </div>

                @php
                    $nomorBersih = preg_replace('/[^0-9]/', '', $booking->guru->no_hp);
                    if (str_starts_with($nomorBersih, '0')) {
                        $nomorBersih = '62' . substr($nomorBersih, 1);
                    }
                    $pesanOtomatis = urlencode('Halo Bu/Pak ' . $booking->guru->nama . ', saya ' . ($booking->siswa->nama ?? 'Siswa') . '. Saya ingin melanjutkan konseling terkait booking tanggal ' . $booking->tanggal->format('d/m/Y') . '. Terima kasih.');
                @endphp

                <a href="https://wa.me/{{ $nomorBersih }}?text={{ $pesanOtomatis }}" target="_blank" style="display: inline-block; background: #25D366; color: white; padding: 0.8rem 2rem; border-radius: 2rem; text-decoration: none; font-weight: 600; font-size: 1.1rem; transition: all 0.3s;">
                    💬 Chat via WhatsApp
                </a>
                <p style="margin-top: 1rem; color: #9ca3af; font-size: 0.8rem;">Klik tombol di atas untuk langsung membuka WhatsApp</p>
            @else
                <div style="font-size: 3rem; margin-bottom: 0.5rem;">⏳</div>
                <h3 style="color: var(--dark); margin-bottom: 0.5rem;">Menunggu Nomor WA dari Guru</h3>
                <p style="color: #6b7280;">Guru BK <strong>{{ $booking->guru->nama ?? 'Guru' }}</strong> belum memberikan nomor WhatsApp. Silakan cek kembali nanti.</p>
            @endif
        </div>

    @elseif(Auth::user()->role === 'guru' || Auth::user()->role === 'admin')
        {{-- ============================== --}}
        {{-- TAMPILAN UNTUK GURU / ADMIN    --}}
        {{-- ============================== --}}
        <div style="background: white; padding: 2rem; border-radius: 1rem; border: 1px solid #e5e7eb;">
            <h3 style="color: var(--primary); margin-bottom: 1rem;">📱 Berikan Nomor WhatsApp ke Siswa</h3>
            <p style="color: #6b7280; margin-bottom: 1.5rem;">
                Masukkan nomor WhatsApp Anda agar siswa <strong>{{ $booking->siswa->nama ?? 'Siswa' }}</strong> dapat menghubungi Anda untuk konseling lanjutan.
            </p>

            @if(session('success'))
                <div style="background: #f0fdf4; color: #065f46; padding: 0.8rem; border-radius: 0.5rem; margin-bottom: 1rem; text-align: center; border: 1px solid #10b981;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('chat.update-wa', $booking->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nomor WhatsApp Anda</label>
                    <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 08123456789" value="{{ $booking->guru->no_hp ?? '' }}" required>
                    <small style="color: #6b7280; font-size: 0.8rem;">* Nomor ini akan ditampilkan ke siswa yang bersangkutan</small>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem; padding: 0.75rem;">Simpan & Kirim ke Siswa</button>
            </form>

            @if($booking->guru && $booking->guru->no_hp)
                <div style="margin-top: 1.5rem; padding: 1rem; background: #f0fdf4; border-radius: 0.5rem; border: 1px solid #bbf7d0; text-align: center;">
                    <small style="color: #6b7280;">Nomor WA Anda saat ini:</small><br>
                    <strong style="font-size: 1.2rem; color: #065f46;">{{ $booking->guru->no_hp }}</strong>
                </div>
            @endif
        </div>
    @endif

    <div style="text-align: center; margin-top: 1.5rem;">
        <a href="{{ route('dashboard') }}" style="color: var(--primary); text-decoration: none;">← Kembali ke Dashboard</a>
    </div>
</div>
@endsection
