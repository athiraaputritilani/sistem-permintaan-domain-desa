
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perbaikan Permohonan | SIPDD</title>

    <!-- FONT POPPINS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS UTAMA OPERATOR -->
    <link rel="stylesheet" href="{{ asset('css/operator-permohonan.css') }}?v=5">

    <!-- CSS TYPOGRAPHY OPERATOR -->
    <link rel="stylesheet" href="{{ asset('css/operator-typography.css') }}?v=5">

    <!-- LUCIDE ICON -->
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body,
        button,
        input,
        select,
        textarea {
            font-family: 'Poppins', sans-serif !important;
        }

        /* IKON SIDEBAR */
        .menu a .menu-icon {
            width: 20px;
            height: 20px;
            color: #9aa7bd;
            background: none !important;
            border-radius: 0;
            stroke-width: 2;
            flex-shrink: 0;
        }

        .menu a.active .menu-icon,
        .menu a:hover .menu-icon {
            color: #245C91;
        }

        .menu a {
            font-weight: 500;
        }

        .menu a.active {
            font-weight: 600;
        }

        /* TOMBOL KELUAR */
        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            font-family: 'Poppins', sans-serif;
        }

        .logout-btn i {
            width: 18px;
            height: 18px;
        }

        /* FORM PERBAIKAN */
        .revision-card {
            background: white;
            border: 1px solid #e9ebf2;
            border-radius: 13px;
            padding: 22px;
        }

        .revision-card h2 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .revision-card > p {
            font-size: 11px;
            color: #8490a7;
            margin-bottom: 16px;
        }

        .revision-reason {
            background: #fff6e5;
            padding: 13px;
            border-radius: 9px;
            font-size: 11px;
            line-height: 1.7;
            color: #8a6422;
            margin-bottom: 20px;
        }

        .revision-field {
            margin-bottom: 16px;
        }

        .revision-field label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #525c78;
            margin-bottom: 7px;
        }

        .revision-field input {
            width: 100%;
            padding: 11px;
            border: 1px solid #e2e7f0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 11px;
        }

        .revision-upload {
            padding: 13px;
            border: 1px solid #e8eaf1;
            border-radius: 9px;
            margin-bottom: 12px;
        }

        .revision-upload label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .revision-upload small {
            display: block;
            color: #8490a7;
            font-size: 10px;
            margin-top: 6px;
        }

        .revision-upload input {
            width: 100%;
            font-family: inherit;
            font-size: 10px;
        }

        .revision-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .revision-actions button,
        .revision-actions a {
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .revision-actions button {
            color: white;
            background: #245C91;
            border: 0;
        }

        .revision-actions button:hover {
            background: #1B4A73;
        }

        .revision-actions a {
            color: #687187;
            border: 1px solid #e2e7f0;
        }

        .revision-error {
            padding: 12px;
            background: #ffeded;
            color: #dc4444;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 11px;
        }

        .revision-error ul {
            padding-left: 20px;
            margin-top: 6px;
        }

        @media(max-width: 650px) {
            .revision-card {
                padding: 16px;
            }

            .revision-actions {
                flex-direction: column;
            }

            .revision-actions button,
            .revision-actions a {
                text-align: center;
            }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();

    $namaOperator = preg_split('/\s+/', trim($user->name));

    $inisial = strtoupper(
        substr($namaOperator[0] ?? 'U', 0, 1) .
        substr($namaOperator[1] ?? '', 0, 1)
    );

    $dokumen = [
        'surat_permohonan' => 'Surat Permohonan',
        'surat_kuasa' => 'Surat Kuasa',
        'surat_penunjukan' => 'Surat Penunjukan Pengelola',
        'ktp_kepala_desa' => 'KTP Kepala Desa',
        'sk_kepala_desa' => 'SK Pengangkatan Kepala Desa',
        'sk_aparat_desa' => 'SK Pengangkatan Aparat Desa',
    ];
@endphp

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <img src="{{ asset('images/logo_diskominfo-removebg-preview.png') }}" alt="Logo Diskominfotik Kabupaten Indragiri Hulu" class="brand-logo">

        <div class="brand-text">
            <h3>SIPDD</h3>
            <p>Diskominfo Inhu</p>
        </div>
    </div>

    <nav class="menu">

        <p class="menu-title">MENU</p>

        <a href="{{ route('operator.dashboard') }}">
            <i data-lucide="layout-dashboard" class="menu-icon"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('operator.permohonan.create') }}">
            <i data-lucide="file-plus-2" class="menu-icon"></i>
            <span>Ajukan Domain</span>
        </a>

        <a href="{{ route('operator.status') }}" class="active">
            <i data-lucide="history" class="menu-icon"></i>
            <span>Status & Riwayat</span>
        </a>

    </nav>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-btn">
                <i data-lucide="log-out"></i>
                Keluar
            </button>
        </form>
    </div>

</aside>

