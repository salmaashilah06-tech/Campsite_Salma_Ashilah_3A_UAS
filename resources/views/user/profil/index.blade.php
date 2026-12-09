@extends('layouts.user')

@section('title', 'Profil Saya')

@section('content')
<div class="cs-wrap" style="max-width:700px;">
    <div class="cs-box">
        <h2 style="color:#245b3b; margin-top:0;">Profil Saya</h2>
        @include('user.partials.alert')
        <table class="table">
            <tr><td>Nama</td><td>{{ $user->name }}</td></tr>
            <tr><td>Email</td><td>{{ $user->email }}</td></tr>
            <tr><td>Terdaftar</td><td>{{ $user->created_at?->format('d/m/Y') }}</td></tr>
        </table>
        <a href="{{ route('user.profil.edit') }}" class="cs-btn">Edit Profil</a>
    </div>
</div>
@endsection
