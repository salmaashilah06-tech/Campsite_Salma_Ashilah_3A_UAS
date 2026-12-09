@extends('layouts.user')

@section('title', 'Detail Pesanan')

@section('content')
@php
    $bayarBisa = $booking->status === 'pending' && (! $booking->payment || $booking->payment->status === 'rejected');
@endphp
<div class="cs-wrap" style="max-width: 700px;">
    <div class="cs-box">
        <h2 style="color:#245b3b; margin-top:0;">Pesanan {{ $booking->booking_code }}</h2>

        @include('user.partials.alert')

        <table class="table">
            <tr><td>Lokasi</td><td>{{ $booking->location->name ?? '-' }}</td></tr>
            <tr><td>Kategori</td><td>{{ $booking->location->category->name ?? '-' }}</td></tr>
            <tr><td>Check-in</td><td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</td></tr>
            <tr><td>Check-out</td><td>{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</td></tr>
            <tr><td>Jumlah tamu</td><td>{{ $booking->guest_count }} orang</td></tr>
            <tr><td>Jumlah slot</td><td>{{ $booking->slot_count }}</td></tr>
            <tr><td>Total</td><td class="cs-harga">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td></tr>
            <tr><td>Status pemesanan</td><td>@include('user.partials.badge', ['status' => $booking->status])</td></tr>
            <tr>
                <td>Pembayaran</td>
                <td>
                    @if ($booking->payment)
                        @include('user.partials.badge', ['status' => $booking->payment->status])
                    @else
                        @include('user.partials.badge', ['status' => 'belum', 'label' => 'Belum bayar'])
                    @endif
                </td>
            </tr>
            <tr>
                <td>Check-in</td>
                <td>@include('user.partials.badge', ['status' => $booking->checkIn->status ?? 'belum', 'label' => $booking->checkIn ? null : 'Belum'])</td>
            </tr>
            <tr>
                <td>Check-out</td>
                <td>@include('user.partials.badge', ['status' => $booking->checkOut->status ?? 'belum', 'label' => $booking->checkOut ? null : 'Belum'])</td>
            </tr>
            <tr><td>Catatan</td><td>{{ $booking->notes ?: '-' }}</td></tr>
        </table>

        <div style="display:flex; flex-wrap:wrap; gap:10px;">
            <a href="{{ route('user.pemesanan.index') }}" class="cs-btn cs-btn-abu">Kembali</a>

            @if ($bayarBisa)
                <a href="{{ route('user.pembayaran.create', $booking->id) }}" class="cs-btn">Bayar Sekarang</a>
            @elseif ($booking->payment)
                <a href="{{ route('user.pembayaran.status', $booking->id) }}" class="cs-btn cs-btn-abu">Status Pembayaran</a>
            @endif

            @if ($booking->status === 'confirmed')
                <a href="{{ route('user.checkin.detail', $booking->id) }}" class="cs-btn">Check-in</a>
                @if ($booking->checkIn && $booking->checkIn->status === 'completed')
                    <a href="{{ route('user.checkout.detail', $booking->id) }}" class="cs-btn">Check-out</a>
                @endif
            @endif

            @if ($booking->status === 'pending')
                <form action="{{ route('user.reservasi.batal', $booking->id) }}" method="POST"
                      onsubmit="return confirm('Batalkan pemesanan ini?')" style="margin:0;">
                    @csrf
                    <button type="submit" class="cs-btn" style="background:#c0392b;">Batalkan</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