<!-- KONTEN UTAMA -->
<main class="main">

    <!-- HEADER -->
    <header class="header">

        <div class="header-title">
            <h1>Perbaikan Permohonan</h1>
            <p>Perbaiki data dan dokumen sesuai catatan Admin.</p>
        </div>

        <div class="header-right">

            <div class="avatar">{{ $inisial }}</div>

            <div class="profile-info">
                <strong>{{ $user->name }}</strong><br>
                <span class="online">Online</span>
            </div>

        </div>

    </header>

    <!-- FORM PERBAIKAN -->
    <section class="revision-card">

        <h2>{{ $permohonan->nama_domain_diajukan }}</h2>

        <p>
            Nomor permohonan: {{ $permohonan->nomor_permohonan }}
        </p>

        <!-- CATATAN ADMIN -->
        <div class="revision-reason">
            <strong>Catatan Perbaikan dari Admin:</strong><br>

            {{ $permohonan->alasan_keputusan ?: 'Silakan periksa kembali data dan seluruh berkas persyaratan.' }}
        </div>

        <!-- PESAN VALIDASI -->
        @if($errors->any())
            <div class="revision-error">
                <strong>Periksa kembali formulir:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM -->
        <form
            method="POST"
            action="{{ route('operator.permohonan.revisi.submit', $permohonan->id) }}"
            enctype="multipart/form-data"
        >

            @csrf

            <!-- NAMA DOMAIN -->
            <div class="revision-field">

                <label>Nama Domain</label>

                <input
                    type="text"
                    name="nama_domain"
                    value="{{ old('nama_domain', $permohonan->nama_domain_diajukan) }}"
                    required
                >

            </div>

            <!-- PENANGGUNG JAWAB -->
            <div class="revision-field">

                <label>Nama Penanggung Jawab</label>

                <input
                    type="text"
                    name="nama_penanggung_jawab"
                    value="{{ old('nama_penanggung_jawab', $permohonan->nama_penanggung_jawab) }}"
                    required
                >

            </div>

            <!-- KONTAK -->
            <div class="revision-field">

                <label>No. HP / Email</label>

                <input
                    type="text"
                    name="kontak_penanggung_jawab"
                    value="{{ old('kontak_penanggung_jawab', $permohonan->kontak_penanggung_jawab) }}"
                    required
                >

            </div>

            <!-- DOKUMEN -->
            <h3 style="font-size:13px; font-weight:700; margin:22px 0 12px;">
                Perbaikan Dokumen
            </h3>

            <p style="font-size:10px; color:#8490a7; margin-bottom:14px;">
                Unggah kembali dokumen yang perlu diperbaiki.
                Dokumen lama tetap dipakai apabila tidak diganti.
            </p>

            @foreach($dokumen as $jenis => $label)

                @php
                    $fileLama = $dokumenByJenis->get($jenis);
                @endphp

                <div class="revision-upload">

                    <label>{{ $label }}</label>

                    <input
                        type="file"
                        name="{{ $jenis }}"
                        accept=".pdf,.jpg,.jpeg,.png"
                    >

                    <small>
                        Berkas saat ini:
                        {{ $fileLama?->nama_file_asli ?? 'Belum tersedia' }}
                    </small>

                </div>

            @endforeach

            <!-- TOMBOL -->
            <div class="revision-actions">

                <button type="submit">
                    Perbaiki dan Kirim Ulang
                </button>

                <a href="{{ route('operator.status.detail', $permohonan->id) }}">
                    Batal
                </a>

            </div>

        </form>

    </section>

</main>

<!-- AKTIFKAN IKON LUCIDE -->
<script>
    lucide.createIcons();
</script>


<style>
/* Pengunci tema Operator SIPDD */
.sidebar { background:#123B60 !important; border-right-color:#0E3150 !important; }
.brand { display:flex !important; flex-direction:column !important; align-items:center !important; gap:10px !important; padding:5px 4px 22px !important; margin:0 5px 24px !important; border-bottom:1px solid rgba(220,235,248,.18) !important; text-align:center !important; }
.brand-logo { width:76px !important; height:76px !important; object-fit:contain !important; display:block !important; }
.brand-text h3 { color:#fff !important; font-size:21px !important; }
.brand-text p { color:#D5E4F1 !important; font-size:11px !important; }
.menu-title { color:#AFC3D5 !important; }
.menu a { color:#E5EEF6 !important; }
.menu a:hover, .menu a.active { background:#245C91 !important; color:#fff !important; }
.menu a .menu-icon, .menu a.active .menu-icon, .menu a:hover .menu-icon { color:#fff !important; }
.logout-btn { background:#245C91 !important; color:#fff !important; }
.revision-actions button { background:#245C91 !important; color:#fff !important; }
.revision-actions button:hover { background:#1B4A73 !important; }
@media(max-width:650px) { .brand-logo { width:42px !important; height:42px !important; } }
</style>
</body>
</html>


