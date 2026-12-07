
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Akses | SIPDD</title>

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
            background: #f7f7fc;
            color: #252044;
        }

        .page {
            min-height: 100vh;
            display: flex;
        }

        /* BAGIAN KIRI */
        .hero {
            width: 45%;
            min-height: 100vh;
            padding: 55px 7%;
            background: linear-gradient(145deg, #30209b, #6034d8, #8138e8);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .hero::before,
        .hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
        }

        .hero::before {
            width: 380px;
            height: 380px;
            top: -130px;
            right: -150px;
        }

        .hero::after {
            width: 300px;
            height: 300px;
            bottom: -130px;
            left: -120px;
        }

        .brand {
            position: relative;
            z-index: 1;
            font-size: 19px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 540px;
        }

        .hero-label {
            display: inline-block;
            padding: 9px 16px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 30px;
            background: rgba(255,255,255,.12);
            font-size: 12px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: clamp(35px, 4vw, 55px);
            line-height: 1.25;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: #d8c8ff;
        }

        .hero-content p {
            font-size: 15px;
            line-height: 1.9;
            color: #eee8ff;
            max-width: 460px;
        }

        .hero-footer {
            position: relative;
            z-index: 1;
            font-size: 12px;
            color: #e2d9ff;
        }

        /* BAGIAN KANAN */
        .access {
            width: 55%;
            min-height: 100vh;
            padding: 65px 8%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .access-header {
            margin-bottom: 35px;
        }

        .access-header span {
            color: #7042d5;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .access-header h2 {
            font-size: 31px;
            margin: 10px 0;
            color: #241d45;
        }

        .access-header p {
            color: #85819a;
            font-size: 14px;
            line-height: 1.7;
        }

        .access-list {
            display: grid;
            gap: 22px;
        }

        .access-card {
            background: white;
            border: 1px solid #eeebf7;
            border-radius: 18px;
            padding: 27px;
            display: flex;
            align-items: center;
            gap: 22px;
            box-shadow: 0 8px 28px rgba(45, 29, 105, .06);
            transition: .3s ease;
        }

        .access-card:hover {
            transform: translateY(-5px);
            border-color: #b9a5f4;
            box-shadow: 0 15px 35px rgba(76, 49, 160, .13);
        }

        .access-icon {
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            border-radius: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 29px;
        }

        .admin-icon {
            background: #eee9ff;
        }

        .operator-icon {
            background: #e8f4ff;
        }

        .card-content {
            flex: 1;
        }

        .card-content h3 {
            font-size: 17px;
            margin-bottom: 7px;
            color: #30216e;
        }

        .card-content p {
            font-size: 12px;
            line-height: 1.8;
            color: #89869a;
            margin-bottom: 16px;
        }

        .access-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 9px;
            color: white;
            background: linear-gradient(100deg, #5136c9, #7043e5);
            font-size: 12px;
            font-weight: 600;
            transition: .3s;
        }

        .access-button:hover {
            background: linear-gradient(100deg, #38249f, #5b31c8);
            box-shadow: 0 6px 15px rgba(82, 54, 201, .25);
        }

        .operator-button {
            background: linear-gradient(100deg, #2674c8, #398ee5);
        }

        .operator-button:hover {
            background: linear-gradient(100deg, #19569b, #2875c4);
        }

        .access-note {
            margin-top: 30px;
            text-align: center;
            font-size: 11px;
            color: #aaa6b8;
        }

        @media (max-width: 900px) {
            .hero {
                width: 40%;
                padding: 40px 5%;
            }

            .access {
                width: 60%;
                padding: 45px 5%;
            }

            .access-card {
                padding: 20px;
            }
        }

        @media (max-width: 650px) {
            .page {
                flex-direction: column;
            }

            .hero,
            .access {
                width: 100%;
                min-height: auto;
            }

            .hero {
                padding: 35px 25px;
                gap: 55px;
            }

            .hero h1 {
                font-size: 37px;
            }

            .access {
                padding: 40px 22px;
            }

            .access-header h2 {
                font-size: 25px;
            }

            .access-card {
                align-items: flex-start;
                gap: 15px;
                padding: 20px 15px;
            }

            .access-icon {
                width: 50px;
                height: 50px;
                font-size: 23px;
                border-radius: 13px;
            }

            .card-content h3 {
                font-size: 15px;
            }

            .access-button {
                font-size: 11px;
                padding: 10px 13px;
            }
        }
    </style>
</head>

<body>
    <main class="page">

        <section class="hero">
            <div class="brand">
                SIPDD
            </div>

            <div class="hero-content">
                <span class="hero-label">Sistem Pelayanan Digital</span>

                <h1>
                    Selamat Datang di
                    <span>SIPDD</span>
                </h1>

                <p>
                    Sistem Informasi Permintaan Domain Pemerintah Desa
                    untuk mendukung pelayanan administrasi domain
                    secara lebih mudah, terstruktur, dan efisien.
                </p>
            </div>

            <div class="hero-footer">
                © {{ date('Y') }} Dinas Komunikasi dan Informatika
                Kabupaten Indragiri Hulu
            </div>
        </section>

        <section class="access">

            <div class="access-header">
                <span>Portal SIPDD</span>
                <h2>Pilih Jenis Akses</h2>
                <p>
                    Silakan pilih jenis akun sesuai dengan peran
                    dan kebutuhan Anda untuk melanjutkan.
                </p>
            </div>

            <div class="access-list">

                <!-- AKSES ADMIN -->
                <div class="access-card">
                    <div class="access-icon admin-icon">
                        🏢
                    </div>

                    <div class="card-content">
                        <h3>Admin Diskominfo</h3>
                        <p>
                            Akses khusus petugas Diskominfo untuk
                            mengelola permohonan, memverifikasi dokumen,
                            dan memantau data domain desa.
                        </p>

                        <a href="{{ route('login') }}" class="access-button">
                            Masuk sebagai Admin
                            <span>→</span>
                        </a>
                    </div>
                </div>

                <!-- AKSES OPERATOR DESA -->
                <div class="access-card">
                    <div class="access-icon operator-icon">
                        🏘️
                    </div>

                    <div class="card-content">
                        <h3>Operator Desa</h3>
                        <p>
                            Akses khusus pemerintah desa untuk mengajukan
                            permintaan domain, mengunggah persyaratan,
                            dan memantau status pengajuan.
                        </p>

                        <a href="{{ route('operator.login') }}"
                           class="access-button operator-button">
                            Masuk sebagai Operator Desa
                            <span>→</span>
                        </a>
                    </div>
                </div>

            </div>

            <div class="access-note">
                Pastikan Anda memilih jenis akses yang sesuai.
            </div>

        </section>

    </main>
</body>
</html>
