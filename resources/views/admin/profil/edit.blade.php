@extends('layouts.admin')

@section('title', 'Edit Profil Admin')
@section('header', 'Profil Admin')

@section('content')
@include('admin.partials.style')

<div class="ad-wrap" style="max-width:800px">
    <div class="ad-head">
        <h3 class="ad-title">Edit Profil</h3>
    </div>

    @if ($errors->any())
        <div class="ad-alert err">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.profil.update') }}" method="POST" class="ad-form">
        @csrf
        @method('PUT')

        <div class="ad-field">
            <label for="name">Nama</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="ad-field">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <hr style="border:0; border-top:1px solid #eef1ef; margin:22px 0">
        <p style="font-size:.85rem; color:#5b6560; margin-bottom:14px">
            Kosongkan bagian password jika tidak ingin menggantinya.
        </p>

        <div class="ad-field">
            <label for="current_password">Password Lama</label>
            <input type="password" name="current_password" id="current_password" autocomplete="current-password">
        </div>

        <div class="ad-field">
            <label for="password">Password Baru</label>
            <input type="password" name="password" id="password" autocomplete="new-password">
            <div style="font-size:.8rem; color:#7b8a83; margin-top:4px">Minimal 8 karakter.</div>
        </div>

        <div class="ad-field">
            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password">
        </div>

        <div class="ad-actions">
            <button type="submit" class="ad-btn main">Simpan</button>
            <a href="{{ route('admin.profil.index') }}" class="ad-btn soft">Batal</a>
        </div>
    </form>
</div>
@endsection
