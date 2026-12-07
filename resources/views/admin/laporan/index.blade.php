
@extends('layouts.admin')

@section('title', 'Laporan')
@section('heading', 'Laporan')
@section('subheading', 'Rekapitulasi permohonan dan data domain')

@section('content')

<style>
    .laporan-page {
        display: flex;
        flex-direction: column;
        gap: 28px;
    }

    .laporan-card {
        background: #fff;
        border: 1px solid #dce4f0;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 8px 24px rgba(20, 35, 70, .04);
    }

    .laporan-card h2 {
        margin: 0;
        font-size: 19px;
        font-weight: 650;
        color: #101d35;
    }

    .laporan-filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-top: 22px;
    }

    .laporan-field {
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-width: 0;
    }

    .laporan-field label {
        font-size: 14px;
        color: #60718c;
        font-weight: 500;
    }

    .laporan-field input,
    .laporan-field select {
        width: 100%;
        height: 55px;
        padding: 0 17px;
        border: 1px solid #dce4f0;
        border-radius: 13px;
        background: #fff;
        color: #14213b;
        font-family: inherit;
        font-size: 15px;
        outline: none;
    }

    .laporan-field input:focus,
    .laporan-field select:focus {
        border-color: #5145e8;
        box-shadow: 0 0 0 3px rgba(81, 69, 232, .09);
    }

    .laporan-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 23px;
    }

    .laporan-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 49px;
        padding: 0 24px;
        border-radius: 13px;
        border: 1px solid #dce4f0;
        background: white;
        color: #17233b;
        font-family: inherit;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .laporan-btn:hover {
        transform: translateY(-1px);
    }

    .laporan-btn-primary {
        background: #5145e8;
        border-color: #5145e8;
        color: white;
        box-shadow: 0 7px 14px rgba(81, 69, 232, .18);
    }

    .laporan-btn-soft {
        background: #eef0ff;
        border-color: #eef0ff;
        color: #5145e8;
    }

    .laporan-reset {
        color: #5145e8;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        padding: 10px 5px;
    }

    .laporan-download {
        position: relative;
    }

    .laporan-download summary {
        list-style: none;
    }

    .laporan-download summary::-webkit-details-marker {
        display: none;
    }

    .laporan-download-menu {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        z-index: 20;
        min-width: 190px;
        padding: 7px;
        background: white;
        border: 1px solid #e0e6f0;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(20, 35, 70, .12);
    }

    .laporan-download-menu button {
        display: block;
        width: 100%;
        border: 0;
        background: white;
        padding: 11px 12px;
        border-radius: 8px;
        text-align: left;
        font-family: inherit;
        font-size: 13px;
        color: #24324b;
        cursor: pointer;
    }

    .laporan-download-menu button:hover {
        background: #f1f2ff;
        color: #5145e8;
    }

    .laporan-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
    }

    .laporan-total {
        color: #667792;
        font-size: 14px;
    }

    .laporan-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #dce4f0;
        border-radius: 15px;
    }

    .laporan-table {
        width: 100%;
        min-width: 720px;
        border-collapse: collapse;
    }

    .laporan-table thead {
        background: #f6f8fc;
    }

    .laporan-table th {
        padding: 15px 19px;
        text-align: left;
        font-size: 12px;
        font-weight: 650;
        color: #60718c;
        text-transform: uppercase;
        letter-spacing: .35px;
        border-bottom: 1px solid #dce4f0;
        white-space: nowrap;
    }

    .laporan-table td {
        padding: 15px 19px;
        color: #17233b;
        font-size: 14px;
        border-bottom: 1px solid #e1e7f0;
    }

    .laporan-table tbody tr:last-child td {
        border-bottom: none;
    }

    .laporan-table tbody tr:hover {
        background: #fafbff;
    }

    .laporan-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .laporan-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    .laporan-status-green {
        background: #e4f8f1;
        color: #00a879;
    }

    .laporan-status-purple {
        background: #f0e8ff;
        color: #8245e9;
    }

    .laporan-status-amber {
        background: #fff5df;
        color: #c58a15;
    }

    .laporan-status-red {
        background: #ffe9e9;
        color: #dc4545;
    }

    .laporan-status-blue {
        background: #e9f2ff;
        color: #3676d8;
    }

    .laporan-empty {
        padding: 35px !important;
        text-align: center;
        color: #8996aa !important;
    }

    .laporan-pager {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 20px;
    }

    .laporan-pager-info {
        color: #71819b;
        font-size: 13px;
    }

    .laporan-pager-links {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .laporan-pg {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 15px;
        border-radius: 12px;
        background: #f0f1f4;
        color: #4a5870;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .laporan-pg.off {
        color: #a0a8b6;
        cursor: default;
    }

    .laporan-error {
        padding: 13px 16px;
        margin-top: 15px;
        border-radius: 10px;
        background: #fff0f0;
        color: #c83d3d;
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .laporan-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .laporan-card {
            padding: 18px;
        }

        .laporan-filter-grid {
            grid-template-columns: 1fr;
        }

        .laporan-actions {
            align-items: stretch;
        }

        .laporan-btn {
            flex: 1;
        }

        .laporan-card-head {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="laporan-page">

    {{-- FILTER LAPORAN --}}
    <form method="GET" action="{{ route('admin.laporan.index') }}">

        <div class="laporan-card">

            <h2>Filter Laporan</h2>

            @if ($errors->any())
                <div class="laporan-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="laporan-filter-grid">

                <div class="laporan-field">
                    <label for="dari">Periode awal</label>
                    <input
                        type="date"
                        id="dari"
                        name="dari"
                        value="{{ $f['dari'] }}"
                    >
                </div>

                <div class="laporan-field">
                    <label for="sampai">Periode akhir</label>
                    <input
                        type="date"
                        id="sampai"
                        name="sampai"
                        value="{{ $f['sampai'] }}"
                    >
                </div>

                <div class="laporan-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">Semua</option>

                        @foreach ($statusMeta as $key => $m)
                            <option
                                value="{{ $key }}"
                                @selected($f['status'] === $key)
                            >
                                {{ $m['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="laporan-field">
                    <label for="kecamatan">Kecamatan</label>
                    <select id="kecamatan" name="kecamatan">
                        <option value="">Semua</option>

                        @foreach ($kecamatans as $k)
                            <option
                                value="{{ $k->id }}"
                                @selected((string) $f['kecamatan'] === (string) $k->id)
                            >
                                {{ $k->nama_kecamatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="laporan-actions">

                <button type="submit" class="laporan-btn laporan-btn-primary">
                    Tampilkan
                </button>

                <button
                    type="submit"
                    class="laporan-btn"
                    formaction="{{ route('admin.laporan.cetak') }}"
                    formtarget="_blank"
                >
                    Cetak
                </button>

                <details class="laporan-download" id="laporanDownload">

                    <summary class="laporan-btn laporan-btn-soft">
                        Unduh PDF / Excel
                    </summary>

                    <div class="laporan-download-menu">

                        <button
                            type="submit"
                            name="unduh"
                            value="1"
                            formaction="{{ route('admin.laporan.cetak') }}"
                        >
                            Unduh PDF
                        </button>

                        <button
                            type="submit"
                            formaction="{{ route('admin.laporan.excel') }}"
                        >
                            Unduh Excel (.csv)
                        </button>

                    </div>

                </details>

                <a
                    href="{{ route('admin.laporan.index') }}"
                    class="laporan-reset"
                >
                    Atur ulang
                </a>

            </div>

        </div>

    </form>


    {{-- REKAPITULASI --}}
    <div class="laporan-card">

        <div class="laporan-card-head">

            <h2>Rekapitulasi</h2>

            <span class="laporan-total">
                Total {{ $daftar->total() }} data
            </span>

        </div>

        <div class="laporan-table-wrap">

            <table class="laporan-table">

                <thead>
                    <tr>
                        <th style="width: 75px">No.</th>
                        <th>Desa</th>
                        <th>Kecamatan</th>
                        <th>Nama Domain</th>
                        <th>Status</th>
                        <th>Tanggal Aktif</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($daftar as $r)

                        @php
                            $m = $r->statusMeta();

                            $warna = match ($r->status) {
                                'selesai' => 'purple',
                                'disetujui' => 'green',
                                'ditolak' => 'red',
                                'perlu_revisi' => 'amber',
                                default => 'blue',
                            };
                        @endphp

                        <tr>

                            <td>
                                {{ $daftar->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $r->desa->nama_desa ?? '-' }}
                            </td>

                            <td>
                                {{ $r->desa->kecamatan->nama_kecamatan ?? '-' }}
                            </td>

                            <td>
                                <strong>
                                    {{ $r->domain?->nama_domain ?? $r->nama_domain_diajukan }}
                                </strong>
                            </td>

                            <td>
                                <span class="laporan-status laporan-status-{{ $warna }}">
                                    <span class="laporan-status-dot"></span>
                                    {{ $m['label'] }}
                                </span>
                            </td>

                            <td>
                                {{ $r->domain?->tanggal_aktif?->format('d/m/Y') ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="laporan-empty">
                                Tidak ada data yang cocok dengan filter ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        <div class="laporan-pager">

            <span class="laporan-pager-info">
                Menampilkan
                {{ $daftar->firstItem() ?? 0 }}–{{ $daftar->lastItem() ?? 0 }}
                dari {{ $daftar->total() }} data
            </span>

            <div class="laporan-pager-links">

                @if ($daftar->onFirstPage())
                    <span class="laporan-pg off">
                        ‹ Sebelumnya
                    </span>
                @else
                    <a class="laporan-pg" href="{{ $daftar->previousPageUrl() }}">
                        ‹ Sebelumnya
                    </a>
                @endif

                @if ($daftar->hasMorePages())
                    <a class="laporan-pg" href="{{ $daftar->nextPageUrl() }}">
                        Berikutnya ›
                    </a>
                @else
                    <span class="laporan-pg off">
                        Berikutnya ›
                    </span>
                @endif

            </div>

        </div>

    </div>

</div>

<script>
    document.addEventListener('click', function (e) {
        const menu = document.getElementById('laporanDownload');

        if (menu && menu.open && !menu.contains(e.target)) {
            menu.open = false;
        }
    });
</script>

@endsection
