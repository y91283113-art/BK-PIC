<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Konseling BK Digital</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Local CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @if(Auth::check())
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="brand">✨ BK Digital</a>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            @if(Auth::user()->role === 'siswa')
                <a href="{{ route('booking.create') }}">Booking Konseling</a>
            @endif
            <span style="font-weight: bold; margin-left: 1rem;">Halo, {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-danger" style="margin-left: 1rem;">Logout</button>
            </form>
        </div>
    </nav>
    <div class="container">
        @yield('content')
    </div>
    @else
        @yield('content')
    @endif
</body>
</html>
