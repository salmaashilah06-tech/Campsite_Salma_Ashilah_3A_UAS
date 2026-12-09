@extends('layouts.user')

@section('title', 'Login')

@section('content')
<div class="container py-5" style="max-width: 420px;">
    <h2 class="mb-4">Login</h2>

    @if (session('sukses'))
    <div class="alert alert-success">{{ session('sukses') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

    <form method="POST" action="{{ route('login.proses') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Masuk</button>
    </form>

    <p class="mt-3">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</div>
@endsection
