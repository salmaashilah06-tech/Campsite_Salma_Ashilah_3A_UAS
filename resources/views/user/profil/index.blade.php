@extends('layouts.user')

@section('title', 'Profil Saya')

@section('content')

<style>
    .profile-page {
        background: #f5f3eb;
        min-height: 75vh;
        padding: 55px 20px;
        color: #263b2e;
    }

    .profile-container {
        max-width: 1000px;
        margin: auto;
    }

    .profile-heading {
        margin-bottom: 30px;
    }

    .profile-heading h2 {
        font-size: 29px;
        font-weight: 700;
        color: #294735;
        margin-bottom: 8px;
    }

    .profile-heading p {
        color: #777;
        margin: 0;
    }

    .profile-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 22px rgba(0, 0, 0, .06);
        border: 1px solid #e9e6dc;
    }

    .profile-banner {
        height: 145px;
        background: #294735;
        position: relative;
    }

    .profile-banner::after {
        content: "";
        position: absolute;
        width: 100%;
        height: 100%;
        background: linear-gradient(120deg, rgba(255, 255, 255, .04), transparent);
    }

    .profile-main {
        padding: 0 40px 35px;
    }

    .profile-avatar {
        width: 105px;
        height: 105px;
        border-radius: 50%;
        background: #d4b16a;
        color: #294735;
        border: 6px solid white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 38px;
        font-weight: 700;
        margin-top: -53px;
        position: relative;
        z-index: 2;
        text-transform: uppercase;
    }

    .profile-user-name {
        margin-top: 15px;
        font-size: 24px;
        font-weight: 700;
        color: #294735;
    }

    .profile-user-email {
        color: #888;
        font-size: 14px;
        margin-top: 5px;
    }

    .profile-info-title {
        margin-top: 35px;
        margin-bottom: 18px;
        font-size: 17px;
        font-weight: 700;
        border-bottom: 1px solid #eeeae0;
        padding-bottom: 13px;
    }

    .profile-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .profile-info-item {
        background: #faf9f5;
        padding: 18px;
        border-radius: 8px;
        border: 1px solid #eeece5;
    }

    .profile-info-item small {
        display: block;
        color: #888;
        margin-bottom: 8px;
        font-size: 12px;
    }

    .profile-info-item strong {
        color: #294735;
        font-size: 15px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .profile-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
    }

    .profile-btn {
        display: inline-block;
        padding: 12px 23px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: .2s;
    }

    .profile-btn-edit {
        background: #294735;
        color: white;
    }

    .profile-btn-edit:hover {
        background: #1c3325;
        color: #fff;
    }

    .profile-alert {
        padding: 13px 16px;
        background: #e8f3e9;
        color: #285b35;
        border-radius: 7px;
        margin-bottom: 20px;
    }

    @media(max-width: 600px) {
        .profile-page {
            padding: 35px 14px;
        }

        .profile-main {
            padding: 0 20px 25px;
        }

        .profile-info-grid {
            grid-template-columns: 1fr;
        }

        .profile-actions {
            justify-content: stretch;
        }

        .profile-btn {
            text-align: center;
            width: 100%;
        }
    }
</style>

<div class="profile-page">
    <div class="profile-container">

        <div class="profile-heading">
            <h2>Profil Saya</h2>
            <p>Kelola informasi akun dan data pribadi Anda.</p>
        </div>

        @if (session('sukses'))
        <div class="profile-alert">
            {{ session('sukses') }}
        </div>
        @endif

        <div class="profile-card">

            <div class="profile-banner"></div>

            <div class="profile-main">

                <div class="profile-avatar">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>

                <div class="profile-user-name">
                    {{ $user->name }}
                </div>

                <div class="profile-user-email">
                    {{ $user->email }}
                </div>

                <div class="profile-info-title">
                    Informasi Akun
                </div>

                <div class="profile-info-grid">

                    <div class="profile-info-item">
                        <small>Nama Lengkap</small>
                        <strong>{{ $user->name }}</strong>
                    </div>

                    <div class="profile-info-item">
                        <small>Alamat Email</small>
                        <strong>{{ $user->email }}</strong>
                    </div>

                    <div class="profile-info-item">
                        <small>Jenis Akun</small>
                        <strong>
                            {{ $user->role == 'admin' ? 'Administrator' : 'Pengunjung' }}
                        </strong>
                    </div>

                    <div class="profile-info-item">
                        <small>Bergabung Sejak</small>
                        <strong>
                            {{ $user->created_at ? $user->created_at->format('d F Y') : '-' }}
                        </strong>
                    </div>

                </div>

                <div class="profile-actions">
                    <a href="{{ route('user.profil.edit') }}"
                        class="profile-btn profile-btn-edit">
                        Edit Profil
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection