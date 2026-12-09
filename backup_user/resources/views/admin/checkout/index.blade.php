@extends('layouts.admin')

@section('title', 'Check Out')
@section('header', 'Check Out Pengunjung')

@section('content')
@include('admin.partials.style')

@php
    $labelCO = ['waiting' => 'Menunggu', 'completed' => 'Sudah check-out'];
@endphp

<div class="ad-wrap">
    <div class="ad-head">
        <h3 class="ad-title">Data Check Out</h3>
    </div>

    @if (session('sukses'))
        <div class="ad-alert ok">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="ad-alert err">{{ $errors->first() }}</div>
    @endif

    <form method="GET" class="ad-filter">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari kode atau nama pemesan">
        <select name="status">
            <option value="">Semua status</option>
            <option value="belum" @selected(request('status') === 'belum')>Belum check-out</option>
            <option value="waiting" @selected(request('status') === 'waiting')>Menunggu konfirmasi</option>
            <option value="completed" @selected(request('status') === 'completed')>Sudah check-out</option>
        </select>
        <button class="ad-btn main">Filter</button>
    </form>

    <div class="ad-card">
        <table class="ad-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pemesan</th>
                    <th>Lokasi</th>
                    <th>Tgl Check-out</th>
                    <th>Status</th>
                    <th>Waktu Check-out</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $b)
                    @php $co = $b->checkOut; $st = $co->status ?? 'belum'; @endphp
                    <tr>
                        <td><strong>{{ $b->booking_code }}</strong></td>
                        <td>{{ $b->user->name ?? '-' }}</td>
                        <td>{{ $b->location->name ?? '-' }}</td>
                        <td style="white-space:nowrap">{{ \Carbon\Carbon::parse($b->check_out_date)->format('d-m-Y') }}</td>
                        <td><span class="ad-badge {{ $st }}">{{ $labelCO[$st] ?? 'Belum check-out' }}</span></td>
                        <td style="white-space:nowrap">{{ $co?->checked_out_at?->format('d-m-Y H:i') ?? '-' }}</td>
                        <td>
                            <div class="ad-actions">
                                <a href="{{ route('admin.checkout.show', $b->id) }}" class="ad-btn soft">Detail</a>

                                @if ($b->status === 'confirmed' && $st !== 'completed')
                                    <form action="{{ route('admin.checkout.konfirmasi', $b->id) }}" method="POST"
                                          onsubmit="return confirm('Konfirmasi check-out? Pemesanan akan ditandai selesai.')">
                                        @csrf
                                        <button class="ad-btn ok">Konfirmasi</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="ad-empty">Belum ada pengunjung yang check-in.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('admin.partials.pager', ['p' => $bookings])
</div>
@endsection
