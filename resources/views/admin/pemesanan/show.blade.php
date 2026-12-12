@extends('layouts.admin')

@section('content')

<style>
    .detail-wrap {
        max-width: 1150px;
        margin: 0 auto;
        padding: 10px 0 35px;
        color: #26352f;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .detail-title h2 {
        color: #194b3b;
        margin: 0 0 7px;
        font-size: 25px;
        font-weight: 750;
    }

    .detail-title p {
        color: #77847e;
        margin: 0;
        font-size: 14px;
    }

    .detail-back {
        display: inline-block;
        background: #194b3b;
        color: white;
        text-decoration: none;
        padding: 11px 18px;
        border-radius: 9px;
        font-weight: 600;
    }

    .detail-back:hover {
        background: #103729;
        color: white;
    }

    .detail-code {
        background: #e8f3ed;
        border: 1px solid #cce2d5;
        padding: 18px 22px;
        border-radius: 12px;
        margin-bottom: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .detail-code small {
        display: block;
        color: #718078;
        margin-bottom: 5px;
    }

    .detail-code strong {
        color: #194b3b;
        font-size: 19px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .detail-card {
        background: white;
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 3px 15px rgba(30, 60, 45, .06);
        border: 1px solid #edf0ed;
    }

    .detail-card h4 {
        margin: 0 0 19px;
        color: #194b3b;
        font-size: 17px;
        font-weight: 750;
        padding-bottom: 13px;
        border-bottom: 1px solid #edf0ed;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f3f1;
        font-size: 14px;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        color: #77847e;
    }

    .detail-value {
        color: #293a32;
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .detail-total {
        background: #f3f8f4;
        border-radius: 10px;
        padding: 15px;
        margin-top: 13px;
    }

    .detail-total .detail-value {
        color: #194b3b;
        font-size: 20px;
    }

    .status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-confirmed {
        background: #d8f0df;
        color: #176b38;
    }

    .status-completed {
        background: #dceaff;
        color: #24569b;
    }

    .status-cancelled {
        background: #fce2e0;
        color: #a52e25;
    }

    .status-default {
        background: #eeeeee;
        color: #555555;
    }

    @media (max-width: 700px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-header {
            align-items: flex-start;
        }

        .detail-row {
            flex-direction: column;
            gap: 5px;
        }

        .detail-value {
            text-align: left;
        }
    }
</style>

@php
$status = strtolower($booking->status ?? 'pending');

$statusClass = match ($status) {
'pending' => 'status-pending',
'confirmed' => 'status-confirmed',
'completed' => 'status-completed',
'cancelled', 'canceled' => 'status-cancelled',
default => 'status-default',
};

$payment = $booking->payment;

$jumlahPengunjung = $booking->guest_count
?? $booking->slot_count
?? '-';

$tanggalMasuk = $booking->check_in_date
? \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y')
: '-';

$tanggalKeluar = $booking->check_out_date
? \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y')
: '-';

$metodePembayaran = data_get($payment, 'payment_method')
?? data_get($payment, 'method')
?? '-';
@endphp

<div class="detail-wrap">

    {{-- Header --}}
    <div class="detail-header">
        <div class="detail-title">
            <h2>Detail Pemesanan</h2>
            <p>Informasi lengkap pemesanan pengunjung Campsite.</p>
        </div>

        <a href="{{ route('admin.pemesanan.index') }}"
            class="detail-back">
            ← Kembali
        </a>
    </div>

    {{-- Kode dan status booking --}}
    <div class="detail-code">
        <div>
            <small>Kode Pemesanan</small>
            <strong>{{ $booking->booking_code ?? '-' }}</strong>
        </div>

        <div>
            <span class="status {{ $statusClass }}">
                {{ $booking->status ?? 'pending' }}
            </span>
        </div>
    </div>

    <div class="detail-grid">

        {{-- Informasi Pengunjung --}}
        <div class="detail-card">
            <h4>👤 Informasi Pengunjung</h4>

            <div class="detail-row">
                <span class="detail-label">Nama Pengunjung</span>
                <span class="detail-value">
                    {{ $booking->user->name ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Email</span>
                <span class="detail-value">
                    {{ $booking->user->email ?? '-' }}
                </span>
            </div>
        </div>

        {{-- Informasi Lokasi --}}
        <div class="detail-card">
            <h4>📍 Informasi Lokasi</h4>

            <div class="detail-row">
                <span class="detail-label">Nama Lokasi</span>
                <span class="detail-value">
                    {{ $booking->location->name ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Kategori</span>
                <span class="detail-value">
                    {{ $booking->location->category->name ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Alamat</span>
                <span class="detail-value">
                    {{ $booking->location->address ?? '-' }}
                </span>
            </div>
        </div>

        {{-- Informasi Pemesanan --}}
        <div class="detail-card">
            <h4>📅 Informasi Pemesanan</h4>

            <div class="detail-row">
                <span class="detail-label">Tanggal Check-in</span>
                <span class="detail-value">{{ $tanggalMasuk }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Tanggal Check-out</span>
                <span class="detail-value">{{ $tanggalKeluar }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Jumlah Pengunjung</span>
                <span class="detail-value">
                    {{ $jumlahPengunjung }}
                </span>
            </div>

            <div class="detail-total">
                <div class="detail-row">
                    <span class="detail-label">Total Harga</span>
                    <span class="detail-value">
                        Rp {{ number_format($booking->total_price ?? 0, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Informasi Pembayaran --}}
        <div class="detail-card">
            <h4>💳 Informasi Pembayaran</h4>

            <div class="detail-row">
                <span class="detail-label">Status Pembayaran</span>
                <span class="detail-value">
                    @if($payment)
                    {{ ucfirst($payment->status ?? 'pending') }}
                    @else
                    Belum ada pembayaran
                    @endif
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Metode Pembayaran</span>
                <span class="detail-value">
                    {{ $metodePembayaran }}
                </span>
            </div>
        </div>

    </div>
</div>

@endsection