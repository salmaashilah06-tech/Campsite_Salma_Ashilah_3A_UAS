@extends('layouts.admin')

@section('title', 'Detail Lokasi')
@section('header', 'Detail Lokasi Camping')

@push('styles')
<style>
    .detail-wrapper {
        background: #fffaf5;
        padding: 26px;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(70, 50, 35, 0.07);
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .detail-header h4 {
        color: #49372b;
        font-weight: 700;
        margin: 0;
    }

    .detail-header p {
        color: #8b796b;
        margin: 5px 0 0;
        font-size: 14px;
    }

    .foto-lokasi {
        width: 100%;
        height: 330px;
        object-fit: cover;
        border-radius: 13px;
    }

    .foto-kosong {
        height: 330px;
        background: #f3eadf;
        color: #8b7563;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .info-item {
        padding: 13px 15px;
        background: #fff;
        border: 1px solid #eee5dc;
        border-radius: 10px;
        height: 100%;
    }

    .info-label {
        color: #9b8878;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .info-value {
        color: #49372b;
        font-weight: 600;
        font-size: 15px;
        overflow-wrap: anywhere;
    }

    .slot-box {
        background: #f5e8d9;
        border: 1px solid #ead5c0;
    }

    .slot-number {
        color: #99613d;
        font-size: 23px;
        font-weight: 700;
    }

    .badge-status {
        display: inline-block;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-aktif {
        background: #e1efe2;
        color: #397247;
    }

    .badge-nonaktif {
        background: #f8e4df;
        color: #a04438;
    }

    .deskripsi-box {
        background: #fff;
        border: 1px solid #eee5dc;
        border-radius: 10px;
        padding: 18px;
        color: #665548;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .btn-detail {
        display: inline-block;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        border: none;
    }

    .btn-kembali {
        background: #eee7df;
        color: #49372b;
    }

    .btn-kembali:hover {
        background: #e2d5c8;
        color: #49372b;
    }

    .btn-edit {
        background: #b77b50;
        color: white;
    }

    .btn-edit:hover {
        background: #99613d;
        color: white;
    }

    @media (max-width: 768px) {
        .detail-wrapper {
            padding: 16px;
        }

        .foto-lokasi,
        .foto-kosong {
            height: 240px;
        }
    }
</style>
@endpush

@section('content')

<div class="detail-wrapper">

    <div class="detail-header">
        <div>
            <h4>Informasi Lokasi Camping</h4>
            <p>Detail lengkap informasi dan jumlah slot lokasi camping.</p>
        </div>

        <a href="{{ route('admin.lokasi.index') }}"
           class="btn-detail btn-kembali">
            Kembali
        </a>
    </div>

    <div class="row g-4">

        {{-- Foto Lokasi --}}
        <div class="col-lg-5">
            @if ($lokasi->image)
                <img
                    src="{{ asset('storage/' . $lokasi->image) }}"
                    alt="{{ $lokasi->name }}"
                    class="foto-lokasi"
                >
            @else
                <div class="foto-kosong">
                    Foto lokasi belum tersedia.
                </div>
            @endif
        </div>

        {{-- Informasi Lokasi --}}
        <div class="col-lg-7">

            <h4 class="fw-bold mb-4" style="color:#49372b;">
                {{ $lokasi->name }}
            </h4>

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="info-item">
                        <div class="info-label">Kategori</div>
                        <div class="info-value">
                            {{ $lokasi->category->name ?? '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-item">
                        <div class="info-label">Harga per Malam</div>
                        <div class="info-value">
                            Rp {{ number_format($lokasi->price_per_night, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-item">
                        <div class="info-label">Kapasitas</div>
                        <div class="info-value">
                            {{ $lokasi->capacity }} orang
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-item">
                        <div class="info-label">Alamat</div>
                        <div class="info-value">
                            {{ $lokasi->address }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-item slot-box">
                        <div class="info-label">Total Slot Camping</div>
                        <div class="slot-number">
                            {{ $lokasi->total_slots ?? 1 }} Slot
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-item">
                        <div class="info-label">Status Lokasi</div>
                        <div class="mt-1">
                            @if ($lokasi->is_active)
                                <span class="badge-status badge-aktif">
                                    Aktif
                                </span>
                            @else
                                <span class="badge-status badge-nonaktif">
                                    Nonaktif
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Deskripsi --}}
        <div class="col-12">
            <hr style="border-color:#eadfd4;">

            <h5 class="fw-bold mb-3" style="color:#49372b;">
                Deskripsi Lokasi
            </h5>

            <div class="deskripsi-box">
                {{ $lokasi->description ?: 'Belum ada deskripsi lokasi.' }}
            </div>
        </div>

        {{-- Tombol --}}
        <div class="col-12 text-end">
            <a href="{{ route('admin.lokasi.edit', $lokasi->id) }}"
               class="btn-detail btn-edit">
                Edit Lokasi
            </a>
        </div>

    </div>

</div>

@endsection
