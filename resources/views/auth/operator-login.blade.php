
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Operator Desa | SIPDD</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            min-height: 100%;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: #f4f5fa;
            display: flex;
            align-items: stretch;
            justify-content: stretch;
            padding: 0;
        }

        .wrapper {
            width: 100%;
            max-width: none;
            min-height: 100vh;
            display: flex;
            overflow: hidden;
            background: #f5f6fb;
        }

        /* PANEL KIRI */
        .left {
            width: 46%;
            min-height: 100vh;
            padding: 55px 5%;
            color: white;
            background: linear-gradient(135deg, #3926a8, #6632d8, #8838ef);
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .circle {
            position: absolute;
            width: 270px;
            height: 270px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
        }

        .circle.one {
            top: -80px;
            right: -100px;
        }

        .circle.two {
            bottom: -160px;
            left: -120px;
        }

        .left-content {
            position: relative;
            z-index: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
            font-size: 13px;
            font-weight: 700;
        }

        .brand-icon {
            background: white;
            color: #5635c9;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 18px;
        }

        .left h1 {
            font-size: clamp(25px, 3vw, 42px);
            line-height: 1.3;
            margin-bottom: 15px;
        }

        .left p {
            font-size: 13px;
            line-height: 1.8;
            color: #e6ddff;
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 22px;
        }

        .features span {
            padding: 8px 14px;
            background: rgba(255,255,255,.17);
            border-radius: 20px;
            font-size: 11px;
        }

        /* PANEL KANAN */
        .right {
            width: 54%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        /* KARTU LOGIN */
        .login-card {
            width: 100%;
            max-width: 460px;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 25px rgba(35,30,80,.08);
        }

        .login-card h2 {
            color: #20243a;
            font-size: 25px;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #8990a5;
            font-size: 11px;
            margin-bottom: 25px;
        }

        /* PESAN SUKSES DAN ERROR */
        .success {
            background: #e8f8ee;
            color: #247b47;
            padding: 12px;
            font-size: 11px;
            border-radius: 8px;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        .alert {
            background: #fff0f0;
            color: #c0392b;
            padding: 12px;
            font-size: 11px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        /* INPUT FORM */
        .field {
            margin-bottom: 17px;
        }

        .field label {
            display: block;
            font-size: 11px;
            color: #525c78;
            margin-bottom: 7px;
        }

        .field input {
            width: 100%;
            padding: 14px;
            border: 1px solid #e5e8f0;
            border-radius: 8px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
        }

        .field input:focus {
            border-color: #5945e8;
            box-shadow: 0 0 0 3px rgba(89,69,232,.08);
        }

        .error {
            color: #d93030;
            font-size: 10px;
            margin-top: 5px;
        }

        /* INGAT SAYA */
        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            color: #858ba0;
            margin: 5px 0 20px;
        }

        .options label {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .options a,
        .register a {
            color: #5145e8;
            text-decoration: none;
            font-weight: 600;
        }

        /* TOMBOL MASUK */
        .btn {
            width: 100%;
            border: none;
            padding: 14px;
            border-radius: 8px;
            background: #5145e8;
            color: white;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 5px 12px rgba(81,69,232,.2);
            transition: .2s;
        }

        .btn:hover {
            background: #4032c8;
        }

        /* LINK REGISTRASI */
        .register {
            text-align: center;
            font-size: 11px;
            color: #8990a5;
            margin-top: 20px;
        }

        /* KEMBALI KE HALAMAN UTAMA */
        .back {
            display: block;
            text-align: center;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            font-weight: 400;
            color: #777e96;
            text-decoration: none;
            margin-top: 17px;
            transition: color .2s ease;
        }

        .back:hover {
            color: #5145e8;
            text-decoration: none;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            .wrapper {
                flex-direction: column;
            }

            .left,
            .right {
                width: 100%;
                min-height: auto;
            }

            .left {
                padding: 40px 25px;
            }

            .right {
                padding: 35px 20px;
                flex: 1;
            }

            .login-card {
                padding: 30px 23px;
            }

            .left h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="wrapper">

    <!-- PANEL KIRI -->
    <section class="left">

        <div class="circle one"></div>
        <div class="circle two"></div>

        <div class="left-content">

            <div class="brand">
                <div class="brand-icon">S</div>
                SIPDD
            </div>

            <h1>
                Permintaan Domain Desa,<br>
                Lebih Mudah dan Transparan
            </h1>

            <p>
                Dinas Komunikasi dan Informatika<br>
                Kabupaten Indragiri Hulu
            </p>

            <div class="features">
                <span>Ajukan daring</span>
                <span>Pantau status</span>
                <span>Unduh laporan</span>
            </div>

        </div>

    </section>


    <!-- PANEL KANAN -->
    <section class="right">

        <div class="login-card">

            <h2>Selamat Datang</h2>

            <p class="subtitle">
                Masuk untuk mengelola permohonan domain.
            </p>

            <!-- PESAN SUKSES -->
            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- PESAN ERROR -->
            @if($errors->any())
                <div class="alert">
                    {{ $errors->first() }}
                </div>
            @endif


            <!-- FORM LOGIN -->
            <form action="{{ route('operator.login.submit') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@desa.go.id"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="options">

                    <label>
                        <input type="checkbox" name="remember" value="1">
                        Ingat saya
                    </label>

                    <a href="#" onclick="return false;">
                        Lupa kata sandi?
                    </a>

                </div>

                <button type="submit" class="btn">
                    Masuk
                </button>

            </form>


            <!-- LINK DAFTAR -->
            <div class="register">
                Belum punya akun?
                <a href="{{ route('operator.register') }}">Daftar</a>
            </div>


            <!-- LINK KEMBALI -->
            <a href="{{ route('home') }}" class="back">
                ← Kembali ke halaman utama
            </a>

        </div>

    </section>

</div>

</body>
</html>
