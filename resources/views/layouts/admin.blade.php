<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin') | CampsiteSalma</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --pine: #1e422f;
            --pine-dark: #132b1e;
            --pine-soft: #2b5940;
            --sage: #dce4d6;
            --sage-light: #e9efe4;
            --cream-bg: #f3f0e6;
            --cream-card: #fbf9f3;
            --cream-border: #e0d9c8;
            --amber: #e5b354;
            --terracotta: #c25438;
            --ink: #262522;
            --ink-muted: #66635b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--cream-bg);
            background-image: radial-gradient(rgba(30, 66, 47, 0.05) 1px, transparent 0);
            background-size: 24px 24px;
            color: var(--ink);
            font-size: 14px;
            line-height: 1.6;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            width: 255px;
            height: 100vh;
            background: var(--pine);
            color: #fbf9f3;
            position: fixed;
            top: 0;
            left: 0;
            padding: 24px 16px;
            overflow-y: auto;
            border-right: 1px solid var(--pine-dark);
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 0.4px;
            margin-bottom: 28px;
            padding-bottom: 18px;
            border-bottom: 1px solid rgba(251, 249, 243, 0.12);
            color: #fbf9f3;
        }

        .brand span {
            color: var(--amber);
        }

        .menu-title {
            font-size: 10.5px;
            font-weight: 700;
            color: #9cb3a4;
            margin: 20px 12px 8px;
            text-transform: uppercase;
            letter-spacing: 1.4px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #e2dfd5;
            text-decoration: none;
            padding: 11px 14px;
            border-radius: 10px;
            margin-bottom: 4px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar a:hover {
            background: rgba(251, 249, 243, 0.1);
            color: #ffffff;
        }

        .sidebar a.active {
            background: var(--amber);
            color: #182b20;
            font-weight: 700;
        }

        /* ================= MAIN CONTENT ================= */
        .main-content {
            margin-left: 255px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ================= TOPBAR ================= */
        .topbar {
            height: 76px;
            background: var(--cream-card);
            border-bottom: 1px solid var(--cream-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 32px;
        }

        .topbar h2 {
            font-size: 18px;
            font-weight: 800;
            color: var(--pine);
            letter-spacing: -0.01em;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            background: var(--cream-bg);
            border: 1px solid var(--cream-border);
            padding: 6px 14px 6px 7px;
            border-radius: 99px;
        }

        .admin-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--pine);
            color: #fbf9f3;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
            font-size: 13px;
        }

        .admin-name strong {
            color: var(--ink);
            font-size: 13px;
        }

        .admin-name small {
            color: var(--ink-muted);
            font-size: 11px;
        }

        /* ================= PAGE CONTENT ================= */
        .content {
            flex: 1;
            padding: 30px 32px;
        }

        .page-heading {
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--cream-border);
        }

        .page-heading h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--pine);
            margin-bottom: 4px;
            letter-spacing: -0.02em;
        }

        .page-heading p {
            font-size: 13.5px;
            color: var(--ink-muted);
        }

        /* ================= GLOBAL CARD, TABLE, FORM & BUTTON ================= */
        .card, .bg-white {
            background: var(--cream-card) !important;
            border: 1px solid var(--cream-border) !important;
            border-radius: 16px !important;
            padding: 24px;
            box-shadow: 0 6px 20px rgba(30, 66, 47, 0.04) !important;
            margin-bottom: 20px;
        }

        .card h1, .card h2, .card h3, .card h4, .card h5 {
            color: var(--pine);
            font-weight: 700;
        }

        .card p, .card span, .card small {
            color: var(--ink-muted);
        }

        /* Tabel di semua halaman admin */
        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--cream-card);
            border-radius: 12px;
            overflow: hidden;
        }

        table thead th {
            background: var(--pine) !important;
            color: #fbf9f3 !important;
            font-weight: 600;
            font-size: 12.5px;
            text-align: left;
            padding: 13px 16px;
        }

        table tbody td {
            padding: 13px 16px;
            border-bottom: 1px solid var(--cream-border);
            color: var(--ink);
            font-size: 13.5px;
            vertical-align: middle;
        }

        table tbody tr:hover td {
            background: var(--sage-light);
        }

        /* Input & Select di halaman admin */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="date"],
        input[type="search"],
        input[type="file"],
        textarea,
        select,
        .form-control,
        .form-select {
            background-color: var(--cream-bg) !important;
            border: 1px solid #d6cebc !important;
            color: var(--ink) !important;
            border-radius: 10px !important;
            padding: 10px 14px;
            font-family: inherit;
            font-size: 13.5px;
            outline: none;
            transition: 0.2s;
        }

        input:focus, textarea:focus, select:focus,
        .form-control:focus, .form-select:focus {
            background-color: #ffffff !important;
            border-color: var(--pine) !important;
            box-shadow: 0 0 0 3px rgba(30, 66, 47, 0.1) !important;
        }

        /* Tombol umum */
        .btn-primary, .btn-success {
            background: var(--pine) !important;
            border: 1px solid var(--pine) !important;
            color: #fbf9f3 !important;
            font-weight: 600;
            border-radius: 9px;
            padding: 9px 18px;
        }

        .btn-primary:hover, .btn-success:hover {
            background: var(--pine-dark) !important;
        }

        .btn-warning {
            background: var(--amber) !important;
            border: 1px solid var(--amber) !important;
            color: #182b20 !important;
            font-weight: 700;
            border-radius: 9px;
        }

        .btn-danger {
            background: var(--terracotta) !important;
            border: 1px solid var(--terracotta) !important;
            color: #ffffff !important;
            font-weight: 600;
            border-radius: 9px;
        }

        /* ================= FOOTER ================= */
        .footer {
            padding: 20px 32px;
            border-top: 1px solid var(--cream-border);
            color: var(--ink-muted);
            font-size: 12.5px;
            text-align: center;
        }

        /* ================= BUTTON LOGOUT ================= */
        .logout-form {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid rgba(251, 249, 243, 0.12);
        }

        .logout-button {
            width: 100%;
            border: 1px solid rgba(251, 249, 243, 0.2);
            background: rgba(194, 84, 56, 0.25);
            color: #fbf9f3;
            padding: 11px;
            border-radius: 10px;
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .logout-button:hover {
            background: var(--terracotta);
            border-color: var(--terracotta);
            color: #ffffff;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 768px) {
            .sidebar {
                width: 205px;
            }

            .main-content {
                margin-left: 205px;
            }

            .content {
                padding: 20px;
            }

            .topbar {
                padding: 0 20px;
            }
        }

        @media (max-width: 550px) {
            .sidebar {
                width: 66px;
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
                margin-left: 66px;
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
           CAMPSITE<span>SALMA</span>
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
                <div class="admin-avatar">A</div>
                <div class="admin-name">
                    <strong>Administrator</strong>
                    <br>
                    <small>Admin Campsite</small>
                </div>
            </div>

        </header>

        <!-- CONTENT -->
        <section class="content">
            @yield('content')
        </section>

        <!-- FOOTER -->
        <footer class="footer">
            &copy; {{ date('Y') }} Campsite Salma · Reservation System.
        </footer>

    </main>

    @stack('scripts')

</body>

</html>