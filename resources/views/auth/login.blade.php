@extends('layouts.user')

@section('title', 'Login')

@push('styles')
<style>
    .auth-page {
        min-height: calc(100vh - 160px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 45px 20px;
    }

    /* Kartu Split Layout (Menyatu dengan tema krem & hijau pinus) */
    .auth-split-card {
        width: 100%;
        max-width: 880px;
        display: grid;
        grid-template-columns: 0.95fr 1.15fr;
        background: #fbf9f3;
        border: 1px solid #e0d9c8;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 12px 32px rgba(30, 66, 47, 0.07);
    }

    /* Sisi Kiri: Panel Suasana Outdoor */
    .auth-visual {
        position: relative;
        background-color: #1e422f;
        background-image: linear-gradient(
            180deg,
            rgba(19, 43, 30, 0.72) 0%,
            rgba(19, 43, 30, 0.92) 100%
        ), url("{{ asset('assetsUser/img/bg/home-bg.jpg') }}");
        background-size: cover;
        background-position: center;
        color: #fbf9f3;
        padding: 42px 34px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .auth-visual-badge {
        display: inline-block;
        width: fit-content;
        background: rgba(251, 249, 243, 0.14);
        border: 1px solid rgba(251, 249, 243, 0.22);
        color: #f3d08a;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.6px;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 7px;
        margin-bottom: 18px;
    }

    .auth-visual h3 {
        font-size: 25px;
        font-weight: 800;
        line-height: 1.3;
        color: #fbf9f3;
        margin: 0 0 14px;
    }

    .auth-visual p {
        color: #dce3da;
        font-size: 13.5px;
        line-height: 1.8;
        margin: 0;
    }

    .auth-visual-footer {
        margin-top: 32px;
        padding-top: 18px;
        border-top: 1px solid rgba(251, 249, 243, 0.16);
        font-size: 12.5px;
        color: #c5cdc2;
    }

    /* Sisi Kanan: Form Login Krem Gading */
    .auth-form-side {
        padding: 44px 40px;
        background: #fbf9f3;
    }

    .auth-header {
        margin-bottom: 28px;
    }

    .auth-header h2 {
        color: #1e422f;
        font-size: 26px;
        font-weight: 800;
        margin: 0 0 6px;
        letter-spacing: -0.02em;
    }

    .auth-header p {
        color: #66635b;
        font-size: 13.5px;
        margin: 0;
    }

    .auth-group {
        margin-bottom: 18px;
    }

    .auth-label {
        display: block;
        color: #262522;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .auth-input {
        width: 100%;
        padding: 12px 15px;
        background-color: #f3f0e6 !important;
        border: 1px solid #d8d0be !important;
        border-radius: 10px;
        color: #262522 !important;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: all 0.2s ease;
    }

    .auth-input:focus {
        background-color: #ffffff !important;
        border-color: #1e422f !important;
        box-shadow: 0 0 0 3px rgba(30, 66, 47, 0.12);
    }

    /* Menghilangkan warna biru bawaan browser saat autofill email/password */
    .auth-input:-webkit-autofill,
    .auth-input:-webkit-autofill:hover,
    .auth-input:-webkit-autofill:focus {
        -webkit-box-shadow: 0 0 0 1000px #efeadd inset !important;
        -webkit-text-fill-color: #262522 !important;
        border: 1px solid #d8d0be !important;
        transition: background-color 5000s ease-in-out 0s;
    }

    .auth-alert {
        background: #f9e6e1;
        border: 1px solid #e5b7ab;
        color: #9e3820;
        padding: 11px 14px;
        border-radius: 9px;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .auth-submit {
        width: 100%;
        padding: 13px 20px;
        background: #1e422f;
        color: #fbf9f3;
        border: none;
        border-radius: 10px;
        font-family: inherit;
        font-size: 14.5px;
        font-weight: 700;
        cursor: pointer;
        margin-top: 6px;
        transition: all 0.2s ease;
    }

    .auth-submit:hover {
        background: #132b1e;
        transform: translateY(-1px);
    }

    .auth-bottom {
        text-align: center;
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #e6dfd1;
        color: #66635b;
        font-size: 13.5px;
    }

    .auth-bottom a {
        color: #1e422f;
        font-weight: 700;
        text-decoration: none;
        border-bottom: 1px dashed #1e422f;
    }

    .auth-bottom a:hover {
        color: #c25438;
        border-bottom-color: #c25438;
    }

    @media (max-width: 768px) {
        .auth-split-card {
            grid-template-columns: 1fr;
            max-width: 440px;
        }
        .auth-visual {
            padding: 28px 24px;
        }
        .auth-visual-footer {
            display: none;
        }
        .auth-form-side {
            padding: 32px 24px;
        }
    }
</style>
@endpush

@section('content')
<div class="auth-page">
    <div class="auth-split-card">

        {{-- Sisi Kiri --}}
        <div class="auth-visual">
            <div>
                <span class="auth-visual-badge">Campsite Salma</span>
                <h3>Mulai Petualangan Alam Anda.</h3>
                <p>
                    Masuk ke akun Anda untuk memesan area camping favorit,
                    mengatur jadwal kunjungan, dan memantau status reservasi dengan mudah.
                </p>
            </div>

            <div class="auth-visual-footer">
                🌲 Jatiluhur, Purwakarta · Jawa Barat
            </div>
        </div>

        {{-- Sisi Kanan (Form) --}}
        <div class="auth-form-side">
            <div class="auth-header">
                <h2>Selamat Datang!</h2>
                <p>Silakan masuk ke akun Campsite Anda</p>
            </div>

            @if(session('error'))
                <div class="auth-alert">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="auth-alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.proses') }}">
                @csrf

                <div class="auth-group">
                    <label for="email" class="auth-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="auth-input" placeholder="nama@email.com" required autofocus>
                </div>

                <div class="auth-group">
                    <label for="password" class="auth-label">Password</label>
                    <input type="password" id="password" name="password"
                        class="auth-input" placeholder="Masukkan password Anda" required>
                </div>

                <button type="submit" class="auth-submit">Masuk</button>
            </form>

            <div class="auth-bottom">
                Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>
        </div>

    </div>
</div>
@endsection