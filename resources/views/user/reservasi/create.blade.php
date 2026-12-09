@extends('layouts.user')

@section('title', 'Reservasi ' . $location->name)

@section('content')

<div class="cs-wrap" style="max-width: 650px;">
    <div class="cs-box">

        <h2 style="color:#245b3b; margin-top:0;">
            Reservasi: {{ $location->name }}
        </h2>

        <p>
            {{ $location->category->name ?? '-' }}
            &middot;
            Rp{{ number_format($location->price_per_night, 0, ',', '.') }} / malam
            &middot;
            Kapasitas {{ $location->capacity }} orang per slot
        </p>

        {{-- PESAN ERROR --}}
        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Reservasi belum berhasil:</strong>

            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- FORM RESERVASI --}}
        <form method="POST"
            action="{{ route('user.reservasi.store') }}">

            @csrf

            <input type="hidden"
                name="location_id"
                value="{{ $location->id }}">

            {{-- CHECK-IN --}}
            <div class="mb-3">
                <label for="check_in_date" class="form-label">
                    Tanggal Check-in
                </label>

                <input
                    type="date"
                    name="check_in_date"
                    id="check_in_date"
                    class="form-control"
                    min="{{ now()->format('Y-m-d') }}"
                    value="{{ old('check_in_date') }}"
                    required>
            </div>

            {{-- CHECK-OUT --}}
            <div class="mb-3">
                <label for="check_out_date" class="form-label">
                    Tanggal Check-out
                </label>

                <input
                    type="date"
                    name="check_out_date"
                    id="check_out_date"
                    class="form-control"
                    value="{{ old('check_out_date') }}"
                    required>

                <small class="text-muted">
                    Tanggal check-out harus setelah tanggal check-in.
                </small>
            </div>

            {{-- JUMLAH TAMU --}}
            <div class="mb-3">
                <label for="guest_count" class="form-label">
                    Jumlah Tamu
                </label>

                <input
                    type="number"
                    name="guest_count"
                    id="guest_count"
                    class="form-control"
                    min="1"
                    max="100"
                    value="{{ old('guest_count', 1) }}"
                    required>
            </div>

            {{-- JUMLAH SLOT --}}
            <div class="mb-3">
                <label for="slot_count" class="form-label">
                    Jumlah Slot
                </label>

                <input
                    type="number"
                    name="slot_count"
                    id="slot_count"
                    class="form-control"
                    min="1"
                    max="20"
                    value="{{ old('slot_count', 1) }}"
                    required>
            </div>

            {{-- CATATAN --}}
            <div class="mb-3">
                <label for="notes" class="form-label">
                    Catatan (opsional)
                </label>

                <textarea
                    name="notes"
                    id="notes"
                    rows="3"
                    class="form-control"
                    maxlength="500">{{ old('notes') }}</textarea>
            </div>

            {{-- TOMBOL --}}
            <button type="submit" class="cs-btn">
                Buat Pemesanan
            </button>

            <a href="{{ route('user.lokasi.index') }}"
                class="cs-btn cs-btn-abu">
                Batal
            </a>

        </form>

    </div>
</div>

@endsection

{{-- JAVASCRIPT TANGGAL --}}
@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const checkIn = document.getElementById('check_in_date');
        const checkOut = document.getElementById('check_out_date');

        function updateTanggalCheckout() {

            if (!checkIn.value) {
                checkOut.value = '';
                checkOut.removeAttribute('min');
                checkOut.disabled = true;
                return;
            }

            checkOut.disabled = false;

            const tanggal = checkIn.value.split('-').map(Number);

            const besok = new Date(
                tanggal[0],
                tanggal[1] - 1,
                tanggal[2] + 1
            );

            const tahun = besok.getFullYear();
            const bulan = String(besok.getMonth() + 1).padStart(2, '0');
            const hari = String(besok.getDate()).padStart(2, '0');

            const tanggalMinimal =
                tahun + '-' + bulan + '-' + hari;

            checkOut.min = tanggalMinimal;

            if (
                checkOut.value &&
                checkOut.value < tanggalMinimal
            ) {
                checkOut.value = '';
            }
        }

        checkIn.addEventListener('change', updateTanggalCheckout);

        // Jalankan ketika halaman pertama kali dibuka
        updateTanggalCheckout();

    });
</script>

@endpush