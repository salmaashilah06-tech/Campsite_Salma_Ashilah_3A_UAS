@extends('layouts.admin')

@section('title', 'Detail Transaksi')
@section('header', 'Transaksi Pembayaran')

@section('content')
@include('admin.partials.style')

@php
    $labelStatus = ['pending' => 'Pending', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'];
    $adaBukti = (bool) $payment->payment_proof;
    $pdf = $adaBukti && strtolower(pathinfo($payment->payment_proof, PATHINFO_EXTENSION)) === 'pdf';
@endphp

<div class="ad-wrap" style="max-width:800px">
    <div class="ad-head">
        <h3 class="ad-title">Detail Transaksi {{ $payment->booking->booking_code ?? '' }}</h3>
    </div>

    @if (session('sukses'))
        <div class="ad-alert ok">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="ad-alert err">{{ $errors->first() }}</div>
    @endif

    <div class="ad-form" style="padding:8px 24px; margin-bottom:18px; max-width:none">
        <table class="ad-detail">
            <tr><th>Pemesan</th><td>{{ $payment->booking->user->name ?? '-' }} ({{ $payment->booking->user->email ?? '-' }})</td></tr>
            <tr><th>Lokasi</th><td>{{ $payment->booking->location->name ?? '-' }}</td></tr>
            <tr><th>Menginap</th><td>{{ \Carbon\Carbon::parse($payment->booking->check_in_date)->format('d-m-Y') }} s/d {{ \Carbon\Carbon::parse($payment->booking->check_out_date)->format('d-m-Y') }}</td></tr>
            <tr><th>Status pemesanan</th><td><span class="ad-badge {{ $payment->booking->status }}">{{ ucfirst($payment->booking->status) }}</span></td></tr>
            <tr><th>Total pemesanan</th><td>Rp {{ number_format($payment->booking->total_price, 0, ',', '.') }}</td></tr>
            <tr><th>Metode pembayaran</th><td>{{ $payment->payment_method }}</td></tr>
            <tr><th>Jumlah dibayar</th><td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td></tr>
            <tr><th>Waktu unggah</th><td>{{ $payment->created_at?->format('d-m-Y H:i') }}</td></tr>
            <tr><th>Status pembayaran</th><td><span class="ad-badge {{ $payment->status }}">{{ $labelStatus[$payment->status] ?? $payment->status }}</span></td></tr>
            <tr>
                <th>Bukti pembayaran</th>
                <td>
                    @if (! $adaBukti)
                        -
                    @elseif ($pdf)
                        <a href="{{ route('admin.transaksi.bukti', $payment->id) }}" target="_blank" class="ad-btn soft">Buka bukti (PDF)</a>
                    @else
                        <a href="{{ route('admin.transaksi.bukti', $payment->id) }}" target="_blank">
                            <img src="{{ route('admin.transaksi.bukti', $payment->id) }}" alt="Bukti pembayaran" class="ad-proof">
                        </a>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="ad-actions">
        <a href="{{ route('admin.transaksi.index') }}" class="ad-btn soft">Kembali</a>

        @if ($payment->status === 'pending')
            <form action="{{ route('admin.transaksi.verifikasi', $payment->id) }}" method="POST">
                @csrf
                <button class="ad-btn ok">Verifikasi</button>
            </form>
            <form action="{{ route('admin.transaksi.tolak', $payment->id) }}" method="POST"
                  onsubmit="return confirm('Tolak pembayaran ini?')">
                @csrf
                <button class="ad-btn danger">Tolak</button>
            </form>
        @endif
    </div>
</div>
@endsection
