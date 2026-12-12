@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('header', 'Profil Admin')

@section('content')
@include('admin.partials.style')

<div class="ad-wrap" style="max-width:800px">
    <div class="ad-head">
        <h3 class="ad-title">Profil Admin</h3> 
    </div>

    @if (session('sukses'))
        <div class="ad-alert ok">{{ session('sukses') }}</div>
    @endif

    <div class="ad-form" style="padding:8px 24px; margin-bottom:18px; max-width:none">
        <table class="ad-detail">
            <tr><th>Nama</th><td>{{ $user->name }}</td></tr>
            <tr><th>Email</th><td>{{ $user->email }}</td></tr>
            <tr><th>Role</th><td><span class="ad-badge {{ $user->role }}">{{ ucfirst($user->role) }}</span></td></tr>
            <tr><th>Terdaftar</th><td>{{ $user->created_at?->format('d-m-Y H:i') }}</td></tr>
            <tr><th>Terakhir diperbarui</th><td>{{ $user->updated_at?->format('d-m-Y H:i') }}</td></tr>
        </table>
    </div>

    <div class="ad-actions">
        <a href="{{ route('admin.dashboard') }}" class="ad-btn soft">Kembali</a>
        <a href="{{ route('admin.profil.edit') }}" class="ad-btn warn">Edit Profil</a>
    </div>
</div>
@endsection
