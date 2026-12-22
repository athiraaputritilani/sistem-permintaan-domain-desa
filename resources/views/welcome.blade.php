<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'SIPDD') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: linear-gradient(135deg, #eff6ff, #f8fafc);
            color: #1e293b;
        }

        .container {
            width: 100%;
            max-width: 760px;
            background: #ffffff;
            border-radius: 20px;
            padding: 55px 35px;
            text-align: center;
            box-shadow: 0 15px 45px rgba(15, 23, 42, 0.08);
        }

        .logo {
            width: 78px;
            height: 78px;
            margin: 0 auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 28px;
            font-weight: 800;
        }

        h1 {
            font-size: 30px;
            font-weight: 800;
            color: #1e3a8a;
            margin-bottom: 12px;
        }

        .subtitle {
            font-size: 15px;
            line-height: 1.8;
            color: #64748b;
            max-width: 570px;
            margin: 0 auto 30px;
        }

        .description {
            font-size: 14px;
            line-height: 1.8;
            color: #475569;
            margin-bottom: 32px;
        }

        .login-button {
            display: inline-block;
            padding: 13px 35px;
            background: #1d4ed8;
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border-radius: 10px;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #1e40af;
            transform: translateY(-2px);
        }

        .footer {
            margin-top: 38px;
            padding-top: 22px;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #94a3b8;
        }

        @media (max-width: 600px) {
            .container {
                padding: 40px 22px;
            }

            h1 {
                font-size: 24px;
            }

            .subtitle {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <main class="container">

        <div class="logo">
            D
        </div>

        <h1>Selamat Datang di SIPDD</h1>

        <p class="subtitle">
            Sistem Informasi Permintaan Domain Pemerintah Desa
            Kabupaten Indragiri Hulu
        </p>

        <p class="description">
            SIPDD merupakan sistem informasi yang digunakan untuk
            mengelola proses permintaan, verifikasi, persetujuan,
            dan monitoring domain pemerintah desa secara terintegrasi.
        </p>

        <a href="{{ route('login') }}" class="login-button">
            Masuk ke Sistem
        </a>

        <div class="footer">
            &copy; {{ date('Y') }} SIPDD - Dinas Komunikasi dan Informatika
            Kabupaten Indragiri Hulu
        </div>

    </main>

</body>
</html>
