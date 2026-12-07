<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Monitoring Domain Desa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #222;
            background: #fff;
            margin: 0;
            padding: 30px;
            font-size: 12px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .kop {
            text-align: center;
            padding-bottom: 15px;
            border-bottom: 3px double #222;
            margin-bottom: 20px;
        }

        .kop h2 {
            margin: 0 0 5px;
            font-size: 18px;
            text-transform: uppercase;
        }

        .kop h3 {
            margin: 0 0 5px;
            font-size: 15px;
            text-transform: uppercase;
        }

        .kop p {
            margin: 3px 0;
            font-size: 11px;
        }

        .judul {
            text-align: center;
            margin: 25px 0 20px;
        }

        .judul h3 {
            margin-bottom: 5px;
            font-size: 16px;
            text-transform: uppercase;
            text-decoration: underline;
        }

        .info {
            margin-bottom: 15px;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th, td {
            border: 1px solid #555;
            padding: 8px 6px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #eaeaea;
            text-align: center;
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 35px;
            display: flex;
            justify-content: flex-end;
        }

        .ttd {
            width: 230px;
            text-align: center;
            line-height: 1.7;
        }

        .ttd .nama {
            margin-top: 65px;
            font-weight: bold;
            text-decoration: underline;
        }

        .aksi {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 20px;
        }

        .aksi button {
            border: 0;
            padding: 10px 18px;
            border-radius: 6px;
            background: #5145e8;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .aksi a {
            padding: 10px 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            color: #333;
            text-decoration: none;
        }

        .kosong {
            text-align: center;
            padding: 20px;
        }

        
        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm;
            }

            body {
                width: 100%;
                margin: 0;
                padding: 0;
                font-size: 9px;
                background: white;
            }

            .container {
                width: 100%;
                max-width: none;
                padding: 0;
                margin: 0;
                border-radius: 0;
            }

            .aksi {
                display: none !important;
            }

            .kop {
                margin-bottom: 15px;
            }

            .kop h2 {
                font-size: 15px;
            }

            .kop h3 {
                font-size: 13px;
            }

            .judul h3 {
                font-size: 13px;
            }

            .info {
                font-size: 9px;
            }

            table {
                width: 100%;
                table-layout: fixed;
                font-size: 8px;
                border-collapse: collapse;
            }

            th, td {
                padding: 5px 3px;
                overflow-wrap: anywhere;
                word-break: break-word;
            }

            th {
                background: #eaeaea !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            tr {
                page-break-inside: avoid;
            }

            .footer {
                margin-top: 25px;
            }
        }


        @media screen {
            body {
                background: #f3f4f6;
            }

            .container {
                background: white;
                padding: 30px;
                border-radius: 8px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="aksi">
        <button type="button" onclick="window.print()">
            Cetak / Simpan PDF
        </button>

        <a href="javascript:window.close()">
            Tutup
        </a>
    </div>

    <div class="kop">
        <h2>Pemerintah Kabupaten Indragiri Hulu</h2>
        <h3>Dinas Komunikasi dan Informatika</h3>
        <p>Laporan Aktivitas Monitoring Domain Pemerintah Desa</p>
    </div>

    <div class="judul">
        <h3>Laporan Monitoring Domain Desa</h3>
        <p>Periode seluruh riwayat yang sesuai dengan filter</p>
    </div>

    <div class="info">
        <strong>Tanggal Cetak:</strong>
        {{ now()->translatedFormat('d F Y H:i') }} WIB
        <br>

        <strong>Pencarian:</strong>
        {{ $q !== '' ? $q : 'Semua Data' }}
        <br>

        <strong>Filter Status:</strong>
        {{ $status !== '' ? ucfirst(str_replace('_', ' ', $status)) : 'Semua Status' }}
        <br>

        <strong>Jumlah Data:</strong>
        {{ $daftar->count() }} riwayat monitoring
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 35px;">No.</th>
                <th>Nama Domain</th>
                <th>Desa</th>
                <th>Tanggal Monitoring</th>
                <th>Masa Berlaku</th>
                <th>Status Hasil</th>
                <th>Pemeriksa</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($daftar as $index => $item)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td>
                        <strong>{{ $item->nama_domain }}</strong>
                    </td>

                    <td>{{ $item->nama_desa }}</td>

                    <td>
                        {{ \Carbon\Carbon::parse($item->tanggal_monitoring)->format('d/m/Y H:i') }}
                    </td>

                    <td>
                        {{ $item->masa_berlaku
                            ? \Carbon\Carbon::parse($item->masa_berlaku)->format('d/m/Y')
                            : '-' }}
                    </td>

                    <td>
                        {{ ucfirst(str_replace('_', ' ', $item->status_hasil)) }}
                    </td>

                    <td>{{ $item->nama_pemeriksa ?? '-' }}</td>

                    <td>{{ $item->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="kosong">
                        Tidak ada data monitoring untuk dicetak.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div class="ttd">
            Indragiri Hulu, {{ now()->translatedFormat('d F Y') }}
            <br>
            Petugas Pemeriksa,

            <div class="nama">
                (........................................)
            </div>
        </div>
    </div>

</div>

</body>
</html>