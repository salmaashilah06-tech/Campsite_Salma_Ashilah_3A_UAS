@extends('layouts.user')

@section('title', 'Detail Check-out')

@section('content')
<div class="cs-wrap" style="max-width:700px;">
    <div class="cs-box">
        <h2 style="color:#245b3b; margin-top:0;">Check-out {{ $booking->booking_code }}</h2>

        @include('user.partials.alert')

        <table class="table">
            <tr>
                <td>Lokasi</td>
                <td>{{ $booking->location->name ?? '-' }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>{{ $booking->location->address ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tanggal datang</td>
                <td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td>Tanggal pulang</td>
                <td>{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td>Tamu / slot</td>
                <td>{{ $booking->guest_count }} orang / {{ $booking->slot_count }} slot</td>
            </tr>
            <tr>
                <td>Status check-out</td>
                <td>
                    @include('user.partials.badge', [
                    'status' => $booking->checkOut->status ?? 'belum',
                    'label' => $booking->checkOut ? null : 'Belum check-out'
                    ])
                </td>
            </tr>
            <tr>
                <td>Waktu check-out</td>
                <td>{{ $booking->checkOut?->checked_out_at?->format('d/m/Y H:i') ?? '-' }}</td>
            </tr>
        </table>

        <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
            <a href="{{ route('user.checkout.index') }}" class="cs-btn cs-btn-abu">
                Kembali
            </a>

            @if ($booking->status === 'confirmed' && ! $booking->checkOut)
            @if (today()->lt(\Carbon\Carbon::parse($booking->check_out_date)))
            <span class="text-muted">
                Check-out dapat diajukan pada tanggal pulang.
            </span>
            @else
            <form method="POST"
                action="{{ route('user.checkout.ajukan') }}"
                style="margin:0;"
                onsubmit="return confirm('Ajukan check-out sekarang?')">
                @csrf

                <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                <button type="submit" class="cs-btn">
                    Ajukan Check-out
                </button>
            </form>
            @endif
            @endif
        </div>
    </div>
</div>
@endsection