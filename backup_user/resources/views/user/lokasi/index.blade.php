@extends('layouts.user')

@section('title', 'Katalog Campsite')

@section('content')
<div class="cs-wrap">

    <h1 class="cs-title">Katalog Campsite</h1>
    <p class="text-center">Temukan lokasi camping yang sesuai dengan kebutuhanmu.</p>

    <form method="GET" action="{{ route('user.lokasi.cari') }}" class="cs-search">
        <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Cari nama lokasi...">
        <button type="submit" class="cs-btn">Cari</button>
    </form>

    <div class="cs-grid">
        @forelse ($locations as $location)
            <div class="cs-card">
                @if ($location->image)
                    <img src="{{ asset('storage/' . $location->image) }}" alt="{{ $location->name }}">
                @else
                    <div class="cs-noimg">Foto belum tersedia</div>
                @endif

                <div class="cs-body">
                    <h3>{{ $location->name }}</h3>
                    <p>Kategori: {{ $location->category->name ?? '-' }}</p>
                    <p>{{ \Illuminate\Support\Str::limit($location->description, 90) }}</p>
                    <p>Alamat: {{ $location->address }}</p>
                    <p class="cs-harga">Rp{{ number_format($location->price_per_night, 0, ',', '.') }} / malam</p>
                    <p>Kapasitas: {{ $location->capacity }} orang</p>
                    <a href="{{ route('user.lokasi.show', $location->id) }}" class="cs-btn">Lihat Detail</a>
                </div>
            </div>
        @empty
            <p>Belum ada lokasi campsite yang tersedia.</p>
        @endforelse
    </div>

</div>
@endsection
