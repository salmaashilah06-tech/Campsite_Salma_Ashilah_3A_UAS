@extends('layouts.user')

@section('title', 'Detail Check-in')

@section('content')
<div class="cs-wrap" style="max-width:700px;">
    <div class="cs-box">
        <h2 style="color:#245b3b; margin-top:0;">Check-in {{ $booking->booking_code }}</h2>

        @include('user.partials.alert')

        <table class="table">
            <tr><td>Lokasi</td><td>{{ $booking->location->name ?? '-' }}</td></tr>
            <tr><td>Alamat</td><td>{{ $booking->location->address ?? '-' }}</td></tr>
            <tr><td>Tanggal datang</td><td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d/m/Y') }}</td></tr>
            <tr><td>Tanggal pulang</td><td>{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d/m/Y') }}</td></tr>
            <tr><td>Tamu / slot</td><td>{{ $booking->guest_count }} orang / {{ $booking->slot_count }} slot</td></tr>
            <tr>
                <td>Status check-in</td>
                <td>@include('user.partials.badge', ['status' => $booking->checkIn->status ?? 'belum', 'label' => $booking->checkIn ? null : 'Belum check-in'])</td>
            </tr>
            <tr><td>Waktu check-in</td><td>{{ $booking->checkIn?->checked_in_at?->format('d/m/Y H:i') ?? '-' }}</td></tr>
        </table>

        <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
            <a href="{{ route('user.checkin.index') }}" class="cs-btn cs-btn-abu">Kembali</a>
            @if ($booking->status === 'confirmed' && ! $booking->checkIn)
                @if (today()->lt(\Carbon\Carbon::parse($booking->check_in_date)))
                    <span class="text-muted">Check-in dibuka pada tanggal kedatangan.</span>
                @elseif (today()->lt(\Carbon\Carbon::parse($booking->check_out_date)))
                    <form method="POST" action="{{ route('user.checkin.konfirmasi', $booking->id) }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="cs-btn">Saya Sudah Tiba</button>
                    </form>
                @else
                    <span class="text-muted">Masa menginap sudah lewat.</span>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
