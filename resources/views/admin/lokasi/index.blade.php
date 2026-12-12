@extends('layouts.admin')

@section('title', 'Data Lokasi')
@section('header', 'Data Lokasi Campsite')

@push('styles')
<style>
    .lokasi-wrapper {
        background: #fffaf5;
        padding: 24px;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(70, 50, 35, 0.07);
    }

    .lokasi-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .lokasi-header p {
        color: #8b796b;
        margin: 5px 0 0;
        font-size: 14px;
    }

    .btn-lokasi {
        display: inline-block;
        padding: 9px 15px;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-tambah,
    .btn-cari {
        background: #a96f48;
        color: white;
    }

    .btn-tambah:hover,
    .btn-cari:hover {
        background: #8e5938;
        color: white;
    }

    .btn-detail {
        background: #e9d7c5;
        color: #68452f;
    }

    .btn-detail:hover {
        background: #dbc1a8;
        color: #49372b;
    }

    .btn-edit {
        background: #f4e6d7;
        color: #805333;
    }

    .btn-edit:hover {
        background: #ead5c0;
        color: #68452f;
    }

    .btn-hapus {
        background: #fbe4df;
        color: #a33b2e;
    }

    .btn-hapus:hover {
        background: #f4cfc7;
    }

    .search-form {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .search-form input {
        flex: 1;
        min-width: 0;
        padding: 11px 14px;
        border: 1px solid #e5d8ca;
        border-radius: 8px;
        outline: none;
    }

    .search-form input:focus {
        border-color: #b77b50;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    table.data {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    table.data th,
    table.data td {
        padding: 13px 12px;
        text-align: left;
        border-bottom: 1px solid #eee5dc;
        vertical-align: middle;
    }

    table.data th {
        background: #f5eee7;
        color: #705744;
        font-size: 13px;
        white-space: nowrap;
    }

    table.data td {
        color: #57483d;
        font-size: 13px;
    }

    table.data tbody tr:hover {
        background: #fff5ec;
    }

    .badge-status {
        display: inline-block;
        padding: 5px 11px;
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

    .badge-slot {
        display: inline-block;
        background: #f5e8d9;
        color: #805333;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 700;
        white-space: nowrap;
    }

    .alert-ok {
        background: #e6f2e7;
        color: #397247;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
    }

    .aksi-wrapper {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .aksi-wrapper form {
        margin: 0;
    }

    .data-kosong {
        text-align: center !important;
        padding: 30px !important;
        color: #9b8878 !important;
    }

    @media (max-width: 768px) {
        .lokasi-wrapper {
            padding: 15px;
        }

        .lokasi-header {
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')

<div class="lokasi-wrapper">

    <div class="lokasi-header">
        <div>
            <h4 style="color:#49372b; font-weight:700; margin:0;">
                Data Lokasi Camping
            </h4>
            <p>Kelola informasi, jumlah slot, dan ketersediaan lokasi camping.</p>
        </div>

        <a href="{{ route('admin.lokasi.create') }}"
           class="btn-lokasi btn-tambah">
            + Tambah Lokasi
        </a>
    </div>

    @if (session('sukses'))
        <div class="alert-ok">
            {{ session('sukses') }}
        </div>
    @endif

    <form method="GET"
          action="{{ route('admin.lokasi.index') }}"
          class="search-form">

        <input
            type="text"
            name="keyword"
            value="{{ request('keyword') }}"
            placeholder="Cari nama lokasi camping..."
        >

        <button type="submit" class="btn-lokasi btn-cari">
            Cari
        </button>
    </form>

    <div class="table-responsive">
        <table class="data">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lokasi</th>
                    <th>Kategori</th>
                    <th>Alamat</th>
                    <th>Harga / Malam</th>
                    <th>Kapasitas</th>
                    <th>Jumlah Slot</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($locations as $lokasi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $lokasi->name }}</strong>
                        </td>

                        <td>
                            {{ $lokasi->category->name ?? '-' }}
                        </td>

                        <td>
                            {{ $lokasi->address }}
                        </td>

                        <td>
                            Rp {{ number_format($lokasi->price_per_night, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $lokasi->capacity }} orang
                        </td>

                        <td>
                            <span class="badge-slot">
                                {{ $lokasi->total_slots ?? 1 }} Slot
                            </span>
                        </td>

                        <td>
                            @if ($lokasi->is_active)
                                <span class="badge-status badge-aktif">
                                    Aktif
                                </span>
                            @else
                                <span class="badge-status badge-nonaktif">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="aksi-wrapper">

                                <a href="{{ route('admin.lokasi.show', $lokasi->id) }}"
                                   class="btn-lokasi btn-detail">
                                    Detail
                                </a>

                                <a href="{{ route('admin.lokasi.edit', $lokasi->id) }}"
                                   class="btn-lokasi btn-edit">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.lokasi.destroy', $lokasi->id) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn-lokasi btn-hapus">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="9" class="data-kosong">
                            Belum ada data lokasi camping.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
