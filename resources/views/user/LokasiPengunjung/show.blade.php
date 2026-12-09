@extends('layouts.user')

@section('title', 'Detail Lokasi Camping')

@section('content')

<div class="detail-page">

    <a href="{{ route('user.lokasi.index') }}" class="btn-kembali">
        ← Kembali ke Daftar Lokasi
    </a>

    <div class="detail-card">

        {{-- FOTO LOKASI --}}
        <div class="detail-image">
            @if ($location->image)
                <img
                    src="{{ asset('storage/' . $location->image) }}"
                    alt="{{ $location->name }}"
                >
            @else
                <div class="image-placeholder">
                    <span>🏕️</span>
                    <p>Foto lokasi belum tersedia</p>
                </div>
            @endif
        </div>

        {{-- INFORMASI LOKASI --}}
        <div class="detail-content">

            <span class="kategori">
                {{ $location->category->name ?? 'Camping' }}
            </span>

            <h1>{{ $location->name }}</h1>

            <p class="alamat">
                📍 {{ $location->address }}
            </p>

            <div class="detail-info">
                <div>
                    <span>👥</span>
                    <strong>Kapasitas</strong>
                    <p>{{ $location->capacity }} orang</p>
                </div>

                <div>
                    <span>🏕️</span>
                    <strong>Kategori</strong>
                    <p>{{ $location->category->name ?? 'Camping' }}</p>
                </div>

                <div>
                    <span>💰</span>
                    <strong>Harga per malam</strong>
                    <p>
                        Rp {{ number_format($location->price_per_night, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="deskripsi-lokasi">
                <h3>Deskripsi Lokasi</h3>
                <p>{{ $location->description ?: 'Belum ada deskripsi untuk lokasi ini.' }}</p>
            </div>

            <div class="detail-footer">
                <div class="harga">
                    <small>Harga mulai dari</small>
                    <strong>
                        Rp {{ number_format($location->price_per_night, 0, ',', '.') }}
                    </strong>
                    <small>per malam</small>
                </div>

                <a
                    href="{{ route('user.reservasi.create', $location->id) }}"
                    class="btn-pesan"
                >
                    Pesan Sekarang
                </a>
            </div>

        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
    .detail-page {
        max-width: 1050px;
        margin: auto;
        padding: 40px 20px 70px;
    }

    .btn-kembali {
        display: inline-block;
        color: #245b3b;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .btn-kembali:hover {
        color: #d99b32;
    }

    .detail-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0,0,0,.08);
    }

    .detail-image {
        height: 380px;
        overflow: hidden;
    }

    .detail-image img {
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
        font-size: 55px;
    }

    .detail-content {
        padding: 30px;
    }

    .kategori {
        display: inline-block;
        background: #e8f0e9;
        color: #245b3b;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .detail-content h1 {
        color: #245b3b;
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .alamat {
        color: #777;
        margin-bottom: 25px;
    }

    .detail-info {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 30px;
    }

    .detail-info div {
        background: #f5f7f4;
        border-radius: 10px;
        padding: 18px;
    }

    .detail-info span {
        display: block;
        font-size: 23px;
        margin-bottom: 8px;
    }

    .detail-info strong {
        color: #245b3b;
        font-size: 13px;
    }

    .detail-info p {
        color: #666;
        font-size: 13px;
        margin: 6px 0 0;
    }

    .deskripsi-lokasi {
        margin-bottom: 30px;
    }

    .deskripsi-lokasi h3 {
        color: #245b3b;
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .deskripsi-lokasi p {
        color: #666;
        line-height: 1.8;
        font-size: 14px;
    }

    .detail-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        border-top: 1px solid #eee;
        padding-top: 22px;
    }

    .harga {
        display: flex;
        flex-direction: column;
    }

    .harga small {
        color: #888;
        font-size: 12px;
    }

    .harga strong {
        color: #d99b32;
        font-size: 22px;
    }

    .btn-pesan {
        display: inline-block;
        background: #245b3b;
        color: #fff;
        text-decoration: none;
        padding: 13px 24px;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-pesan:hover {
        background: #183e29;
        color: #fff;
    }

    @media (max-width: 600px) {
        .detail-image {
            height: 230px;
        }

        .detail-content {
            padding: 20px;
        }

        .detail-content h1 {
            font-size: 24px;
        }

        .detail-info {
            grid-template-columns: 1fr;
        }

        .detail-footer {
            align-items: flex-start;
            flex-direction: column;
        }

        .btn-pesan {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endpush
