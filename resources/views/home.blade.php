@extends('layouts.user')

@section('title', 'Beranda')

@section('content')

<!-- HERO SECTION -->
<section class="home-hero">
    <div class="hero-overlay">
        <div class="hero-content">
            <span class="hero-label">WELCOME TO CAMPSITE</span>

            <h1>
                Temukan Petualangan<br>
                di Tengah Keindahan Alam
            </h1>

            <p>
                Nikmati pengalaman camping terbaik bersama keluarga,
                teman, dan orang-orang tersayang.
            </p>

            <a href="{{ route('user.lokasi.index') }}" class="hero-button">
                Jelajahi Lokasi
                <span>→</span>
            </a>
        </div>
    </div>
</section>

<!-- PENCARIAN -->
<section class="home-search">
    <div class="container">
        <div class="search-box">
            <div>
                <span class="search-icon">⌕</span>
                <h3>Temukan Tempat Camping Impianmu</h3>
                <p>Cari lokasi camping yang sesuai dengan keinginanmu.</p>
            </div>

            <form action="{{ route('user.lokasi.index') }}" method="GET">
                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama lokasi camping..."
                >
                <button type="submit">Cari Lokasi</button>
            </form>
        </div>
    </div>
</section>

<!-- KEUNGGULAN -->
<section class="home-benefits">
    <div class="container">
        <div class="benefit-item">
            <div class="benefit-icon">🏕️</div>
            <h4>Pilihan Lokasi</h4>
            <p>Banyak pilihan tempat camping menarik.</p>
        </div>

        <div class="benefit-item">
            <div class="benefit-icon">🌲</div>
            <h4>Suasana Alam</h4>
            <p>Nikmati suasana alam yang menyegarkan.</p>
        </div>

        <div class="benefit-item">
            <div class="benefit-icon">📅</div>
            <h4>Booking Mudah</h4>
            <p>Pesan tempat camping dengan praktis.</p>
        </div>
    </div>
</section>

<!-- REKOMENDASI LOKASI -->
<section class="home-location">
    <div class="container">

        <div class="section-heading">
            <span>EXPLORE CAMPSITE</span>
            <h2>Rekomendasi Lokasi Camping</h2>
            <p>Temukan tempat terbaik untuk pengalaman liburanmu.</p>
        </div>

        <div class="row g-4">

            @forelse ($locations as $location)

                <div class="col-md-6 col-lg-4">
                    <div class="location-card">

                        @if ($location->image)
                            <img
                                src="{{ asset('storage/' . $location->image) }}"
                                alt="{{ $location->name }}"
                            >
                        @else
                            <div class="location-no-image">
                                🏕️
                                <span>Foto lokasi belum tersedia</span>
                            </div>
                        @endif

                        <div class="location-body">

                            <span class="location-category">
                                {{ $location->category->name ?? 'Camping' }}
                            </span>

                            <h4>{{ $location->name }}</h4>

                            <p class="location-address">
                                📍 {{ $location->address }}
                            </p>

                            <p class="location-description">
                                {{ \Illuminate\Support\Str::limit($location->description, 90) }}
                            </p>

                            <div class="location-bottom">
                                <div>
                                    <small>Mulai dari</small>
                                    <h5>
                                        Rp{{ number_format($location->price_per_night, 0, ',', '.') }}
                                        <small>/ malam</small>
                                    </h5>
                                </div>

                                <a
                                    href="{{ route('user.lokasi.show', $location->id) }}"
                                    class="detail-button"
                                >
                                    Detail
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="empty-location">
                        <div>🏕️</div>
                        <h4>Belum Ada Lokasi Camping</h4>
                        <p>Lokasi camping akan ditampilkan di sini.</p>
                    </div>
                </div>

            @endforelse

        </div>

        <div class="text-center mt-5">
            <a href="{{ route('user.lokasi.index') }}" class="all-location-button">
                Lihat Semua Lokasi →
            </a>
        </div>

    </div>
</section>

<!-- AJAKAN BOOKING -->
<section class="home-cta">
    <div class="container">
        <h2>Waktunya Menjelajahi Alam!</h2>
        <p>
            Rencanakan petualanganmu dan temukan pengalaman camping
            yang tidak terlupakan bersama Campsite.
        </p>

        <a href="{{ route('user.lokasi.index') }}">
            Pesan Sekarang
        </a>
    </div>
</section>

@endsection

