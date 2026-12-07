
@extends('layouts.admin')

@section('title', 'Surat Tindak Lanjut')

@section('heading', 'Surat Tindak Lanjut')

@section('subheading', 'Kelola surat tindak lanjut permohonan domain desa.')

@section('content')

<style>
    .stl-list {
        background: #fff;
        border: 1px solid #e1e7f0;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 8px 25px rgba(30, 41, 59, .045);
    }

    .stl-list-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 23px;
    }

    .stl-list-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .stl-list-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eeecff;
        color: #5145e8;
        border-radius: 13px;
        font-size: 21px;
        flex-shrink: 0;
    }

    .stl-list-heading h3 {
        color: #17233c;
        font-size: 19px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .stl-list-heading p {
        color: #71809a;
        font-size: 12px;
        margin: 0;
    }

    .stl-list-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        background: #f3f2ff;
        color: #5145e8;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .stl-list-alert {
        padding: 13px 16px;
        border-radius: 11px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .stl-list-alert.success {
        color: #087e59;
        background: #eaf8f1;
        border: 1px solid #cceedd;
    }

    .stl-list-alert.error {
        color: #c43e4b;
        background: #fff0f1;
        border: 1px solid #ffd5d9;
    }

    .stl-filter {
        display: flex;
        align-items: center;
        gap: 11px;
        flex-wrap: wrap;
        margin-bottom: 21px;
    }

    .stl-search {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .stl-search input {
        width: 100%;
        min-height: 45px;
        box-sizing: border-box;
        border: 1px solid #dce3ee;
        border-radius: 10px;
        padding: 11px 15px 11px 40px;
        background: #fff;
        color: #25334d;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: .2s ease;
    }

    .stl-search input:focus,
    .stl-filter select:focus {
        border-color: #6659ed;
        box-shadow: 0 0 0 3px rgba(81, 69, 232, .10);
    }

    .stl-search input::placeholder {
        color: #a1acc0;
    }

    .stl-search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #8792a8;
        font-size: 15px;
        pointer-events: none;
    }

    .stl-filter select {
        min-height: 45px;
        min-width: 155px;
        border: 1px solid #dce3ee;
        border-radius: 10px;
        padding: 10px 13px;
        background: #fff;
        color: #475873;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        cursor: pointer;
    }

    .stl-btn {
        min-height: 45px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 19px;
        border-radius: 10px;
        border: 0;
        text-decoration: none;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
        white-space: nowrap;
        box-sizing: border-box;
    }

    .stl-btn-search {
        color: #fff;
        background: #5145e8;
    }

    .stl-btn-search:hover {
        background: #4035cb;
        transform: translateY(-1px);
    }

    .stl-btn-reset {
        color: #475873;
        background: #fff;
        border: 1px solid #dce3ee;
    }

    .stl-btn-reset:hover {
        color: #5145e8;
        background: #f7f6ff;
        border-color: #c9c4ff;
    }

    .stl-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e0e7f1;
        border-radius: 13px;
    }

    .stl-table {
        width: 100%;
        min-width: 850px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .stl-table thead th {
        padding: 15px 16px;
        background: #f7f8fc;
        color: #71809a;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .45px;
        text-align: left;
        border-bottom: 1px solid #e0e7f1;
        white-space: nowrap;
    }

    .stl-table tbody td {
        padding: 15px 16px;
        color: #25334d;
        font-size: 13px;
        border-bottom: 1px solid #edf0f5;
        vertical-align: middle;
    }

    .stl-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .stl-table tbody tr {
        transition: background .15s ease;
    }

    .stl-table tbody tr:hover {
        background: #fafaff;
    }

    .stl-number {
        color: #8792a8;
        font-size: 12px;
        font-weight: 600;
    }

    .stl-village {
        color: #17233c;
        font-weight: 700;
    }

    .stl-domain {
        color: #5145e8;
        font-weight: 600;
        white-space: nowrap;
    }

    .stl-letter-number {
        color: #475873;
        font-size: 12px;
        overflow-wrap: anywhere;
        min-width: 170px;
    }

    .stl-date {
        color: #64748b;
        white-space: nowrap;
    }

    .stl-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .stl-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .stl-status.draft {
        background: #fff3df;
        color: #b76b00;
    }

    .stl-status.terbit {
        background: #e2f8ef;
        color: #087e59;
    }

    .stl-btn-detail {
        min-height: 36px;
        padding: 0 15px;
        color: #5145e8;
        background: #eeecff;
        border: 1px solid #e3e0ff;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: .2s ease;
    }

    .stl-btn-detail:hover {
        color: #fff;
        background: #5145e8;
        border-color: #5145e8;
    }

    .stl-empty {
        padding: 45px 20px !important;
        text-align: center;
    }

    .stl-empty-icon {
        width: 53px;
        height: 53px;
        margin: 0 auto 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0efff;
        color: #5145e8;
        border-radius: 15px;
        font-size: 23px;
    }

    .stl-empty strong {
        display: block;
        color: #25334d;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .stl-empty span {
        color: #8792a8;
        font-size: 12px;
    }

    .stl-list-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 20px;
    }

    .stl-pagination-info {
        color: #71809a;
        font-size: 12px;
    }

    .stl-pagination {
        display: flex;
        justify-content: flex-end;
    }

    .stl-pagination nav > div:first-child {
        display: none;
    }

    .stl-pagination nav > div:last-child {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .stl-pagination a,
    .stl-pagination span[aria-current="page"] span,
    .stl-pagination span[aria-disabled="true"] span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        border-radius: 8px;
        border: 1px solid #e0e7f1;
        background: #fff;
        color: #64748b;
        font-size: 12px;
        text-decoration: none;
    }

    .stl-pagination span[aria-current="page"] span {
        background: #5145e8;
        color: #fff;
        border-color: #5145e8;
    }

    .stl-pagination a:hover {
        background: #f3f2ff;
        color: #5145e8;
        border-color: #c9c4ff;
    }

    @media (max-width: 650px) {
        .stl-list {
            padding: 17px;
        }

        .stl-filter {
            align-items: stretch;
        }

        .stl-search {
            flex-basis: 100%;
        }

        .stl-filter select,
        .stl-filter .stl-btn {
            flex: 1;
        }

        .stl-list-footer {
            flex-direction: column;
            align-items: flex-start;
        }

        .stl-pagination {
            width: 100%;
            justify-content: flex-start;
        }
    }
