<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Campsite')</title>
    <link rel="stylesheet" href="{{ asset('assetsUser/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/css/style.css') }}">
    <style>
        body {
            background: #f5f7f4;
        }

        .cs-nav {
            background: #245b3b;
            padding: 14px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .cs-nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 18px;
        }

        .cs-nav .cs-brand {
            font-weight: 700;
            font-size: 20px;
            margin-left: 0;
        }

        .cs-nav form {
            display: inline;
            margin-left: 18px;
        }

        .cs-nav button {
            background: none;
            border: 1px solid #fff;
            color: #fff;
            border-radius: 6px;
            padding: 4px 12px;
            cursor: pointer;
        }

        .cs-wrap {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .cs-title {
            text-align: center;
            color: #245b3b;
        }

        .cs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .cs-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
            overflow: hidden;
        }

        .cs-card .cs-body {
            padding: 20px;
        }

        .cs-card img {
            width: 100%;
            height: 170px;
            object-fit: cover;
            display: block;
        }

        .cs-noimg {
            height: 170px;
            background: #e5e9e5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
        }

        .cs-harga {
            font-weight: 700;
            color: #d28b19;
        }

        .cs-btn {
            display: inline-block;
            background: #245b3b;
            color: #fff;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            border: 0;
            cursor: pointer;
        }

        .cs-btn-abu {
            background: #e5e9e5;
            color: #333;
        }

        .cs-search {
            display: flex;
            gap: 10px;
            max-width: 600px;
            margin: 20px auto 0;
        }

        .cs-search input,
        .cs-search select {
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
        }

        .cs-search input {
            flex: 1;
        }

        .cs-box {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }
    </style>
    @stack('styles')
</head>

<body>

    <nav class="cs-nav">
        <a href="{{ route('user.beranda') }}" class="cs-brand">CAMPSITE</a>
        <div>
            <a href="{{ route('user.beranda') }}">Beranda</a>
            <a href="{{ route('user.lokasi.index') }}">Lokasi</a>
            <a href="{{ route('user.contact.index') }}">Kontak</a>

            @auth
            <a href="{{ route('user.pemesanan.index') }}">Pesanan Saya</a>
            <a href="{{ route('user.checkin.index') }}">Check-in</a>
            <a href="{{ route('user.checkout.index') }}">Check-out</a>
            @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}">Admin</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout ({{ auth()->user()->name }})</button>
            </form>
            @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </nav>

    @yield('content')

    <script src="{{ asset('assetsUser/bootstrap/js/bootstrap.min.js') }}"></script>
    @stack('scripts')
</body>

</html>