@extends('layouts.user')

@section('title', 'Reservasi ' . $location->name)

@section('content')

@php
$totalSlot = (int) ($location->total_slots ?? 1);
@endphp

<div class="reservasi-wrapper">
    <div class="reservasi-card">
  
        <div class="reservasi-header">
            <span class="reservasi-label">PEMESANAN CAMPSITE</span>
            <h2>Reservasi Lokasi</h2>
            <p>Lengkapi informasi berikut untuk melakukan pemesanan.</p>
        </div>

        <div class="lokasi-info">
            <div>
                <span class="info-label">Lokasi Camping</span>
                <h3>{{ $location->name }}</h3>
                <p>{{ $location->category->name ?? '-' }}</p>
            </div>

            <div class="info-harga">
                <strong>
                    Rp{{ number_format($location->price_per_night, 0, ',', '.') }}
                </strong>
                <span>per slot / malam</span>
            </div>
        </div>

        <div class="info-slot">
            <div>
                <strong>Ketersediaan Slot</strong>
                <p>Total slot yang disediakan untuk lokasi ini.</p>
            </div>
            <span>{{ $totalSlot }} Slot</span>
        </div>

        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Reservasi belum berhasil:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('user.reservasi.store') }}">
            @csrf

            <input type="hidden" name="location_id" value="{{ $location->id }}">

            <h4 class="form-section-title">Informasi Menginap</h4>

            <div class="form-grid">
                <div class="form-field">
                    <label for="check_in_date">Tanggal Check-in</label>
                    <input
                        type="date"
                        name="check_in_date"
                        id="check_in_date"
                        min="{{ now()->format('Y-m-d') }}"
                        value="{{ old('check_in_date') }}"
                        required>
                </div>

                <div class="form-field">
                    <label for="check_out_date">Tanggal Check-out</label>
                    <input
                        type="date"
                        name="check_out_date"
                        id="check_out_date"
                        value="{{ old('check_out_date') }}"
                        required>

                    <small>Tanggal check-out harus setelah check-in.</small>
                </div>
            </div>

            <div class="form-field">
                <label for="slot_count">Jumlah Slot yang Dipesan</label>
                <input
                    type="number"
                    name="slot_count"
                    id="slot_count"
                    min="1"
                    max="{{ $totalSlot }}"
                    value="{{ old('slot_count', 1) }}"
                    required>

                <small>
                    Maksimal pemesanan berdasarkan total slot lokasi:
                    {{ $totalSlot }} slot.
                </small>
            </div>

            <div class="form-field">
                <label for="guest_count">Jumlah Tamu</label>
                <input
                    type="number"
                    name="guest_count"
                    id="guest_count"
                    min="1"
                    max="100"
                    value="{{ old('guest_count', 1) }}"
                    required>

                <small>
                    Kapasitas maksimal {{ $location->capacity }} orang per slot.
                </small>
            </div>

            <div class="form-field">
                <label for="notes">Catatan (Opsional)</label>
                <textarea
                    name="notes"
                    id="notes"
                    rows="4"
                    maxlength="500"
                    placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes') }}</textarea>
            </div>

            <div class="reservasi-note">
                <strong>Informasi:</strong>
                <p>
                    Jumlah slot yang berhasil dipesan akan mengurangi
                    ketersediaan slot pada tanggal menginap.
                </p>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-reservasi">
                    Buat Pemesanan
                </button>

                <a href="{{ route('user.lokasi.index') }}" class="btn-kembali">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkIn = document.getElementById('check_in_date');
        const checkOut = document.getElementById('check_out_date');

        function updateTanggalCheckout() {
            if (!checkIn.value) {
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

            const tanggalMinimal = `${tahun}-${bulan}-${hari}`;

            checkOut.min = tanggalMinimal;

            if (checkOut.value && checkOut.value < tanggalMinimal) {
                checkOut.value = '';
            }
        }

        checkIn.addEventListener('change', updateTanggalCheckout);
        updateTanggalCheckout();
    });
</script>
@endpush
