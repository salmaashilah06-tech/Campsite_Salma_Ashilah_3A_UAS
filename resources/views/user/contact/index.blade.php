@extends('layouts.user')

@section('title', 'Kontak')

@section('content')
<div class="cs-wrap" style="max-width:600px;">
    <div class="cs-box">
        <h2 style="color:#245b3b; margin-top:0;">Hubungi Kami</h2>
        <p class="text-muted">
            Punya pertanyaan atau membutuhkan bantuan? Silakan kirim pesan kepada kami.
        </p>

        @include('user.partials.alert')

        <form method="POST" action="{{ route('user.contact.kirim') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    required
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="message" class="form-label">Pesan</label>
                <textarea
                    name="message"
                    id="message"
                    rows="5"
                    class="form-control @error('message') is-invalid @enderror"
                    required
                >{{ old('message') }}</textarea>
                @error('message')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="cs-btn">
                Kirim Pesan
            </button>
        </form>
    </div>
</div>
@endsection