@extends('layouts.admin')

@section('title', 'Edit Lokasi')
@section('header', 'Edit Lokasi')

@section('content')
<div class="box">
    <form method="POST"
        action="{{ route('admin.lokasi.update', $lokasi->id) }}"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.lokasi.form')
    </form>
</div>
@endsection