@extends('layouts.user')

@section('title', 'Konfirmasi Pemesanan')

@section('content')
<div class="cs-wrap" style="max-width: 650px;">
    <div class="cs-box">

        <div style="text-align:center; margin-bottom:25px;">
            <h2 style="color:#245b3b;">
                Pemesanan Berhasil Dibuat!
            </h2>

            <p>Terima kasih telah memesan tempat camping di Campsite.</p>

            <p>Kode Pemesanan:</p>

            <h3 style="color:#d28b19;">
                {{ $booking->booking_code }}
            </h3>
        </div>

        <h5>Detail Pemesanan</h5>

        <table class="table table-bordered">
            <tr>
                <td>Lokasi</td>
                <td>{{ $booking->location->name }}</td>
            </tr>

            <tr>
                <td>Check-in</td>
                <td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d-m-Y') }}</td>
            </tr>

            <tr>
                <td>Check-out</td>
                <td>{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d-m-Y') }}</td>
            </tr>

            <tr>
                <td>Jumlah Tamu</td>
                <td>{{ $booking->guest_count }} orang</td>
            </tr>

            <tr>
                <td>Jumlah Slot</td>
                <td>{{ $booking->slot_count }} slot</td>
            </tr>

            <tr>
                <td>Total Pembayaran</td>
                <td class="cs-harga">
                    Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td>Status Pemesanan</td>
                <td>{{ ucfirst($booking->status) }}</td>
            </tr>
        </table>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">

            <a href="{{ route('user.pembayaran.create', $booking->id) }}"
               class="cs-btn">
                Lanjutkan Pembayaran
            </a>

            <a href="{{ route('user.pemesanan.index') }}"
               class="cs-btn cs-btn-abu">
                Pesanan Saya
            </a>

        </div>

    </div>
</div>
@endsection
