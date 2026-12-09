@extends('layouts.admin')

@section('title', 'Detail Check Out')
@section('header', 'Check Out Pengunjung')

@section('content')
@include('admin.partials.style')

@php
    $co = $booking->checkOut;
    $st = $co->status ?? 'belum';
    $labelCO = ['waiting' => 'Menunggu konfirmasi', 'completed' => 'Sudah check-out', 'belum' => 'Belum check-out'];
@endphp

<div class="ad-wrap" style="max-width:800px">
    <div class="ad-head">
        <h3 class="ad-title">Check Out {{ $booking->booking_code }}</h3>
    </div>

    @if (session('sukses'))
        <div class="ad-alert ok">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="ad-alert err">{{ $errors->first() }}</div>
    @endif

    <div class="ad-form" style="padding:8px 24px; margin-bottom:18px; max-width:none">
        <table class="ad-detail">
            <tr><th>Pemesan</th><td>{{ $booking->user->name ?? '-' }} ({{ $booking->user->email ?? '-' }})</td></tr>
            <tr><th>Lokasi</th><td>{{ $booking->location->name ?? '-' }}</td></tr>
            <tr><th>Tanggal check-in</th><td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d-m-Y') }}</td></tr>
            <tr><th>Tanggal check-out</th><td>{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d-m-Y') }}</td></tr>
            <tr><th>Waktu check-in</th><td>{{ $booking->checkIn?->checked_in_at?->format('d-m-Y H:i') ?? '-' }}</td></tr>
            <tr><th>Status pemesanan</th><td><span class="ad-badge {{ $booking->status }}">{{ ucfirst($booking->status) }}</span></td></tr>
            <tr><th>Status check-out</th><td><span class="ad-badge {{ $st }}">{{ $labelCO[$st] }}</span></td></tr>
            <tr><th>Waktu check-out</th><td>{{ $co?->checked_out_at?->format('d-m-Y H:i') ?? '-' }}</td></tr>
            <tr><th>Diverifikasi oleh</th><td>{{ $co?->verifiedBy->name ?? '-' }}</td></tr>
        </table>
    </div>

    <div class="ad-actions">
        <a href="{{ route('admin.checkout.index') }}" class="ad-btn soft">Kembali</a>

        @if ($booking->status === 'confirmed' && $st !== 'completed')
            <form action="{{ route('admin.checkout.konfirmasi', $booking->id) }}" method="POST"
                  onsubmit="return confirm('Konfirmasi check-out? Pemesanan akan ditandai selesai.')">
                @csrf
                <button class="ad-btn ok">Konfirmasi Check-out</button>
            </form>
        @endif
    </div>
</div>
@endsection
