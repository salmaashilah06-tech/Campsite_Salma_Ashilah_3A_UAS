@extends('layouts.user')

@section('title', 'Lokasi Camping')

@section('content')
<div class="lokasi-page">

    <div class="lokasi-header">
        <span class="header-label">JELAJAHI ALAM</span>
        <h1>Temukan Lokasi Camping Terbaik</h1>
        <p>Pilih tempat camping favoritmu dan nikmati pengalaman liburan bersama alam.</p>
    </div>

    {{-- Form pencarian --}}
    <div class="pencarian-box">
        <form action="{{ route('user.lokasi.cari') }}" method="GET">
            <input
                type="text"
                name="keyword"
                value="{{ request('keyword') }}"
                placeholder="Cari nama lokasi camping..."
            >
            <button type="submit">Cari Lokasi</button>
        </form>
    </div>

    {{-- Daftar lokasi --}}
    <div class="daftar-header">
        <div>
            <h2>Pilihan Lokasi Camping</h2>
            <p>Temukan tempat terbaik untuk petualanganmu.</p>
        </div>
        <span class="jumlah-lokasi">
            {{ $locations->count() }} Lokasi
        </span>
    </div>

    <div class="lokasi-grid">

        @forelse ($locations as $lokasi)
            <div class="lokasi-card">

                {{-- Foto lokasi --}}
                <div class="lokasi-image">
                    @if ($lokasi->image)
                        <img
                            src="{{ asset('storage/' . $lokasi->image) }}"
                            alt="{{ $lokasi->name }}"
                        >
                    @else
                        <div class="image-placeholder">
                            <span>🏕️</span>
                            <p>Foto lokasi belum tersedia</p>
                        </div>
                    @endif
                </div>

                {{-- Informasi lokasi --}}
                <div class="lokasi-content">

                    <span class="kategori">
                        {{ $lokasi->category->name ?? 'Camping' }}
                    </span>

                    <h3>{{ $lokasi->name }}</h3>

                    <p class="alamat">
                        📍 {{ $lokasi->address }}
                    </p>

                    <p class="deskripsi">
                        {{ \Illuminate\Support\Str::limit($lokasi->description, 100) }}
                    </p>

                    <div class="lokasi-info">
                        👥 Kapasitas {{ $lokasi->capacity }} orang
                    </div>

                    <div class="lokasi-footer">
                        <div class="harga">
                            <small>Mulai dari</small>
                            <strong>
                                Rp {{ number_format($lokasi->price_per_night, 0, ',', '.') }}
                            </strong>
                            <small>/ malam</small>
                        </div>

                        <a
                            href="{{ route('user.lokasi.show', $lokasi->id) }}"
                            class="btn-detail"
                        >
                            Lihat Detail
                        </a>
                    </div>

                </div>
            </div>

        @empty
            <div class="lokasi-kosong">
                <div>🏕️</div>
                <h3>Lokasi Belum Ditemukan</h3>
                <p>Belum ada lokasi camping yang tersedia atau sesuai pencarianmu.</p>
                <a href="{{ route('user.lokasi.index') }}">
                    Lihat Semua Lokasi
                </a>
            </div>
        @endforelse

    </div>
</div>
@endsection

@push('styles')
<style>
    .lokasi-page {
        max-width: 1150px;
        margin: auto;
        padding: 45px 20px 70px;
    }

    .lokasi-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .header-label {
        display: inline-block;
        color: #d99b32;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
        margin-bottom: 12px;
    }

    .lokasi-header h1 {
        color: #245b3b;
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .lokasi-header p {
        color: #6b7280;
        font-size: 15px;
    }

    .pencarian-box {
        max-width: 650px;
        margin: 0 auto 45px;
    }

    .pencarian-box form {
        display: flex;
        gap: 10px;
        background: #fff;
        padding: 10px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.07);
    }

    .pencarian-box input {
        flex: 1;
        min-width: 0;
        border: none;
        outline: none;
        padding: 10px;
        font-size: 14px;
    }

    .pencarian-box button {
        background: #245b3b;
        color: #fff;
        border: none;
        padding: 11px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .pencarian-box button:hover,
    .btn-detail:hover {
        background: #183e29;
        color: #fff;
    }

    .daftar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .daftar-header h2 {
        color: #245b3b;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .daftar-header p {
        color: #777;
        font-size: 14px;
        margin: 0;
    }

    .jumlah-lokasi {
        background: #e8f0e9;
        color: #245b3b;
        padding: 8px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .lokasi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 25px;
    }

    .lokasi-card {
        background: #fff;
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(0,0,0,.07);
        transition: transform .2s, box-shadow .2s;
    }

    .lokasi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,.12);
    }

    .lokasi-image {
        height: 190px;
        overflow: hidden;
    }

    .lokasi-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .image-placeholder {
        height: 100%;
        background: #e8eee8;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #66806b;
    }

    .image-placeholder span {
        font-size: 40px;
    }

    .image-placeholder p {
        font-size: 12px;
        margin-top: 8px;
    }

    .lokasi-content {
        padding: 20px;
    }

    .kategori {
        display: inline-block;
        background: #e8f0e9;
        color: #245b3b;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .lokasi-content h3 {
        color: #263b2c;
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .alamat {
        color: #777;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .deskripsi {
        color: #666;
        font-size: 13px;
        line-height: 1.6;
        min-height: 42px;
    }

    .lokasi-info {
        color: #555;
        font-size: 12px;
        padding: 12px 0;
        border-top: 1px solid #eee;
    }

    .lokasi-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        border-top: 1px solid #eee;
        padding-top: 14px;
    }

    .harga {
        display: flex;
        flex-direction: column;
    }

    .harga small {
        color: #888;
        font-size: 11px;
    }

    .harga strong {
        color: #d99b32;
        font-size: 16px;
    }

    .btn-detail {
        display: inline-block;
        background: #245b3b;
        color: #fff;
        text-decoration: none;
        padding: 9px 13px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .lokasi-kosong {
        grid-column: 1 / -1;
        background: #fff;
        border-radius: 12px;
        padding: 50px 20px;
        text-align: center;
    }

    .lokasi-kosong div {
        font-size: 45px;
    }

    .lokasi-kosong h3 {
        color: #245b3b;
        margin: 12px 0;
    }

    .lokasi-kosong p {
        color: #777;
        font-size: 14px;
    }

    .lokasi-kosong a {
        display: inline-block;
        background: #245b3b;
        color: #fff;
        padding: 10px 18px;
        border-radius: 7px;
        text-decoration: none;
        margin-top: 10px;
    }

    @media (max-width: 600px) {
        .lokasi-header h1 {
            font-size: 25px;
        }

        .daftar-header {
            align-items: flex-start;
        }

        .pencarian-box form {
            flex-direction: column;
        }

        .pencarian-box button {
            width: 100%;
        }
    }
</style>
@endpush
