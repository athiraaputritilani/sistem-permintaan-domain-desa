
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang | SIPDD</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: #f8f7fd;
            color: #262044;
        }

        .wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* PANEL KIRI */
        .left-panel {
            width: 46%;
            min-height: 100vh;
            background: linear-gradient(145deg, #29177f 0%, #4c27c4 48%, #873cf0 100%);
            padding: 45px 7%;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
            top: -170px;
            right: -170px;
        }

        .left-panel::after {
            content: "";
            position: absolute;
            width: 370px;
            height: 370px;
            background: rgba(255,255,255,.06);
            border-radius: 50%;
            bottom: -170px;
            left: -140px;
        }

        .logo {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(255,255,255,.18);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .logo-text h3 {
            font-size: 23px;
            letter-spacing: 1px;
        }

        .logo-text p {
            font-size: 10px;
            color: #e2d7ff;
        }

        .welcome {
            position: relative;
            z-index: 1;
        }

        .welcome-badge {
            display: inline-block;
            padding: 10px 17px;
            border-radius: 30px;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.2);
            font-size: 12px;
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: clamp(35px, 4vw, 56px);
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 22px;
        }

        .welcome h1 span {
            color: #d9c4ff;
        }

        .welcome p {
            font-size: 15px;
            line-height: 1.9;
            color: #eae3ff;
            max-width: 460px;
        }

        .welcome-info {
            display: flex;
            gap: 13px;
            align-items: center;
            margin-top: 35px;
            padding: 18px;
            border: 1px solid rgba(255,255,255,.18);
            background: rgba(255,255,255,.09);
            border-radius: 15px;
            max-width: 440px;
        }

        .welcome-info .info-icon {
            font-size: 27px;
        }

        .welcome-info p {
            font-size: 12px;
            line-height: 1.7;
        }

        .footer-left {
            position: relative;
            z-index: 1;
            color: #d8cefa;
            font-size: 11px;
        }

        /* PANEL KANAN */
        .right-panel {
            width: 54%;
            min-height: 100vh;
            padding: 65px 8%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .section-label {
            font-size: 12px;
            color: #7144d5;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .right-panel h2 {
            font-size: 33px;
            color: #282044;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 14px;
            color: #88849a;
            line-height: 1.8;
            margin-bottom: 35px;
        }

        .access-card {
            background: white;
            border: 1px solid #eeebf8;
            border-radius: 20px;
            padding: 27px;
            margin-bottom: 22px;
            box-shadow: 0 8px 30px rgba(47,30,108,.06);
            transition: all .3s ease;
        }

        .access-card:hover {
            transform: translateY(-5px);
            border-color: #bba5fa;
            box-shadow: 0 15px 40px rgba(69,43,157,.14);
        }

        .card-top {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 17px;
        }

        .card-icon {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 27px;
            flex-shrink: 0;
        }

        .admin-icon {
            background: #eee8ff;
        }

        .operator-icon {
            background: #e8f2ff;
        }

        .card-top h3 {
            color: #30216b;
            font-size: 19px;
            margin-bottom: 4px;
        }

        .card-top span {
            font-size: 11px;
            color: #9691a7;
        }

        .card-description {
            font-size: 13px;
            line-height: 1.8;
            color: #858197;
            margin-bottom: 20px;
        }

        .btn {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 19px;
            border-radius: 11px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            color: white;
            transition: .3s;
        }

        .btn-admin {
            background: linear-gradient(100deg, #4930bf, #7547e9);
        }

        .btn-admin:hover {
            background: linear-gradient(100deg, #32218f, #6034d1);
        }

        .btn-operator {
            background: linear-gradient(100deg, #2868c3, #4098ed);
        }

        .btn-operator:hover {
            background: linear-gradient(100deg, #1b4c94, #2878c9);
        }

        .arrow {
            font-size: 19px;
        }

        .bottom-note {
            text-align: center;
            margin-top: 12px;
            font-size: 12px;
            color: #aaa6b8;
        }

        @media (max-width: 900px) {
            .left-panel {
                width: 42%;
                padding: 40px 5%;
            }

            .right-panel {
                width: 58%;
                padding: 45px 5%;
            }
        }

        @media (max-width: 700px) {
            .wrapper {
                flex-direction: column;
            }

            .left-panel,
            .right-panel {
                width: 100%;
                min-height: auto;
            }

            .left-panel {
                padding: 30px 25px;
                gap: 55px;
            }

            .welcome h1 {
                font-size: 37px;
            }

            .right-panel {
                padding: 40px 22px;
            }

            .right-panel h2 {
                font-size: 27px;
            }

            .access-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="wrapper">

    <!-- PANEL SELAMAT DATANG -->
    <section class="left-panel">

        <div class="logo">
            <div class="logo-icon">✦</div>
            <div class="logo-text">
                <h3>SIPDD</h3>
                <p>Sistem Informasi Permintaan Domain Desa</p>
            </div>
        </div>

        <div class="welcome">
            <div class="welcome-badge">
                ✨ Pelayanan Digital Pemerintah Desa
            </div>

            <h1>
                Selamat Datang<br>
                di <span>SIPDD.</span>
            </h1>

            <p>
                Sistem Informasi Permintaan Domain Pemerintah Desa
                yang membantu proses pengajuan, verifikasi,
                dan monitoring domain secara lebih mudah,
                cepat, dan terstruktur.
            </p>

            <div class="welcome-info">
                <div class="info-icon">🏛️</div>
                <p>
                    Dinas Komunikasi dan Informatika<br>
                    Kabupaten Indragiri Hulu
                </p>
            </div>
        </div>

        <div class="footer-left">
            © {{ date('Y') }} SIPDD — Diskominfo Kabupaten Indragiri Hulu
        </div>

    </section>

    <!-- PANEL PILIHAN AKSES -->
    <section class="right-panel">

        <div class="section-label">
            PORTAL LAYANAN SIPDD
        </div>

        <h2>Pilih Jenis Akses</h2>

        <p class="subtitle">
            Selamat datang di portal SIPDD. Silakan pilih
            jenis pengguna untuk masuk ke dalam sistem.
        </p>

        <!-- ADMIN DISKOMINFO -->
        <div class="access-card">

            <div class="card-top">
                <div class="card-icon admin-icon">🏢</div>

                <div>
                    <h3>Admin Diskominfo</h3>
                    <span>Pengelola Sistem</span>
                </div>
            </div>

            <p class="card-description">
                Mengelola permohonan domain, memverifikasi
                dokumen persyaratan, mengelola data desa,
                serta memantau status domain.
            </p>

            <a href="{{ route('login') }}" class="btn btn-admin">
                <span>Masuk sebagai Admin</span>
                <span class="arrow">→</span>
            </a>

        </div>

        <!-- OPERATOR DESA -->
        <div class="access-card">

            <div class="card-top">
                <div class="card-icon operator-icon">🏘️</div>

                <div>
                    <h3>Operator Desa</h3>
                    <span>Pengguna Pemerintah Desa</span>
                </div>
            </div>

            <p class="card-description">
                Mengajukan permintaan domain pemerintah desa,
                mengunggah dokumen persyaratan,
                dan memantau perkembangan status pengajuan.
            </p>

            <!-- SUDAH DIARAHKAN KE LOGIN OPERATOR DESA -->
            <a href="{{ route('operator.login') }}" class="btn btn-operator">
                <span>Masuk sebagai Operator Desa</span>
                <span class="arrow">→</span>
            </a>

        </div>

        <div class="bottom-note">
            🔒 Sistem Informasi Resmi Pemerintah Desa
        </div>

    </section>

</div>

</body>
</html>
