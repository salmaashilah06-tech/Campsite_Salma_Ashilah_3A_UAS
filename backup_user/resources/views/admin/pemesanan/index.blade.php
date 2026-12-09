@extends('layouts.admin')

@section('content')
<style>
    .pm-wrap { max-width: 1200px; }
    .pm-title { font-size: 1.4rem; font-weight: 700; color: #1a3d2f; margin: 0 0 18px; }

    .pm-alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 14px; font-size: .92rem; }
    .pm-alert.ok  { background: #e3f4ea; color: #1f6b3f; border: 1px solid #b9e2c9; }
    .pm-alert.err { background: #fdeaea; color: #a32b2b; border: 1px solid #f3c2c2; }

    .pm-filter { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
    .pm-filter input, .pm-filter select {
        padding: 9px 12px; border: 1px solid #cfd8d3; border-radius: 8px;
        font-size: .92rem; background: #fff; font-family: inherit;
    }
    .pm-filter input { min-width: 260px; }
    .pm-filter input:focus, .pm-filter select:focus { outline: none; border-color: #1a4a3a; }

    .pm-btn {
        display: inline-block; padding: 7px 14px; border: 0; border-radius: 8px;
        font-size: .85rem; font-weight: 600; cursor: pointer; text-decoration: none;
        font-family: inherit; line-height: 1.2;
    }
    .pm-btn.main    { background: #1a4a3a; color: #fff; }
    .pm-btn.detail  { background: #e8eeeb; color: #1a3d2f; }
    .pm-btn.ok      { background: #2e8b57; color: #fff; }
    .pm-btn.danger  { background: #c0392b; color: #fff; }
    .pm-btn:hover   { opacity: .88; }

    .pm-card { background: #fff; border-radius: 12px; box-shadow: 0 1px 4px rgba(0,0,0,.08); overflow-x: auto; }
    .pm-table { width: 100%; border-collapse: collapse; font-size: .9rem; }
    .pm-table th {
        background: #1a4a3a; color: #fff; text-align: left;
        padding: 12px 14px; font-weight: 600; white-space: nowrap;
    }
    .pm-table td { padding: 12px 14px; border-bottom: 1px solid #eef1ef; vertical-align: middle; }
    .pm-table tbody tr:hover { background: #f8faf9; }
    .pm-code { font-weight: 600; color: #1a3d2f; white-space: nowrap; }
    .pm-actions { display: flex; flex-wrap: wrap; gap: 6px; }
    .pm-actions form { margin: 0; }
    .pm-empty { text-align: center; color: #7b8a83; padding: 28px !important; }

    .pm-badge { display: inline-block; padding: 4px 11px; border-radius: 999px; font-size: .78rem; font-weight: 600; }
    .pm-badge.pending   { background: #fff3cd; color: #8a6d00; }
    .pm-badge.confirmed { background: #d7e8fb; color: #1b5aa6; }
    .pm-badge.cancelled { background: #e4e6e5; color: #5b6560; }
    .pm-badge.completed { background: #d9f1e2; color: #1f6b3f; }

    .pm-pager { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; font-size: .88rem; color: #5b6560; }
    .pm-pager .pm-btn.off { background: #eef1ef; color: #aab3ae; pointer-events: none; }
</style>

<div class="pm-wrap">
    <h3 class="pm-title">Data Pemesanan</h3>

    @if (session('sukses'))
        <div class="pm-alert ok">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="pm-alert err">{{ $errors->first() }}</div>
    @endif

    <form method="GET" class="pm-filter">
        <input type="text" name="cari" value="{{ request('cari') }}"
               placeholder="Cari kode atau nama pemesan">
        <select name="status">
            <option value="">Semua status</option>
            @foreach (['pending', 'confirmed', 'cancelled', 'completed'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="pm-btn main">Filter</button>
    </form>

    <div class="pm-card">
        <table class="pm-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pemesan</th>
                    <th>Lokasi</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Slot</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $b)
                    <tr>
                        <td class="pm-code">{{ $b->booking_code }}</td>
                        <td>{{ $b->user->name ?? '-' }}</td>
                        <td>{{ $b->location->name ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($b->check_in_date)->format('d-m-Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($b->check_out_date)->format('d-m-Y') }}</td>
                        <td>{{ $b->slot_count }}</td>
                        <td style="white-space:nowrap">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                        <td><span class="pm-badge {{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
                        <td>
                            <div class="pm-actions">
                                <a href="{{ route('admin.pemesanan.show', $b->id) }}"
                                   class="pm-btn detail">Detail</a>

                                @if ($b->status === 'pending')
                                    <form action="{{ route('admin.pemesanan.konfirmasi', $b->id) }}" method="POST">
                                        @csrf
                                        <button class="pm-btn ok">Konfirmasi</button>
                                    </form>
                                @endif

                                @if (in_array($b->status, ['pending', 'confirmed']))
                                    <form action="{{ route('admin.pemesanan.tolak', $b->id) }}" method="POST"
                                          onsubmit="return confirm('Batalkan pemesanan ini? Slot akan dikembalikan.')">
                                        @csrf
                                        <button class="pm-btn danger">Tolak</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="pm-empty">Belum ada pemesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($bookings->hasPages())
        <div class="pm-pager">
            <span>Halaman {{ $bookings->currentPage() }} dari {{ $bookings->lastPage() }}</span>
            <div class="pm-actions">
                <a href="{{ $bookings->previousPageUrl() }}"
                   class="pm-btn detail {{ $bookings->onFirstPage() ? 'off' : '' }}">&laquo; Sebelumnya</a>
                <a href="{{ $bookings->nextPageUrl() }}"
                   class="pm-btn detail {{ $bookings->hasMorePages() ? '' : 'off' }}">Berikutnya &raquo;</a>
            </div>
        </div>
    @endif
</div>
@endsection