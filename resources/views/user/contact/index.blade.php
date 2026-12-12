@extends('layouts.user')

@section('title', 'Kontak Kami')

@push('styles')
<style>
    .kontak-page {
        padding: 45px 20px 60px;
    }

    .kontak-container {
        max-width: 980px;
        margin: auto;
    }

    /* Header Atas (Sama persis dengan halaman Login) */
    .kontak-heading {
        margin-bottom: 34px;
        padding-bottom: 22px;
        border-bottom: 1px solid #e0d9c8;
    }

    .kontak-badge {
        display: inline-block;
        background: #dce4d6;
        color: #1e422f;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 6px;
        margin-bottom: 10px;
    }

    .kontak-heading h2 {
        color: #1e422f;
        font-size: 32px;
        font-weight: 800;
        margin: 4px 0 10px;
        letter-spacing: -0.02em;
    }

    .kontak-heading p {
        color: #66635b;
        font-size: 14.5px;
        line-height: 1.8;
        max-width: 620px;
        margin: 0;
    }

    /* Kartu Split-Layout (Konsisten 100% dengan Login) */
    .kontak-card-split {
        display: grid;
        grid-template-columns: 0.9fr 1.4fr;
        background: #fbf9f3;
        border: 1px solid #e0d9c8;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(30, 66, 47, 0.05);
    }

    /* Sisi Kiri: Panel Hijau Pinus Solid */
    .kontak-intro {
        background: #1e422f;
        color: #fbf9f3;
        padding: 38px 32px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .kontak-intro h3 {
        font-size: 24px;
        font-weight: 700;
        line-height: 1.35;
        color: #fbf9f3;
        margin: 0 0 16px;
    }

    .kontak-intro p {
        color: #d6e0d4;
        font-size: 14px;
        line-height: 1.85;
        margin: 0 0 24px;
    }

    .kontak-wa-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #e5b354;
        color: #182b20 !important;
        font-weight: 700;
        font-size: 13.5px;
        padding: 12px 22px;
        border-radius: 9px;
        text-decoration: none !important;
        transition: 0.2s;
        width: fit-content;
    }

    .kontak-wa-btn:hover {
        background: #fbf9f3;
        color: #1e422f !important;
    }

    .kontak-intro-note {
        margin-top: 32px;
        padding-top: 18px;
        border-top: 1px solid rgba(251, 249, 243, 0.16);
        color: #c5d3c2;
        font-size: 13px;
        line-height: 1.7;
    }

    /* Sisi Kanan: Informasi Kontak Krem Gading */
    .kontak-info {
        background: #fbf9f3;
        padding: 38px 36px;
    }

    .kontak-info h3 {
        color: #1e422f;
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 22px;
    }

    .kontak-item {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 14px 0;
    }

    .kontak-item:not(:last-child) {
        border-bottom: 1px solid #e6dfd1;
    }

    .kontak-item-label {
        width: 145px;
        flex-shrink: 0;
        color: #5e5b54;
        font-size: 13px;
        font-weight: 600;
        padding-top: 2px;
    }

    .kontak-item-value {
        color: #262522;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .kontak-item-value a {
        color: #1e422f;
        text-decoration: none;
        border-bottom: 1px dashed #1e422f;
        transition: 0.2s;
    }

    .kontak-item-value a:hover {
        color: #c25438;
        border-bottom-color: #c25438;
    }

    /* Section Media Sosial */
    .kontak-social {
        margin-top: 24px;
        background: #fbf9f3;
        border: 1px solid #e0d9c8;
        border-radius: 18px;
        padding: 26px 34px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        box-shadow: 0 8px 24px rgba(30, 66, 47, 0.04);
    }

    .kontak-social-text h3 {
        color: #1e422f;
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .kontak-social-text p {
        color: #66635b;
        font-size: 13.5px;
        margin: 0;
    }

    .kontak-social-links {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .kontak-social-links a {
        display: inline-block;
        color: #1e422f !important;
        background: #f3f0e6;
        border: 1px solid #dcd5c5;
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: 0.2s;
    }

    .kontak-social-links a:hover {
        background: #1e422f;
        border-color: #1e422f;
        color: #fbf9f3 !important;
    }

    .kontak-footer-note {
        text-align: center;
        color: #787368;
        font-size: 13px;
        margin-top: 32px;
        line-height: 1.8;
    }

    @media (max-width: 768px) {
        .kontak-page {
            padding: 30px 15px 45px;
        }

        .kontak-card-split {
            grid-template-columns: 1fr;
        }

        .kontak-heading h2 {
            font-size: 26px;
        }

        .kontak-intro,
        .kontak-info {
            padding: 26px 22px;
        }

        .kontak-item {
            flex-direction: column;
            gap: 4px;
            padding: 12px 0;
        }

        .kontak-item-label {
            width: 100%;
            font-size: 12px;
        }

        .kontak-social {
            padding: 24px 22px;
        }
    }
</style>
@endpush

@section('content')

<div class="kontak-page">
    <div class="kontak-container">

        <div class="kontak-heading">
            <span class="kontak-badge">Campsite Salma</span>
            <h2>Kontak Kami</h2>
            <p>
                Ingin mengetahui lebih lanjut tentang tempat camping
                kami? Silakan hubungi Campsite Salma untuk mendapatkan
                informasi mengenai lokasi, fasilitas, dan reservasi.
            </p>
        </div>

        <div class="kontak-card-split">

            {{-- Bagian Perkenalan --}}
            <div class="kontak-intro">
                <div>
                    <h3>Kami Siap Membantu Anda</h3>
                    <p>
                        Punya pertanyaan sebelum berkunjung?
                        Jangan ragu untuk menghubungi kami.
                        Kami siap membantu memberikan informasi
                        yang Anda butuhkan.
                    </p>

                    <a href="https://wa.me/6287764545504" target="_blank" class="kontak-wa-btn">
                        Chat via WhatsApp
                    </a>
                </div>

                <div class="kontak-intro-note">
                    Temukan informasi dan rencanakan pengalaman
                    camping Anda bersama Campsite Salma.
                </div>
            </div>

            {{-- Informasi Kontak --}}
            <div class="kontak-info">
                <h3>Informasi Kontak</h3>

                <div class="kontak-item">
                    <div class="kontak-item-label">Nama Tempat</div>
                    <div class="kontak-item-value">
                        Campsite Salma
                    </div>
                </div>

                <div class="kontak-item">
                    <div class="kontak-item-label">Alamat</div>
                    <div class="kontak-item-value">
                        Jatiluhur, Purwakarta, Jawa Barat
                    </div>
                </div>

                <div class="kontak-item">
                    <div class="kontak-item-label">Email</div>
                    <div class="kontak-item-value">
                        <a href="mailto:campsitesalma@gmail.com">
                            campsitesalma@gmail.com
                        </a>
                    </div>
                </div>

                <div class="kontak-item">
                    <div class="kontak-item-label">Telepon / WA</div>
                    <div class="kontak-item-value">
                        <a href="https://wa.me/6287764545504" target="_blank">
                            0877-6454-5504
                        </a>
                    </div>
                </div>

                <div class="kontak-item">
                    <div class="kontak-item-label">Jam Operasional</div>
                    <div class="kontak-item-value">
                        Setiap hari, 07.00–21.00 WIB
                    </div>
                </div>
            </div>

        </div>

        {{-- Media Sosial --}}
        <div class="kontak-social">
            <div class="kontak-social-text">
                <h3>Media Sosial</h3>
                <p>
                    Ikuti informasi terbaru dan suasana camping di Campsite Salma.
                </p>
            </div>

            <div class="kontak-social-links">
                <a href="https://www.instagram.com/" target="_blank">
                    Instagram
                </a>

                <a href="https://www.youtube.com/" target="_blank">
                    YouTube
                </a>
            </div>
        </div>

        <div class="kontak-footer-note">
            Campsite Salma · Jatiluhur, Purwakarta, Jawa Barat
            <br>
            Terima kasih telah mengunjungi website kami.
        </div>

    </div>
</div>

@endsection