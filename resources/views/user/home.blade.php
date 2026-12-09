@extends('layouts.user')

@section('title', 'Beranda')

@section('content')

<style>
    .campsite-home {
        font-family: Arial, sans-serif;
        color: #343C35;
        background: #F7F5EF;
    }

    .campsite-hero {
        min-height: 570px;
        display: flex;
        align-items: center;
        padding: 80px 8%;
        background:
            linear-gradient(90deg, rgba(30, 43, 34, .78), rgba(30, 43, 34, .08)),
            url('https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1800&q=85');
        background-size: cover;
        background-position: center;
    }

    .hero-content {
        max-width: 650px;
        color: white;
    }

    .hero-tag {
        display: inline-block;
        font-size: 12px;
        letter-spacing: 3px;
        font-weight: 700;
        color: #E6C77A;
        margin-bottom: 22px;
    }

    .hero-content h1 {
        font-size: clamp(40px, 6vw, 68px);
        font-weight: 700;
        line-height: 1.12;
        margin-bottom: 22px;
    }

    .hero-content p {
        font-size: 16px;
        line-height: 1.8;
        max-width: 520px;
        color: #F2F2ED;
        margin-bottom: 32px;
    }

    .btn-explore {
        display: inline-block;
        background: #657C63;
        color: white;
        padding: 14px 28px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
        transition: .3s;
    }

    .btn-explore:hover {
        background: #52664F;
        color: white;
        transform: translateY(-2px);
    }

    .intro-section {
        padding: 85px 8%;
        text-align: center;
        background: #F7F5EF;
    }

    .section-label {
        color: #A68A4D;
        letter-spacing: 3px;
        font-size: 11px;
        font-weight: 700;
    }

    .intro-section h2,
    .location-section h2 {
        color: #343C35;
        font-size: 34px;
        font-weight: 700;
        margin: 14px 0;
    }

    .intro-section p {
        max-width: 650px;
        margin: auto;
        color: #747A70;
        line-height: 1.8;
    }

    .location-section {
        padding: 70px 8%;
        background: #FFFFFF;
    }

    .location-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 35px;
    }

    .location-heading p {
        color: #777D73;
        margin: 0;
    }

    .location-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .location-card {
        background: #F7F5EF;
        border-radius: 10px;
        overflow: hidden;
        transition: .3s;
    }

    .location-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,.08);
    }

    .location-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        display: block;
    }

    .location-info {
        padding: 22px;
    }

    .location-info h3 {
        font-size: 19px;
        font-weight: 700;
        color: #343C35;
        margin-bottom: 10px;
    }

    .location-info p {
        color: #777D73;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 18px;
    }

    .btn-location {
        display: inline-block;
        color: #657C63;
        font-weight: 700;
        text-decoration: none;
        font-size: 14px;
    }

    .btn-location:hover {
        color: #A68A4D;
    }

    .cta-section {
        margin: 65px 8%;
        padding: 65px 25px;
        border-radius: 12px;
        text-align: center;
        background: #E9EDE4;
    }

    .cta-section h2 {
        font-size: 32px;
        color: #343C35;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .cta-section p {
        color: #747A70;
        margin-bottom: 25px;
    }

    @media (max-width: 768px) {
        .campsite-hero {
            min-height: 480px;
            padding: 55px 7%;
        }

        .location-grid {
            grid-template-columns: 1fr;
        }

        .location-heading {
            display: block;
        }

        .intro-section,
        .location-section {
            padding: 55px 7%;
        }

        .cta-section {
            margin: 40px 5%;
        }
    }
</style>

<div class="campsite-home">

    {{-- HERO --}}
    <section class="campsite-hero">
        <div class="hero-content">

            <span class="hero-tag">
                DISCOVER THE BEAUTY OF NATURE
            </span>

            <h1>
                Find Your Escape<br>
                in Nature.
            </h1>

            <p>
                Temukan tempat camping terbaik untuk beristirahat,
                menikmati keindahan alam, dan menciptakan kenangan
                bersama orang-orang tersayang.
            </p>

            <a href="{{ route('user.lokasi.index') }}"
               class="btn-explore">
                Jelajahi Lokasi →
            </a>

        </div>
    </section>

    {{-- INTRO --}}
    <section class="intro-section">

        <span class="section-label">ABOUT CAMPSITE</span>

        <h2>Lebih Dekat dengan Alam</h2>

        <p>
            Campsite hadir untuk membantu Anda menemukan
            tempat camping yang sesuai dengan keinginan.
            Nikmati suasana alam, udara segar, dan pengalaman
            berkemah yang lebih mudah melalui layanan reservasi kami.
        </p>

    </section>

    {{-- PILIHAN LOKASI --}}
    <section class="location-section">

        <div class="location-heading">
            <div>
                <span class="section-label">EXPLORE DESTINATION</span>
                <h2>Temukan Lokasi Camping</h2>
                <p>Pilih tempat terbaik untuk petualangan Anda berikutnya.</p>
            </div>

            <a href="{{ route('user.lokasi.index') }}"
               class="btn-location">
                Lihat Semua Lokasi →
            </a>
        </div>

        <div class="location-grid">

            <div class="location-card">
                <img
                    src="https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=800&q=85"
                    alt="Suasana camping di alam">

                <div class="location-info">
                    <h3>Camping di Alam Terbuka</h3>
                    <p>
                        Nikmati suasana berkemah dengan pemandangan
                        alam yang menenangkan.
                    </p>
                    <a href="{{ route('user.lokasi.index') }}"
                       class="btn-location">
                        Jelajahi Lokasi →
                    </a>
                </div>
            </div>

            <div class="location-card">
                <img
                    src="https://images.unsplash.com/photo-1449158743715-0a90ebb6d2d8?auto=format&fit=crop&w=800&q=85"
                    alt="Pemandangan hutan">

                <div class="location-info">
                    <h3>Suasana Hutan</h3>
                    <p>
                        Rasakan ketenangan dan kesegaran udara
                        di tengah lingkungan alam.
                    </p>
                    <a href="{{ route('user.lokasi.index') }}"
                       class="btn-location">
                        Jelajahi Lokasi →
                    </a>
                </div>
            </div>

            <div class="location-card">
                <img
                    src="https://images.unsplash.com/photo-1504851149312-7a075b496cc7?auto=format&fit=crop&w=800&q=85"
                    alt="Pemandangan perkemahan">

                <div class="location-info">
                    <h3>Petualangan Camping</h3>
                    <p>
                        Ciptakan pengalaman baru bersama keluarga
                        maupun teman-teman.
                    </p>
                    <a href="{{ route('user.lokasi.index') }}"
                       class="btn-location">
                        Jelajahi Lokasi →
                    </a>
                </div>
            </div>

        </div>

    </section>

    {{-- CTA --}}
    <section class="cta-section">

        <span class="section-label">YOUR NEXT ADVENTURE</span>

        <h2>Waktunya Menjelajahi Alam!</h2>

        <p>
            Temukan lokasi camping favorit dan mulai
            rencanakan petualangan Anda bersama Campsite.
        </p>

        <a href="{{ route('user.lokasi.index') }}"
           class="btn-explore">
            Pesan Tempat Sekarang →
        </a>

    </section>

</div>

@endsection
