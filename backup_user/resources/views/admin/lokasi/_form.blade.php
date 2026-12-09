@push('styles')
<style>
    .box { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,.08); max-width: 700px; }
    .field { margin-bottom: 16px; }
    .field label { display: block; margin-bottom: 6px; font-weight: 500; font-size: 14px; }
    .field input[type=text], .field input[type=number], .field input[type=file],
    .field select, .field textarea { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box; font-family: inherit; }
    .btn { padding: 10px 18px; border: 0; border-radius: 8px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; }
    .btn-simpan { background: #16a34a; color: #fff; }
    .btn-batal { background: #e5e7eb; color: #111827; }
    .alert-err { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
    .gambar-lama { max-width: 160px; border-radius: 8px; display: block; margin-bottom: 8px; }
</style>
@endpush

@if ($errors->any())
    <div class="alert-err">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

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
    <input type="text" name="name" id="name" value="{{ old('name', $lokasi->name ?? '') }}" required>
</div>

<div class="field">
    <label for="description">Deskripsi</label>
    <textarea name="description" id="description" rows="4" required>{{ old('description', $lokasi->description ?? '') }}</textarea>
</div>

<div class="field">
    <label for="address">Alamat</label>
    <input type="text" name="address" id="address" value="{{ old('address', $lokasi->address ?? '') }}" required>
</div>

<div class="field">
    <label for="price_per_night">Harga per Malam (Rp)</label>
    <input type="number" name="price_per_night" id="price_per_night" min="0" step="1000"
           value="{{ old('price_per_night', isset($lokasi) ? (int) $lokasi->price_per_night : '') }}" required>
</div>

<div class="field">
    <label for="capacity">Kapasitas (orang)</label>
    <input type="number" name="capacity" id="capacity" min="1" value="{{ old('capacity', $lokasi->capacity ?? '') }}" required>
</div>

<div class="field">
    <label for="image">Foto Lokasi (jpg, png, webp, maks 2 MB)</label>
    @if (!empty($lokasi->image))
        <img src="{{ asset('storage/' . $lokasi->image) }}" alt="Foto lokasi" class="gambar-lama">
    @endif
    <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp">
</div>

<div class="field">
    <label>
        <input type="checkbox" name="is_active" value="1"
            {{ old('is_active', $lokasi->is_active ?? true) ? 'checked' : '' }}>
        Lokasi aktif (tampil di halaman pengunjung)
    </label>
</div>

<button type="submit" class="btn btn-simpan">Simpan</button>
<a href="{{ route('admin.lokasi.index') }}" class="btn btn-batal">Batal</a>
