@extends('layouts.admin')

@section('content')
@include('admin.partials.style')

<div class="ad-wrap" style="max-width:800px">
    <div class="ad-head">
        <h3 class="ad-title">Detail Pengguna</h3>
    </div>

    <div class="ad-form" style="padding:8px 24px; margin-bottom:18px">
        <table class="ad-detail">
            <tr><th>Nama</th><td>{{ $user->name }}</td></tr>
            <tr><th>Email</th><td>{{ $user->email }}</td></tr>
            <tr><th>Role</th><td><span class="ad-badge {{ $user->role }}">{{ ucfirst($user->role) }}</span></td></tr>
            <tr><th>Terdaftar</th><td>{{ $user->created_at?->format('d-m-Y H:i') }}</td></tr>
        </table>
    </div>

    <div class="ad-actions">
        <a href="{{ route('admin.pengguna.index') }}" class="ad-btn soft">Kembali</a>
        <a href="{{ route('admin.pengguna.edit', $user->id) }}" class="ad-btn warn">Edit</a>
    </div>
</div>
@endsection