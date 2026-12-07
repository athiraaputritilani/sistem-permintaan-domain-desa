<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Permohonan dan Data Domain</title>
    <style>
        @page { margin: 90px 50px 70px 50px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #111; }

        .kop { text-align: center; border-bottom: 2px solid #111; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h1 { font-size: 14px; margin: 0; }
        .kop h2 { font-size: 11px; font-weight: normal; margin: 3px 0 0; color: #333; }

        .meta { width: 100%; margin-bottom: 12px; }
        .meta td { padding: 2px 0; vertical-align: top; }
        .meta .k { width: 90px; color: #444; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #888; padding: 5px 6px; text-align: left; }
        table.data th { background: #E8EAF6; font-size: 9px; }
        table.data tr:nth-child(even) td { background: #FAFAFA; }
        .c { text-align: center !important; }

        .ttd { width: 100%; margin-top: 28px; }
        .ttd td { width: 50%; vertical-align: top; text-align: center; }
        .ttd .sp { height: 60px; }
    </style>
</head>
<body>

    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->get_font('DejaVu Sans', 'normal');
            $pdf->page_text(430, 800, 'Halaman {PAGE_NUM} dari {PAGE_COUNT}', $font, 8, [0.4, 0.4, 0.4]);
        }
    </script>

    <div class="kop">
        <h1>LAPORAN PERMOHONAN DAN DATA DOMAIN</h1>
        <h2>Dinas Komunikasi dan Informatika Kabupaten Indragiri Hulu</h2>
    </div>

    <table class="meta">
        <tr>
            <td class="k">Periode</td>
            <td>:
                @if ($f['dari'] || $f['sampai'])
                    {{ $f['dari'] ? \Illuminate\Support\Carbon::parse($f['dari'])->format('d/m/Y') : '...' }}
                    s.d.
                    {{ $f['sampai'] ? \Illuminate\Support\Carbon::parse($f['sampai'])->format('d/m/Y') : '...' }}
                @else
                    Semua periode
                @endif
            </td>
        </tr>
        <tr><td class="k">Status</td><td>: {{ $statusLabel }}</td></tr>
        <tr><td class="k">Kecamatan</td><td>: {{ $kecamatan }}</td></tr>
        <tr><td class="k">Jumlah data</td><td>: {{ $rows->count() }}</td></tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="c" style="width:26px">No</th>
                <th>Desa</th>
                <th>Kecamatan</th>
                <th>Nama Domain</th>
                <th>Status</th>
                <th>Tanggal Aktif</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $i => $r)
                <tr>
                    <td class="c">{{ $i + 1 }}</td>
                    <td>{{ $r->desa->nama_desa }}</td>
                    <td>{{ $r->desa->kecamatan->nama_kecamatan }}</td>
                    <td>{{ $r->domain?->nama_domain ?? $r->nama_domain_diajukan }}</td>
                    <td>{{ $r->statusMeta()['label'] }}</td>
                    <td>{{ $r->domain?->tanggal_aktif?->format('d/m/Y') ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="c">Tidak ada data pada filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td></td>
            <td>
                Indragiri Hulu, {{ now()->format('d/m/Y') }}<br>
                Dicetak oleh,
                <div class="sp"></div>
                <strong>{{ $user->name }}</strong>
            </td>
        </tr>
    </table>

</body>
</html>