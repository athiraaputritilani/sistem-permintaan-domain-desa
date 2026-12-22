<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Permohonan dan Data Domain</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 28px 38px 55px 38px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9px;
            line-height: 1.45;
            color: #243247;
        }

        .kop {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #183F61;
            padding-bottom: 9px;
            margin-bottom: 15px;
        }

        .kop td {
            vertical-align: middle;
            text-align: center;
        }

        .kop .logo-cell {
            width: 76px;
            text-align: center;
        }

        .kop .logo {
            width: 64px;
            height: 64px;
            object-fit: contain;
        }

        .kop .spacer-cell { width: 76px; }

        .kop .pemerintah {
            margin: 0 0 3px;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: .3px;
            color: #173B5A;
        }

        .kop .instansi {
            margin: 0 0 4px;
            font-size: 13px;
            line-height: 1.3;
            font-weight: bold;
            color: #173B5A;
        }

        .kop .alamat {
            margin: 0;
            font-size: 7.5px;
            color: #536477;
        }

        .judul {
            text-align: center;
            margin: 16px 0 3px;
            color: #173B5A;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: .45px;
            text-transform: uppercase;
        }

        .subjudul {
            text-align: center;
            margin: 0 0 15px;
            color: #6B7788;
            font-size: 8px;
        }

        .meta {
            width: 100%;
            border-collapse: collapse;
            margin: 0 0 13px;
        }

        .meta td {
            padding: 3px 5px;
            vertical-align: top;
        }

        .meta .label {
            width: 95px;
            color: #64748B;
        }

        .meta .separator {
            width: 10px;
            text-align: center;
        }

        .section-title {
            margin: 13px 0 7px;
            color: #173B5A;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .35px;
        }

        .summary {
            width: 100%;
            border-collapse: separate;
            border-spacing: 5px 0;
            margin: 0 0 14px;
        }

        .summary td {
            width: 25%;
            padding: 8px 9px;
            background: #EEF4F9;
            border: 1px solid #D8E4EE;
            vertical-align: middle;
        }

        .summary .number {
            display: block;
            color: #1D527C;
            font-size: 15px;
            font-weight: bold;
            line-height: 1.2;
        }

        .summary .caption {
            display: block;
            margin-top: 3px;
            color: #5E7184;
            font-size: 7px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        table.data th {
            padding: 7px 5px;
            border: 1px solid #B8C8D7;
            background: #E8F0F7;
            color: #173B5A;
            font-size: 7.5px;
            font-weight: bold;
            text-align: left;
        }

        table.data td {
            padding: 6px 5px;
            border: 1px solid #D5DEE7;
            font-size: 7.5px;
            vertical-align: top;
            word-wrap: break-word;
        }

        table.data tr:nth-child(even) td { background: #F8FAFC; }

        .center { text-align: center !important; }
        .domain { font-weight: bold; color: #1D527C; }

        .status {
            display: inline-block;
            padding: 3px 6px;
            border-radius: 8px;
            font-size: 7px;
            font-weight: bold;
            background: #E8F0F7;
            color: #245C91;
        }

        .status.selesai,
        .status.disetujui {
            background: #E7F4EE;
            color: #26734D;
        }

        .status.ditolak {
            background: #FCEBEC;
            color: #B54747;
        }

        .status.perlu_revisi {
            background: #FFF3DF;
            color: #946515;
        }

        .empty {
            text-align: center;
            padding: 18px !important;
            color: #758397;
        }

        .closing {
            width: 100%;
            margin-top: 24px;
            border-collapse: collapse;
        }

        .closing td {
            width: 50%;
            vertical-align: top;
        }

        .signature {
            width: 47%;
            margin-left: 53%;
            text-align: center;
            line-height: 1.5;
        }

        .signature-space { height: 54px; }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }

        .signature-role {
            color: #64748B;
            font-size: 8px;
        }

        .note {
            margin-top: 13px;
            padding-top: 6px;
            border-top: 1px solid #D8E1EA;
            color: #7A8797;
            font-size: 7px;
        }
    </style>
</head>
<body>

    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->get_font('DejaVu Sans', 'normal');
            $pdf->page_text(475, 817, 'Halaman {PAGE_NUM} dari {PAGE_COUNT}', $font, 7, [0.35, 0.42, 0.50]);
        }
    </script>

    @php
        $total = $rows->count();
        $statusCounts = [
            'diajukan' => $rows->where('status', 'diajukan')->count(),
            'diverifikasi' => $rows->where('status', 'diverifikasi')->count(),
            'perlu_revisi' => $rows->where('status', 'perlu_revisi')->count(),
            'disetujui' => $rows->where('status', 'disetujui')->count(),
            'selesai' => $rows->where('status', 'selesai')->count(),
            'ditolak' => $rows->where('status', 'ditolak')->count(),
        ];

        $periode = ($f['dari'] || $f['sampai'])
            ? (($f['dari'] ? \Illuminate\Support\Carbon::parse($f['dari'])->format('d/m/Y') : '...') .
                ' s.d. ' .
                ($f['sampai'] ? \Illuminate\Support\Carbon::parse($f['sampai'])->format('d/m/Y') : '...'))
            : 'Semua periode';
    @endphp

    <table class="kop">
        <tr>
            <td class="logo-cell">
                <img class="logo" src="{{ public_path('images/logo-inhu.png') }}" alt="Logo Kabupaten Indragiri Hulu">
            </td>
            <td>
                <p class="pemerintah">PEMERINTAH KABUPATEN INDRAGIRI HULU</p>
                <h1 class="instansi">DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK</h1>
                <p class="alamat">Kabupaten Indragiri Hulu, Provinsi Riau</p>
            </td>
            <td class="spacer-cell">
                <img class="logo" src="{{ public_path('images/logo_diskominfo-removebg-preview.png') }}" alt="Logo Diskominfotik">
            </td>
        </tr>
    </table>

    <h2 class="judul">Laporan Permohonan dan Data Domain</h2>
    <p class="subjudul">Rekapitulasi Permohonan Pendaftaran Nama Domain Pemerintah Desa</p>

    <table class="meta">
        <tr>
            <td class="label">Periode Laporan</td>
            <td class="separator">:</td>
            <td>{{ $periode }}</td>
        </tr>
        <tr>
            <td class="label">Status Permohonan</td>
            <td class="separator">:</td>
            <td>{{ $statusLabel }}</td>
        </tr>
        <tr>
            <td class="label">Kecamatan</td>
            <td class="separator">:</td>
            <td>{{ $kecamatan }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Dicetak</td>
            <td class="separator">:</td>
            <td>{{ now()->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Jumlah Data</td>
            <td class="separator">:</td>
            <td><strong>{{ $total }} permohonan</strong></td>
        </tr>
    </table>

    <div class="section-title">Ringkasan Status Permohonan</div>
    <table class="summary">
        <tr>
            <td>
                <span class="number">{{ $statusCounts['diajukan'] }}</span>
                <span class="caption">Diajukan</span>
            </td>
            <td>
                <span class="number">{{ $statusCounts['diverifikasi'] }}</span>
                <span class="caption">Diverifikasi</span>
            </td>
            <td>
                <span class="number">{{ $statusCounts['perlu_revisi'] }}</span>
                <span class="caption">Perlu Revisi</span>
            </td>
            <td>
                <span class="number">{{ $statusCounts['disetujui'] + $statusCounts['selesai'] }}</span>
                <span class="caption">Disetujui / Selesai</span>
            </td>
        </tr>
    </table>

    <div class="section-title">Rincian Data Permohonan dan Domain</div>
    <table class="data">
        <thead>
            <tr>
                <th class="center" style="width: 5%">No.</th>
                <th style="width: 17%">Desa</th>
                <th style="width: 18%">Kecamatan</th>
                <th style="width: 25%">Nama Domain</th>
                <th style="width: 15%">Status</th>
                <th style="width: 20%">Tanggal Aktif</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $i => $r)
                @php
                    $status = $r->status;
                    $statusClass = in_array($status, ['selesai', 'disetujui', 'ditolak', 'perlu_revisi'], true)
                        ? $status
                        : 'lainnya';
                @endphp
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $r->desa?->nama_desa ?? '-' }}</td>
                    <td>{{ $r->desa?->kecamatan?->nama_kecamatan ?? '-' }}</td>
                    <td class="domain">{{ $r->domain?->nama_domain ?? $r->nama_domain_diajukan ?? '-' }}</td>
                    <td><span class="status {{ $statusClass }}">{{ $r->statusMeta()['label'] }}</span></td>
                    <td>{{ $r->domain?->tanggal_aktif?->format('d/m/Y') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">Tidak ada data permohonan pada filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="closing">
        <tr>
            <td></td>
            <td>
                <div class="signature">
                    Indragiri Hulu, {{ now()->format('d/m/Y') }}<br>
                    Dicetak oleh,
                    <div class="signature-space"></div>
                    <div class="signature-name">{{ $user->name ?? '-' }}</div>
                    <div class="signature-role">Pengelola Sistem SIPDD</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="note">
        Dokumen ini dihasilkan melalui Sistem Informasi Permintaan Domain Pemerintah Desa (SIPDD).
    </div>

</body>
</html>
