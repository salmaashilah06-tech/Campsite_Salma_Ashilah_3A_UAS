@extends('layouts.admin')

@section('title', 'Transaksi')
@section('header', 'Transaksi Pembayaran')

@section('content')
@include('admin.partials.style')

<div class="ad-wrap">
    <div class="ad-head">
        <h3 class="ad-title">Data Transaksi</h3>
    </div>

    @if (session('sukses'))
        <div class="ad-alert ok">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="ad-alert err">{{ $errors->first() }}</div>
    @endif

    <form method="GET" class="ad-filter">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari kode atau nama pemesan">
        <select name="status">
            <option value="">Semua status</option>
            @foreach (['pending' => 'Pending', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected(request('status') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="ad-btn main">Filter</button>
    </form>

    <div class="ad-card">
        <table class="ad-table">
            <thead>
                <tr>
                    <th>Kode Pemesanan</th>
                    <th>Pemesan</th>
                    <th>Lokasi</th>
                    <th>Metode</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $p)
                    <tr>
                        <td><strong>{{ $p->booking->booking_code ?? '-' }}</strong></td>
                        <td>{{ $p->booking->user->name ?? '-' }}</td>
                        <td>{{ $p->booking->location->name ?? '-' }}</td>
                        <td>{{ $p->payment_method }}</td>
                        <td style="white-space:nowrap">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                        <td style="white-space:nowrap">{{ $p->created_at?->format('d-m-Y H:i') }}</td>
                        <td><span class="ad-badge {{ $p->status }}">{{ ['pending' => 'Pending', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'][$p->status] ?? $p->status }}</span></td>
                        <td>
                            <div class="ad-actions">
                                <a href="{{ route('admin.transaksi.show', $p->id) }}" class="ad-btn soft">Detail</a>

                                @if ($p->status === 'pending')
                                    <form action="{{ route('admin.transaksi.verifikasi', $p->id) }}" method="POST">
                                        @csrf
                                        <button class="ad-btn ok">Verifikasi</button>
                                    </form>
                                    <form action="{{ route('admin.transaksi.tolak', $p->id) }}" method="POST"
                                          onsubmit="return confirm('Tolak pembayaran ini?')">
                                        @csrf
                                        <button class="ad-btn danger">Tolak</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="ad-empty">Belum ada transaksi pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('admin.partials.pager', ['p' => $payments])
</div>
@endsection
