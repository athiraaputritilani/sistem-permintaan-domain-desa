@extends('layouts.admin')

@section('title', 'Riwayat Monitoring Domain')
@section('heading', 'Riwayat Monitoring Domain')
@section('subheading', 'Daftar aktivitas pemeriksaan dan pemantauan masa berlaku domain desa')

@section('content')

<div class="card">

    @if (session('sukses'))
        <div class="flash">{{ session('sukses') }}</div>
    @endif

    {{-- Toolbar Pencarian --}}
    <div class="monitoring-toolbar">

        <form method="GET"
              action="{{ route('admin.domain.monitoring.index') }}"
              class="monitoring-filter">

            <input
                type="text"
                name="q"
                value="{{ $q }}"
                class="monitoring-search"
                placeholder="Cari nama domain, desa, atau pemeriksa..."
            >

            <select name="status" class="monitoring-select">
                <option value="">Semua Status</option>
                <option value="aktif" @selected($status === 'aktif')>
                    Aktif
                </option>
                <option value="peringatan_3_bulan" @selected($status === 'peringatan_3_bulan')>
                    Peringatan 3 Bulan
                </option>
                <option value="kedaluwarsa" @selected($status === 'kedaluwarsa')>
                    Kedaluwarsa
                </option>
                <option value="tanggal_tidak_tersedia" @selected($status === 'tanggal_tidak_tersedia')>
                    Tanggal Tidak Tersedia
                </option>
            </select>

            <button type="submit" class="btn-primary">
                Cari
            </button>

            <a href="{{ route('admin.domain.monitoring.index') }}"
               class="btn-secondary monitoring-reset">
                Reset
            </a>

        </form>

    <div style="display: flex; gap: 10px; flex-wrap: wrap;">

        <a href="{{ route('admin.domain.monitoring.print', request()->only('q', 'status')) }}"
        target="_blank"
        class="btn-primary">
            <i class="fas fa-print"></i>
            Cetak Laporan
        </a>

        <a href="{{ route('admin.domain.index') }}"
        class="btn-secondary monitoring-back">
            Kembali ke Data Domain
        </a>

    </div>

    {{-- Tabel Riwayat Monitoring --}}
    <div class="table-wrap">

        <table class="table">

            <thead>
                <tr>
                    <th>No.</th>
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

                    @php
                        $statusMeta = [
                            'aktif' => [
                                'label' => 'Aktif',
                                'color' => 'green',
                            ],
                            'peringatan_3_bulan' => [
                                'label' => 'Peringatan 3 Bulan',
                                'color' => 'amber',
                            ],
                            'kedaluwarsa' => [
                                'label' => 'Kedaluwarsa',
                                'color' => 'red',
                            ],
                            'tanggal_tidak_tersedia' => [
                                'label' => 'Tanggal Tidak Tersedia',
                                'color' => 'blue',
                            ],
                        ];

                        $m = $statusMeta[$item->status_hasil] ?? [
                            'label' => ucfirst(str_replace('_', ' ', $item->status_hasil)),
                            'color' => 'blue',
                        ];
                    @endphp

                    <tr>
                        <td>{{ $daftar->firstItem() + $index }}</td>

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
                            <span class="badge {{ $m['color'] }}">
                                <b></b>{{ $m['label'] }}
                            </span>
                        </td>

                        <td>{{ $item->nama_pemeriksa ?? '-' }}</td>

                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="empty">
                            @if ($q !== '' || $status !== '')
                                Tidak ada riwayat monitoring yang sesuai dengan pencarian.
                            @else
                                Belum ada riwayat monitoring domain.
                            @endif
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    {{-- Pagination --}}
    <div class="pager">

        <span>
            Menampilkan
            {{ $daftar->firstItem() ?? 0 }}–{{ $daftar->lastItem() ?? 0 }}
            dari {{ $daftar->total() }} riwayat monitoring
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
