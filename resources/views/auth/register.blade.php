<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Admin | SIPDD Diskominfo Inhu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
<main class="login">

    <section class="brand">
        <span class="circle circle-1"></span>
        <span class="circle circle-2"></span>
        <div class="brand-logo">
            <span class="logo-mark">S</span>
            <span class="logo-text">SIPDD</span>
        </div>
        <h1>Permintaan Domain Desa,<br>Lebih Mudah dan Transparan</h1>
        <p>Dinas Komunikasi dan Informatika<br>Kabupaten Indragiri Hulu</p>
        <div class="pills">
            <span>Ajukan daring</span>
            <span>Pantau status</span>
            <span>Unduh laporan</span>
        </div>
    </section>

    <section class="form-side">
        <div class="card">

        @if (session('registered_email'))
            {{-- ===== Tampilan sukses setelah daftar ===== --}}
            <div class="success-box">
                <div class="check">✓</div>
                <h2>Akun Berhasil Dibuat</h2>
                <p class="subtitle">
                    Akun admin <strong>{{ session('registered_email') }}</strong> sudah terdaftar.
                    Silakan masuk melalui halaman login.
                </p>
                <a href="{{ route('login', ['email' => session('registered_email')]) }}" class="btn">Masuk ke Dashboard</a>
            </div>

        @else
            {{-- ===== Form daftar ===== --}}
            <h2>Daftar Admin</h2>
            <p class="subtitle">Buat akun admin Diskominfo untuk mengelola sistem.</p>

            @if (session('info'))
                <div class="alert alert-info">{{ session('info') }}</div>
            @endif

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="field">
                    <label for="name">Nama lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                           placeholder="Nama petugas" autocomplete="name" required
                           class="{{ $errors->has('name') ? 'is-invalid' : '' }}">
                    @error('name') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           placeholder="nama@diskominfo.go.id" autocomplete="username" required
                           class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" type="password" name="password"
                           placeholder="Minimal 8 karakter" autocomplete="new-password" required
                           class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                    @error('password') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Konfirmasi kata sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           placeholder="Ulangi kata sandi" autocomplete="new-password" required>
                </div>

                <div class="field">
                    <label for="kode_registrasi">Kode registrasi admin</label>
                    <input id="kode_registrasi" type="password" name="kode_registrasi"
                           placeholder="Kode dari Diskominfo" autocomplete="off" required
                           class="{{ $errors->has('kode_registrasi') ? 'is-invalid' : '' }}">
                    @error('kode_registrasi')
                        <span class="error">{{ $message }}</span>
                    @else
                        <span class="hint">Kode ini diberikan oleh pengelola sistem.</span>
                    @enderror
                </div>

                <button type="submit" class="btn">Daftar</button>
            </form>

            <p class="register">Sudah punya akun? <a href="{{ route('login') }}" class="link">Masuk</a></p>
        @endif

        </div>
    </section>

</main>
</body>
</html>