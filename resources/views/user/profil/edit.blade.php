@extends('layouts.user')

@section('title', 'Edit Profil')

@section('content')
<div class="cs-wrap" style="max-width:700px;">
    <div class="cs-box">
        <h2 style="color:#245b3b; margin-top:0;">Edit Profil</h2>
        @include('user.partials.alert')
        <form method="POST" action="{{ route('user.profil.update') }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>
            <p class="text-muted">Kosongkan bagian password jika tidak ingin menggantinya.</p>
            <div class="mb-3">
                <label for="current_password" class="form-label">Password lama</label>
                <input type="password" name="current_password" id="current_password" class="form-control">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password baru (minimal 8 karakter)</label>
                <input type="password" name="password" id="password" class="form-control">
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Ulangi password baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
            </div>
            <button type="submit" class="cs-btn">Simpan</button>
            <a href="{{ route('user.profil.index') }}" class="cs-btn cs-btn-abu">Batal</a>
        </form>
    </div>
</div>
@endsection
