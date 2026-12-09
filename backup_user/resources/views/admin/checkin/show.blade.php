@extends('layouts.admin')

@section('title', 'Detail Check In')
@section('header', 'Check In Pengunjung')

@section('content')
@include('admin.partials.style')

@php
    $ci = $booking->checkIn;
    $st = $ci->status ?? 'belum';
    $labelCI = ['waiting' => 'Menunggu konfirmasi', 'completed' => 'Sudah check-in', 'belum' => 'Belum check-in'];
    $labelBayar = ['pending' => 'Pending', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'];
@endphp

<div class="ad-wrap" style="max-width:800px">
    <div class="ad-head">
        <h3 class="ad-title">Check In {{ $booking->booking_code }}</h3>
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
            <tr><th>Jumlah tamu / slot</th><td>{{ $booking->guest_count }} orang / {{ $booking->slot_count }} slot</td></tr>
            <tr><th>Status pemesanan</th><td><span class="ad-badge {{ $booking->status }}">{{ ucfirst($booking->status) }}</span></td></tr>
            <tr>
                <th>Status pembayaran</th>
                <td>
                    @if ($booking->payment)
                        <span class="ad-badge {{ $booking->payment->status }}">{{ $labelBayar[$booking->payment->status] ?? $booking->payment->status }}</span>
                    @else
                        <span class="ad-badge belum">Belum ada pembayaran</span>
                    @endif
                </td>
            </tr>
            <tr><th>Status check-in</th><td><span class="ad-badge {{ $st }}">{{ $labelCI[$st] }}</span></td></tr>
            <tr><th>Waktu check-in</th><td>{{ $ci?->checked_in_at?->format('d-m-Y H:i') ?? '-' }}</td></tr>
            <tr><th>Diverifikasi oleh</th><td>{{ $ci?->verifiedBy->name ?? '-' }}</td></tr>
        </table>
    </div>

    <div class="ad-actions">
        <a href="{{ route('admin.checkin.index') }}" class="ad-btn soft">Kembali</a>

        @if ($booking->status === 'confirmed' && $st !== 'completed')
            <form action="{{ route('admin.checkin.konfirmasi', $booking->id) }}" method="POST"
                  onsubmit="return confirm('Konfirmasi check-in pengunjung ini?')">
                @csrf
                <button class="ad-btn ok">Konfirmasi Check-in</button>
            </form>
        @endif
    </div>
</div>
@endsection
