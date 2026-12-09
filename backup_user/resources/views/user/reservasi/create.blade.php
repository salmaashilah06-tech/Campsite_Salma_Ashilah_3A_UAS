@extends('layouts.user')

@section('title', 'Reservasi ' . $location->name)

@section('content')
<div class="cs-wrap" style="max-width: 650px;">
    <div class="cs-box">

        <h2 style="color:#245b3b; margin-top:0;">Reservasi: {{ $location->name }}</h2>
        <p>
            {{ $location->category->name ?? '-' }} &middot;
            Rp{{ number_format($location->price_per_night, 0, ',', '.') }} / malam &middot;
            Kapasitas {{ $location->capacity }} orang per slot
        </p>

        @if ($errors->any())
            <div style="background:#fee2e2; color:#991b1b; padding:12px 16px; border-radius:8px; margin-bottom:16px;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('user.reservasi.store') }}">
            @csrf
            <input type="hidden" name="location_id" value="{{ $location->id }}">

            <div class="mb-3">
                <label for="check_in_date">Tanggal Check-in</label>
                <input type="date" name="check_in_date" id="check_in_date" class="form-control"
                       min="{{ date('Y-m-d') }}" value="{{ old('check_in_date') }}" required>
            </div>

            <div class="mb-3">
                <label for="check_out_date">Tanggal Check-out</label>
                <input type="date" name="check_out_date" id="check_out_date" class="form-control"
                       min="{{ date('Y-m-d') }}" value="{{ old('check_out_date') }}" required>
            </div>

            <div class="mb-3">
                <label for="guest_count">Jumlah Tamu</label>
                <input type="number" name="guest_count" id="guest_count" class="form-control"
                       min="1" value="{{ old('guest_count', 1) }}" required>
            </div>

            <div class="mb-3">
                <label for="slot_count">Jumlah Slot</label>
                <input type="number" name="slot_count" id="slot_count" class="form-control"
                       min="1" value="{{ old('slot_count', 1) }}" required>
            </div>

            <div class="mb-3">
                <label for="notes">Catatan (opsional)</label>
                <textarea name="notes" id="notes" rows="3" class="form-control">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="cs-btn">Buat Pemesanan</button>
            <a href="{{ route('user.lokasi.show', $location->id) }}" class="cs-btn cs-btn-abu">Batal</a>
        </form>

    </div>
</div>
@endsection
