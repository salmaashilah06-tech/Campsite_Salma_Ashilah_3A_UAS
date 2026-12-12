@extends('layouts.user')

@section('title', 'Beranda')

@section('content')

<style>
    .campsite-home {
        font-family: Arial, sans-serif;
        color: #303A32;
        background: #F0EEE5;
        width: 100%;
        min-height: 100vh;
        overflow: hidden;
    }

    .campsite-home * {
        box-sizing: border-box;
    }

    .cs-hero {
        min-height: 620px;
        display: flex;
        align-items: center;
        padding: 90px 9%;
        background:
            linear-gradient(
                90deg,
                rgba(24, 39, 29, .82),
                rgba(24, 39, 29, .20)
            ),
            url('/images/campsite-hero.jpeg');
        background-size: cover;
        background-position: center 55%;
    }

    .cs-hero-content {
        max-width: 650px;
        color: white;
    }

    .cs-label {
        display: inline-block;
        color: #DDBE79;
        font-size: 12px;
        font-weight: bold;
        letter-spacing: 3px;
        margin-bottom: 20px;
    }

    .cs-hero h1 {
        font-size: clamp(42px, 6vw, 72px);
        line-height: 1.12;
        font-weight: 700;
        margin-bottom: 24px;
        color: #FFFFFF;
    }

    .cs-hero p {
        font-size: 16px;
        line-height: 1.9;
        color: #F2F1EA;
        max-width: 520px;
         margin-bottom: 32px;
    }
    
    .cs-button {
        display: inline-block;
        padding: 15px 28px;
        border-radius: 6px;
        background: #D4B36D;
        color: #263A2D;
        font-weight: bold;
        text-decoration: none;
        transition: .3s;
    }

    .cs-button:hover {
        background: #E8CB8A;
        color: #263A2D;
        transform: translateY(-3px);
    }
    .cs-intro {
        padding: 90px 9%;
        text-align: center;
        background: #F0EEE5;
    }

    .cs-section-label {
        color: #A68A4D;
        font-size: 11px;
        letter-spacing: 3px;
        font-weight: bold;
    }

    .cs-intro h2,
    .cs-gallery h2,
    .cs-experience h2 {
        font-size: 35px;
        color: #303A32;
        margin: 15px 0;
        font-weight: 700;
        line-height: 1.3;
    }

    .cs-intro p {
        max-width: 720px;
        margin: auto;
        color: #747A70;
        line-height: 1.9;
        font-size: 15px;
    }

    .cs-features {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        padding: 0 9% 90px;
        background: #F0EEE5;
    }

    .cs-feature {
        background: #E6E9DF;
        padding: 35px 25px;
        border-radius: 12px;
        text-align: center;
        border: 1px solid #DDE1D5;
        transition: .3s;
    }

    .cs-feature:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,.07);
    }

    .cs-feature-icon {
        font-size: 34px;
        margin-bottom: 17px;
    }

    .cs-feature h3 {
        font-size: 18px;
        margin-bottom: 12px;
        color: #354638;
    }

    .cs-feature p {
        font-size: 14px;
        line-height: 1.8;
        color: #747A70;
        margin: 0;
    }

    /* EXPERIENCE */
    .cs-experience {
        padding: 85px 9%;
        background: #E6E9DF;
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        gap: 60px;
    }

    .cs-experience img {
        width: 100%;
        height: 430px;
        object-fit: cover;
        object-position: center 55%;
        border-radius: 12px;
        display: block;
    }

    .cs-experience-text p {
        color: #747A70;
        font-size: 15px;
        line-height: 1.9;
        margin: 20px 0 28px;
    }

    .cs-gallery {
        padding: 90px 9%;
        text-align: center;
        background: #F0EEE5;
    }

    .cs-gallery-desc {
        color: #747A70;
        margin: 12px 0 38px;
        font-size: 15px;
        line-height: 1.8;
    }

    .cs-gallery-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 22px;
    }

    .cs-gallery-item {
        overflow: hidden;
        border-radius: 12px;
        height: 350px;
    }

    .cs-gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: .4s;
        display: block;
    }

    .cs-gallery-item:hover img {
        transform: scale(1.04);
    }

    /* CTA */
    .cs-cta {
        margin: 0 9% 90px;
        padding: 75px 25px;
        text-align: center;
        border-radius: 14px;
        background: #294735;
        color: white;
    }

    .cs-cta h2 {
        font-size: 34px;
        margin: 18px 0;
        color: #FFFFFF;
    }

    .cs-cta p {
        color: #E1E7DF;
        line-height: 1.9;
        margin-bottom: 30px;
    }

    @media(max-width: 768px) {

        .cs-hero {
            min-height: 500px;
            padding: 65px 7%;
            background-position: center;
        }

        .cs-intro {
            padding: 65px 7%;
        }

        .cs-intro h2,
        .cs-gallery h2 {
            font-size: 28px;
        }

        .cs-features {
            grid-template-columns: 1fr;
            padding: 0 7% 65px;
        }

        .cs-experience {
            grid-template-columns: 1fr;
            padding: 65px 7%;
            gap: 30px;
        }

        .cs-experience img {
            height: 320px;
        }

        .cs-gallery {
            padding: 65px 7%;
        }

        .cs-gallery-grid {
            grid-template-columns: 1fr;
        }

        .cs-gallery-item {
            height: 280px;
        }

        .cs-cta {
            margin: 0 5% 65px;
            padding: 55px 20px;
        }

        .cs-cta h2 {
            font-size: 27px;
        }
    }
