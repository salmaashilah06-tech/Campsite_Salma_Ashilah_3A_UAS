@extends('layouts.user')

@section('title', 'Detail Pesanan')

@section('content')

<style>
    .detail-pesanan {
        max-width: 960px;
        margin: 42px auto 60px;
        padding: 0 20px;
        color: var(--ink, #262522);
    }

    /* HEADER BANNER */
    .detail-header-card {
        background: var(--pine, #1e422f);
        color: #fbf9f3;
        border-radius: 18px;
        padding: 32px 36px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        box-shadow: 0 8px 24px rgba(30, 66, 47, 0.08);
    }

    .detail-eyebrow {
        display: inline-block;
        background: rgba(251, 249, 243, 0.13);
        border: 1px solid rgba(251, 249, 243, 0.22);
        color: #f3c76c;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        padding: 4px 11px;
        border-radius: 6px;
        margin-bottom: 10px;
    }

    .detail-header-card h2 {
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 6px;
        color: #fbf9f3;
    }

    .detail-header-card p {
        color: #d6e0d4;
        font-size: 13.5px;
        margin: 0;
    }

    /* KODE PEMESANAN STRIP */
    .detail-code-bar {
        background: var(--cream-card, #fbf9f3);
        border: 1px solid var(--cream-border, #e0d9c8);
        border-left: 4px solid var(--amber, #d49635);
        border-radius: 14px;
        padding: 16px 24px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        box-shadow: 0 4px 14px rgba(38, 37, 34, 0.03);
    }

    .detail-code-label {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--ink-muted, #66635b);
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    .detail-code-value {
        font-size: 16px;
        font-weight: 800;
        color: var(--pine, #1e422f);
        background: var(--sage-light, #e9efe4);
        padding: 6px 14px;
        border-radius: 8px;
        letter-spacing: 0.5px;
    }

    /* GRID & KARTU INFORMASI */
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
        margin-bottom: 22px;
    }

    .detail-card {
        background: var(--cream-card, #fbf9f3);
        border: 1px solid var(--cream-border, #e0d9c8);
        border-radius: 16px;
        padding: 26px 28px;
        margin-bottom: 22px;
        box-shadow: 0 4px 16px rgba(38, 37, 34, 0.04);
    }

    .detail-grid .detail-card {
        margin-bottom: 0;
    }

    .detail-card-head {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--cream-border, #e0d9c8);
        margin-bottom: 16px;
    }

    .detail-card-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: var(--sage-light, #e9efe4);
        color: var(--pine, #1e422f);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .detail-card h5 {
        color: var(--pine, #1e422f);
        font-weight: 700;
        font-size: 16px;
        margin: 0;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
    }

    .detail-table tr {
        border-bottom: 1px solid rgba(224, 217, 200, 0.65);
    }

    .detail-table tr:last-child {
        border-bottom: none;
    }

    .detail-table th,
    .detail-table td {
        padding: 13px 6px;
        text-align: left;
        font-size: 13.5px;
        vertical-align: middle;
    }

    .detail-table th {
        width: 38%;
        color: var(--ink-muted, #66635b);
        font-weight: 500;
    }

    .detail-table td {
        color: var(--ink, #262522);
        font-weight: 600;
    }

    .detail-price-pill {
        display: inline-block;
        background: var(--amber-soft, #f5ebd6);
        color: #945d10;
        font-weight: 800;
        font-size: 15px;
        padding: 5px 12px;
        border-radius: 8px;
    }

    .detail-unpaid {
        display: inline-block;
        background: #f5e6e2;
        color: var(--terracotta, #c25438);
        font-size: 12.5px;
        font-weight: 700;
        padding: 4px 11px;
        border-radius: 7px;
    }

    /* TOMBOL */
    .detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 20px;
        border-radius: 9px;
        text-decoration: none !important;
        font-size: 13.5px;
        font-weight: 600;
        transition: 0.2s;
    }

    .detail-btn-header {
        background: rgba(251, 249, 243, 0.14);
        border: 1px solid rgba(251, 249, 243, 0.28);
        color: #fbf9f3 !important;
    }

    .detail-btn-header:hover {
        background: #fbf9f3;
        color: var(--pine, #1e422f) !important;
    }

    .detail-btn-back {
        background: var(--pine, #1e422f);
        color: #fbf9f3 !important;
    }

    .detail-btn-back:hover {
        background: var(--pine-dark, #132b1e);
        color: #ffffff !important;
    }

    @media (max-width: 768px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-header-card {
            padding: 24px 22px;
        }
    }

    @media (max-width: 600px) {
        .detail-card {
            padding: 20px 18px;
        }

        .detail-table th {
            width: 44%;
        }

        .detail-table th,
        .detail-table td {
            font-size: 13px;
            padding: 11px 4px;
        }
    }
</style>

<div class="detail-pesanan">

    {{-- HEADER --}}
    <div class="detail-header-card">
        <div>
            <span class="detail-eyebrow">Reservasi Campsite Salma</span>
            <h2>Detail Pesanan</h2>
            <p>Rincian lengkap jadwal berkemah, area lokasi, dan status pembayaran Anda.</p>
        </div>

        <a href="{{ route('user.pemesanan.index') }}"
           class="detail-btn detail-btn-header">
            Kembali ke Pesanan
        </a>
    </div>

    {{-- KODE PEMESANAN --}}
    <div class="detail-code-bar">
        <span class="detail-code-label">Kode Pemesanan</span>
        <span class="detail-code-value">{{ $booking->booking_code }}</span>
    </div>

    {{-- GRID LOKASI & PEMBAYARAN --}}
    <div class="detail-grid">
        <div class="detail-card">
            <div class="detail-card-head">
                <span class="detail-card-icon">🏕️</span>
                <h5>Informasi Lokasi</h5>
            </div>

            <table class="detail-table">
                <tr>
                    <th>Nama Lokasi</th>
                    <td>{{ $booking->location->name ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Kategori</th>
                    <td>{{ $booking->location->category->name ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Alamat</th>
                    <td>{{ $booking->location->address ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="detail-card">
            <div class="detail-card-head">
                <span class="detail-card-icon">💳</span>
                <h5>Informasi Pembayaran</h5>
            </div>

            <table class="detail-table">
                <tr>
                    <th>Status Pembayaran</th>
                    <td>
                        @if ($booking->payment)
                            @include('user.partials.badge', [
                                'status' => $booking->payment->status
                            ])
                        @else
                            <span class="detail-unpaid">Belum ada pembayaran</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Metode Pembayaran</th>
                    <td>
                        {{ $booking->payment->payment_method ?? '-' }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- INFORMASI PEMESANAN --}}
    <div class="detail-card">
        <div class="detail-card-head">
            <span class="detail-card-icon">📅</span>
            <h5>Informasi Pemesanan</h5>
        </div>

        <table class="detail-table">
            <tr>
                <th>Tanggal Check-in</th>
                <td>
                    {{ \Carbon\Carbon::parse($booking->check_in_date)->format('d F Y') }}
                </td>
            </tr>

            <tr>
                <th>Tanggal Check-out</th>
                <td>
                    {{ \Carbon\Carbon::parse($booking->check_out_date)->format('d F Y') }}
                </td>
            </tr>

            <tr>
                <th>Jumlah Pengunjung</th>
                <td>{{ $booking->guest_count ?? '-' }} orang</td>
            </tr>

            <tr>
                <th>Jumlah Slot</th>
                <td>{{ $booking->slot_count ?? '-' }}</td>
            </tr>

            <tr>
                <th>Total Harga</th>
                <td>
                    <span class="detail-price-pill">
                        Rp{{ number_format($booking->total_price ?? 0, 0, ',', '.') }}
                    </span>
                </td>
            </tr>

            <tr>
                <th>Status Pemesanan</th>
                <td>
                    @include('user.partials.badge', [
                        'status' => $booking->status
                    ])
                </td>
            </tr>
        </table>
    </div>

    <div style="margin-top: 26px;">
        <a href="{{ route('user.pemesanan.index') }}"
           class="detail-btn detail-btn-back">
            Kembali ke Pesanan Saya
        </a>
    </div>

</div>

@endsection