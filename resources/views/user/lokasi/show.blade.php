@extends('layouts.user')

@section('title', $location->name)

@section('content')
<div class="cs-wrap" style="max-width: 850px;">
    <div class="cs-box">

        <h1 style="color:#245b3b; margin-top:0;">{{ $location->name }}</h1>
        <p style="color:#666;">Kategori: {{ $location->category->name ?? '-' }}</p>

        @if ($location->image)
            <img src="{{ asset('storage/' . $location->image) }}" alt="{{ $location->name }}"
                 style="width:100%; height:300px; object-fit:cover; border-radius:10px; margin:20px 0;">
        @else
            <div class="cs-noimg" style="height:200px; border-radius:10px; margin:20px 0;">Foto campsite belum tersedia.</div>
        @endif

        <h3>Deskripsi Lokasi</h3>
        <p style="line-height:1.8;">{{ $location->description }}</p>

        <h3>Alamat</h3>
        <p>{{ $location->address }}</p>

        <h3>Harga Menginap</h3>
        <p class="cs-harga" style="font-size:22px;">Rp{{ number_format($location->price_per_night, 0, ',', '.') }} / malam</p>

        <h3>Kapasitas Pengunjung</h3>
        <p>{{ $location->capacity }} orang</p>

        <a href="{{ route('user.reservasi.create', $location->id) }}" class="cs-btn">Reservasi Sekarang</a>
        <a href="{{ route('user.lokasi.index') }}" class="cs-btn cs-btn-abu">Kembali ke Katalog</a>

    </div>
</div>
@endsection
