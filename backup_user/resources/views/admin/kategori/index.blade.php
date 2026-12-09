@extends('layouts.admin')

@section('content')
@include('admin.partials.style')

<div class="ad-wrap">
    <div class="ad-head">
        <h3 class="ad-title">Data Kategori</h3>
        <a href="{{ route('admin.kategori.create') }}" class="ad-btn main">+ Tambah Kategori</a>
    </div>

    @if (session('sukses'))
        <div class="ad-alert ok">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="ad-alert err">{{ $errors->first() }}</div>
    @endif

    <form method="GET" class="ad-filter">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama kategori">
        <button class="ad-btn main">Cari</button>
    </form>

    <div class="ad-card">
        <table class="ad-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $c)
                    <tr>
                        <td>{{ $categories->firstItem() + $loop->index }}</td>
                        <td><strong>{{ $c->name }}</strong></td>
                        <td>{{ \Illuminate\Support\Str::limit($c->description, 70) ?: '-' }}</td>
                        <td>{{ $c->locations_count }}</td>
                        <td>
                            <div class="ad-actions">
                                <a href="{{ route('admin.kategori.edit', $c->id) }}" class="ad-btn warn">Edit</a>
                                <form action="{{ route('admin.kategori.destroy', $c->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="ad-btn danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="ad-empty">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('admin.partials.pager', ['p' => $categories])
</div>
@endsection