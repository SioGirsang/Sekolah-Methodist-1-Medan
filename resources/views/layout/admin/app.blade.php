<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background-color: #f5f7fa;
        }

        /* =============================
           NAVBAR ADMIN
        ============================= */
        header {
            background-color: #0D3B66;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
        }

        .nav-left {
            font-size: 1.4rem;
            font-weight: 600;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 25px;
        }

        nav ul li a {
            text-decoration: none;
            color: white;
            font-weight: 500;
            transition: 0.3s;
        }

        nav ul li a:hover,
        nav ul li a.active {
            color: #B3C7E6;
        }

        .content-wrapper {
            padding: 40px;
        }

        /* =============================
           DASHBOARD CARDS
        ============================= */
        .card-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            width: 260px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .card h3 {
            font-size: 22px;
            margin-bottom: 10px;
            color: #0D3B66;
        }

        .card p {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

    </style>
</head>

<body>

    <!-- =============================
         NAVBAR ADMIN
    ============================= -->
    <header>
        <div class="nav-left">ADMIN</div>

      <nav>
    <ul>
        <li>
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
               Dashboard
            </a>
        </li>

        <li>
            <a class="{{ request()->routeIs('admin.aduan*') ? 'active' : '' }}"
               href="{{ route('admin.aduan') }}">
               Aduan
            </a>
        </li>

        <li>
            <a class="{{ request()->routeIs('admin.laporan') ? 'active' : '' }}"
               href="{{ route('admin.laporan') }}">
               Data Laporan
            </a>
        </li>

        <li>
            <a class="{{ request()->routeIs('admin.berita.*') ? 'active' : '' }}"
               href="{{ route('admin.berita.index') }}">
               Berita
            </a>
        </li>

        <li>
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               Logout
            </a>
        </li>
    </ul>
</nav>

    </header>

    <!-- PERUBAHAN: Tambahkan form logout (hidden) untuk menangani POST request logout. -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- CONTENT -->
    <div class="content-wrapper">
        @yield('content')
    </div>

</body>
</html>
