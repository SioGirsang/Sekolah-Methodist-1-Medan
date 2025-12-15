<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Aplikasi Satgas PPKPT' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow mb-5">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">

            <div>
                <a href="/" class="text-xl font-bold text-blue-700">SATGAS PPKPT</a>
            </div>

            <div class="flex gap-6">

                {{-- Jika belum login --}}
                @guest
                    <a href="{{ route('login') }}" class="text-sm text-blue-600">Login</a>
                    <a href="{{ route('register') }}" class="text-sm text-blue-600">Register</a>
                @endguest


                {{-- Jika sudah login --}}
                @auth
                    {{-- ROLE USER --}}
                    @if (Auth::user()->role === 'user')
                        <a href="{{ route('user.beranda') }}">Beranda</a>
                        <a href="{{ route('user.lapor') }}">Lapor</a>
                        <a href="{{ route('user.profil') }}">Profil</a>
                    @endif


                    {{-- ROLE ADMIN --}}
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        <a href="{{ route('admin.aduan') }}">Daftar Aduan</a>
                        <a href="{{ route('admin.laporan') }}">Laporan</a>
                    @endif


                    {{-- ROLE SATGAS --}}
                    @if (Auth::user()->role === 'satgas')
                        <a href="{{ route('satgas.dashboard') }}">Dashboard</a>
                        <a href="{{ route('satgas.daftar') }}">Proses Pengaduan</a>
                        <a href="{{ route('satgas.jadwal') }}">Jadwal Pertemuan</a>
                    @endif


                    {{-- LOGOUT --}}
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button class="text-red-500">Logout</button>
                    </form>
                @endauth

            </div>
        </div>
    </nav>


    {{-- HALAMAN UTAMA --}}
    <main class="max-w-7xl mx-auto px-4">
        @yield('content')
    </main>

</body>

</html>
