@extends('layouts.admin')

@section('content')
@include('admin.partials.style')

<div class="ad-wrap">
    <div class="ad-head">
        <h3 class="ad-title">Data Pengguna</h3>
    </div>

    @if (session('sukses'))
        <div class="ad-alert ok">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="ad-alert err">{{ $errors->first() }}</div>
    @endif

    <form method="GET" class="ad-filter">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau email">
        <button class="ad-btn main">Cari</button>
    </form>

    <div class="ad-card">
        <table class="ad-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>{{ $users->firstItem() + $loop->index }}</td>
                        <td><strong>{{ $u->name }}</strong></td>
                        <td>{{ $u->email }}</td>
                        <td><span class="ad-badge {{ $u->role }}">{{ ucfirst($u->role) }}</span></td>
                        <td>{{ $u->created_at?->format('d-m-Y') }}</td>
                        <td>
                            <div class="ad-actions">
                                <a href="{{ route('admin.pengguna.show', $u->id) }}" class="ad-btn soft">Detail</a>
                                <a href="{{ route('admin.pengguna.edit', $u->id) }}" class="ad-btn warn">Edit</a>
                                <form action="{{ route('admin.pengguna.destroy', $u->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="ad-btn danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="ad-empty">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('admin.partials.pager', ['p' => $users])
</div>
@endsection