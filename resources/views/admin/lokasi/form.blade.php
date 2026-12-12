@push('styles')
<style>
    .box {
        background: #fff;
        border-radius: 14px;
        padding: 26px;
        box-shadow: 0 3px 12px rgba(73, 55, 43, .07);
        max-width: 750px;
    }

    .field {
        margin-bottom: 20px;
    }

    .field label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 14px;
        color: #49372b;
    }

    .field input[type=text],
    .field input[type=number],
    .field input[type=file],
    .field select,
    .field textarea {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #ded4ca;
        border-radius: 9px;
        box-sizing: border-box;
        font-family: inherit;
        background: #fff;
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
        outline: none;
        border-color: #b77b50;
        box-shadow: 0 0 0 3px rgba(183, 123, 80, .12);
    }

    .field input[type=checkbox] {
        accent-color: #b77b50;
    }

    .btn {
        padding: 11px 20px;
        border: 0;
        border-radius: 9px;
        cursor: pointer;
        font-size: 14px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-simpan {
        background: #b77b50;
        color: #fff;
    }

    .btn-simpan:hover {
        background: #99613d;
        color: #fff;
    }

    .btn-batal {
        background: #eee7df;
        color: #49372b;
    }

    .btn-batal:hover {
        background: #e2d5c8;
        color: #49372b;
    }

    .alert-err {
        background: #fff0ed;
        color: #a33b2b;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 20px;
    }

    .gambar-lama,
    .preview-foto {
        max-width: 220px;
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 10px;
        display: block;
        margin-bottom: 12px;
    }

    .keterangan {
        font-size: 12px;
        color: #8b7563;
        margin-top: 7px;
    }

    .info-slot {
        background: #faf5ef;
        border: 1px solid #eadbcb;
        padding: 13px 15px;
        border-radius: 9px;
        color: #70543f;
        font-size: 13px;
        margin-bottom: 20px;
    }
</style>
@endpush

@if ($errors->any())
    <div class="alert-err">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="box">

    <div class="field">
        <label for="category_id">Kategori</label>
        <select name="category_id" id="category_id" required>
            <option value="">-- Pilih kategori --</option>
            @foreach ($categories as $kategori)
                <option value="{{ $kategori->id }}"
                    {{ old('category_id', $lokasi->category_id ?? '') == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="name">Nama Lokasi</label>
        <input type="text" name="name" id="name"
            value="{{ old('name', $lokasi->name ?? '') }}" required>
    </div>

    <div class="field">
        <label for="description">Deskripsi</label>
        <textarea name="description" id="description" rows="4" required>{{ old('description', $lokasi->description ?? '') }}</textarea>
    </div>

    <div class="field">
        <label for="address">Alamat</label>
        <input type="text" name="address" id="address"
            value="{{ old('address', $lokasi->address ?? '') }}" required>
    </div>

    <div class="field">
        <label for="price_per_night">Harga per Malam (Rp)</label>
        <input type="number" name="price_per_night" id="price_per_night"
            min="0" step="1000"
            value="{{ old('price_per_night', isset($lokasi) ? (int) $lokasi->price_per_night : '') }}"
            required>
    </div>

    <div class="field">
        <label for="capacity">Kapasitas (orang)</label>
        <input type="number" name="capacity" id="capacity"
            min="1"
            value="{{ old('capacity', $lokasi->capacity ?? '') }}"
            required>
        <p class="keterangan">Jumlah maksimal orang dalam satu slot camping.</p>
    </div>

    <div class="info-slot">
        <strong>Pengaturan Slot Camping</strong>
        <p class="mb-0 mt-1">
            Jumlah slot adalah banyaknya tempat camping yang dapat dipesan
            oleh pengunjung pada lokasi ini.
        </p>
    </div>

    <div class="field">
        <label for="total_slots">Jumlah Slot Camping</label>
        <input type="number" name="total_slots" id="total_slots"
            min="1"
            value="{{ old('total_slots', $lokasi->total_slots ?? 1) }}"
            required>
        <p class="keterangan">
            Contoh: jika tersedia 10 tempat camping, masukkan angka 10.
        </p>
    </div>

    <div class="field">
        <label for="image">Foto Lokasi</label>

        @if (!empty($lokasi->image))
            <img
                src="{{ asset('storage/' . $lokasi->image) }}"
                alt="Foto lokasi"
                class="gambar-lama"
            >
            <p class="keterangan">
                Foto saat ini. Pilih foto baru jika ingin menggantinya.
            </p>
        @endif

        <img id="preview-foto" class="preview-foto"
            style="display:none;" alt="Preview foto baru">

        <input type="file" name="image" id="image"
            accept=".jpg,.jpeg,.png,.webp">

        <p class="keterangan">
            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
        </p>
    </div>

    <div class="field">
        <label>
            <input type="checkbox" name="is_active" value="1"
                {{ old('is_active', $lokasi->is_active ?? true) ? 'checked' : '' }}>
            Lokasi aktif (tampil di halaman pengunjung)
        </label>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-simpan">Simpan</button>
        <a href="{{ route('admin.lokasi.index') }}" class="btn btn-batal">Batal</a>
    </div>

</div>

@push('scripts')
<script>
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview-foto');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }
    });
</script>
@endpush
