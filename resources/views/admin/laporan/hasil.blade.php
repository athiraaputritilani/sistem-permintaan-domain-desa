
@extends('layouts.admin')

@section('title', 'Hasil Laporan')
@section('heading', 'Hasil Laporan')
@section('subheading', 'Rekapitulasi permohonan dan data domain berdasarkan filter')

@section('content')

@php
    $parameter = array_filter($f, fn ($value) => $value !== null && $value !== '');
@endphp

{{-- Informasi filter --}}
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
        <a href="{{ route('admin.laporan.index') }}" class="btn-secondary">
            Kembali ke Filter
        </a>

        <a href="{{ route('admin.laporan.cetak', $parameter) }}"
           target="_blank" class="btn-primary">
            Cetak Laporan
        </a>

        <a href="{{ route('admin.laporan.cetak', array_merge($parameter, ['unduh' => 1])) }}"
           class="btn-soft-lg">
            Unduh PDF
        </a>

        <a href="{{ route('admin.laporan.excel', $parameter) }}"
           class="btn-soft-lg">
            Unduh Excel
        </a>
    </div>
</div>

{{-- Ringkasan laporan --}}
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

{{-- Tabel hasil laporan --}}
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
                        <td>
                            {{ $r->tanggal_pengajuan?->format('d/m/Y') ?? '-' }}
                        </td>
                        <td>
                            {{ $r->domain?->tanggal_aktif?->format('d/m/Y') ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty">
                            Tidak ada data permohonan yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Navigasi halaman --}}
    <div class="pager">
        <span>
            Menampilkan {{ $daftar->firstItem() ?? 0 }}–{{ $daftar->lastItem() ?? 0 }}
            dari {{ $daftar->total() }} data
        </span>

        <div>
            @if ($daftar->onFirstPage())
                <span class="pg off">‹ Sebelumnya</span>
            @else
                <a class="pg" href="{{ $daftar->previousPageUrl() }}">
                    ‹ Sebelumnya
                </a>
            @endif

            @if ($daftar->hasMorePages())
                <a class="pg" href="{{ $daftar->nextPageUrl() }}">
                    Berikutnya ›
                </a>
            @else
                <span class="pg off">Berikutnya ›</span>
            @endif
        </div>
    </div>
</div>

@endsection
