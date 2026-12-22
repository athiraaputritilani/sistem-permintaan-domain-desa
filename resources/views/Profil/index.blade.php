
@extends('layouts.admin')

@section('title', 'Profil Saya')
@section('heading', 'Profil Saya')
@section('subheading', 'Kelola informasi akun SIPDD')

@section('content')
@php
    $user = auth()->user();
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
    $roleLabel = match ($user->role) {
        'admin' => 'Admin',
        'operator' => 'Operator Desa',
        default => ucfirst(str_replace('_', ' ', $user->role)),
    };
@endphp

<style>
    .profile-page {
        display: grid;
        grid-template-columns: minmax(0,1.2fr) minmax(300px,.8fr);
        gap: 22px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #dce4f0;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 8px 24px rgba(20,35,70,.04);
    }

    .profile-card h2 {
        margin: 0 0 20px;
        color: #17233b;
        font-size: 17px;
        font-weight: 700;
    }

    .profile-identity {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e6ebf2;
    }

    .profile-avatar {
        width: 68px;
        height: 68px;
        flex: 0 0 68px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #245C91;
        color: #fff;
        font-size: 20px;
        font-weight: 700;
    }

    .profile-identity strong {
        display: block;
        color: #17233b;
        font-size: 16px;
    }

    .profile-identity span {
        display: block;
        margin-top: 4px;
        color: #71819b;
        font-size: 12px;
    }

    .profile-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .profile-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .profile-field.full {
        grid-column: 1/-1;
    }

    .profile-field label {
        color: #52647d;
        font-size: 12px;
        font-weight: 600;
    }

    .profile-field input {
        width: 100%;
        min-height: 44px;
        padding: 0 13px;
        border: 1px solid #d8e1ec;
        border-radius: 10px;
        font: inherit;
        font-size: 14px;
        color: #23334a;
        outline: none;
    }

    .profile-field input:focus {
        border-color: #245C91;
        box-shadow: 0 0 0 3px rgba(36,92,145,.10);
    }

    .profile-field input[readonly] {
        background: #f4f7fa;
        color: #718096;
    }

    .profile-help {
        color: #8491a3;
        font-size: 11px;
    }

    .profile-submit {
        margin-top: 19px;
        border: 0;
        border-radius: 10px;
        background: #245C91;
        color: #fff;
        padding: 11px 18px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .profile-submit:hover {
        background: #1B4A73;
    }

    .profile-alert {
        padding: 12px 14px;
        margin-bottom: 17px;
        border-radius: 10px;
        font-size: 12px;
    }

    .profile-success {
        background: #e8f6ef;
        color: #18794e;
    }

    .profile-error {
        background: #fff0f0;
        color: #bd3d3d;
    }

    .profile-error ul {
        margin: 5px 0 0;
        padding-left: 18px;
    }

    .profile-security-description {
        color: #71819b;
        font-size: 12px;
        line-height: 1.6;
        margin: -8px 0 20px;
    }

    @media(max-width:850px) {
        .profile-page {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width:560px) {
        .profile-card {
            padding: 18px;
        }

        .profile-form {
            grid-template-columns: 1fr;
        }

        .profile-field.full {
            grid-column: auto;
        }
    }
</style>

<div class="profile-page">
    <section class="profile-card">
        <h2>Informasi Akun</h2>

        @if (session('success'))
            <div class="profile-alert profile-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="profile-alert profile-error">
                Periksa kembali data yang kamu masukkan.
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="profile-identity">
            <div class="profile-avatar">{{ $initials ?: 'U' }}</div>
            <div>
                <strong>{{ $user->name }}</strong>
                <span>{{ $user->email }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('profil.update') }}">
            @csrf
            @method('PUT')

            <div class="profile-form">
                <div class="profile-field full">
                    <label for="name">Nama lengkap</label>
                    <input id="name" name="name" type="text"
                        value="{{ old('name', $user->name) }}"
                        maxlength="255" required>
                </div>

                <div class="profile-field">
                    <label for="email">Alamat email</label>
                    <input id="email" type="email"
                        value="{{ $user->email }}" readonly>
                    <span class="profile-help">
                        Email dikelola melalui Data Pengguna.
                    </span>
                </div>

                <div class="profile-field">
                    <label for="no_hp">Nomor HP</label>
                    <input id="no_hp" name="no_hp" type="text"
                        value="{{ old('no_hp', $user->no_hp) }}"
                        maxlength="20" placeholder="Masukkan nomor HP">
                </div>

                <div class="profile-field full">
                    <label for="role">Hak akses</label>
                    <input id="role" type="text"
                        value="{{ $roleLabel }}" readonly>
                </div>
            </div>

            <button type="submit" class="profile-submit">
                Simpan Perubahan Profil
            </button>
        </form>
    </section>

    <section class="profile-card">
        <h2>Keamanan Akun</h2>

        @if (session('success_password'))
            <div class="profile-alert profile-success">
                {{ session('success_password') }}
            </div>
        @endif

        <p class="profile-security-description">
            Gunakan password yang kuat dan jangan membagikannya
            kepada orang lain.
        </p>

        <form method="POST" action="{{ route('profil.password.update') }}">
            @csrf
            @method('PUT')

            <div class="profile-field" style="margin-bottom:15px;">
                <label for="password_lama">Password lama</label>
                <input id="password_lama" name="password_lama"
                    type="password" autocomplete="current-password" required>
            </div>

            <div class="profile-field" style="margin-bottom:15px;">
                <label for="password">Password baru</label>
                <input id="password" name="password"
                    type="password" autocomplete="new-password"
                    minlength="8" required>
                <span class="profile-help">Minimal 8 karakter.</span>
            </div>

            <div class="profile-field">
                <label for="password_confirmation">
                    Konfirmasi password baru
                </label>
                <input id="password_confirmation"
                    name="password_confirmation"
                    type="password" autocomplete="new-password"
                    minlength="8" required>
            </div>

            <button type="submit" class="profile-submit">
                Ubah Password
            </button>
        </form>
    </section>
</div>
@endsection
