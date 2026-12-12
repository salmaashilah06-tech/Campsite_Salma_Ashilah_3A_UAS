@extends('layouts.admin')

@section('content')
@include('admin.partials.style')

<div class="ad-wrap">

    <div class="ad-head">
        <h3 class="ad-title">Data Kategori</h3>

        <a href="{{ route('admin.kategori.create') }}" class="ad-btn main">
            + Tambah Kategori
        </a>
    </div>

    {{-- Pesan berhasil --}}
    @if (session('sukses'))
        <div class="ad-alert ok">
            {{ session('sukses') }}
        </div>
    @endif

    {{-- Pesan error --}}
    @if ($errors->any())
        <div class="ad-alert err">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Pencarian --}}
    <form action="{{ route('admin.kategori.index') }}"
          method="GET"
          class="ad-filter">

        <input
            type="text"
            name="cari"
            value="{{ request('cari') }}"
            placeholder="Cari nama kategori">

        <button type="submit" class="ad-btn main">
            Cari
        </button>

        @if(request('cari'))
            <a href="{{ route('admin.kategori.index') }}"
               class="ad-btn warn">
                Reset
            </a>
        @endif
    </form>

    {{-- Tabel kategori --}}
    <div class="ad-card">
        <table class="ad-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Pesanan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($categories as $c)
                    <tr>
                        <td>
                            {{ $categories->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <strong>{{ $c->name }}</strong>
                        </td>

                        <td>
                            {{ \Illuminate\Support\Str::limit($c->description, 70) ?: '-' }}
                        </td>

                        <td>
                            {{ $c->bookings_count }}
                        </td>

                        <td>
                            <div class="ad-actions">

                                <a href="{{ route('admin.kategori.edit', $c->id) }}"
                                   class="ad-btn warn">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.kategori.destroy', ['id' => $c->id]) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="ad-btn danger">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="ad-empty">
                            Belum ada kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    @include('admin.partials.pager', ['p' => $categories])

</div>
@endsection
