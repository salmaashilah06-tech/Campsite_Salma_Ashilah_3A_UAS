@extends('layouts.user')

@section('title', 'Pembayaran')

@section('content')
<div class="cs-wrap" style="max-width: 650px;">
    <div class="cs-box">
        <h2 style="color:#245b3b; margin-top:0;">Pembayaran {{ $booking->booking_code }}</h2>

        @include('user.partials.alert')

        @if ($booking->payment && $booking->payment->status === 'rejected')
            <div style="background:#fff3cd; color:#8a6d00; padding:12px 16px; border-radius:8px; margin-bottom:16px;">
                Pembayaran sebelumnya ditolak admin. Silakan unggah ulang bukti pembayaran yang benar.
            </div>
        @endif

        <table class="table">
            <tr><td>Lokasi</td><td>{{ $booking->location->name ?? '-' }}</td></tr>
            <tr>
                <td>Menginap</td>
                <td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</td>
            </tr>
            <tr><td>Total yang harus dibayar</td><td class="cs-harga">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td></tr>
        </table>

        <form method="POST" action="{{ route('user.pembayaran.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="booking_id" value="{{ $booking->id }}">

            <div class="mb-3">
                <label for="payment_method">Metode Pembayaran</label>
                <select name="payment_method" id="payment_method" class="form-control" required>
                    <option value="">-- Pilih metode --</option>
                    @foreach ($metode as $m)
                        <option value="{{ $m }}" @selected(old('payment_method') === $m)>{{ $m }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="payment_proof">Bukti Pembayaran</label>
                <input type="file" name="payment_proof" id="payment_proof" class="form-control"
                       accept=".jpg,.jpeg,.png,.pdf" required>
                <small class="text-muted">Format JPG, PNG, atau PDF. Maksimal 2 MB.</small>
            </div>

            <button type="submit" class="cs-btn">Kirim Bukti Pembayaran</button>
            <a href="{{ route('user.pemesanan.show', $booking->id) }}" class="cs-btn cs-btn-abu">Kembali</a>
        </form>
    </div>
</div>
@endsection
