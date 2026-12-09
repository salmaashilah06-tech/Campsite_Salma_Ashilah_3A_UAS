@extends('layouts.admin')

@section('title', 'Check In')
@section('header', 'Check In Pengunjung')

@section('content')
@include('admin.partials.style')

@php
    $labelCI = ['waiting' => 'Menunggu', 'completed' => 'Sudah check-in'];
@endphp

<div class="ad-wrap">
    <div class="ad-head">
        <h3 class="ad-title">Data Check In</h3>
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
            <option value="belum" @selected(request('status') === 'belum')>Belum check-in</option>
            <option value="waiting" @selected(request('status') === 'waiting')>Menunggu konfirmasi</option>
            <option value="completed" @selected(request('status') === 'completed')>Sudah check-in</option>
        </select>
        <button class="ad-btn main">Filter</button>
    </form>

    <div class="ad-card">
        <table class="ad-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pemesan</th>
                    <th>Lokasi</th>
                    <th>Tgl Check-in</th>
                    <th>Slot</th>
                    <th>Status</th>
                    <th>Waktu Check-in</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $b)
                    @php $ci = $b->checkIn; $st = $ci->status ?? 'belum'; @endphp
                    <tr>
                        <td><strong>{{ $b->booking_code }}</strong></td>
                        <td>{{ $b->user->name ?? '-' }}</td>
                        <td>{{ $b->location->name ?? '-' }}</td>
                        <td style="white-space:nowrap">{{ \Carbon\Carbon::parse($b->check_in_date)->format('d-m-Y') }}</td>
                        <td>{{ $b->slot_count }}</td>
                        <td><span class="ad-badge {{ $st }}">{{ $labelCI[$st] ?? 'Belum check-in' }}</span></td>
                        <td style="white-space:nowrap">{{ $ci?->checked_in_at?->format('d-m-Y H:i') ?? '-' }}</td>
                        <td>
                            <div class="ad-actions">
                                <a href="{{ route('admin.checkin.show', $b->id) }}" class="ad-btn soft">Detail</a>

                                @if ($b->status === 'confirmed' && $st !== 'completed')
                                    <form action="{{ route('admin.checkin.konfirmasi', $b->id) }}" method="POST"
                                          onsubmit="return confirm('Konfirmasi check-in pengunjung ini?')">
                                        @csrf
                                        <button class="ad-btn ok">Konfirmasi</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="ad-empty">Belum ada pemesanan yang siap check-in.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('admin.partials.pager', ['p' => $bookings])
</div>
@endsection
