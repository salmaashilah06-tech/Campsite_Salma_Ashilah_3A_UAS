@extends('layouts.user')

@section('title', 'Konfirmasi Pemesanan')

@section('content')
<div class="cs-wrap" style="max-width: 650px;">
    <div class="cs-box">

        <h2 style="color:#245b3b; margin-top:0;">Pemesanan Berhasil Dibuat</h2>
        <p>Simpan kode pemesananmu:</p>
        <p style="font-size:24px; font-weight:700;">{{ $booking->booking_code }}</p>

        <table class="table">
            <tr><td>Lokasi</td><td>{{ $booking->location->name }}</td></tr>
            <tr><td>Check-in</td><td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</td></tr>
            <tr><td>Check-out</td><td>{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</td></tr>
            <tr><td>Jumlah tamu</td><td>{{ $booking->guest_count }} orang</td></tr>
            <tr><td>Jumlah slot</td><td>{{ $booking->slot_count }}</td></tr>
            <tr><td>Total</td><td class="cs-harga">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td></tr>
            <tr><td>Status</td><td>{{ ucfirst($booking->status) }}</td></tr>
        </table>

        <a href="{{ route('user.pemesanan.show', $booking->id) }}" class="cs-btn">Lihat Detail Pesanan</a>
        <a href="{{ route('user.pemesanan.index') }}" class="cs-btn cs-btn-abu">Riwayat Pesanan</a>

    </div>
</div>
@endsection      