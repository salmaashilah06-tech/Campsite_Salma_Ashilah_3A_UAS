<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin') | Campsite</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f6f9;
            color: #2d3436;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #173f35;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
            overflow-y: auto;
        }

        .brand {
            font-size: 23px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 35px;
            color: #ffffff;
        }

        .brand span {
            color: #f4c95d;
        }

        .menu-title {
            font-size: 11px;
            color: #a9c0b8;
            margin: 22px 10px 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #dce8e3;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 13px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #f4c95d;
            color: #173f35;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            height: 75px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }

        .topbar h2 {
            font-size: 18px;
            font-weight: 600;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #173f35;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 600;
        }

        /* PAGE CONTENT */
        .content {
            padding: 30px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 24px;
            color: #173f35;
            margin-bottom: 5px;
        }

        .page-heading p {
            font-size: 13px;
            color: #7f8c8d;
        }

        /* CARD */
        .card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
            margin-bottom: 20px;
        }

        /* FOOTER */
        .footer {
            padding: 20px 30px;
            color: #95a5a6;
            font-size: 12px;
            text-align: center;
        }

        /* BUTTON LOGOUT */
        .logout-form {
            margin-top: 25px;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: #a94442;
            color: white;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
        }

        .logout-button:hover {
            background: #873936;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
            }

            .content {
                padding: 18px;
            }

            .topbar {
                padding: 0 18px;
            }
        }

        @media (max-width: 550px) {
            .sidebar {
                width: 65px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 12px;
                overflow: hidden;
            }

            .sidebar a {
                justify-content: center;
                font-size: 0;
                padding: 13px 5px;
            }

            .sidebar a span {
                font-size: 18px;
            }

            .menu-title {
                font-size: 0;
                text-align: center;
            }

            .main-content {
                margin-left: 65px;
            }

            .admin-info .admin-name {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            CAMP<span>SITE</span>
        </div>

        <div class="menu-title">Menu Utama</div>

        <a href="{{ url('/admin/dashboard') }}"
            class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <span>📊</span> Dashboard
        </a>

        <div class="menu-title">Manajemen</div>

        <a href="{{ url('/admin/lokasi') }}"
            class="{{ request()->is('admin/lokasi*') ? 'active' : '' }}">
            <span>🏕️</span> Data Lokasi
        </a>

        <a href="{{ url('/admin/kategori') }}"
            class="{{ request()->is('admin/kategori*') ? 'active' : '' }}">
            <span>📁</span> Kategori
        </a>

        <a href="{{ url('/admin/pengguna') }}"
            class="{{ request()->is('admin/pengguna*') ? 'active' : '' }}">
            <span>👥</span> Pengguna
        </a>

        <div class="menu-title">Transaksi</div>

        <a href="{{ url('/admin/pemesanan') }}"
            class="{{ request()->is('admin/pemesanan*') ? 'active' : '' }}">
            <span>📝</span> Pemesanan
        </a>

        <a href="{{ url('/admin/transaksi') }}"
            class="{{ request()->is('admin/transaksi*') ? 'active' : '' }}">
            <span>💳</span> Transaksi
        </a>

        <a href="{{ url('/admin/checkin') }}"
            class="{{ request()->is('admin/checkin*') ? 'active' : '' }}">
            <span>📥</span> Check In
        </a>

        <a href="{{ url('/admin/checkout') }}"
            class="{{ request()->is('admin/checkout*') ? 'active' : '' }}">
            <span>📤</span> Check Out
        </a>

        <div class="menu-title">Pengaturan</div>

        <a href="{{ url('/admin/profil') }}"
            class="{{ request()->is('admin/profil*') ? 'active' : '' }}">
            <span>⚙️</span> Profil Admin
        </a>

        <form action="{{ url('/logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-button">
                🚪 Logout
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <h2>@yield('header', 'Dashboard Admin')</h2>

            <div class="admin-info">
                <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                <div class="admin-name">
                    <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                    <br>
                    <small>{{ auth()->user()->email ?? '' }}</small>
                </div>
            </div>

        </header>

        <!-- CONTENT -->
        <section class="content">
            @yield('content')
        </section>

        <!-- FOOTER -->
        <footer class="footer">
            &copy; {{ date('Y') }} Campsite Reservation System. All Rights Reserved.
        </footer>

    </main>

    @stack('scripts')

</body>

</html>