</style>


<div class="stl-list">

    {{-- HEADER HALAMAN --}}
    <div class="stl-list-header">

        <div class="stl-list-heading">

            <div class="stl-list-icon">
                ▤
            </div>

            <div>
                <h3>Daftar Surat Tindak Lanjut</h3>
                <p>
                    Kelola surat tindak lanjut permohonan domain desa.
                </p>
            </div>

        </div>

        <div class="stl-list-count">
            {{ $surat->total() }} Surat
        </div>

    </div>


    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="stl-list-alert success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="stl-list-alert error">
            ! {{ session('error') }}
        </div>
    @endif


    {{-- PENCARIAN DAN FILTER --}}
    <form method="GET"
          action="{{ route('admin.surat-tindak-lanjut.index') }}"
          class="stl-filter">

        <div class="stl-search">

            <span class="stl-search-icon">⌕</span>

            <input
                type="text"
                name="cari"
                value="{{ request('cari') }}"
                placeholder="Cari nama desa atau domain..."
            >

        </div>


        <select name="status">
            <option value="">Semua Status</option>

            <option value="draft"
                {{ request('status') === 'draft' ? 'selected' : '' }}>
                Draft
            </option>

            <option value="terbit"
                {{ request('status') === 'terbit' ? 'selected' : '' }}>
                Terbit
            </option>
        </select>


        <button type="submit" class="stl-btn stl-btn-search">
            Cari
        </button>


        <a href="{{ route('admin.surat-tindak-lanjut.index') }}"
           class="stl-btn stl-btn-reset">
            Reset
        </a>

    </form>


    {{-- TABEL SURAT --}}
    <div class="stl-table-wrap">

        <table class="stl-table">

            <thead>
                <tr>
                    <th style="width:60px;">No.</th>
                    <th>Nama Desa</th>
                    <th>Nama Domain</th>
                    <th>Nomor Surat</th>
                    <th>Tanggal Surat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>


            <tbody>

                @forelse($surat as $item)

                    <tr>

                        <td>
                            <span class="stl-number">
                                {{ $surat->firstItem() + $loop->index }}
                            </span>
                        </td>


                        <td>
                            <span class="stl-village">
                                {{ $item->permohonan?->desa?->nama_desa ?? '-' }}
                            </span>
                        </td>


                        <td>
                            <span class="stl-domain">
                                {{ $item->domain?->nama_domain ?? $item->permohonan?->nama_domain_diajukan ?? '-' }}
                            </span>
                        </td>


                        <td>
                            <div class="stl-letter-number">
                                {{ $item->nomor_surat ?? 'Belum diisi' }}
                            </div>
                        </td>


                        <td>
                            <span class="stl-date">
                                {{ $item->tanggal_surat?->format('d-m-Y') ?? '-' }}
                            </span>
                        </td>


                        <td>
                            @if($item->status === 'terbit')

                                <span class="stl-status terbit">
                                    Terbit
                                </span>

                            @else

                                <span class="stl-status draft">
                                    Draft
                                </span>

                            @endif
                        </td>


                        <td>
                            <a href="{{ route('admin.surat-tindak-lanjut.show', $item->id) }}"
                               class="stl-btn-detail">
                                Detail
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="stl-empty">

                            <div class="stl-empty-icon">
                                ▤
                            </div>

                            <strong>Belum ada surat tindak lanjut</strong>

                            <span>
                                Surat akan muncul setelah permohonan domain
                                disetujui.
                            </span>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- FOOTER DAN PAGINATION --}}
    <div class="stl-list-footer">

        <div class="stl-pagination-info">

            @if($surat->total() > 0)

                Menampilkan
                {{ $surat->firstItem() }}–{{ $surat->lastItem() }}
                dari {{ $surat->total() }} surat

            @else

                Belum ada data surat.

            @endif

        </div>


        <div class="stl-pagination">
            {{ $surat->links() }}
        </div>

    </div>

</div>

@endsection
