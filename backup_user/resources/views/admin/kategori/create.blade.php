@extends('layouts.admin')

@section('content')
@include('admin.partials.style')

<div class="ad-wrap">
    <div class="ad-head">
        <h3 class="ad-title">Tambah Kategori</h3>
    </div>

    <form action="{{ route('admin.kategori.store') }}" method="POST" class="ad-form">
        @csrf

        <div class="ad-field">
            <label for="name">Nama Kategori</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <div class="ad-hint">{{ $message }}</div> @enderror
        </div>

        <div class="ad-field">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
            @error('description') <div class="ad-hint">{{ $message }}</div> @enderror
        </div>

        <div class="ad-actions">
            <button class="ad-btn main">Simpan</button>
            <a href="{{ route('admin.kategori.index') }}" class="ad-btn soft">Batal</a>
        </div>
    </form>
</div>
@endsection