@extends('layouts.admin')

@section('title', 'Tambah Lokasi')
@section('header', 'Tambah Lokasi')

@section('content')
<div class="box">
    <form method="POST" action="{{ route('admin.lokasi.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.lokasi.form')
    </form>
</div>
@endsection