@push('styles')
<style>
    /* HERO */
    .home-hero {
        min-height: 570px;
        background:
            linear-gradient(90deg, rgba(12,35,22,.82), rgba(12,35,22,.15)),
            url('https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1800&q=85');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
    }

    .hero-overlay {
        width: 100%;
        padding: 80px 8%;
    }

    .hero-content {
        max-width: 680px;
        color: white;
    }

    .hero-label {
        color: #f3c76c;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 3px;
    }

    .hero-content h1 {
        font-size: clamp(35px, 5vw, 58px);
        font-weight: 800;
        line-height: 1.2;
        margin: 20px 0;
    }

    .hero-content p {
        font-size: 16px;
        line-height: 1.8;
        max-width: 550px;
        color: #edf2ed;
    }

    .hero-button {
        display: inline-block;
        margin-top: 20px;
        background: #d99b32;
        color: white;
        padding: 14px 25px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: .3s;
    }

    .hero-button:hover {
        background: #bd8121;
        color: white;
        transform: translateY(-3px);
    }

    .hero-button span {
        margin-left: 10px;
    }

    /* SEARCH */
    .home-search {
        position: relative;
        margin-top: -45px;
        z-index: 2;
    }

    .search-box {
        background: white;
        padding: 28px 35px;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0,0,0,.1);
    }

    .search-icon {
        float: left;
        font-size: 30px;
        color: #245b3b;
        margin-right: 12px;
    }

    .search-box h3 {
        font-size: 20px;
        font-weight: 700;
        color: #245b3b;
        margin-bottom: 5px;
    }

    .search-box p {
        color: #777;
        font-size: 13px;
    }

    .search-box form {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .search-box input {
        flex: 1;
        min-width: 0;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 13px;
    }

    .search-box button {
        border: 0;
        background: #245b3b;
        color: white;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 600;
    }

    /* BENEFITS */
    .home-benefits {
        padding: 65px 0 35px;
    }

    .home-benefits .container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .benefit-item {
        text-align: center;
        padding: 25px 15px;
    }

    .benefit-icon {
        font-size: 35px;
        margin-bottom: 12px;
    }

    .benefit-item h4 {
        color: #245b3b;
        font-size: 17px;
        font-weight: 700;
    }

    .benefit-item p {
        color: #777;
        font-size: 13px;
    }

    /* LOCATION */
    .home-location {
        padding: 65px 0;
        background: #eef2eb;
    }

    .section-heading {
        text-align: center;
        margin-bottom: 40px;
    }

    .section-heading span {
        color: #d99b32;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .section-heading h2 {
        color: #245b3b;
        font-size: 30px;
        font-weight: 800;
        margin: 12px 0;
    }

    .section-heading p {
        color: #777;
        font-size: 14px;
    }

    .location-card {
        height: 100%;
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,.06);
        transition: .3s;
    }

    .location-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0,0,0,.12);
    }

    .location-card > img {
        width: 100%;
        height: 220px;
        object-fit: cover;
    }

    .location-no-image {
        height: 220px;
        background: #dfe9dc;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        color: #245b3b;
    }

    .location-no-image span {
        font-size: 12px;
        margin-top: 8px;
    }

    .location-body {
        padding: 22px;
    }

    .location-category {
        display: inline-block;
        background: #eaf1e9;
        color: #245b3b;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .location-body h4 {
        color: #245b3b;
        font-size: 18px;
        font-weight: 700;
        margin-top: 14px;
    }

    .location-address {
        color: #777;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .location-description {
        color: #777;
        font-size: 13px;
        min-height: 40px;
    }

    .location-bottom {
        border-top: 1px solid #eee;
        padding-top: 15px;
        margin-top: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }

    .location-bottom small {
        color: #888;
        font-size: 11px;
    }

    .location-bottom h5 {
        color: #d99b32;
        font-size: 16px;
        font-weight: 700;
        margin: 5px 0 0;
    }

    .location-bottom h5 small {
        font-weight: 400;
    }

    .detail-button {
        background: #245b3b;
        color: white;
        padding: 9px 17px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 12px;
    }

    .detail-button:hover {
        background: #183e29;
        color: white;
    }

    .empty-location {
        text-align: center;
        background: white;
        padding: 50px 20px;
        border-radius: 12px;
    }

    .empty-location div {
        font-size: 45px;
    }

    .empty-location h4 {
        color: #245b3b;
        font-weight: 700;
        margin-top: 12px;
    }

    .empty-location p {
        color: #777;
    }

    .all-location-button {
        display: inline-block;
        background: transparent;
        border: 2px solid #245b3b;
        color: #245b3b;
        padding: 12px 25px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }

    .all-location-button:hover {
        background: #245b3b;
        color: white;
    }

    /* CTA */
    .home-cta {
        background: #245b3b;
        color: white;
        text-align: center;
        padding: 70px 20px;
    }

    .home-cta h2 {
        font-weight: 800;
        font-size: 30px;
    }

    .home-cta p {
        max-width: 600px;
        margin: 15px auto 25px;
        color: #e0e9e1;
        font-size: 14px;
        line-height: 1.8;
    }

    .home-cta a {
        display: inline-block;
        background: #d99b32;
        color: white;
        padding: 13px 25px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }

    @media(max-width: 768px) {
        .home-hero {
            min-height: 480px;
        }

        .hero-overlay {
            padding: 60px 7%;
        }

        .search-box {
            padding: 22px;
        }

        .search-box form {
            flex-direction: column;
        }

        .home-benefits .container {
            grid-template-columns: 1fr;
            gap: 5px;
        }

        .benefit-item {
            padding: 15px;
        }

        .section-heading h2 {
            font-size: 24px;
        }

        .home-location {
            padding: 45px 0;
        }
    }
</style>
@endpush
