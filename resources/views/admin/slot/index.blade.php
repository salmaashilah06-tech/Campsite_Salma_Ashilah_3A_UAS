@extends('layouts.admin')

@section('title', 'Slot Ketersediaan')
@section('header', 'Pengaturan Slot')

@section('content')
@include('admin.partials.style')

<div class="ad-wrap">
    <div class="ad-head">
        <h3 class="ad-title">Slot per Tanggal</h3>
    </div>

    @if (session('sukses'))
        <div class="ad-alert ok">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="ad-alert err">{{ $errors->first() }}</div>
    @endif

    @if ($lokasi->isEmpty())
        <div class="ad-alert err">Belum ada lokasi. Tambahkan lokasi dulu di menu Lokasi.</div>
    @else
        {{-- FORM ISI SLOT --}}
        <form method="POST" action="{{ route('admin.slot.simpan') }}" class="ad-filter">
            @csrf
            <select name="location_id" title="Lokasi">
                @foreach ($lokasi as $l)
                    <option value="{{ $l->id }}"
                        @selected((int) old('location_id', $dipilih->id) === $l->id)>{{ $l->name }}</option>
                @endforeach
            </select>
            <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}"
                   min="{{ today()->toDateString() }}" title="Dari tanggal" required>
            <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}"
                   min="{{ today()->toDateString() }}" title="Sampai tanggal" required>
            <input type="number" name="total_slot" value="{{ old('total_slot') }}"
                   min="0" max="1000" placeholder="Total slot" title="Total slot per malam" required>
            <button class="ad-btn main">Simpan Slot</button>
        </form>

        <p style="margin:6px 0 18px; opacity:.75; font-size:13px;">
            Isi <strong>total slot</strong> per malam. Slot yang sudah dipesan pengunjung dikurangkan otomatis.
            Tanggal "sampai" ikut diisi (inklusif).
        </p>

        {{-- PILIH LOKASI YANG DITAMPILKAN --}}
        <form method="GET" class="ad-filter">
            <select name="location_id" onchange="this.form.submit()">
                @foreach ($lokasi as $l)
                    <option value="{{ $l->id }}" @selected($l->id === $dipilih->id)>{{ $l->name }}</option>
                @endforeach
            </select>
        </form>

        {{-- RINGKASAN 30 HARI --}}
        <div class="ad-card">
            <table class="ad-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Terpesan</th>
                        <th>Tersisa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hari as $h)
                        @php
                            $atur  = ! is_null($h['tersisa']);
                            $total = $atur ? $h['tersisa'] + $h['terpesan'] : null;
                        @endphp
                        <tr>
                            <td style="white-space:nowrap">{{ $h['tanggal']->locale('id')->translatedFormat('D, d-m-Y') }}</td>
                            <td>{{ $total ?? '-' }}</td>
                            <td>{{ $h['terpesan'] }}</td>
                            <td><strong>{{ $atur ? $h['tersisa'] : '-' }}</strong></td>
                            <td>
                                @if (! $atur)
                                    <span class="ad-badge belum">Belum diatur</span>
                                @elseif ($h['tersisa'] < 1)
                                    <span class="ad-badge rejected">Penuh</span>
                                @else
                                    <span class="ad-badge completed">Tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
