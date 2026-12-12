@extends('layouts.user')

@section('title', $location->name)

@section('content')
<div class="cs-wrap cs-detail-wrap">
    <div class="cs-box">

        <h1 class="cs-detail-title">{{ $location->name }}</h1>

        <p class="cs-detail-category">
            Kategori: {{ $location->category->name ?? '-' }}
        </p>

        @if ($location->image)
        <img
            src="{{ asset('storage/' . $location->image) }}"
            alt="{{ $location->name }}"
            class="cs-detail-image">
        @else
        <div class="cs-noimg cs-detail-noimg">
            Foto campsite belum tersedia.
        </div>
        @endif

        <h3>Deskripsi Lokasi</h3>
        <p class="cs-detail-description">{{ $location->description }}</p>

        <h3>Alamat</h3>
        <p>{{ $location->address }}</p>

        <h3>Harga Menginap</h3>
        <p class="cs-harga cs-detail-price">
            Rp{{ number_format($location->price_per_night, 0, ',', '.') }} / malam
        </p>

        <h3>Kapasitas Pengunjung</h3>
        <p>{{ $location->capacity }} orang</p>

        <a href="{{ route('user.reservasi.create', $location->id) }}" class="cs-btn">
            Reservasi Sekarang
        </a>

        <a href="{{ route('user.lokasi.index') }}" class="cs-btn cs-btn-abu">
            Kembali ke Katalog
        </a>

    </div>
</div>
@endsection