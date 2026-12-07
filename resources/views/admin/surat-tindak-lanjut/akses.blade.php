
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Tindak Lanjut</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            background: #eef1f6;
            color: #111;
            font-family: Arial, Helvetica, sans-serif;
        }

        .toolbar {
            width: 210mm;
            max-width: 100%;
            margin: 0 auto 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .toolbar a,
        .toolbar button {
            padding: 11px 18px;
            border: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-back {
            color: #5145e8;
            background: #eeecff;
        }

        .btn-print {
            color: white;
            background: #5145e8;
        }

        /* KERTAS A4 */
        .paper {
            width: 210mm;
            min-height: 297mm;
            margin: auto;
            padding: 14mm 17mm 10mm;
            background: white;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .08);
        }

        /* KOP SURAT */
        .kop {
            display: grid;
            grid-template-columns: 112px minmax(0, 1fr) 112px;
            align-items: center;
            column-gap: 8px;
            width: 100%;
            min-height: 132px;
            padding-bottom: 12px;
        }

        .kop-logo {
            grid-column: 1;
            grid-row: 1;
            display: block;
            width: 108px;
            height: 128px;
            object-fit: contain;
            object-position: center;
            justify-self: center;
            background: transparent;
            border: none;
        }

        .kop-text {
            grid-column: 2;
            grid-row: 1;
            min-width: 0;
            text-align: center;
        }

        .kop-text h2 {
            margin: 0 0 3px;
            font-size: 19px;
            line-height: 1.3;
            font-weight: 700;
        }

        .kop-text h1 {
            margin: 0 0 6px;
            font-size: 21px;
            line-height: 1.3;
            font-weight: 800;
        }

        .kop-text p {
            margin: 2px 0;
            font-size: 11px;
            line-height: 1.45;
        }

        .kop-garis {
            height: 5px;
            margin-bottom: 13px;
            border-top: 3px solid #111;
            border-bottom: 1px solid #111;
        }

        /* UKURAN ISI SURAT */
        .tanggal-surat,
        .identitas,
        .tujuan,
        .isi,
        .tabel-domain,
        .ttd {
            font-size: 16px;
            line-height: 1.4;
        }

        .tanggal-surat {
            text-align: right;
            margin-bottom: 9px;
        }

        /* IDENTITAS SURAT */
        .identitas {
            width: 100%;
            border-collapse: collapse;
            margin-top: 7px;
        }

        .identitas td {
            padding: 1px 0;
            vertical-align: top;
        }

        .identitas .label {
            width: 105px;
        }

        .identitas .separator {
            width: 20px;
        }

        /* TUJUAN SURAT */
        .tujuan {
            margin-top: 14px;
            line-height: 1.4;
        }

        .tempat {
            text-decoration: underline;
        }

        /* ISI SURAT */
        .isi {
            margin-top: 17px;
            text-align: justify;
            line-height: 1.4;
        }

        .isi p {
            margin: 0 0 12px;
            text-indent: 25px;
        }

        .pengantar-tabel {
            margin-top: 13px !important;
            margin-bottom: 10px !important;
            text-align: center;
            text-indent: 0 !important;
        }

        /* TABEL DOMAIN */
        .tabel-domain {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 14px;
            font-size: 16px;
            line-height: 1.4;
        }

        .tabel-domain td {
            border: 1px solid #333;
            padding: 7px 9px;
            vertical-align: top;
        }

        .tabel-domain td:first-child {
            width: 48%;
            font-weight: bold;
        }

        .nameserver {
            white-space: pre-line;
            line-height: 1.5;
        }

        /* PENUTUP */
        .penutup {
            margin-top: 12px !important;
        }

        /* TANDA TANGAN */
        .ttd {
            width: 47%;
            margin-left: auto;
            margin-top: 15px;
            text-align: left;
            line-height: 1.4;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .ttd p {
            margin: 0;
        }

        .ttd-qr {
            width: 85px;
            height: 85px;
            object-fit: contain;
            display: block;
            margin: 4px 0;
        }

        .ttd-space {
            height: 48px;
        }

        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
        }

        /* KETERANGAN TANDA TANGAN ELEKTRONIK */
        .footer-elektronik {
            margin-top: 14px;
            padding-top: 7px;
            border-top: 1px solid #999;
            text-align: center;
            font-size: 10px;
            line-height: 1.4;
            color: #333;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        /* PESAN DRAFT */
        .pesan-draft {
            width: 210mm;
            max-width: 100%;
            margin: 12px auto;
            padding: 12px 15px;
            border-radius: 9px;
            background: #fff5df;
            border: 1px solid #f2d79e;
            color: #805b15;
            font-size: 12px;
        }

        /* CETAK A4 */
        @page {
            size: A4 portrait;
            margin: 0;
        }

        @media print {
            html,
            body {
                width: 210mm;
                margin: 0;
                padding: 0;
                background: white;
            }

            .toolbar,
            .pesan-draft {
                display: none !important;
            }

            .paper {
                width: 210mm;
                min-height: 297mm;
                margin: 0;
                padding: 14mm 17mm 10mm;
                box-shadow: none;
            }

            .kop,
            .kop-text,
            .kop-logo,
            .kop-garis {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }

        /* RESPONSIVE */
        @media screen and (max-width: 800px) {
            body {
                padding: 10px;
            }

            .paper {
                width: 100%;
                min-height: auto;
                padding: 25px 20px;
            }

            .kop {
                grid-template-columns: 76px minmax(0, 1fr) 0;
                column-gap: 7px;
                min-height: 100px;
            }

            .kop-logo {
                width: 74px;
                height: 92px;
            }

            .kop-text h2 {
                font-size: 13px;
            }

            .kop-text h1 {
                font-size: 14px;
            }

            .kop-text p {
                font-size: 8px;
            }

            .tanggal-surat,
            .identitas,
            .tujuan,
            .isi,
            .tabel-domain,
            .ttd {
                font-size: 16px;
            }

            .identitas .label {
                width: 75px;
            }
        }
    </style>
</head>

<body>

@php
    $desa = $surat->permohonan?->desa;
    $domain = $surat->domain;

    $namaDesa = $desa?->nama_desa ?? '-';

    $namaDomain = $domain?->nama_domain
        ?? $surat->permohonan?->nama_domain_diajukan
        ?? '-';

    $namaKecamatan = $desa?->kecamatan?->nama_kecamatan ?? '-';

    $tanggalSurat = $surat->tanggal_surat
        ? $surat->tanggal_surat->translatedFormat('d F Y')
        : '-';

    $tanggalReferensi = $surat->tanggal_surat_referensi
        ? $surat->tanggal_surat_referensi->translatedFormat('d F Y')
        : '-';

    $nameserverText = trim($surat->nameserver ?? '');
@endphp

@if($surat->status !== 'terbit')

    <div class="pesan-draft">
        Surat ini masih berstatus draft dan belum diterbitkan secara resmi.
    </div>

@else

    {{-- TOMBOL KEMBALI DAN CETAK --}}
    <div class="toolbar">
        <a href="{{ route('admin.surat-tindak-lanjut.show', $surat->id) }}"
           class="btn-back">
            Kembali
        </a>

        <button type="button"
                class="btn-print"
                onclick="window.print()">
            Cetak / Simpan PDF
        </button>
    </div>

    {{-- HALAMAN SURAT --}}
    <main class="paper">

        {{-- KOP INSTANSI --}}
        <header class="kop">

            <img
                src="{{ asset('images/logo-inhu.png') }}"
                alt="Logo Kabupaten Indragiri Hulu"
                class="kop-logo"
            >

            <div class="kop-text">
                <h2>
                    PEMERINTAH KABUPATEN INDRAGIRI HULU
                </h2>

                <h1>
                    DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK
                </h1>

                <p>
                    Jalan Indragiri Pematang Reba, Rengat Barat 29351
                </p>

                <p>
                    Laman diskominfotik.inhukab.go.id,
                    Pos-el diskominfotik@inhukab.go.id
                </p>
            </div>

            <div aria-hidden="true"></div>

        </header>

        <div class="kop-garis"></div>

        {{-- TANGGAL SURAT --}}
        <div class="tanggal-surat">
            Rengat, {{ $tanggalSurat }}
        </div>

        {{-- IDENTITAS SURAT --}}
        <table class="identitas">
            <tr>
                <td class="label">Nomor</td>
                <td class="separator">:</td>
                <td>{{ $surat->nomor_surat ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label">Sifat</td>
                <td class="separator">:</td>
                <td>Penting</td>
            </tr>

            <tr>
                <td class="label">Lampiran</td>
                <td class="separator">:</td>
                <td>-</td>
            </tr>

            <tr>
                <td class="label">Hal</td>
                <td class="separator">:</td>
                <td>
                    Tindaklanjut Permohonan Pendaftaran Domain Desa
                    {{ $namaDesa }}
                </td>
            </tr>
        </table>

        {{-- TUJUAN SURAT --}}
        <div class="tujuan">

            Yth. {{ $surat->tujuan_surat ?? '-' }}

            <br>

            di -

            <br>

            <span class="tempat">Tempat</span>

            @if($surat->alamat_tujuan)
                <br>
                {{ $surat->alamat_tujuan }}
            @endif

        </div>

        {{-- ISI SURAT --}}
        <section class="isi">

            <p>
                Menindaklanjuti Surat Camat
                {{ $namaKecamatan }},
                Nomor:
                {{ $surat->nomor_surat_referensi ?? '-' }}
                tanggal:
                {{ $tanggalReferensi }}
                tentang Permohonan Pendaftaran Domain Desa.
            </p>

            <p class="pengantar-tabel">
                Dengan rincian Domain Desa yang didaftarkan
                adalah sebagai berikut:
            </p>

            {{-- TABEL INFORMASI DOMAIN --}}
            <table class="tabel-domain">

                <tr>
                    <td>Nama Domain</td>
                    <td>{{ $namaDomain }}</td>
                </tr>

                <tr>
                    <td>Nama Server</td>
                    <td class="nameserver">
                        {!! nl2br(e($nameserverText ?: '-')) !!}
                    </td>
                </tr>

            </table>

            <p>
                Berkenaan dengan hal tersebut, bahwa proses
                pendaftaran dan konfigurasi Domain Desa untuk
                keperluan sistem/website telah
                <strong>SELESAI</strong> didaftarkan.
                Selanjutnya, Domain Desa tersebut sudah dapat
                diakses dan digunakan sebagaimana mestinya.
            </p>

            <p class="penutup">
                Demikian surat ini kami sampaikan untuk diketahui.
                Atas perhatiannya diucapkan terima kasih.
            </p>

        </section>

        {{-- TANDA TANGAN KEPALA DINAS --}}
        <section class="ttd">

            <p>Kepala Dinas,</p>

            @if(file_exists(public_path('images/qr-tte.png')))

                <img
                    src="{{ asset('images/qr-tte.png') }}"
                    alt="QR Code tanda tangan elektronik"
                    class="ttd-qr"
                >

            @else

                <div class="ttd-space"></div>

            @endif

            <p class="ttd-nama">
                H. Ergusfian, S.Sos
            </p>

            <p>
                NIP. 19710830 200112 1 002
            </p>

        </section>

        {{-- KETERANGAN TANDA TANGAN ELEKTRONIK --}}
        <footer class="footer-elektronik">
            Dokumen ini telah ditandatangani secara elektronik
            menggunakan sertifikat elektronik yang diterbitkan
            oleh Balai Besar Sertifikasi Elektronik (BSrE),
            Badan Siber dan Sandi Negara (BSSN).
        </footer>

    </main>

@endif

</body>
</html>
