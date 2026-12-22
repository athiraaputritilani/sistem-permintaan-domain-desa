<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | SIPDD Diskominfo Inhu</title>

    <!-- FONT POPPINS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS LOGIN ADMIN -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}?v=6">

    <style>
        /* Identitas instansi pada panel kiri */
        .brand-logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }

        .brand-logo-images {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
        }

        .brand-logo-images img {
            width: 76px;
            height: 76px;
            object-fit: contain;
            display: block;
        }

        .brand-logo .logo-text {
            font-size: clamp(32px, 5vw, 52px);
            font-weight: 800;
            letter-spacing: .2px;
            line-height: 1.2;
            /* Disamakan dengan ukuran judul utama "Permintaan Domain Desa". */
        }

        @media (max-width: 480px) {
            .brand-logo-images img {
                width: 62px;
                height: 62px;
            }

            .brand-logo {
                gap: 7px;
            }

            .brand-logo-images {
                gap: 10px;
            }
        }
    </style>
</head>

<body>

<main class="login">

    <!-- PANEL KIRI -->
    <section class="brand">

        <span class="circle circle-1"></span>
        <span class="circle circle-2"></span>

        <div class="brand-logo">
            <div class="brand-logo-images">
                <img
                    src="{{ asset('images/logo-inhu.png') }}"
                    alt="Logo Kabupaten Indragiri Hulu"
                >
                <img
                    src="{{ asset('images/logo_diskominfo-removebg-preview.png') }}"
                    alt="Logo Dinas Komunikasi, Informatika dan Statistik"
                >
            </div>
            <span class="logo-text">SIPDD</span>
        </div>

        <h1>
            Permintaan Domain Desa,<br>
            Lebih Mudah dan Transparan
        </h1>

        <p>
            Dinas Komunikasi dan Informatika<br>
            Kabupaten Indragiri Hulu
        </p>

        <div class="pills">
            <span>Ajukan daring</span>
            <span>Pantau status</span>
            <span>Unduh laporan</span>
        </div>

    </section>


    <!-- PANEL KANAN -->
    <section class="form-side">

        <div class="card">

            <h2>Selamat Datang</h2>

            <p class="subtitle">
               Masuk untuk mengakses layanan Sistem Informasi Permintaan Domain Desa.
            </p>

            <!-- PESAN ERROR -->
            @if ($errors->any())
                <div class="alert">
                    {{ $errors->first() }}
                </div>
            @endif


            <!-- FORM LOGIN -->
            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="field">
                    <label for="email">Email</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', request('email')) }}"
                        placeholder="nama@diskominfo.go.id"
                        autocomplete="username"
                        required
                    >
                </div>


                <!-- PASSWORD -->
                <div class="field">

                    <label for="password">Kata sandi</label>

                    <div class="password-wrap">

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle"
                            id="togglePassword"
                        >
                            Tampilkan
                        </button>

                    </div>

                </div>


                <!-- INGAT SAYA -->
                <div class="row">

                    <label class="remember">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >
                        Ingat saya
                    </label>

                    <a href="#" class="link" onclick="return false;">
                        Lupa kata sandi?
                    </a>

                </div>


                <!-- TOMBOL MASUK -->
                <button type="submit" class="btn">
                    Masuk
                </button>

            </form>


            <!-- KEMBALI KE HALAMAN UTAMA -->
            <a href="{{ route('home') }}" class="back-home">
                ← Kembali ke halaman utama
            </a>

        </div>

    </section>

</main>


<!-- JAVASCRIPT TAMPILKAN PASSWORD -->
<script>
    const pw = document.getElementById('password');
    const tg = document.getElementById('togglePassword');

    tg.addEventListener('click', function () {

        const show = pw.type === 'password';

        pw.type = show ? 'text' : 'password';

        tg.textContent = show ? 'Sembunyikan' : 'Tampilkan';

    });
</script>

</body>
</html>
