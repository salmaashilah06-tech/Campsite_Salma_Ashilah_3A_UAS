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

@push('styles')
<style>
    .reservasi-wrapper {
        max-width: 760px;
        margin: 45px auto;
        padding: 0 18px;
    }

    .reservasi-card {
        background: #fff;
        padding: 35px;
        border-radius: 18px;
        border: 1px solid #eee5da;
        box-shadow: 0 5px 22px rgba(75, 54, 35, .07);
    }

    .reservasi-header {
        margin-bottom: 25px;
    }

    .reservasi-label {
        color: #a16e48;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
    }

    .reservasi-header h2 {
        color: #493728;
        font-size: 27px;
        font-weight: 700;
        margin: 8px 0;
    }

    .reservasi-header p {
        color: #81776e;
        margin: 0;
    }

    .lokasi-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 20px;
        background: #faf5ee;
        border: 1px solid #eee3d5;
        border-radius: 13px;
        margin-bottom: 15px;
    }

    .info-label {
        color: #967b64;
        font-size: 12px;
    }

    .lokasi-info h3 {
        color: #493728;
        font-size: 19px;
        font-weight: 700;
        margin: 5px 0;
    }

    .lokasi-info p {
        color: #81776e;
        font-size: 13px;
        margin: 0;
    }

    .info-harga {
        text-align: right;
        display: flex;
        flex-direction: column;
    }

    .info-harga strong {
        color: #a16e48;
        font-size: 17px;
    }

    .info-harga span {
        color: #81776e;
        font-size: 11px;
    }

    .info-slot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        background: #f5f0e8;
        padding: 15px 18px;
        border-radius: 12px;
        margin-bottom: 28px;
    }

    .info-slot strong {
        color: #493728;
        font-size: 14px;
    }

    .info-slot p {
        color: #81776e;
        font-size: 12px;
        margin: 4px 0 0;
    }

    .info-slot>span {
        background: #a16e48;
        color: white;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .form-section-title {
        color: #493728;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .form-field {
        margin-bottom: 20px;
    }

    .form-field label {
        display: block;
        color: #493728;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-field input,
    .form-field textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #e5d9cb;
        border-radius: 9px;
        background: #fffdfa;
        color: #493728;
        font-size: 14px;
        outline: none;
        box-sizing: border-box;
    }

    .form-field input:focus,
    .form-field textarea:focus {
        border-color: #b7835b;
        box-shadow: 0 0 0 3px rgba(183, 131, 91, .12);
    }

    .form-field small {
        display: block;
        color: #8b8177;
        font-size: 12px;
        margin-top: 6px;
    }

    .reservasi-note {
        background: #faf5ee;
        border-left: 4px solid #b7835b;
        padding: 13px 16px;
        border-radius: 7px;
        margin: 8px 0 25px;
    }

    .reservasi-note strong {
        color: #684a35;
        font-size: 13px;
    }

    .reservasi-note p {
        color: #81776e;
        font-size: 12px;
        margin: 5px 0 0;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-reservasi,
    .btn-kembali {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 12px 22px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-reservasi {
        background: #a16e48;
        color: white;
        border: 1px solid #a16e48;
    }

    .btn-reservasi:hover {
        background: #835536;
        color: white;
    }

    .btn-kembali {
        background: #f3eee7;
        color: #684a35;
        border: 1px solid #e5d9cb;
    }

    .btn-kembali:hover {
        background: #e9dfd2;
        color: #493728;
    }

    @media (max-width: 600px) {
        .reservasi-card {
            padding: 22px 18px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .lokasi-info {
            align-items: flex-start;
            flex-direction: column;
        }

        .info-harga {
            text-align: left;
        }
    }
</style>
@endpush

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