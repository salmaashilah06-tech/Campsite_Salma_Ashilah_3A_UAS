@extends('layouts.user')

@section('title', 'Login')

@section('content')
<style>
    .login-page {
        min-height: 540px;
        background: #f8f9f3;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 55px 20px;
    }

    .login-card {
        width: 100%;
        max-width: 440px;
        background: #ffffff;
        padding: 38px;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    .login-title {
        color: #0f4c3a;
        font-size: 30px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 8px;
    }

    .login-subtitle {
        color: #777;
        text-align: center;
        margin-bottom: 28px;
    }

    .login-card .form-label {
        color: #2d2d2d;
        font-weight: 600;
    }

    .login-card .form-control {
        padding: 12px 14px;
        border: 1px solid #dddddd;
        border-radius: 8px;
    }

    .login-card .form-control:focus {
        border-color: #0f4c3a;
        box-shadow: 0 0 0 3px rgba(15, 76, 58, 0.12);
    }

    .btn-login {
        width: 100%;
        padding: 12px;
        background: #0f4c3a;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-login:hover {
        background: #0a382b;
        color: white;
    }

    .login-register {
        text-align: center;
        margin-top: 22px;
        color: #555;
    }

    .login-register a {
        color: #0f4c3a;
        font-weight: 700;
        text-decoration: none;
    }

    .login-register a:hover {
        color: #d99b24;
    }

    @media (max-width: 480px) {
        .login-card {
            padding: 26px 20px;
        }
    }
</style>

<div class="login-page">
    <div class="login-card">

        <h2 class="login-title">Selamat Datang!</h2>

        <p class="login-subtitle">
            Silakan masuk ke akun Campsite Anda
        </p>

        @if (session('sukses'))
        <div class="alert alert-success">
            {{ session('sukses') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('login.proses') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email Anda"
                    autocomplete="email"
                    required>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required>
            </div>

            <button type="submit" class="btn-login">
                Masuk
            </button>
        </form>

        <div class="login-register">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>

    </div>
</div>
@endsection