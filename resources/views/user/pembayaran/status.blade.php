@extends('layouts.user')

@section('title', 'Status Pembayaran')

@section('content')
@php $pay = $booking->payment; @endphp
<div class="cs-wrap" style="max-width: 650px;">
    <div class="cs-box">
        <h2 style="color:#245b3b; margin-top:0;">Status Pembayaran</h2>

        @include('user.partials.alert')

        <table class="table">
            <tr><td>Kode pemesanan</td><td><strong>{{ $booking->booking_code }}</strong></td></tr>
            <tr><td>Lokasi</td><td>{{ $booking->location->name ?? '-' }}</td></tr>
            <tr><td>Total</td><td class="cs-harga">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td></tr>
            @if ($pay)
                <tr><td>Metode</td><td>{{ $pay->payment_method }}</td></tr>
                <tr><td>Diunggah</td><td>{{ $pay->created_at?->format('d M Y H:i') }}</td></tr>
                <tr><td>Status</td><td>@include('user.partials.badge', ['status' => $pay->status])</td></tr>
            @else
                <tr><td>Status</td><td>@include('user.partials.badge', ['status' => 'belum', 'label' => 'Belum bayar'])</td></tr>
            @endif
        </table>

        @if ($pay && $pay->status === 'pending')
            <p class="text-muted">Bukti pembayaran Anda sedang diperiksa admin.</p>
        @elseif ($pay && $pay->status === 'verified')
            <p style="color:#166534;">Pembayaran terverifikasi. Pemesanan Anda sudah dikonfirmasi.</p>
        @endif

        <a href="{{ route('user.pemesanan.show', $booking->id) }}" class="cs-btn cs-btn-abu">Detail Pesanan</a>

        @if (! $pay || $pay->status === 'rejected')
            @if ($booking->status === 'pending')
                <a href="{{ route('user.pembayaran.create', $booking->id) }}" class="cs-btn">Unggah Bukti Pembayaran</a>
            @endif
        @endif
    </div>
</div>
@endsection