</style>

<div class="campsite-home">

    {{-- HERO --}}
    <section class="cs-hero">
        <div class="cs-hero-content">

            <span class="cs-label">
                WELCOME TO CAMPSITE
            </span>

            <h1>
                Find Your Peace
                in Nature.
            </h1>

            <p>
                Temukan tempat camping terbaik untuk menikmati
                keindahan alam, merasakan ketenangan, dan
                menciptakan kenangan bersama orang tersayang.
            </p>

            <a href="{{ route('user.lokasi.index') }}"
               class="cs-button">
                Jelajahi Lokasi →
            </a>

        </div>
    </section>


    {{-- INTRO --}}
    <section class="cs-intro">

        <span class="cs-section-label">
            ABOUT CAMPSITE
        </span>

        <h2>Temukan Ketenangan di Alam</h2>

        <p>
            Campsite merupakan platform pemesanan lokasi camping
            yang membantu Anda menemukan tempat berkemah sesuai
            kebutuhan. Nikmati pengalaman berlibur di alam terbuka
            dengan proses pencarian dan reservasi yang lebih mudah.
        </p>

    </section>


    {{-- KEUNGGULAN --}}
    <section class="cs-features">

        <div class="cs-feature">
            <div class="cs-feature-icon">🌿</div>
            <h3>Suasana Alam</h3>
            <p>
                Temukan lokasi camping dengan pemandangan
                alam yang indah dan suasana menenangkan.
            </p>
        </div>

        <div class="cs-feature">
            <div class="cs-feature-icon">🏕️</div>
            <h3>Pilihan Lokasi</h3>
            <p>
                Jelajahi berbagai pilihan tempat camping
                sesuai kebutuhan dan keinginan Anda.
            </p>
        </div>

        <div class="cs-feature">
            <div class="cs-feature-icon">📅</div>
            <h3>Reservasi Mudah</h3>
            <p>
                Cari lokasi, lihat informasi, dan lakukan
                pemesanan melalui satu platform.
            </p>
        </div>

    </section>


    {{-- EXPERIENCE --}}
    <section class="cs-experience">

        <div>
            <img
                src="{{ asset('images/campsite-sunset.jpeg') }}"
                alt="Pemandangan danau saat matahari terbenam">
        </div>

        <div class="cs-experience-text">

            <span class="cs-section-label">
                EXPERIENCE THE NATURE
            </span>

            <h2>
                Lebih dari Sekadar Tempat Berkemah
            </h2>

            <p>
                Luangkan waktu sejenak dari kesibukan sehari-hari.
                Nikmati udara segar, pemandangan danau, serta
                suasana alam yang memberikan pengalaman berbeda
                bersama keluarga maupun teman.
            </p>

            <a href="{{ route('user.lokasi.index') }}"
               class="cs-button">
                Temukan Lokasi →
            </a>

        </div>

    </section>


    {{-- GALERI --}}
    <section class="cs-gallery">

        <span class="cs-section-label">
            CAMPING MOMENTS
        </span>

        <h2>Keindahan Alam Menanti Anda</h2>

        <p class="cs-gallery-desc">
            Nikmati suasana camping dan pemandangan alam
            yang menjadi bagian dari petualangan Anda.
        </p>

        <div class="cs-gallery-grid">

            <div class="cs-gallery-item">
                <img
                    src="{{ asset('images/campsite-hero.jpeg') }}"
                    alt="Penginapan camping di tepi danau">
            </div>

            <div class="cs-gallery-item">
                <img
                    src="{{ asset('images/campsite-sunset.jpeg') }}"
                    alt="Suasana matahari terbenam di area camping">
            </div>

        </div>

    </section>


    {{-- CTA --}}
    <section class="cs-cta">

        <span class="cs-section-label">
            YOUR NEXT ADVENTURE
        </span>

        <h2>Petualangan Alam Dimulai di Sini</h2>

        <p>
            Temukan lokasi camping favorit Anda dan
            rencanakan pengalaman berkemah berikutnya
            bersama Campsite.
        </p>

        <a href="{{ route('user.lokasi.index') }}"
           class="cs-button">
            Pesan Tempat Sekarang →
        </a>

    </section>

</div>

@endsection
