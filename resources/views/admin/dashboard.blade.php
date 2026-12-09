@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard Admin')

@push('styles')
<style>
    .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
    .stat-card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
    .stat-card h3 { margin: 0; font-size: 14px; color: #6b7280; font-weight: 500; }
    .stat-card p { margin: 8px 0 0; font-size: 32px; font-weight: 700; }
</style>
@endpush

@section('content')
<div class="stat-grid">
    <div class="stat-card">
        <h3>Total Lokasi</h3>
        <p>{{ $totalLokasi }}</p>
    </div>

    <div class="stat-card">
        <h3>Total Pemesanan</h3>
        <p>{{ $totalPemesanan }}</p>
    </div>

    <div class="stat-card">
        <h3>Total Pengguna</h3>
        <p>{{ $totalPengguna }}</p>
    </div>
</div>
@endsection
