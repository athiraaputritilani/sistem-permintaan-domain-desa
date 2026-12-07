@extends('layouts.admin')

@section('title', 'Permohonan Domain')
@section('heading', 'Permohonan Domain')
@section('subheading', 'Kelola dan periksa permohonan yang masuk')

@section('content')

<div class="card">

    @if (session('sukses'))
        <div class="flash">{{ session('sukses') }}</div>
    @endif

    <div class="toolbar">
        <div class="chips">
            @foreach ($filters as $f)
                <a href="{{ route('admin.permohonan.index', array_filter(['status' => $f['key'], 'q' => $q])) }}"
                   class="chip {{ $status === $f['key'] ? 'active' : '' }}">{{ $f['label'] }}</a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.permohonan.index') }}" class="searchbox">
            @if ($status) <input type="hidden" name="status" value="{{ $status }}"> @endif
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari desa atau domain...">
        </form>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:60px">No</th>
                    <th>Desa</th>
                    <th>Kecamatan</th>
                    <th>Nama Domain</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $r)
                    @php $m = $r->statusMeta(); @endphp
                    <tr>
                        <td>{{ $daftar->firstItem() + $loop->index }}</td>
                        <td>{{ $r->desa->nama_desa }}</td>
                        <td>{{ $r->desa->kecamatan->nama_kecamatan }}</td>
                        <td>{{ $r->nama_domain_diajukan }}</td>
                        <td>{{ $r->tanggal_pengajuan->format('d/m/Y') }}</td>
                        <td><span class="badge {{ $m['color'] }}"><b></b>{{ $m['label'] }}</span></td>
                      <td>
                        <a href="{{ route('admin.permohonan.show', ['id' => $r->id]) }}"
                        class="btn-soft"> Periksa</a></td>
                @empty
                    <tr>
                        <td colspan="7" class="empty">Belum ada permohonan yang cocok dengan filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pager">
        <span>Menampilkan {{ $daftar->firstItem() ?? 0 }}–{{ $daftar->lastItem() ?? 0 }} dari {{ $daftar->total() }} permohonan</span>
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

@endsection