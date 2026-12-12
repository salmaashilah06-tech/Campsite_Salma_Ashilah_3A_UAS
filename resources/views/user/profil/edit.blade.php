@extends('layouts.user')

@section('title', 'Edit Profil')

@section('content')

<style>
    .edit-profile-page {
        background: #f5f3eb;
        min-height: 75vh;
        padding: 55px 20px;
        color: #263b2e;
    }

    .edit-profile-container {
        max-width: 850px;
        margin: auto;
    }

    .edit-profile-heading {
        margin-bottom: 28px;
    }

    .edit-profile-heading h2 {
        font-size: 29px;
        color: #294735;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .edit-profile-heading p {
        color: #777;
        margin: 0;
    }

    .edit-profile-card {
        background: white;
        border: 1px solid #e9e6dc;
        border-radius: 12px;
        padding: 35px 40px;
        box-shadow: 0 5px 22px rgba(0, 0, 0, .05);
    }

    .edit-profile-section {
        font-size: 17px;
        font-weight: 700;
        color: #294735;
        padding-bottom: 14px;
        margin-bottom: 22px;
        border-bottom: 1px solid #eeeae0;
    }

    .edit-profile-group {
        margin-bottom: 22px;
    }

    .edit-profile-group label {
        display: block;
        color: #3c493f;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .edit-profile-group input {
        width: 100%;
        height: 47px;
        border: 1px solid #deded6;
        border-radius: 6px;
        padding: 0 14px;
        font-size: 14px;
        outline: none;
        background: #fff;
        color: #333;
    }

    .edit-profile-group input:focus {
        border-color: #294735;
        box-shadow: 0 0 0 3px rgba(41, 71, 53, .08);
    }

    .edit-profile-group input.is-invalid {
        border-color: #dc3545;
    }

    .edit-profile-error {
        color: #dc3545;
        font-size: 12px;
        margin-top: 6px;
        display: block;
    }

    .edit-profile-note {
        color: #888;
        font-size: 12px;
        margin-top: 7px;
    }

    .edit-profile-password {
        margin-top: 32px;
    }

    .edit-profile-buttons {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        border-top: 1px solid #eeeae0;
        padding-top: 25px;
        margin-top: 30px;
    }

    .edit-profile-btn {
        padding: 12px 23px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: .2s;
    }

    .edit-profile-save {
        background: #294735;
        color: white;
    }

    .edit-profile-save:hover {
        background: #1c3325;
        color: white;
    }

    .edit-profile-cancel {
        background: #eeeae0;
        color: #465447;
    }

    .edit-profile-cancel:hover {
        background: #e1ddcf;
        color: #294735;
    }

    @media(max-width: 600px) {
        .edit-profile-page {
            padding: 35px 14px;
        }

        .edit-profile-card {
            padding: 25px 20px;
        }

        .edit-profile-buttons {
            flex-direction: column-reverse;
        }

        .edit-profile-btn {
            text-align: center;
            width: 100%;
        }
    }
</style>

<div class="edit-profile-page">
    <div class="edit-profile-container">

        <div class="edit-profile-heading">
            <h2>Edit Profil</h2>
            <p>Perbarui informasi akun Campsite Anda.</p>
        </div>

        <div class="edit-profile-card">

            <form action="{{ route('user.profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="edit-profile-section">
                    Informasi Pribadi
                </div>

                <div class="edit-profile-group">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        class="@error('name') is-invalid @enderror"
                        placeholder="Masukkan nama lengkap"
                        required>

                    @error('name')
                    <span class="edit-profile-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="edit-profile-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        class="@error('email') is-invalid @enderror"
                        placeholder="Masukkan alamat email"
                        required>

                    @error('email')
                    <span class="edit-profile-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="edit-profile-password">

                    <div class="edit-profile-section">
                        Ubah Password
                    </div>

                    <p class="edit-profile-note" style="margin-bottom: 20px;">
                        Kosongkan bagian password jika Anda tidak ingin menggantinya.
                    </p>

                    <div class="edit-profile-group">
                        <label for="password">Password Baru</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="@error('password') is-invalid @enderror"
                            placeholder="Masukkan password baru">

                        @error('password')
                        <span class="edit-profile-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="edit-profile-group">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password baru">
                    </div>

                </div>

                <div class="edit-profile-buttons">
                    <a href="{{ route('user.profil.index') }}"
                        class="edit-profile-btn edit-profile-cancel">
                        Batal
                    </a>

                    <button type="submit"
                        class="edit-profile-btn edit-profile-save">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection