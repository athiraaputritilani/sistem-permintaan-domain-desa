
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Operator Desa | SIPDD</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/operator-overlay.css') }}?v=1">
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #F3F6FA;
            color: #20243a;
            min-height: 100vh;
            font-size: 14px;
            font-weight: 400;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 190px;
            height: 100vh;
            background: #123B60;
            border-right: 1px solid #0E3150;
            padding: 22px 14px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 5px 4px 22px;
            margin: 0 5px 24px;
            border-bottom: 1px solid rgba(220, 235, 248, .18);
            text-align: center;
        }

        .brand-logo {
            width: 76px;
            height: 76px;
            object-fit: contain;
            display: block;
            flex-shrink: 0;
        }

        .brand-text h3 {
            color: #ffffff;
            font-size: 21px;
            line-height: 1.25;
            font-weight: 700;
            letter-spacing: .2px;
        }

        .brand-text p {
            margin-top: 3px;
            font-size: 11px;
            color: #D5E4F1;
            font-weight: 400;
        }

        .menu-title {
            font-size: 11px;
            color: #AFC3D5;
            font-weight: 600;
            margin: 0 7px 10px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 10px;
            margin-bottom: 6px;
            border-radius: 10px;
            color: #E5EEF6;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #245C91;
            color: #ffffff;
        }

        .menu a.active {
            font-weight: 600;
        }

        .menu-icon {
            width: 19px;
            height: 19px;
            color: #B9CCDC;
            background: none !important;
            border-radius: 0;
            stroke-width: 2;
            flex-shrink: 0;
        }

        .menu a.active .menu-icon,
        .menu a:hover .menu-icon {
            color: #ffffff;
        }

        /* KONTEN UTAMA */
        .main {
            margin-left: 190px;
            min-height: 100vh;
            padding: 25px 30px;
        }

        /* HEADER */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 15px;
        }

        .header-title h1 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -.4px;
        }

        .header-title p {
            font-size: 13px;
            color: #8490a7;
            font-weight: 400;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .search-box {
            width: 190px;
            padding: 11px 15px;
            border: 1px solid #e9ebf2;
            background: #fff;
            border-radius: 25px;
            font-family: inherit;
            font-size: 12px;
            outline: none;
        }

        .notification {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: #8c94a8;
            border: 1px solid #edf0f6;
        }

        /* PROFIL OPERATOR */
        .profile-dropdown {
            position: relative;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 11px;
            border: none;
            background: transparent;
            cursor: pointer;
            font-family: inherit;
            text-align: left;
            padding: 3px;
        }

        .avatar {
            width: 42px;
            height: 42px;
            background: #245C91;
            color: #fff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 14px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .profile-info {
            font-size: 12px;
            line-height: 1.6;
            color: #20243a;
        }

        .profile-info strong {
            font-weight: 700;
        }

        .profile-info span {
            color: #08b887;
            font-weight: 500;
        }

        .dropdown-arrow {
            font-size: 12px;
            color: #8990a5;
            transition: .2s;
        }

        .profile-trigger[aria-expanded="true"] .dropdown-arrow {
            transform: rotate(180deg);
        }

        /* DROPDOWN PROFIL */
        .dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 15px);
            right: 0;
            width: 315px;
            background: #fff;
            border: 1px solid #edf0f6;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 12px 35px rgba(35, 30, 80, .13);
            z-index: 999;
        }

        .dropdown-menu.show {
            display: block;
            animation: dropdownShow .18s ease;
        }

        @keyframes dropdownShow {
            from {
                opacity: 0;
                transform: translateY(-7px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 2px 2px 14px;
        }

        .dropdown-user .avatar {
            width: 46px;
            height: 46px;
            font-size: 15px;
        }

        .dropdown-user-info {
            min-width: 0;
        }

        .dropdown-user-info strong {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #20243a;
        }

        .dropdown-user-info p {
            font-size: 10px;
            font-weight: 400;
            color: #778198;
            margin-top: 3px;
            overflow-wrap: anywhere;
        }

        .dropdown-divider {
            height: 1px;
            background: #f0f1f6;
            margin: 7px 0;
        }

        .dropdown-link {
            display: block;
            padding: 12px 10px;
            text-decoration: none;
            color: #20243a;
            font-size: 12px;
            font-weight: 500;
            border-radius: 8px;
            transition: .2s;
        }

        .dropdown-link:hover {
            background: #EAF1F8;
            color: #245C91;
        }

        .dropdown-logout {
            display: block;
            width: 100%;
            padding: 12px 10px;
            border: none;
            background: transparent;
            color: #f04444;
            text-align: left;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 8px;
        }

        .dropdown-logout:hover {
            background: #fff1f1;
        }

        /* BANNER SAMBUTAN */
        .welcome {
            min-height: 120px;
            padding: 25px 30px;
            border-radius: 15px;
            background: linear-gradient(110deg, #123B60, #245C91);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .welcome h2 {
            font-size: 23px;
            font-weight: 700;
            letter-spacing: -.3px;
            margin-bottom: 7px;
        }

        .welcome p {
            font-size: 13px;
            font-weight: 400;
            line-height: 1.7;
            color: #E8F0F7;
            max-width: 420px;
        }

        .welcome-btn {
            background: #fff;
            color: #245C91;
            border: none;
            border-radius: 9px;
            padding: 12px 19px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: .2s;
        }

        .welcome-btn:hover {
            background: #E8F0F7;
        }

        /* KARTU STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 18px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e9ebf2;
            border-radius: 13px;
            padding: 18px 19px;
            min-height: 125px;
            box-shadow: 0 3px 8px rgba(30, 40, 80, .025);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 9px;
        }

        .stat-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon i {
            width: 13px;
            height: 13px;
            border-radius: 4px;
            display: block;
        }

        .purple {
            background: #E8F0F7;
        }

        .purple i {
            background: #245C91;
        }

        .orange {
            background: #fff3df;
        }

        .orange i {
            background: #f5a000;
        }

        .green {
            background: #e0f7f0;
        }

        .green i {
            background: #10b98a;
        }

        .violet {
            background: #E8F0F7;
        }

        .violet i {
            background: #245C91;
        }

        .stat-label {
            font-size: 11px;
            font-weight: 600;
            color: #08b887;
        }

        .stat-card h3 {
            font-size: 29px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .stat-card p {
            font-size: 12px;
            font-weight: 400;
            color: #8490a7;
        }

        /* PERMOHONAN TERAKHIR */
        .recent-card {
            background: #fff;
            border: 1px solid #e9ebf2;
            border-radius: 14px;
            padding: 21px;
            box-shadow: 0 4px 12px rgba(30, 40, 80, .05);
        }

        .recent-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
            gap: 12px;
        }

        .recent-header h3 {
            font-size: 14px;
            font-weight: 700;
        }

        .recent-header p {
            font-size: 12px;
            font-weight: 400;
            color: #8990a5;
        }

        .recent-header a {
            color: #245C91;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* PROGRESS STATUS */
        .progress {
            display: flex;
            align-items: center;
            width: 100%;
        }

        .progress-step {
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            font-size: 12px;
            font-weight: 500;
            color: #8990a5;
        }

        .step-number {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 1px solid #dce1ed;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 600;
            background: #fff;
        }

        .progress-step.done {
            color: #20243a;
            font-weight: 600;
        }

        .progress-step.done .step-number {
            background: #245C91;
            color: #fff;
            border-color: #245C91;
        }

        .progress-line {
            height: 2px;
            background: #e3e7f0;
            flex: 1;
            margin: 0 9px;
            min-width: 12px;
        }

        .progress-line.done {
            background: #245C91;
        }

        /* ALERT MONITORING DOMAIN */
        .domain-alerts {
            margin-bottom: 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .domain-alert {
            background: #fff8e8;
            border: 1px solid #f5d58b;
            border-left: 5px solid #f0a000;
            border-radius: 12px;
            padding: 16px 19px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .domain-alert.expired {
            background: #fff0f0;
            border-color: #ffcaca;
            border-left-color: #e04444;
        }

        .domain-alert-content {
            min-width: 0;
        }

        .domain-alert h3 {
            font-size: 14px;
            font-weight: 700;
            color: #9b6500;
            margin-bottom: 5px;
        }

        .domain-alert.expired h3 {
            color: #c93636;
        }

        .domain-alert p {
            font-size: 12px;
            font-weight: 400;
            line-height: 1.7;
            color: #665a43;
        }

        .domain-alert.expired p {
            color: #804848;
        }

        .domain-alert form {
            flex-shrink: 0;
        }

        .btn-alert-read {
            border: none;
            border-radius: 8px;
            padding: 10px 14px;
            background: #245C91;
            color: #fff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-alert-read:hover {
            background: #1B496F;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .main {
                padding: 20px;
            }

            .sidebar {
                width: 175px;
            }

            .main {
                margin-left: 175px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 65px;
                padding: 15px 8px;
            }

            .brand {
                justify-content: center;
                padding: 0 0 15px;
                margin: 0 0 18px;
            }

            .brand-logo {
                width: 42px;
                height: 42px;
            }

            .brand-text,
            .menu-title,
            .menu a span {
                display: none;
            }

            .menu a {
                justify-content: center;
                padding: 12px 5px;
            }

            .main {
                margin-left: 65px;
                padding: 15px 10px;
            }

            .search-box,
            .notification,
            .profile-info,
            .dropdown-arrow {
                display: none;
            }

            .profile-trigger .avatar {
                width: 35px;
                height: 35px;
            }

            .dropdown-menu {
                width: min(300px, calc(100vw - 85px));
            }

            .welcome {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .welcome h2 {
                font-size: 19px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 9px;
            }

            .stat-card {
                padding: 13px;
                min-height: 105px;
            }

            .recent-card {
                overflow-x: auto;
            }

            .progress {
                min-width: 480px;
            }

            .domain-alert {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 400px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .header-title h1 {
                font-size: 19px;
            }
        }

        /* PENEGASAN FONT */
        body,
        button,
        input,
        select,
        textarea {
            font-family: 'Poppins', sans-serif !important;
        }

        .main strong,
        .main b {
            font-weight: 600;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/operator-typography.css') }}?v=5">
<style>
        .notification i { width: 18px; height: 18px; display: block; }
        .dropdown-arrow i { width: 16px; height: 16px; display: block; }
        .domain-alert h3 i { width: 16px; height: 16px; vertical-align: -3px; margin-right: 5px; }
    </style>
</head>

<body>

    @php
        $namaOperator = preg_split('/\s+/', trim($user->name));

        $inisial = strtoupper(
            substr($namaOperator[0] ?? 'U', 0, 1) .
            substr($namaOperator[1] ?? '', 0, 1)
        );

        $statusTerakhir = $permohonanTerakhir?->status;

        $statusLabel = $permohonanTerakhir
            ? (\App\Models\PermohonanDomain::STATUS_META[$statusTerakhir]['label'] ?? ucfirst($statusTerakhir))
            : 'Belum ada pengajuan';
    @endphp

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <img
                src="{{ asset('images/logo_diskominfo-removebg-preview.png') }}"
                alt="Logo Diskominfotik Kabupaten Indragiri Hulu"
                class="brand-logo"
            >

            <div class="brand-text">
                <h3>SIPDD</h3>
                <p>Diskominfo Inhu</p>
            </div>
        </div>

        <nav class="menu">
            <p class="menu-title">MENU</p>

            <a href="{{ route('operator.dashboard') }}" class="active">
                <i data-lucide="layout-dashboard" class="menu-icon"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('operator.permohonan.create') }}">
                <i data-lucide="file-plus-2" class="menu-icon"></i>
                <span>Ajukan Domain</span>
            </a>

            <a href="{{ route('operator.status') }}">
                <i data-lucide="history" class="menu-icon"></i>
                <span>Status & Riwayat</span>
            </a>
        </nav>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <!-- HEADER -->
        <header class="header">

            <div class="header-title">
                <h1>Dashboard</h1>
                <p>Pantau permohonan domain desa Anda</p>
            </div>

            <div class="header-right">

                <input
                    type="text"
                    class="search-box"
                    placeholder="Cari..."
                >

                <div class="notification"><i data-lucide="bell" aria-hidden="true"></i></div>

                <!-- PROFIL OPERATOR -->
                <div class="profile-dropdown">

                    <button
                        type="button"
                        class="profile-trigger"
                        id="profileToggle"
                        aria-expanded="false"
                        aria-controls="profileMenu"
                    >
                        <div class="avatar">
                            {{ $inisial }}
                        </div>

                        <div class="profile-info">
                            <strong>{{ $user->name }}</strong><br>
                            <span>Online</span>
                        </div>

                        <span class="dropdown-arrow"><i data-lucide="chevron-down" aria-hidden="true"></i></span>
                    </button>

                    <!-- MENU DROPDOWN -->
                    <div class="dropdown-menu" id="profileMenu">

                        <div class="dropdown-user">
                            <div class="avatar">
                                {{ $inisial }}
                            </div>

                            <div class="dropdown-user-info">
                                <strong>Akun Saya</strong>
                                <p>{{ $user->email }}</p>
                            </div>
                        </div>

                        <div class="dropdown-divider"></div>

                        <a
                            href="{{ route('profil.index') }}"
                            class="dropdown-link"
                        >
                            Profil Saya
                        </a>

                        <a
                            href="#"
                            class="dropdown-link"
                            onclick="return false;"
                        >
                            Pengaturan
                        </a>

                        <div class="dropdown-divider"></div>

                        <!-- LOGOUT -->
                        <form
                            action="{{ route('logout') }}"
                            method="POST"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="dropdown-logout"
                            >
                                Keluar
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </header>

        <!-- BANNER SAMBUTAN -->
        <section class="welcome">

            <div>
                <h2>
                    Halo, {{ $user->name }}
                </h2>

                <p>
                    Ajukan domain resmi desa Anda secara daring
                    dan pantau prosesnya kapan saja.
                </p>
            </div>

            <a
                href="{{ route('operator.permohonan.create') }}"
                class="welcome-btn"
            >
                Ajukan Domain Baru
            </a>

        </section>

        <!-- ALERT MONITORING DOMAIN -->
        @if($notifikasiDomain->isNotEmpty())
            <section class="domain-alerts">

                @foreach($notifikasiDomain as $notif)
                    @php
                        $domainKedaluwarsa =
                            $notif->judul === 'Domain Telah Kedaluwarsa';
                    @endphp

                    <div class="domain-alert {{ $domainKedaluwarsa ? 'expired' : '' }}">

                        <div class="domain-alert-content">
                            <h3>
                                @if($domainKedaluwarsa)
                                    <i data-lucide="alert-triangle" aria-hidden="true"></i> Domain Telah Kedaluwarsa
                                @else
                                    <i data-lucide="alert-triangle" aria-hidden="true"></i> Peringatan Masa Aktif Domain
                                @endif
                            </h3>

                            <p>{{ $notif->pesan }}</p>

                            <p>
                                <small>
                                    Diterima:
                                    {{ \Illuminate\Support\Carbon::parse($notif->created_at)->format('d-m-Y H:i') }}
                                </small>
                            </p>
                        </div>

                        <form
                            action="{{ route('operator.notifikasi.dibaca', $notif->id) }}"
                            method="POST"
                        >
                            @csrf

                            <button type="submit" class="btn-alert-read">
                                Tandai Dibaca
                            </button>
                        </form>

                    </div>
                @endforeach

            </section>
        @endif

        <!-- KARTU STATISTIK -->
        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon purple">
                        <i></i>
                    </div>
                    <span class="stat-label">baru</span>
                </div>

                <h3>{{ $totalDiajukan ?? 0 }}</h3>
                <p>Diajukan</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon orange">
                        <i></i>
                    </div>
                    <span class="stat-label">proses</span>
                </div>

                <h3>{{ $totalDiverifikasi ?? 0 }}</h3>
                <p>Diverifikasi</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon green">
                        <i></i>
                    </div>
                    <span class="stat-label">-</span>
                </div>

                <h3>{{ $totalDisetujui ?? 0 }}</h3>
                <p>Disetujui</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon violet">
                        <i></i>
                    </div>
                    <span class="stat-label">domain</span>
                </div>

                <h3>{{ $totalSelesai ?? 0 }}</h3>
                <p>Selesai</p>
            </div>

        </section>

        <!-- PERMOHONAN TERAKHIR -->
        <section class="recent-card">

            <div class="recent-header">

                <div>
                    <h3>Permohonan Terakhir</h3>

                    @if($permohonanTerakhir)
                        <p>
                            {{ $permohonanTerakhir->nama_domain_diajukan ?? 'Domain belum ditentukan' }}
                            · Status: {{ $statusLabel }}
                        </p>

                        @if($permohonanTerakhir->nomor_permohonan)
                            <p>
                                Nomor: {{ $permohonanTerakhir->nomor_permohonan }}
                            </p>
                        @endif

                        @if($permohonanTerakhir->tanggal_pengajuan)
                            <p>
                                Tanggal pengajuan:
                                {{ \Illuminate\Support\Carbon::parse($permohonanTerakhir->tanggal_pengajuan)->format('d-m-Y') }}
                            </p>
                        @endif
                    @else
                        <p>Belum ada permohonan domain</p>
                    @endif
                </div>

                <a href="{{ route('operator.status') }}">
                    Lihat riwayat
                </a>

            </div>

            <!-- TAHAPAN PERMOHONAN -->
            @if(!$permohonanTerakhir)

                <p style="font-size: 12px; color: #8990a5;">
                    Tahapan permohonan akan ditampilkan setelah Anda mengajukan domain.
                </p>

            @elseif($statusTerakhir === 'ditolak')

                <div style="padding: 13px 15px; border-radius: 9px; background: #fff1f1; color: #c93636; font-size: 12px;">
                    <strong>Permohonan ditolak.</strong>

                    @if($permohonanTerakhir->alasan_keputusan)
                        <p style="margin-top: 5px; color: #8f4242;">
                            Alasan: {{ $permohonanTerakhir->alasan_keputusan }}
                        </p>
                    @endif
                </div>

            @else

                <div class="progress">

                    <div class="progress-step {{ $progressAktif >= 1 ? 'done' : '' }}">
                        <div class="step-number">1</div>
                        <span>Diajukan</span>
                    </div>

                    <div class="progress-line {{ $progressAktif >= 2 ? 'done' : '' }}"></div>

                    <div class="progress-step {{ $progressAktif >= 2 ? 'done' : '' }}">
                        <div class="step-number">2</div>
                        <span>Diverifikasi</span>
                    </div>

                    <div class="progress-line {{ $progressAktif >= 3 ? 'done' : '' }}"></div>

                    <div class="progress-step {{ $progressAktif >= 3 ? 'done' : '' }}">
                        <div class="step-number">3</div>
                        <span>Disetujui</span>
                    </div>

                    <div class="progress-line {{ $progressAktif >= 4 ? 'done' : '' }}"></div>

                    <div class="progress-step {{ $progressAktif >= 4 ? 'done' : '' }}">
                        <div class="step-number">4</div>
                        <span>Selesai</span>
                    </div>

                </div>

            @endif

        </section>

    </main>

    <!-- IKON SIDEBAR -->
    <script>
        if (window.lucide) {
            window.lucide.createIcons();
        }
    </script>

    <!-- JAVASCRIPT DROPDOWN PROFIL -->
    <script>
        const profileToggle = document.getElementById('profileToggle');
        const profileMenu = document.getElementById('profileMenu');

        // Membuka dan menutup dropdown profil
        profileToggle.addEventListener('click', function (event) {
            event.stopPropagation();

            profileMenu.classList.toggle('show');

            const isOpen = profileMenu.classList.contains('show');

            profileToggle.setAttribute('aria-expanded', isOpen);
        });

        // Menutup dropdown ketika klik di luar menu
        document.addEventListener('click', function (event) {

            if (
                !profileMenu.contains(event.target) &&
                !profileToggle.contains(event.target)
            ) {
                profileMenu.classList.remove('show');

                profileToggle.setAttribute('aria-expanded', 'false');
            }

        });

        // Menutup dropdown menggunakan tombol Escape
        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {
                profileMenu.classList.remove('show');

                profileToggle.setAttribute('aria-expanded', 'false');
            }

        });
    </script>

</body>
</html>


