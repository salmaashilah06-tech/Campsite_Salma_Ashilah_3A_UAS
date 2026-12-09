<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Campsite') | Campsite</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assetsUser/bootstrap/css/bootstrap.min.css') }}">

    <!-- CSS Utama -->
    <link rel="stylesheet" href="{{ asset('assetsUser/css/style.css') }}">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --hijau: #245b3b;
            --hijau-gelap: #183e29;
            --hijau-muda: #eaf1e9;
            --emas: #d99b32;
            --krem: #f7f8f3;
            --teks: #303b32;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--krem);
            color: var(--teks);
            font-family: 'Poppins', sans-serif;
        }

        /* NAVBAR */
        .cs-nav {
            background: var(--hijau);
            min-height: 76px;
            padding: 12px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .12);
        }

        .cs-brand {
            color: #fff;
            text-decoration: none;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .cs-brand span {
            color: #f2c46d;
        }

        .cs-menu {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cs-menu a {
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 10px 15px;
            border-radius: 8px;
            transition: .3s;
        }

        .cs-menu a:hover,
        .cs-menu a.active {
            background: rgba(255, 255, 255, .15);
            color: #f5d28b;
        }

        .cs-menu form {
            margin: 0;
        }

        .cs-logout {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, .7);
            color: #fff;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 13px;
            cursor: pointer;
            transition: .3s;
        }

        .cs-logout:hover {
            background: #fff;
            color: var(--hijau);
        }

        .cs-login {
            background: #fff;
            color: var(--hijau) !important;
            font-weight: 600 !important;
        }

        .cs-register {
            background: var(--emas);
            color: #fff !important;
            font-weight: 600 !important;
        }

        /* TOMBOL MENU HP */
        .cs-toggle {
            display: none;
            background: transparent;
            border: 1px solid rgba(255,255,255,.6);
            color: #fff;
            font-size: 24px;
            padding: 3px 12px;
            border-radius: 7px;
            cursor: pointer;
        }

        /* KONTEN */
        .cs-main {
            min-height: 65vh;
        }

        .cs-wrap {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .cs-title {
            text-align: center;
            color: var(--hijau);
            font-weight: 700;
        }

        .cs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin-top: 30px;
        }

        .cs-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
            overflow: hidden;
            transition: .3s;
        }

        .cs-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 9px 22px rgba(0,0,0,.12);
        }

        .cs-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
        }

        .cs-card .cs-body {
            padding: 20px;
        }

        .cs-noimg {
            height: 190px;
            background: var(--hijau-muda);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--hijau);
        }

        .cs-harga {
            font-weight: 700;
            color: var(--emas);
        }

        .cs-btn {
            display: inline-block;
            background: var(--hijau);
            color: #fff;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            border: 0;
            cursor: pointer;
            transition: .3s;
        }

        .cs-btn:hover {
            background: var(--hijau-gelap);
            color: #fff;
        }

        .cs-btn-abu {
            background: #e8ece8;
            color: #333;
        }

        .cs-search {
            display: flex;
            gap: 10px;
            max-width: 650px;
            margin: 22px auto 0;
        }

        .cs-search input,
        .cs-search select {
            padding: 11px 13px;
            border: 1px solid #d9dfd9;
            border-radius: 8px;
            outline: none;
        }

        .cs-search input:focus,
        .cs-search select:focus {
            border-color: var(--hijau);
        }

        .cs-search input {
            flex: 1;
            min-width: 0;
        }

        .cs-box {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        /* FOOTER */
        .cs-footer {
            background: var(--hijau-gelap);
            color: #e8eee9;
            padding: 45px 6% 20px;
            margin-top: 55px;
        }

        .cs-footer-content {
            max-width: 1150px;
            margin: auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 35px;
        }

        .cs-footer h5 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .cs-footer p {
            color: #cbd8ce;
            font-size: 13px;
            line-height: 1.8;
        }

        .cs-footer a {
            display: block;
            color: #cbd8ce;
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .cs-footer a:hover {
            color: #f2c46d;
        }

        .cs-copyright {
            max-width: 1150px;
            margin: 30px auto 0;
            padding-top: 18px;
            border-top: 1px solid rgba(255,255,255,.15);
            text-align: center;
            font-size: 12px;
            color: #b8c9bc;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .cs-nav {
                padding: 13px 5%;
            }

            .cs-toggle {
                display: block;
            }

            .cs-menu {
                display: none;
                position: absolute;
                top: 76px;
                left: 0;
                width: 100%;
                background: var(--hijau-gelap);
                padding: 15px 5%;
                flex-direction: column;
                align-items: stretch;
                gap: 5px;
            }

            .cs-menu.show {
                display: flex;
            }

            .cs-menu a {
                display: block;
                margin: 0;
            }

            .cs-menu form {
                margin-top: 5px;
            }

            .cs-logout {
                width: 100%;
                text-align: left;
            }

            .cs-search {
                flex-direction: column;
            }

            .cs-footer-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .cs-box {
                padding: 20px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="cs-nav">

        <a href="{{ route('user.beranda') }}" class="cs-brand">
            🌲 CAMPSITE<span>.</span>
        </a>

        <button class="cs-toggle" id="csToggle" type="button"
                aria-label="Buka menu" aria-expanded="false">
            ☰
        </button>

        <div class="cs-menu" id="csMenu">

            <a href="{{ route('user.beranda') }}"
               class="{{ request()->routeIs('user.beranda') ? 'active' : '' }}">
                Beranda
            </a>

            <a href="{{ route('user.lokasi.index') }}"
               class="{{ request()->routeIs('user.lokasi.*') ? 'active' : '' }}">
                Lokasi Camping
            </a>

            @auth
                <a href="{{ route('user.pemesanan.index') }}"
                   class="{{ request()->routeIs('user.pemesanan.*') ? 'active' : '' }}">
                    Pesanan Saya
                </a>
            @endauth

            <a href="{{ route('user.contact.index') }}"
               class="{{ request()->routeIs('user.contact.*') ? 'active' : '' }}">
                Kontak
            </a>

            @auth

                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">
                        Dashboard Admin
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="cs-logout">
                        Logout ({{ auth()->user()->name }})
                    </button>
                </form>

            @else

                <a href="{{ route('login') }}" class="cs-login">
                    Login
                </a>

                <a href="{{ route('register') }}" class="cs-register">
                    Daftar
                </a>

            @endauth

        </div>
    </nav>

    <!-- KONTEN HALAMAN -->
    <main class="cs-main">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="cs-footer">

        <div class="cs-footer-content">

            <div>
                <h5>🌲 CAMPSITE</h5>
                <p>
                    Temukan pengalaman camping terbaik bersama Campsite.
                    Nikmati keindahan alam, udara segar, dan momen
                    berharga bersama orang-orang terdekat.
                </p>
            </div>

            <div>
                <h5>Navigasi</h5>
                <a href="{{ route('user.beranda') }}">Beranda</a>
                <a href="{{ route('user.lokasi.index') }}">Lokasi Camping</a>

                @auth
                    <a href="{{ route('user.pemesanan.index') }}">Pesanan Saya</a>
                @endauth
            </div>

            <div>
                <h5>Informasi</h5>
                <a href="{{ route('user.contact.index') }}">Hubungi Kami</a>
                <p>Jelajahi alam, ciptakan kenangan.</p>
            </div>

        </div>

        <div class="cs-copyright">
            &copy; {{ date('Y') }} Campsite. Semua Hak Dilindungi.
        </div>

    </footer>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('assetsUser/bootstrap/js/bootstrap.min.js') }}"></script>

    <script>
        const csToggle = document.getElementById('csToggle');
        const csMenu = document.getElementById('csMenu');

        csToggle.addEventListener('click', function () {
            csMenu.classList.toggle('show');

            const isOpen = csMenu.classList.contains('show');
            csToggle.setAttribute('aria-expanded', isOpen);
            csToggle.innerHTML = isOpen ? '&times;' : '☰';
        });
    </script>

    @stack('scripts')

</body>
</html>
