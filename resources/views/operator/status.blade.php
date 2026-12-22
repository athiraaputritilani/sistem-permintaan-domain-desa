<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Status dan Riwayat | SIPDD</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/operator-permohonan.css') }}?v=7">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        .main {
            max-width: 100%;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .menu-icon {
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
            stroke-width: 1.9;
        }

        .status-card {
            background: #fff;
            border: 1px solid #e9ebf2;
            border-radius: 13px;
            padding: 20px;
            margin-bottom: 18px;
            box-shadow: 0 4px 12px rgba(30,40,80,.04);
        }

        .filter-row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 17px;
        }

        .filter-btn {
            padding: 8px 14px;
            border: 1px solid #e2e7f0;
            border-radius: 20px;
            background: white;
            color: #687187;
            text-decoration: none;
            font-size: 10px;
            transition: .2s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #245C91;
            color: white;
            border-color: #245C91;
        }

        .status-search {
            display: flex;
            gap: 8px;
            margin-bottom: 15px;
        }

        .status-search input {
            width: 100%;
            max-width: 300px;
            padding: 10px 13px;
            border: 1px solid #e2e7f0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 11px;
            outline: none;
        }

        .status-search button {
            border: 0;
            padding: 9px 17px;
            border-radius: 8px;
            background: #245C91;
            color: white;
            font-family: inherit;
            font-size: 10px;
            cursor: pointer;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .status-table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
        }

        .status-table th {
            background: #f7f8fc;
            color: #69748b;
            font-size: 10px;
            font-weight: 600;
            text-align: left;
            padding: 12px 10px;
        }

        .status-table td {
            padding: 13px 10px;
            border-bottom: 1px solid #edf0f5;
            color: #47516b;
            font-size: 10px;
        }

        .status-table tbody tr:hover {
            background: #fcfbff;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-blue {
            background: #eaf1ff;
            color: #2563eb;
        }

        .status-amber {
            background: #fff5dc;
            color: #b7791f;
        }

        .status-green {
            background: #e1f7ee;
            color: #07865f;
        }

        .status-violet {
            background: #E8F0F7;
            color: #6941c6;
        }

        .status-red {
            background: #ffeded;
            color: #dc4444;
        }

        .detail-btn {
            display: inline-block;
            text-decoration: none;
            padding: 6px 12px;
            background: #edf0ff;
            color: #245C91;
            border-radius: 7px;
            font-size: 9px;
            font-weight: 600;
        }

        .detail-btn:hover {
            background: #dedfff;
        }

        .detail-title {
            font-size: 13px;
            font-weight: 700;
            color: #293248;
            margin-bottom: 8px;
        }

        .detail-subtitle {
            color: #8490a7;
            font-size: 10px;
            margin-bottom: 15px;
        }

        .reason-box {
            padding: 12px;
            border-radius: 9px;
            background: #fff6e5;
            color: #8a6422;
            font-size: 10px;
            line-height: 1.7;
            margin: 12px 0;
        }

        .revision-btn {
            display: inline-block;
            padding: 10px 17px;
            background: #245C91;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 10px;
            font-weight: 600;
        }

        .revision-btn:hover {
            background: #1B4A73;
        }

        .empty-state {
            text-align: center;
            padding: 48px 15px;
            color: #8490a7;
        }

        .empty-state .icon {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .empty-state h3 {
            font-size: 13px;
            color: #384158;
            margin-bottom: 7px;
        }

        .empty-state p {
            font-size: 10px;
            margin-bottom: 15px;
        }

        .document-list-detail {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin: 12px 0 18px;
        }

        .document-detail-item {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 10px;
            border: 1px solid #edf0f5;
            border-radius: 7px;
            font-size: 10px;
        }

        .history-list {
            border-left: 2px solid #D9E6F2;
            padding-left: 15px;
            margin: 15px 0;
        }

        .history-item {
            position: relative;
            margin-bottom: 16px;
            font-size: 10px;
            color: #566078;
        }

        .history-item::before {
            content: "";
            position: absolute;
            left: -21px;
            top: 3px;
            width: 9px;
            height: 9px;
            background: #245C91;
            border-radius: 50%;
        }

        .history-item small {
            display: block;
            color: #9299a9;
            margin-top: 4px;
        }

        .pagination-wrapper {
            margin-top: 18px;
        }

        .pagination-wrapper nav > div:first-child {
            font-size: 10px;
            color: #8490a7;
        }

        .flash-message {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 11px;
        }

        .flash-success {
            background: #e1f7ee;
            color: #07865f;
        }

        .flash-error {
            background: #ffeded;
            color: #dc4444;
        }

        .sipdd-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: rgba(32, 36, 58, .72);
        }

        .sipdd-modal {
            width: 100%;
            max-width: 370px;
            background: white;
            padding: 27px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 15px 45px rgba(0,0,0,.15);
            animation: modalShow .25s ease;
        }

        .modal-icon {
            width: 45px;
            height: 45px;
            margin: 0 auto 13px;
            border-radius: 50%;
            background: #e1f7ee;
            color: #07865f;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
            font-weight: 700;
        }

        .modal-icon.approved {
            background: #E8F0F7;
            color: #245C91;
        }

        .sipdd-modal h3 {
            font-size: 14px;
            color: #293248;
            margin-bottom: 8px;
        }

        .sipdd-modal p {
            font-size: 10px;
            line-height: 1.8;
            color: #8992a5;
            margin-bottom: 18px;
        }

        .modal-actions {
            display: flex;
            justify-content: center;
            gap: 9px;
        }

        .modal-actions a,
        .modal-actions button {
            border: 0;
            padding: 10px 14px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .modal-primary {
            background: #245C91;
            color: white;
        }

        .modal-secondary {
            background: white;
            border: 1px solid #e2e7f0 !important;
            color: #687187;
        }

        .history-status {
            margin-top: 5px;
        }

        /* KARTU SURAT TINDAK LANJUT */
        .surat-operator-card {
            margin-top: 20px;
            padding: 16px;
            border: 1px solid #dfe8e4;
            border-radius: 12px;
            background: #fbfefc;
        }

        .surat-operator-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }

        .surat-operator-title {
            margin: 0;
            color: #293248;
            font-size: 12px;
            font-weight: 700;
        }

        .surat-operator-description {
            margin: 0 0 13px;
            color: #8490a7;
            font-size: 10px;
            line-height: 1.7;
        }

        .surat-operator-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 14px;
        }

        .surat-operator-meta div {
            padding: 10px 12px;
            border: 1px solid #edf0f5;
            border-radius: 8px;
            background: #fff;
            min-width: 0;
        }

        .surat-operator-meta small {
            display: block;
            margin-bottom: 4px;
            color: #8490a7;
            font-size: 9px;
        }

        .surat-operator-meta strong {
            display: block;
            color: #47516b;
            font-size: 10px;
            overflow-wrap: anywhere;
        }

        .surat-operator-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .surat-operator-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 14px;
            border: 0;
            border-radius: 8px;
            background: #245C91;
            color: #fff;
            text-decoration: none;
            font-family: inherit;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .surat-operator-btn:hover {
            background: #1B4A73;
            color: #fff;
        }

        .surat-operator-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #e1f7ee;
            color: #07865f;
            font-size: 9px;
            font-weight: 600;
        }

        /* MODAL PREVIEW SURAT TINDAK LANJUT */
        .surat-preview-overlay {
            position: fixed;
            inset: 0;
            z-index: 100000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(12, 29, 47, .76);
            backdrop-filter: blur(4px);
        }

        .surat-preview-overlay[hidden] {
            display: none !important;
        }

        .surat-preview-modal {
            width: min(1100px, 100%);
            height: min(92vh, 900px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 20px 65px rgba(0,0,0,.28);
        }

        .surat-preview-header {
            min-height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 16px 10px 20px;
            border-bottom: 1px solid #e5eaf0;
            background: #fff;
        }

        .surat-preview-heading {
            min-width: 0;
            color: #19344d;
            font-size: 13px;
            font-weight: 700;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .surat-preview-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .surat-preview-download,
        .surat-preview-close {
            min-height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 13px;
            border: 0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .surat-preview-download {
            color: #fff;
            background: #245c91;
        }

        .surat-preview-download:hover {
            background: #194a76;
        }

        .surat-preview-close {
            width: 36px;
            padding: 0;
            color: #52677b;
            background: #edf3f8;
            font-size: 21px;
        }

        .surat-preview-close:hover {
            color: #fff;
            background: #d94b4b;
        }

        .surat-preview-body {
            position: relative;
            flex: 1;
            min-height: 0;
            background: #e9eef4;
        }

        .surat-preview-loading {
            position: absolute;
            inset: 0;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: #64748b;
            background: #e9eef4;
            font-size: 12px;
            pointer-events: none;
        }

        .surat-preview-loading.hidden {
            display: none;
        }

        .surat-preview-spinner {
            width: 34px;
            height: 34px;
            border: 3px solid #dbeafe;
            border-top-color: #245c91;
            border-radius: 50%;
            animation: putarPreviewSurat .8s linear infinite;
        }

        @keyframes putarPreviewSurat {
            to { transform: rotate(360deg); }
        }

        .surat-preview-frame {
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
            background: #fff;
        }

        @media (max-width: 600px) {
            .surat-preview-overlay {
                padding: 7px;
            }

            .surat-preview-modal {
                height: 96vh;
                border-radius: 10px;
            }

            .surat-preview-header {
                padding: 9px;
            }

            .surat-preview-heading {
                font-size: 11px;
            }

            .surat-preview-download {
                padding: 8px 9px;
                font-size: 10px;
            }
        }

        @keyframes modalShow {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media(max-width: 650px) {
            .status-card {
                padding: 14px;
            }

            .status-search {
                flex-wrap: wrap;
            }

            .status-search input {
                max-width: none;
            }

            .modal-actions {
                flex-direction: column;
            }

            .surat-operator-meta {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/operator-typography.css') }}?v=7">
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
</head>

<body>

@php
    $user = auth()->user();
    $namaOperator = preg_split('/\s+/', trim($user->name));

    $inisial = strtoupper(
        substr($namaOperator[0] ?? 'U', 0, 1) .
        substr($namaOperator[1] ?? '', 0, 1)
    );

    $filters = [
        'semua' => 'Semua',
        'diajukan' => 'Diajukan',
        'diverifikasi' => 'Diverifikasi',
        'perlu_revisi' => 'Perlu revisi',
        'disetujui' => 'Disetujui',
    ];

    $activeFilter = $status ?: 'semua';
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
            <button type="submit" class="logout-btn">Keluar</button>
        </form>
    </div>

</aside>


<!-- KONTEN -->
<main class="main">

    <header class="header">

        <div class="header-title">
            <h1>Status dan Riwayat</h1>
            <p>Pantau seluruh permohonan domain desa Anda</p>
        </div>

        <div class="header-right">
            <div class="avatar">{{ $inisial }}</div>

            <div class="profile-info">
                <strong>{{ $user->name }}</strong><br>
                <span class="online">Online</span>
            </div>
        </div>

    </header>


    <!-- FLASH MESSAGE -->
    @if(session('success') || session('sukses'))
        <div class="flash-message flash-success">
            {{ session('success') ?? session('sukses') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flash-message flash-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="flash-message flash-error">
            <strong>Periksa kembali:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- TABEL RIWAYAT -->
    <section class="status-card">

        <!-- FILTER -->
        <div class="filter-row">

            @foreach($filters as $key => $label)

                <a
                    href="{{ route('operator.status', [
                        'status' => $key === 'semua' ? null : $key,
                        'q' => $keyword ?: null
                    ]) }}"
                    class="filter-btn {{ ($key === 'semua' && !$status) || $status === $key ? 'active' : '' }}"
                >
                    {{ $label }}
                </a>

            @endforeach

        </div>


        <!-- PENCARIAN -->
        <form method="GET"
              action="{{ route('operator.status') }}"
              class="status-search">

            <input
                type="text"
                name="q"
                value="{{ $keyword }}"
                placeholder="Cari nomor permohonan atau nama domain..."
            >

            @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif

            <button type="submit">Cari</button>

        </form>


        <!-- TABEL -->
        @if($permohonans->count() > 0)

            <div class="table-responsive">

                <table class="status-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Nama Domain</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($permohonans as $index => $permohonan)

                            @php
                                $meta = $permohonan->statusMeta();
                            @endphp

                            <tr>

                                <td>
                                    {{ $permohonans->firstItem() + $index }}
                                </td>

                                <td>
                                    {{ $permohonan->tanggal_pengajuan
                                        ? $permohonan->tanggal_pengajuan->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $permohonan->nama_domain_diajukan }}
                                    </strong>

                                    <div style="color:#9299a9; margin-top:4px;">
                                        {{ $permohonan->nomor_permohonan }}
                                    </div>
                                </td>

                                <td>
                                    <span class="status-badge status-{{ $meta['color'] }}">
                                        {{ $meta['label'] }}
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="{{ route('operator.status.detail', $permohonan->id) }}"
                                        class="detail-btn"
                                    >
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="pagination-wrapper">
                {{ $permohonans->links() }}
            </div>

        @else

            <div class="empty-state">

                <div class="icon">ðŸ“„</div>

                <h3>Belum Ada Permohonan</h3>

                <p>
                    Tidak ditemukan permohonan dengan kriteria tersebut.
                </p>

                <a href="{{ route('operator.permohonan.create') }}"
                   class="revision-btn">
                    Ajukan Domain
                </a>

            </div>

        @endif

    </section>


    <!-- PANEL DETAIL -->
    @if($selected)

        @php
            $detailMeta = $selected->statusMeta();
        @endphp

        <section class="status-card">

            <h3 class="detail-title">
                Detail: {{ $selected->nama_domain_diajukan }}
                ({{ $detailMeta['label'] }})
            </h3>

            <p class="detail-subtitle">
                Nomor Permohonan: {{ $selected->nomor_permohonan }}
            </p>

            <div style="margin-bottom:12px;">
                <span class="status-badge status-{{ $detailMeta['color'] }}">
                    {{ $detailMeta['label'] }}
                </span>
            </div>

            <div style="font-size:11px; color:#566078; line-height:2;">
                <strong>Desa:</strong> {{ $selected->desa?->nama_desa ?? '-' }}<br>
                <strong>Nama Penanggung Jawab:</strong>
                {{ $selected->nama_penanggung_jawab }}<br>
                <strong>Kontak:</strong>
                {{ $selected->kontak_penanggung_jawab }}<br>
                <strong>Tanggal Pengajuan:</strong>
                {{ $selected->tanggal_pengajuan?->format('d/m/Y H:i') ?? '-' }}
            </div>

            @if($selected->alasan_keputusan)
                <p class="detail-subtitle" style="margin-top:15px;">
                    Alasan dari Admin
                </p>

                <div class="reason-box">
                    {{ $selected->alasan_keputusan }}
                </div>
            @endif


            <!-- DOKUMEN -->
            <h4 class="detail-title" style="margin-top:20px;">
                Dokumen Persyaratan
            </h4>

            <div class="document-list-detail">

                @php
                    $jenisDokumen = [
                        'surat_permohonan' => 'Surat Permohonan',
                        'surat_kuasa' => 'Surat Kuasa',
                        'surat_penunjukan' => 'Surat Penunjukan Pengelola',
                        'ktp_kepala_desa' => 'KTP Kepala Desa',
                        'sk_kepala_desa' => 'SK Kepala Desa',
                        'sk_aparat_desa' => 'SK Aparat Desa',
                    ];

                    $dokumenByJenis = $selected->dokumen->keyBy('jenis_dokumen');
                @endphp

                @foreach($jenisDokumen as $jenis => $label)

                    <div class="document-detail-item">
                        <span>{{ $label }}</span>

                        @if($dokumenByJenis->has($jenis))
                            <span style="color:#07865f;">
                                {{ $dokumenByJenis[$jenis]->nama_file_asli }}
                            </span>
                        @else
                            <span style="color:#dc4444;">
                                Belum tersedia
                            </span>
                        @endif
                    </div>

                @endforeach

            </div>


            <!-- RIWAYAT STATUS -->
            <h4 class="detail-title">Riwayat Perubahan Status</h4>

            <div class="history-list">

                @forelse($selected->riwayat->sortByDesc('created_at') as $riwayat)

                    <div class="history-item">

                        <strong>
                            {{ ucfirst(str_replace('_', ' ', $riwayat->status_sesudahnya)) }}
                        </strong>

                        @if($riwayat->catatan)
                            <div>{{ $riwayat->catatan }}</div>
                        @endif

                        <small>
                            {{ $riwayat->created_at?->format('d/m/Y H:i') }}
                            —
                            {{ $riwayat->diubahOleh?->name ?? 'Pengguna' }}
                        </small>

                    </div>

                @empty

                    <p class="detail-subtitle">
                        Belum ada riwayat perubahan.
                    </p>

                @endforelse

            </div>


            {{-- SURAT TINDAK LANJUT: hanya tampil jika surat sudah diterbitkan --}}
            @if($selected->suratTindakLanjut && $selected->suratTindakLanjut->status === 'terbit')

                @php
                    $suratOperator = $selected->suratTindakLanjut;
                @endphp

                <div class="surat-operator-card">

                    <div class="surat-operator-head">
                        <h4 class="surat-operator-title">
                            Surat Tindak Lanjut
                        </h4>

                        <span class="surat-operator-status">
                            ✓ Surat Terbit
                        </span>
                    </div>

                    <p class="surat-operator-description">
                        Surat resmi tindak lanjut pendaftaran domain desa Anda
                        telah diterbitkan oleh Dinas Komunikasi, Informatika
                        dan Statistik Kabupaten Indragiri Hulu.
                    </p>

                    <div class="surat-operator-meta">

                        <div>
                            <small>Nomor Surat</small>
                            <strong>
                                {{ $suratOperator->nomor_surat ?? '-' }}
                            </strong>
                        </div>

                        <div>
                            <small>Tanggal Surat</small>
                            <strong>
                                {{ $suratOperator->tanggal_surat?->translatedFormat('d F Y') ?? '-' }}
                            </strong>
                        </div>

                    </div>

                    <div class="surat-operator-actions">

                        <button
                            type="button"
                            class="surat-operator-btn"
                            data-surat-url="{{ route('surat-tindak-lanjut.akses', $suratOperator->id) }}"
                            data-surat-nomor="{{ $suratOperator->nomor_surat ?? 'Surat Tindak Lanjut' }}"
                            id="btnLihatSurat"
                        >
                            Lihat Surat
                        </button>

                    </div>

                </div>

            @endif


            <!-- TOMBOL REVISI -->
            @if($selected->status === 'perlu_revisi')

                <a
                    href="{{ route('operator.permohonan.revisi', $selected->id) }}"
                    class="revision-btn"
                >
                    Perbaiki dan Kirim Ulang
                </a>

            @endif

        </section>

    @endif

</main>


<!-- MODAL PREVIEW SURAT TINDAK LANJUT -->
<div class="surat-preview-overlay" id="modalPreviewSurat" hidden>
    <section
        class="surat-preview-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="judulPreviewSurat"
    >
        <header class="surat-preview-header">
            <div class="surat-preview-heading" id="judulPreviewSurat">
                Preview Surat Tindak Lanjut
            </div>

            <div class="surat-preview-actions">
                <button
                    type="button"
                    class="surat-preview-download"
                    id="btnDownloadSurat"
                >
                    Download / Simpan PDF
                </button>

                <button
                    type="button"
                    class="surat-preview-close"
                    id="btnTutupPreviewSurat"
                    aria-label="Tutup preview"
                >
                    &times;
                </button>
            </div>
        </header>

        <div class="surat-preview-body">
            <div class="surat-preview-loading" id="loadingPreviewSurat">
                <div class="surat-preview-spinner"></div>
                <span>Memuat surat...</span>
            </div>

            <iframe
                id="framePreviewSurat"
                class="surat-preview-frame"
                src="about:blank"
                title="Preview Surat Tindak Lanjut"
            ></iframe>
        </div>
    </section>
</div>

<!-- OVERLAY PENGAJUAN TERKIRIM -->
@if(session('pengajuan_terkirim') && !$notifikasiPersetujuan)

    <div class="sipdd-overlay" id="modalTerkirim">

        <div class="sipdd-modal">

            <div class="modal-icon">✓</div>

            <h3>Permohonan Terkirim</h3>

            <p>
                Permohonan domain Anda berhasil dikirim dan sedang
                menunggu verifikasi dari petugas Diskominfo.
            </p>

            <div class="modal-actions">

                <a href="{{ route('operator.status') }}"
                   class="modal-primary">
                    Lihat Status
                </a>

                <button
                    type="button"
                    class="modal-secondary"
                    onclick="document.getElementById('modalTerkirim').remove()"
                >
                    Tutup
                </button>

            </div>

        </div>

    </div>

@endif


<!-- OVERLAY PERMOHONAN DISETUJUI -->
@if($notifikasiPersetujuan)

    <div class="sipdd-overlay" id="modalDisetujui">

        <div class="sipdd-modal">

            <div class="modal-icon approved">✓</div>

            <h3>Permohonan Disetujui</h3>

            <p>
                {{ $notifikasiPersetujuan->pesan }}
            </p>

            <div class="modal-actions">

                <form method="POST"
                      action="{{ route('operator.notifikasi.dibaca', $notifikasiPersetujuan->id) }}">
                    @csrf

                    <button type="submit" class="modal-primary">
                        Kembali ke Daftar
                    </button>
                </form>

                <form method="POST"
                      action="{{ route('operator.notifikasi.dibaca', $notifikasiPersetujuan->id) }}">
                    @csrf

                    <button type="submit" class="modal-secondary">
                        Tutup
                    </button>
                </form>

            </div>

        </div>

    </div>

@endif

<script>
    (function () {
        const tombolLihat = document.getElementById('btnLihatSurat');
        const modal = document.getElementById('modalPreviewSurat');
        const frame = document.getElementById('framePreviewSurat');
        const tombolTutup = document.getElementById('btnTutupPreviewSurat');
        const tombolDownload = document.getElementById('btnDownloadSurat');
        const judul = document.getElementById('judulPreviewSurat');
        const loading = document.getElementById('loadingPreviewSurat');

        function bukaPreviewSurat() {
            if (!tombolLihat || !modal || !frame) return;

            const url = tombolLihat.dataset.suratUrl;
            const nomor = tombolLihat.dataset.suratNomor || 'Surat Tindak Lanjut';

            if (!url) {
                alert('Alamat surat tidak ditemukan.');
                return;
            }

            judul.textContent = 'Preview - ' + nomor;
            loading?.classList.remove('hidden');

            // Tampilkan modal di halaman yang sama, bukan membuka tab baru.
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
            frame.src = url;
        }

        function tutupPreviewSurat() {
            if (!modal || !frame) return;

            modal.hidden = true;
            frame.src = 'about:blank';
            loading?.classList.remove('hidden');
            document.body.style.overflow = '';
        }

        if (tombolLihat) {
            tombolLihat.addEventListener('click', bukaPreviewSurat);
        }

        if (frame) {
            frame.addEventListener('load', function () {
                if (frame.src !== 'about:blank') {
                    loading?.classList.add('hidden');
                }
            });
        }

        if (tombolTutup) {
            tombolTutup.addEventListener('click', tutupPreviewSurat);
        }

        if (modal) {
            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    tutupPreviewSurat();
                }
            });
        }

        if (tombolDownload && frame) {
            tombolDownload.addEventListener('click', function () {
                try {
                    if (!frame.contentWindow || !frame.contentDocument ||
                        !frame.contentDocument.body ||
                        frame.contentDocument.body.innerHTML.trim() === '') {
                        alert('Surat belum selesai dimuat. Silakan tunggu sebentar.');
                        return;
                    }

                    // Membuka dialog cetak dari surat yang tampil di popup.
                    // Pilih "Save as PDF" untuk menyimpan surat sebagai PDF.
                    frame.contentWindow.focus();
                    frame.contentWindow.print();
                } catch (error) {
                    alert('Surat belum dapat dicetak. Pastikan preview sudah selesai dimuat.');
                }
            });
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal && !modal.hidden) {
                tutupPreviewSurat();
            }
        });

        if (window.lucide) {
            window.lucide.createIcons();
        }
    })();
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
.filter-btn.active, .filter-btn:hover, .status-search button, .revision-btn, .modal-primary, .surat-operator-btn { background:#245C91 !important; border-color:#245C91 !important; color:#fff !important; }
.detail-btn { background:#E8F0F7 !important; color:#245C91 !important; }
.revision-btn:hover, .status-search button:hover, .surat-operator-btn:hover { background:#1B4A73 !important; }
@media(max-width:650px) { .brand-logo { width:42px !important; height:42px !important; } }
</style>
</body>
</html>


