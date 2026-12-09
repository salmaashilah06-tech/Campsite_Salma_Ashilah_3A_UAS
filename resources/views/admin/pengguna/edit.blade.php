@extends('layouts.admin')

@section('content')
@include('admin.partials.style')

<div class="ad-wrap">
    <div class="ad-head">
        <h3 class="ad-title">Edit Pengguna</h3>
    </div>

    <form action="{{ route('admin.pengguna.update', $user->id) }}" method="POST" class="ad-form">
        @csrf
        @method('PUT')

        <div class="ad-field">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name') <div class="ad-hint">{{ $message }}</div> @enderror
        </div>

        <div class="ad-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email') <div class="ad-hint">{{ $message }}</div> @enderror
        </div>

        <div class="ad-field">
            <label for="role">Role</label>
            <select id="role" name="role">
                <option value="user"  @selected(old('role', $user->role) === 'user')>User</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            </select>
            @error('role') <div class="ad-hint">{{ $message }}</div> @enderror
        </div>

        <div class="ad-actions">
            <button class="ad-btn main">Perbarui</button>
            <a href="{{ route('admin.pengguna.show', $user->id) }}" class="ad-btn soft">Batal</a>
        </div>
    </form>
</div>
@endsection