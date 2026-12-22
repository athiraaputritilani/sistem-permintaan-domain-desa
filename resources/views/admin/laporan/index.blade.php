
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
        border-color: #245C91;
        box-shadow: 0 0 0 3px rgba(36, 92, 145, .10);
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
        background: #245C91;
        border-color: #245C91;
        color: white;
        box-shadow: 0 7px 14px rgba(36, 92, 145, .18);
    }

    .laporan-btn-primary:hover {
        background: #1B4A73;
    }

    .laporan-btn-soft {
        background: #E8F0F7;
        border-color: #D7E4F0;
        color: #245C91;
    }

    .laporan-reset {
        color: #245C91;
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
        cursor: pointer;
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
        background: #E8F0F7;
        color: #245C91;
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
        background: #E8F0F7;
        color: #245C91;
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
        background: #E8F0F7;
        color: #245C91;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .laporan-pg.off {
        color: #a0a8b6;
        cursor: default;
        background: #f0f1f4;
    }

    .laporan-error {
        padding: 13px 16px;
        margin-top: 15px;
        border-radius: 10px;
        background: #fff0f0;
        color: #c83d3d;
        font-size: 13px;
    }

    /* POPUP PREVIEW PDF */

    .laporan-preview-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 99999;
        padding: 22px;
        background: rgba(10, 25, 42, .68);
        align-items: center;
        justify-content: center;
    }

    .laporan-preview-modal.is-open {
        display: flex;
    }

    .laporan-preview-dialog {
        position: relative;
        width: min(1100px, 96vw);
        height: min(92vh, 900px);
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 22px 70px rgba(0,0,0,.28);
        display: flex;
        flex-direction: column;
    }

    .laporan-preview-head {
        min-height: 58px;
        padding: 10px 17px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #123B60;
        color: #fff;
    }

    .laporan-preview-title {
        font-size: 15px;
        font-weight: 700;
    }

    .laporan-preview-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .laporan-preview-action {
        border: 1px solid rgba(255,255,255,.35);
        background: rgba(255,255,255,.12);
        color: #fff;
        border-radius: 8px;
        padding: 8px 12px;
        font: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .laporan-preview-action:hover {
        background: rgba(255,255,255,.22);
    }

    .laporan-preview-action.primary {
        background: #fff;
        color: #123B60;
        border-color: #fff;
    }

    .laporan-preview-action.primary:hover {
        background: #E8F0F7;
        border-color: #E8F0F7;
    }

    .laporan-preview-frame {
        width: 100%;
        flex: 1;
        border: 0;
        background: #eef2f6;
    }

    /* LOADING PDF */

    .laporan-loading {
        display: none;
        position: absolute;
        inset: 58px 0 35px;
        z-index: 5;
        background: #f4f7fb;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 13px;
        color: #245C91;
        font-size: 14px;
        font-weight: 600;
    }

    .laporan-loading.show {
        display: flex;
    }

    .laporan-loading .spinner {
        width: 38px;
        height: 38px;
        border: 4px solid #D9E6F2;
        border-top-color: #245C91;
        border-radius: 50%;
        animation: laporanSpin .8s linear infinite;
    }

    @keyframes laporanSpin {
        to {
            transform: rotate(360deg);
        }
    }

    .laporan-loading small {
        font-size: 11px;
        font-weight: 400;
        color: #71819b;
    }

    .laporan-preview-footer {
        padding: 10px 16px;
        color: #60718c;
        font-size: 12px;
        background: #f8fafc;
        border-top: 1px solid #e3eaf1;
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

        .laporan-preview-modal {
            padding: 7px;
        }

        .laporan-preview-dialog {
            width: 100%;
            height: 96vh;
            border-radius: 10px;
        }

        .laporan-preview-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .laporan-preview-title {
            font-size: 13px;
        }

        .laporan-preview-action {
            padding: 7px 9px;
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

                <button
                    type="button"
                    id="btnTampilkanLaporan"
                    class="laporan-btn laporan-btn-primary"
                >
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


{{-- POPUP PRATINJAU LAPORAN --}}
<div
    class="laporan-preview-modal"
    id="laporanPreviewModal"
    aria-hidden="true"
>
    <div
        class="laporan-preview-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="laporanPreviewTitle"
    >

        <div class="laporan-preview-head">

            <div class="laporan-preview-title" id="laporanPreviewTitle">
                Pratinjau Laporan
            </div>

            <div class="laporan-preview-actions">

                <button
                    type="button"
                    class="laporan-preview-action"
                    id="laporanPreviewPrint"
                >
                    Cetak
                </button>

                <a
                    href="#"
                    id="laporanPreviewDownload"
                    class="laporan-preview-action primary"
                >
                    Unduh PDF
                </a>

                <a
                    href="#"
                    id="laporanPreviewOpenTab"
                    class="laporan-preview-action"
                    target="_blank"
                    rel="noopener"
                >
                    Buka tab baru
                </a>

                <button
                    type="button"
                    class="laporan-preview-action"
                    id="laporanPreviewClose"
                >
                    Tutup ✕
                </button>

            </div>

        </div>

        {{-- LOADING --}}
        <div id="laporanLoading" class="laporan-loading">

            <div class="spinner"></div>

            <span>Sedang menyiapkan laporan PDF...</span>

            <small>Mohon tunggu sebentar.</small>

        </div>

        {{-- PDF --}}
        <iframe
            id="laporanPreviewFrame"
            class="laporan-preview-frame"
            title="Pratinjau PDF Laporan"
            src="about:blank"
        ></iframe>

        <div class="laporan-preview-footer">
            Pratinjau PDF laporan berdasarkan filter yang dipilih.
        </div>

    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const button = document.getElementById('btnTampilkanLaporan');
    const modal = document.getElementById('laporanPreviewModal');
    const frame = document.getElementById('laporanPreviewFrame');
    const loading = document.getElementById('laporanLoading');

    const closeButton = document.getElementById('laporanPreviewClose');
    const printButton = document.getElementById('laporanPreviewPrint');
    const downloadLink = document.getElementById('laporanPreviewDownload');
    const openTab = document.getElementById('laporanPreviewOpenTab');

    const form = button ? button.closest('form') : null;

    if (
        !button ||
        !modal ||
        !frame ||
        !loading ||
        !form
    ) {
        return;
    }

    let loadingTimer = null;

    function showLoading() {
        loading.classList.add('show');

        clearTimeout(loadingTimer);

        /*
         * Pengaman jika browser tidak memberikan event load
         * karena PDF gagal dimuat.
         */
        loadingTimer = setTimeout(function () {
            loading.classList.remove('show');
        }, 30000);
    }

    function hideLoading() {
        clearTimeout(loadingTimer);
        loading.classList.remove('show');
    }

    function closePreview() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');

        hideLoading();

        frame.src = 'about:blank';
    }

    /*
     * Sembunyikan loading setelah browser selesai
     * memuat dokumen PDF di dalam iframe.
     */
    frame.addEventListener('load', function () {

        if (frame.src !== 'about:blank') {
            hideLoading();
        }

    });

    /*
     * Tombol TAMPILKAN
     */
    button.addEventListener('click', function () {

        if (!form.reportValidity()) {
            return;
        }

        const formData = new FormData(form);
        const params = new URLSearchParams();

        ['dari', 'sampai', 'status', 'kecamatan'].forEach(function (key) {

            const value = formData.get(key);

            if (
                value !== null &&
                String(value).trim() !== ''
            ) {
                params.set(key, value);
            }

        });

        const baseUrl = @json(route('admin.laporan.cetak'));

        const queryString = params.toString();

        const previewUrl = baseUrl +
            (queryString ? '?' + queryString : '');

        const downloadUrl = previewUrl +
            (queryString ? '&' : '?') +
            'unduh=1';

        /*
         * Atur alamat PDF untuk masing-masing tombol.
         */
        openTab.href = previewUrl;
        downloadLink.href = downloadUrl;

        /*
         * Tampilkan popup dan loading.
         */
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');

        showLoading();

        /*
         * Mulai memuat PDF.
         */
        frame.src = previewUrl;

    });

    /*
     * Tombol CETAK di dalam popup.
     */
    printButton.addEventListener('click', function () {

        try {

            frame.contentWindow.focus();
            frame.contentWindow.print();

        } catch (error) {

            window.open(
                openTab.href,
                '_blank',
                'noopener'
            );

        }

    });

    /*
     * Tombol TUTUP.
     */
    closeButton.addEventListener('click', closePreview);

    /*
     * Tutup ketika area gelap di luar popup diklik.
     */
    modal.addEventListener('click', function (event) {

        if (event.target === modal) {
            closePreview();
        }

    });

    /*
     * Tutup dengan tombol ESC.
     */
    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            modal.classList.contains('is-open')
        ) {
            closePreview();
        }

    });

    /*
     * Menutup menu download jika klik di luar menu.
     */
    document.addEventListener('click', function (event) {

        const menu = document.getElementById('laporanDownload');

        if (
            menu &&
            menu.open &&
            !menu.contains(event.target)
        ) {
            menu.open = false;
        }

    });

});
</script>

@endsection
