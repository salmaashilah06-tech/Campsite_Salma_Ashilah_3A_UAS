<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'CampsiteSalma') | CampsiteSalma</title>

    <link rel="stylesheet" href="{{ asset('assetsUser/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/css/style.css') }}">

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
            --amber: #d49635;
            --amber-soft: #f5ebd6;
            --terracotta: #c25438;
            --ink: #262522;
            --ink-muted: #66635b;
            --nav-height: 78px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0 !important;
            padding: 0 !important;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--cream-bg) !important;
            background-image: radial-gradient(rgba(30, 66, 47, .055) 1px, transparent 0) !important;
            background-size: 26px 26px !important;
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 14px;
            line-height: 1.7;
            overflow-x: hidden;
            padding-top: var(--nav-height) !important;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* NAVBAR */
        body nav.cs-nav {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            height: var(--nav-height);
            margin: 0 !important;
            padding: 0 6% !important;
            background: rgba(30, 66, 47, .97) !important;
            backdrop-filter: blur(10px);
            border-bottom: none !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            z-index: 99999 !important;
            box-shadow: 0 4px 20px rgba(19, 43, 30, .16);
        }

        .cs-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #fbf9f3 !important;
            text-decoration: none !important;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        .cs-brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: rgba(251, 249, 243, .12);
            border: 1px solid rgba(251, 249, 243, .18);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .cs-brand span {
            color: var(--amber);
        }

        .cs-menu {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .cs-menu a {
            color: #e6e2d6 !important;
            text-decoration: none !important;
            font-size: 13.5px;
            font-weight: 500;
            padding: 9px 13px;
            border-radius: 9px;
            transition: all .2s ease;
            white-space: nowrap;
        }

        .cs-menu a:hover {
            background: rgba(251, 249, 243, .1);
            color: #fff !important;
        }

        .cs-menu a.active {
            background: rgba(251, 249, 243, .16);
            color: #fff !important;
            font-weight: 700;
        }

        .cs-nav-divider {
            width: 1px;
            height: 22px;
            background: rgba(251, 249, 243, .18);
            margin: 0 8px;
        }

        .cs-menu a.cs-login {
            background: transparent !important;
            border: 1px solid rgba(251, 249, 243, .35) !important;
            color: #fbf9f3 !important;
            font-weight: 600 !important;
        }

        .cs-menu a.cs-register {
            background: var(--cream-card) !important;
            color: var(--pine) !important;
            font-weight: 700 !important;
            border: 1px solid var(--cream-card) !important;
        }

        .cs-menu form {
            margin: 0 !important;
            padding: 0;
        }

        .cs-logout {
            background: rgba(194, 84, 56, .2);
            border: 1px solid rgba(251, 249, 243, .3);
            color: #fbf9f3;
            border-radius: 9px;
            padding: 8px 14px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .cs-logout:hover {
            background: var(--terracotta);
            color: #fff;
        }

        .cs-toggle {
            display: none;
            background: rgba(251, 249, 243, .1);
            border: 1px solid rgba(251, 249, 243, .25);
            color: #fbf9f3;
            font-size: 20px;
            padding: 5px 12px;
            border-radius: 9px;
            cursor: pointer;
        }

        /* MAIN */
        .cs-main {
            flex: 1;
            width: 100%;
            margin: 0 !important;
            padding: 0;
        }

        .cs-wrap {
            width: 100%;
            max-width: 1140px;
            margin: 42px auto;
            padding: 0 22px;
        }

        .cs-title {
            text-align: center;
            color: var(--pine);
            font-weight: 800;
            letter-spacing: -.02em;
        }

        /* CARD */
        .cs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(275px, 1fr));
            gap: 26px;
            margin-top: 30px;
        }

        .cs-card {
            background: var(--cream-card);
            border: 1px solid var(--cream-border);
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(38, 37, 34, .04);
            overflow: hidden;
            transition: .25s ease;
        }

        .cs-card:hover {
            transform: translateY(-4px);
            border-color: var(--pine);
            box-shadow: 0 12px 26px rgba(30, 66, 47, .09);
        }

        .cs-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            border-bottom: 1px solid var(--cream-border);
        }

        .cs-card .cs-body {
            padding: 22px;
        }

        .cs-noimg {
            height: 200px;
            background: var(--sage-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pine);
            font-weight: 600;
        }

        .cs-harga {
            display: inline-block;
            background: var(--amber-soft);
            color: #945d10;
            padding: 4px 11px;
            border-radius: 7px;
            font-weight: 700;
            font-size: 13px;
        }

        .cs-box {
            background: var(--cream-card);
            border: 1px solid var(--cream-border);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 16px rgba(38, 37, 34, .04);
        }

        .cs-main .bg-white,
        .cs-main .card {
            background-color: var(--cream-card) !important;
            border: 1px solid var(--cream-border) !important;
            border-radius: 16px !important;
            box-shadow: 0 4px 16px rgba(38, 37, 34, .04) !important;
        }

        /* BUTTON */
        .cs-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: var(--pine);
            color: #fbf9f3 !important;
            padding: 11px 20px;
            border-radius: 9px;
            font-weight: 600;
            font-size: 13.5px;
            text-decoration: none !important;
            border: 0;
            cursor: pointer;
            font-family: inherit;
            transition: .2s;
        }

        .cs-btn:hover {
            background: var(--pine-dark);
            color: #fff !important;
        }

        .cs-btn-abu {
            background: var(--sage-light);
            color: var(--pine) !important;
            border: 1px solid var(--sage);
        }

        .cs-btn-abu:hover {
            background: var(--sage);
        }

        .cs-search {
            display: flex;
            gap: 10px;
            max-width: 700px;
            margin: 24px auto 0;
            background: var(--cream-card);
            padding: 8px;
            border-radius: 13px;
            border: 1px solid var(--cream-border);
            box-shadow: 0 4px 14px rgba(38, 37, 34, .03);
        }

        .cs-search input,
        .cs-search select {
            padding: 10px 14px;
            border: 1px solid var(--cream-border);
            background: #fff;
            color: var(--ink);
            border-radius: 9px;
            outline: none;
            font-family: inherit;
        }

        .cs-search input:focus,
        .cs-search select:focus {
            border-color: var(--pine);
        }

        .cs-search input {
            flex: 1;
            min-width: 0;
        }

        /* FOOTER */
        .cs-footer {
            width: 100%;
            background: var(--pine-dark);
            color: #dcd8cc;
            border-top: none !important;
            padding: 56px 6% 26px;
            margin-top: 70px;
        }

        .cs-footer-content {
            max-width: 1140px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.8fr 1fr 1fr 1.2fr;
            gap: 36px;
        }

        .cs-footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #fbf9f3;
            font-weight: 800;
            font-size: 18px;
            margin-bottom: 14px;
        }

        .cs-footer-brand span {
            color: var(--amber);
        }

        .cs-footer h5 {
            color: #fbf9f3;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: .8px;
            margin-bottom: 16px;
        }

        .cs-footer p {
            color: #b7bfb4;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 10px;
        }

        .cs-footer a {
            display: block;
            color: #c5cdc2;
            text-decoration: none !important;
            font-size: 13px;
            margin-bottom: 10px;
            transition: .2s;
        }

        .cs-footer a:hover {
            color: var(--amber);
            transform: translateX(3px);
        }

        .cs-footer-pill {
            display: inline-block;
            background: rgba(251, 249, 243, .08);
            border: 1px solid rgba(251, 249, 243, .14);
            color: #e6e2d6;
            font-size: 12px;
            padding: 6px 12px;
            border-radius: 8px;
            margin-top: 4px;
        }

        .cs-copyright {
            max-width: 1140px;
            margin: 40px auto 0;
            padding-top: 20px;
            border-top: 1px solid rgba(251, 249, 243, .1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 12.5px;
            color: #939e90;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            body nav.cs-nav {
                padding: 0 3% !important;
            }

            .cs-menu {
                gap: 2px;
            }

            .cs-menu a {
                padding: 8px 9px;
                font-size: 12px;
            }
        }

        @media (max-width: 768px) {
            :root {
                --nav-height: 70px;
            }

            .cs-toggle {
                display: block;
            }

            .cs-nav-divider {
                display: none;
            }

            .cs-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: var(--pine-dark);
                padding: 16px 5% 22px;
                flex-direction: column;
                align-items: stretch;
                gap: 6px;
                box-shadow: 0 12px 24px rgba(0, 0, 0, .25);
            }

            .cs-menu.show {
                display: flex;
            }

            .cs-menu a {
                display: block;
                padding: 11px 14px;
                font-size: 13.5px;
            }

            .cs-menu a.cs-login,
            .cs-menu a.cs-register {
                text-align: center;
                margin-top: 4px;
            }

            .cs-logout {
                width: 100%;
                text-align: center;
                margin-top: 4px;
            }

            .cs-search {
                flex-direction: column;
            }

            .cs-footer-content {
                grid-template-columns: 1fr;
                gap: 26px;
            }

            .cs-copyright {
                flex-direction: column;
                text-align: center;
            }

            .cs-box {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .cs-brand {
                font-size: 18px;
            }

            .cs-wrap {
                padding: 0 16px;
            }

            .cs-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="cs-nav">

        <a href="{{ route('user.beranda') }}" class="cs-brand">
            <span class="cs-brand-icon">🌲</span>
            CAMPSITESALMA<span>.</span>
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

            {{-- MENU KHUSUS PENGGUNA YANG SUDAH LOGIN --}}
            @auth
            @if (auth()->user()->role === 'user')

            <a href="{{ route('user.pemesanan.index') }}"
                class="{{ request()->routeIs('user.pemesanan.*') ? 'active' : '' }}">
                Pesanan Saya
            </a>

            <a href="{{ route('user.profil.index') }}"
                class="{{ request()->routeIs('user.profil.*') ? 'active' : '' }}">
                Profil Saya
            </a>

            @endif
            @endauth

            <a href="{{ route('user.contact.index') }}"
                class="{{ request()->routeIs('user.contact.*') ? 'active' : '' }}">
                Kontak
            </a>

            <span class="cs-nav-divider"></span>

            @auth

            @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="cs-login">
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
                Masuk
            </a>

            <a href="{{ route('register') }}" class="cs-register">
                Daftar
            </a>

            @endauth

        </div>
    </nav>

    <!-- KONTEN -->
    <main class="cs-main">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="cs-footer">

        <div class="cs-footer-content">

            <div>
                <div class="cs-footer-brand">
                    🌲 CAMPSITESALMA<span>.</span>
                </div>

                <p>
                    Campsite Salma merupakan platform pemesanan lokasi camping di Jatiluhur, Purwakarta yang membantu Anda menemukan area berkemah sesuai kebutuhan. Nikmati pengalaman berlibur di alam terbuka dengan proses pencarian dan reservasi yang lebih mudah.
                </p>

                <span class="cs-footer-pill">
                    📍 Jatiluhur, Purwakarta, Jawa Barat
                </span>
            </div>

            <div>
                <h5>Eksplorasi</h5>

                <a href="{{ route('user.beranda') }}">Beranda</a>
                <a href="{{ route('user.lokasi.index') }}">Lokasi Camping</a>

                @auth
                @if (auth()->user()->role === 'user')
                <a href="{{ route('user.pemesanan.index') }}">Pesanan Saya</a>
                <a href="{{ route('user.profil.index') }}">Profil Saya</a>
                @endif
                @endauth
            </div>

            <div>
                <h5>Bantuan</h5>
                <a href="{{ route('user.contact.index') }}">Hubungi Kami</a>
                <a href="https://wa.me/6287764545504" target="_blank">WhatsApp Admin</a>
                <a href="mailto:campsitesalma@gmail.com">Kirim Email</a>
            </div>

            <div>
                <h5>Jam Operasional</h5>

                <p>
                    Buka Setiap Hari<br>
                    <strong style="color:#fbf9f3;">07.00 – 21.00 WIB</strong>
                </p>

                <p style="font-size:12px;">
                    Reservasi online tersedia 24 jam melalui website.
                </p>
            </div>

        </div>

        <div class="cs-copyright">
            <span>&copy; {{ date('Y') }} Campsite Salma. Seluruh Hak Dilindungi.</span>
            <span>Purwakarta, Jawa Barat</span>
        </div>

    </footer>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('assetsUser/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        const csToggle = document.getElementById('csToggle');
        const csMenu = document.getElementById('csMenu');

        if (csToggle && csMenu) {
            csToggle.addEventListener('click', function() {
                csMenu.classList.toggle('show');

                const isOpen = csMenu.classList.contains('show');

                csToggle.setAttribute('aria-expanded', isOpen);
                csToggle.innerHTML = isOpen ? '&times;' : '☰';
            });
        }
    </script>

    @stack('scripts')

</body>

</html>