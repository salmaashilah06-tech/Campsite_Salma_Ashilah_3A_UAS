@extends('layouts.admin')

@section('content')
@include('admin.partials.style')

<div class="ad-wrap">
    <div class="ad-head">
        <h3 class="ad-title">Edit Kategori</h3>
    </div>

    <form action="{{ route('admin.kategori.update', $category->id) }}" method="POST" class="ad-form">
        @csrf
        @method('PUT')

        <div class="ad-field">
            <label for="name">Nama Kategori</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required>
            @error('name') <div class="ad-hint">{{ $message }}</div> @enderror
        </div>

        <div class="ad-field">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description">{{ old('description', $category->description) }}</textarea>
            @error('description') <div class="ad-hint">{{ $message }}</div> @enderror
        </div>

        <div class="ad-actions">
            <button class="ad-btn main">Perbarui</button>
            <a href="{{ route('admin.kategori.index') }}" class="ad-btn soft">Batal</a>
        </div>
    </form>
</div>
@endsection