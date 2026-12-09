@extends('layouts.admin')

@section('title', 'Data Lokasi')
@section('header', 'Data Lokasi Campsite')

@push('styles')
<style>
    .box { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
    .search-form { display: flex; gap: 10px; margin-bottom: 20px; }
    .search-form input { flex: 1; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; }
    .btn { padding: 10px 16px; border: 0; border-radius: 8px; cursor: pointer; font-size: 14px; }
    .btn-cari { background: #16a34a; color: #fff; }
    .btn-hapus { background: #dc2626; color: #fff; padding: 6px 12px; }
    table.data { width: 100%; border-collapse: collapse; }
    table.data th, table.data td { padding: 12px; text-align: left; border-bottom: 1px solid #e5e7eb; }
    table.data th { background: #f9fafb; font-size: 13px; color: #6b7280; }
    .badge { padding: 4px 10px; border-radius: 999px; font-size: 12px; }
    .badge-aktif { background: #dcfce7; color: #166534; }
    .badge-nonaktif { background: #fee2e2; color: #991b1b; }
    .alert-ok { background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
</style>
@endpush

@section('content')
<div class="box">

<a href="{{ route('admin.lokasi.create') }}" class="btn btn-cari" style="display:inline-block; text-decoration:none; margin-bottom:16px;">+ Tambah Lokasi</a>

    @if (session('sukses'))
        <div class="alert-ok">{{ session('sukses') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.lokasi.index') }}" class="search-form">
        <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Cari nama lokasi...">
        <button type="submit" class="btn btn-cari">Cari</button>
    </form>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Alamat</th>
                <th>Harga / Malam</th>
                <th>Kapasitas</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($locations as $lokasi)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $lokasi->name }}</td>
                    <td>{{ $lokasi->category->name ?? '-' }}</td>
                    <td>{{ $lokasi->address }}</td>
                    <td>Rp {{ number_format($lokasi->price_per_night, 0, ',', '.') }}</td>
                    <td>{{ $lokasi->capacity }}</td>
                    <td>
                        @if ($lokasi->is_active)
                            <span class="badge badge-aktif">Aktif</span>
                        @else
                            <span class="badge badge-nonaktif">Nonaktif</span>
                        @endif
                    </td>
                    <td>

                    <a href="{{ route('admin.lokasi.edit', $lokasi->id) }}" class="btn btn-cari" style="display:inline-block; text-decoration:none; padding:6px 12px; margin-bottom:6px;">Edit</a>
                        <form method="POST" action="{{ route('admin.lokasi.destroy', $lokasi->id) }}"
                              onsubmit="return confirm('Hapus lokasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data lokasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
