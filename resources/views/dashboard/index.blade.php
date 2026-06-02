@extends('layouts.app')

@section('content')
<div class="dash-welcome">
    <h1 style="font-size: 2rem; color: var(--dark); margin-bottom: 0.5rem; animation: slideUp 0.5s ease-out;">Selamat Datang!</h1>
    <p style="color: #6b7280;">Pantau aktivitas layanan bimbingan konseling Anda dari sini.</p>
</div>

<div class="dash-grid">
    @if(Auth::user()->role == 'siswa')
        <div class="card">
            <h3>Jadwal Konseling Saya</h3>
            <p>{{ $bookings->count() }} Sesi</p>
        </div>
        <div class="card">
            <h3>Sesi Hari Ini</h3>
            <p>{{ $sesiHariIni }} Sesi (Diterima)</p>
        </div>
        <div class="card">
            <h3 style="margin-bottom: 1rem;">Aksi Cepat</h3>
            <a href="{{ route('booking.create') }}" class="btn btn-primary">Mulai Booking</a>
        </div>
    @elseif(Auth::user()->role == 'guru' || Auth::user()->role == 'admin')
        <div class="card">
            <h3>Total Permintaan Masuk</h3>
            <p>{{ $bookings->count() }} Permintaan</p>
        </div>
        <div class="card">
            <h3>Sesi Hari Ini</h3>
            <p>{{ $sesiHariIni }} Sesi (Diterima)</p>
        </div>
        <div class="card">
            <h3>Pesan Siswa</h3>
            <p> - </p>
        </div>
    @endif
</div>

<div style="margin-top: 2rem; background: white; padding: 1.5rem; border-radius: 1rem; border: 1px solid #e5e7eb; animation: fadeIn 1s;">
    <h3>Riwayat Terbaru</h3>
    <div style="margin-top: 1rem;">
        @if($bookings->isEmpty())
            <p style="color: #9ca3af;">Belum ada riwayat aktivitas terbaru.</p>
        @else
            <table style="width: 100%; text-align: left; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #e5e7eb;">
                        <th style="padding: 10px 0;">Tanggal Booking</th>
                        @if(Auth::user()->role == 'siswa')
                            <th style="padding: 10px 0;">Guru</th>
                        @else
                            <th style="padding: 10px 0;">Siswa</th>
                        @endif
                        <th style="padding: 10px 0;">Status</th>
                        <th style="padding: 10px 0;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $book)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 10px 0;">{{ $book->tanggal->format('d/m/Y') }} ({{ $book->jam }})</td>
                            @if(Auth::user()->role == 'siswa')
                                <td style="padding: 10px 0;">{{ $book->guru->nama ?? 'Semua Guru' }}</td>
                            @else
                                <td style="padding: 10px 0;">{{ $book->siswa->nama ?? 'Siswa Tidak Ditemukan' }}</td>
                            @endif
                            <td style="padding: 10px 0;">
                                <span style="background: {{ $book->status == 'diterima' ? '#10b981' : ($book->status == 'ditolak' ? '#ef4444' : '#f59e0b') }}; color: white; padding: 0.2rem 0.5rem; border-radius: 0.5rem; font-size: 0.8rem;">
                                    {{ ucfirst($book->status) }}
                                </span>
                            </td>
                            <td style="padding: 10px 0;">
                                @if($book->status == 'diterima' || Auth::user()->role == 'admin')
                                    @if(Auth::user()->role == 'siswa')
                                        <a href="{{ route('chat.show', $book->id) }}" class="btn btn-primary" style="padding: 0.4rem 1rem; border-radius: 0.5rem; text-decoration: none; font-size: 0.9rem;">📱 Lihat No. WA</a>
                                    @else
                                        <a href="{{ route('chat.show', $book->id) }}" class="btn btn-primary" style="padding: 0.4rem 1rem; border-radius: 0.5rem; text-decoration: none; font-size: 0.9rem;">📱 Kirim No. WA</a>
                                    @endif
                                @endif
                                
                                @if((Auth::user()->role == 'guru' || Auth::user()->role == 'admin') && $book->status == 'pending')
                                    <form action="/api/bk/booking/{{ $book->id }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="diterima">
                                        <button type="submit" style="background:#10b981; color:white; border:none; padding:4px 8px; border-radius:4px; cursor:pointer;" onclick="return confirm('Terima sesi konseling ini?')">Terima</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
