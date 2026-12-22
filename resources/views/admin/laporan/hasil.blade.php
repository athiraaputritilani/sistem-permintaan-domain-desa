@extends('layouts.admin')

@section('title', 'Hasil Laporan')
@section('heading', 'Hasil Laporan')
@section('subheading', 'Rekapitulasi permohonan dan data domain berdasarkan filter')

@section('content')

@php
    $parameter = array_filter($f, fn ($value) => $value !== null && $value !== '');
@endphp

<style>
    .hasil-laporan-page { display:flex; flex-direction:column; gap:24px; }
    .hasil-laporan-page .card {
        background:#fff; border:1px solid #dce4f0; border-radius:18px;
        padding:26px; box-shadow:0 8px 24px rgba(20,35,70,.04);
    }
    .hasil-laporan-page .card-head {
        display:flex; align-items:center; justify-content:space-between;
        gap:15px; margin-bottom:20px;
    }
    .hasil-laporan-page h2 { margin:0; color:#14213b; font-size:19px; font-weight:650; }
    .hasil-laporan-page .muted { color:#71819b; font-size:14px; }
    .hasil-laporan-page .filter-grid {
        display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px;
    }
    .hasil-laporan-page .fl-field {
        display:flex; flex-direction:column; gap:8px; min-width:0;
    }
    .hasil-laporan-page .fl-field label { color:#60718c; font-size:13px; font-weight:500; }
    .hasil-laporan-page .fl-field input {
        width:100%; height:48px; box-sizing:border-box; padding:0 14px;
        border:1px solid #dce4f0; border-radius:11px; background:#f8fafc;
        color:#26364d; font:inherit;
    }
    .hasil-laporan-page .fl-field h2 { font-size:23px; color:#245C91; margin-top:4px; }
    .hasil-laporan-page .filter-actions {
        display:flex; flex-wrap:wrap; align-items:center; gap:12px; margin-top:22px;
    }
    .hasil-laporan-page .btn-primary,
    .hasil-laporan-page .btn-secondary,
    .hasil-laporan-page .btn-soft-lg {
        min-height:44px; display:inline-flex; align-items:center; justify-content:center;
        padding:0 19px; border-radius:11px; border:1px solid #dce4f0;
        text-decoration:none; font:600 14px inherit; cursor:pointer;
    }
    .hasil-laporan-page .btn-primary {
        background:#245C91; border-color:#245C91; color:#fff;
        box-shadow:0 6px 14px rgba(36,92,145,.16);
    }
    .hasil-laporan-page .btn-primary:hover { background:#1B4A73; }
    .hasil-laporan-page .btn-secondary { background:#fff; color:#26364d; }
    .hasil-laporan-page .btn-secondary:hover { background:#f5f8fb; }
    .hasil-laporan-page .btn-soft-lg {
        background:#E8F0F7; border-color:#D7E4F0; color:#245C91;
    }
    .hasil-laporan-page .btn-soft-lg:hover { background:#D9E6F2; }
    .hasil-laporan-page .table-wrap {
        width:100%; overflow-x:auto; border:1px solid #dce4f0; border-radius:14px;
    }
    .hasil-laporan-page .table { width:100%; border-collapse:collapse; min-width:850px; }
    .hasil-laporan-page .table thead { background:#f4f7fb; }
    .hasil-laporan-page .table th {
        padding:14px 16px; color:#60718c; font-size:12px; font-weight:650;
        text-align:left; text-transform:uppercase; letter-spacing:.3px;
        border-bottom:1px solid #dce4f0; white-space:nowrap;
    }
    .hasil-laporan-page .table td {
        padding:15px 16px; color:#26364d; font-size:14px;
        border-bottom:1px solid #e5eaf1;
    }
    .hasil-laporan-page .table tbody tr:last-child td { border-bottom:0; }
    .hasil-laporan-page .table tbody tr:hover { background:#f8fbfe; }
    .hasil-laporan-page .badge {
        display:inline-flex; align-items:center; padding:7px 12px;
        border-radius:30px; font-size:12px; font-weight:600; white-space:nowrap;
    }
    .hasil-laporan-page .badge.purple { background:#E8F0F7; color:#245C91; }
    .hasil-laporan-page .badge.green { background:#E4F5EF; color:#16845F; }
    .hasil-laporan-page .badge.red { background:#FDECEC; color:#C94B4B; }
    .hasil-laporan-page .badge.amber { background:#FFF4DF; color:#A87513; }
    .hasil-laporan-page .badge.blue { background:#E8F0F7; color:#245C91; }
    .hasil-laporan-page .empty { padding:30px!important; text-align:center; color:#8996aa!important; }
    .hasil-laporan-page .pager {
        display:flex; justify-content:space-between; align-items:center;
        flex-wrap:wrap; gap:14px; margin-top:20px;
    }
    .hasil-laporan-page .pager > span { color:#71819b; font-size:13px; }
    .hasil-laporan-page .pager > div { display:flex; gap:9px; }
    .hasil-laporan-page .pg {
        display:inline-flex; padding:9px 14px; border-radius:10px;
        background:#E8F0F7; color:#245C91; text-decoration:none;
        font-size:13px; font-weight:600;
    }
    .hasil-laporan-page .pg.off { background:#f0f1f4; color:#a0a8b6; }
    @media(max-width:900px) {
        .hasil-laporan-page .filter-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
    }
    @media(max-width:600px) {
        .hasil-laporan-page .card { padding:18px; }
        .hasil-laporan-page .filter-grid { grid-template-columns:1fr; }
        .hasil-laporan-page .filter-actions > a { flex:1; }
        .hasil-laporan-page .card-head { align-items:flex-start; flex-direction:column; }
    }
</style>

<div class="hasil-laporan-page">

    <div class="card">
        <div class="card-head">
            <h2>Filter yang Digunakan</h2>
        </div>

        <div class="filter-grid">
            <div class="fl-field">
                <label>Periode Awal</label>
                <input type="text" readonly value="{{ $f['dari'] ? \Carbon\Carbon::parse($f['dari'])->format('d/m/Y') : 'Semua periode' }}">
            </div>
            <div class="fl-field">
                <label>Periode Akhir</label>
                <input type="text" readonly value="{{ $f['sampai'] ? \Carbon\Carbon::parse($f['sampai'])->format('d/m/Y') : 'Semua periode' }}">
            </div>
            <div class="fl-field">
                <label>Status</label>
                <input type="text" readonly value="{{ $f['status'] ? ($statusMeta[$f['status']]['label'] ?? $f['status']) : 'Semua' }}">
            </div>
            <div class="fl-field">
                <label>Kecamatan</label>
                <input type="text" readonly value="{{ $f['kecamatan'] ? (optional($kecamatans->firstWhere('id', $f['kecamatan']))->nama_kecamatan ?? '-') : 'Semua' }}">
            </div>
        </div>

        <div class="filter-actions">
            <a href="{{ route('admin.laporan.index') }}" class="btn-secondary">Kembali ke Filter</a>
            <a href="{{ route('admin.laporan.cetak', $parameter) }}" target="_blank" class="btn-primary">Cetak Laporan</a>
            <a href="{{ route('admin.laporan.cetak', array_merge($parameter, ['unduh' => 1])) }}" class="btn-soft-lg">Unduh PDF</a>
            <a href="{{ route('admin.laporan.excel', $parameter) }}" class="btn-soft-lg">Unduh Excel</a>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h2>Ringkasan Laporan</h2>
        </div>
        <div class="filter-grid">
            <div class="fl-field">
                <label>Total Permohonan</label>
                <h2>{{ $total }}</h2>
            </div>
            @foreach ($statusMeta as $key => $meta)
                <div class="fl-field">
                    <label>{{ $meta['label'] }}</label>
                    <h2>{{ $rekapStatus[$key] ?? 0 }}</h2>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h2>Data Hasil Laporan</h2>
            <span class="muted">Total {{ $daftar->total() }} data</span>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Permohonan</th>
                        <th>Desa</th>
                        <th>Kecamatan</th>
                        <th>Nama Domain</th>
                        <th>Status</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Tanggal Aktif</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar as $r)
                        @php $m = $r->statusMeta(); @endphp
                        <tr>
                            <td>{{ $daftar->firstItem() + $loop->index }}</td>
                            <td>{{ $r->nomor_permohonan ?? '-' }}</td>
                            <td>{{ $r->desa->nama_desa ?? '-' }}</td>
                            <td>{{ $r->desa->kecamatan->nama_kecamatan ?? '-' }}</td>
                            <td>{{ $r->domain?->nama_domain ?? $r->nama_domain_diajukan ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $m['color'] }}">
                                    {{ $m['label'] }}
                                </span>
                            </td>
                            <td>{{ $r->tanggal_pengajuan?->format('d/m/Y') ?? '-' }}</td>
                            <td>{{ $r->domain?->tanggal_aktif?->format('d/m/Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">Tidak ada data permohonan yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pager">
            <span>
                Menampilkan {{ $daftar->firstItem() ?? 0 }}–{{ $daftar->lastItem() ?? 0 }}
                dari {{ $daftar->total() }} data
            </span>
            <div>
                @if ($daftar->onFirstPage())
                    <span class="pg off">‹ Sebelumnya</span>
                @else
                    <a class="pg" href="{{ $daftar->previousPageUrl() }}">‹ Sebelumnya</a>
                @endif

                @if ($daftar->hasMorePages())
                    <a class="pg" href="{{ $daftar->nextPageUrl() }}">Berikutnya ›</a>
                @else
                    <span class="pg off">Berikutnya ›</span>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
