@extends('layouts.user')

@section('title', 'Pembayaran')

@section('content')

<style>
    .pay-wrap {
        max-width: 720px;
        margin: 35px auto;
        padding: 0 15px;
    }

    .pay-card {
        background: #fff;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 5px 22px rgba(0, 0, 0, .07);
    }

    .pay-title {
        color: #245b3b;
        font-size: 27px;
        margin: 0 0 8px;
    }

    .pay-subtitle {
        color: #777;
        margin-bottom: 23px;
    }

    .pay-info {
        background: #f4f8f4;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 24px;
    }

    .pay-info-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 11px 0;
        border-bottom: 1px solid #dfe8df;
    }

    .pay-info-row:last-child {
        border-bottom: none;
    }

    .pay-info-row strong {
        text-align: right;
    }

    .pay-total {
        color: #245b3b;
        font-size: 20px;
    }

    .pay-field {
        margin-bottom: 20px;
    }

    .pay-field label {
        display: block;
        font-weight: 650;
        margin-bottom: 9px;
        color: #34483b;
    }

    .pay-field select,
    .pay-field input {
        width: 100%;
        padding: 13px;
        border: 1px solid #d5ddd6;
        border-radius: 9px;
        font-size: 15px;
        background: #fff;
        box-sizing: border-box;
    }

    .rekening-box {
        display: none;
        background: #edf6ef;
        border: 1px solid #c9dfce;
        border-radius: 13px;
        padding: 20px;
        margin: 12px 0 23px;
    }

    .rekening-box h4 {
        color: #245b3b;
        margin: 0 0 15px;
        font-size: 17px;
    }

    .rekening-nomor {
        font-size: 22px;
        font-weight: 750;
        color: #194b35;
        letter-spacing: 1px;
        overflow-wrap: anywhere;
        margin: 8px 0;
    }

    .rekening-pemilik {
        color: #52665a;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .btn-copy {
        background: #fff;
        color: #245b3b;
        border: 1px solid #245b3b;
        padding: 9px 14px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 650;
    }

    .pay-note {
        color: #65756a;
        font-size: 13px;
        line-height: 1.6;
        margin-top: 12px;
    }

    .pay-btn {
        width: 100%;
        background: #245b3b;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 14px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
    }

    .pay-btn:hover {
        background: #19452d;
    }

    .pay-alert {
        background: #fff3cd;
        color: #856404;
        padding: 12px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    @media(max-width: 550px) {
        .pay-card {
            padding: 20px;
        }

        .pay-info-row {
            flex-direction: column;
            gap: 5px;
        }

        .pay-info-row strong {
            text-align: left;
        }
    }
</style>

<div class="pay-wrap">
    <div class="pay-card">

        <h2 class="pay-title">
            Pembayaran
        </h2>

        <p class="pay-subtitle">
            Silakan pilih metode pembayaran dan lakukan transfer sesuai informasi rekening.
        </p>

        @include('user.partials.alert')

        {{-- Informasi pemesanan --}}
        <div class="pay-info">

            <div class="pay-info-row">
                <span>Kode Pemesanan</span>
                <strong>{{ $booking->booking_code }}</strong>
            </div>

            <div class="pay-info-row">
                <span>Lokasi</span>
                <strong>{{ $booking->location->name ?? '-' }}</strong>
            </div>

            <div class="pay-info-row">
                <span>Check-in</span>
                <strong>
                    {{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}
                </strong>
            </div>

            <div class="pay-info-row">
                <span>Check-out</span>
                <strong>
                    {{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}
                </strong>
            </div>

            <div class="pay-info-row">
                <span>Total yang harus dibayar</span>
                <strong class="pay-total">
                    Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                </strong>
            </div>

        </div>

        <form action="{{ route('user.pembayaran.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <input type="hidden"
                name="booking_id"
                value="{{ $booking->id }}">

            {{-- Pilihan metode --}}
            <div class="pay-field">
                <label for="payment_method">
                    Metode Pembayaran
                </label>

                <select name="payment_method"
                    id="payment_method"
                    required>

                    <option value="">-- Pilih Metode Pembayaran --</option>

                    @foreach ($metode as $item)
                    <option value="{{ $item }}"
                        {{ old('payment_method') == $item ? 'selected' : '' }}>
                        {{ $item }}
                    </option>
                    @endforeach

                </select>
            </div>

            {{-- Informasi rekening --}}
            <div class="rekening-box" id="rekeningBox">

                <h4 id="rekeningJudul">
                    Informasi Pembayaran
                </h4>

                <small>Nomor Rekening / Akun</small>

                <div class="rekening-nomor" id="rekeningNomor">
                    -
                </div>

                <div class="rekening-pemilik" id="rekeningPemilik">
                    -
                </div>

                <button type="button"
                    class="btn-copy"
                    id="btnCopy">
                    Salin Nomor
                </button>

                <p class="pay-note">
                    Silakan transfer sesuai nominal total pembayaran.
                    Pastikan nama pemilik rekening dan nomor tujuan sudah benar.
                </p>

            </div>

            {{-- Upload bukti --}}
            <div class="pay-field">
                <label for="payment_proof">
                    Upload Bukti Pembayaran
                </label>

                <input type="file"
                    name="payment_proof"
                    id="payment_proof"
                    accept=".jpg,.jpeg,.png,.pdf"
                    required>

                <small style="color:#777;">
                    Format JPG, PNG, atau PDF. Maksimal 2 MB.
                </small>
            </div>

            <button type="submit" class="pay-btn">
                Kirim Bukti Pembayaran
            </button>

        </form>

    </div>
</div>

<script>
    // GANTI DATA CONTOH INI DENGAN REKENING ASLI CAMPSITE
    const dataPembayaran = {
        'Transfer BCA': {
            judul: 'Informasi Rekening BCA',
            nomor: '1234567890',
            pemilik: 'Admin Campsite'
        },

        'Transfer BRI': {
            judul: 'Informasi Rekening BRI',
            nomor: '0987654321',
            pemilik: 'Admin Campsite'
        },

        'Transfer Mandiri': {
            judul: 'Informasi Rekening Mandiri',
            nomor: '112233445566',
            pemilik: 'Admin Campsite'
        },

        'DANA': {
            judul: 'Informasi Akun DANA',
            nomor: '081234567890',
            pemilik: 'Admin Campsite'
        },

        'GoPay': {
            judul: 'Informasi Akun GoPay',
            nomor: '082123456789',
            pemilik: 'Admin Campsite'
        }
    };

    const pilihan = document.getElementById('payment_method');
    const box = document.getElementById('rekeningBox');
    const judul = document.getElementById('rekeningJudul');
    const nomor = document.getElementById('rekeningNomor');
    const pemilik = document.getElementById('rekeningPemilik');
    const tombolSalin = document.getElementById('btnCopy');

    function tampilkanRekening() {
        const metode = pilihan.value;
        const data = dataPembayaran[metode];

        if (!data) {
            box.style.display = 'none';
            return;
        }

        box.style.display = 'block';
        judul.textContent = data.judul;
        nomor.textContent = data.nomor;
        pemilik.textContent = 'Atas Nama: ' + data.pemilik;
    }

    pilihan.addEventListener('change', tampilkanRekening);

    tombolSalin.addEventListener('click', function() {
        const teks = nomor.textContent;

        if (!teks || teks.startsWith('ISI_')) {
            alert('Nomor rekening belum diisi dengan nomor yang sebenarnya.');
            return;
        }

        navigator.clipboard.writeText(teks)
            .then(() => alert('Nomor berhasil disalin.'))
            .catch(() => alert('Tidak dapat menyalin nomor rekening.'));
    });

    // Mempertahankan pilihan jika validasi sebelumnya gagal
    tampilkanRekening();
</script>

@endsection