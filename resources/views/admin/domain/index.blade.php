
@extends('layouts.admin')

@section('title', 'Data Domain')

@section('heading', 'Data Domain')

@section('subheading', 'Domain yang telah diterbitkan untuk pemerintah desa')

@section('content')

<div class="card">

    {{-- Notifikasi berhasil --}}
    @if (session('sukses'))
        <div class="flash">
            {{ session('sukses') }}
        </div>
    @endif

    {{-- Notifikasi validasi --}}
    @if ($errors->any())
        <div class="flash" style="margin-bottom: 16px;">
            <strong>Data belum berhasil disimpan.</strong>
            <ul style="margin: 8px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Toolbar --}}
    <div class="toolbar">

        <form method="GET"
              action="{{ route('admin.domain.index') }}"
              class="searchbox">

            <input
                type="text"
                name="q"
                value="{{ $q }}"
                placeholder="Cari nama domain atau desa..."
            >

            <button type="submit" class="btn-primary">
                Cari
            </button>

        </form>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">

            <a href="{{ route('admin.domain.monitoring.index') }}"
               class="btn-secondary">
                Riwayat Monitoring
            </a>

        </div>

    </div>


    {{-- Tabel Data Domain --}}
    <div class="table-wrap">

        <table class="table">

            <thead>
                <tr>
                    <th>Nama Domain</th>
                    <th>Desa</th>
                    <th>Tanggal Aktif</th>
                    <th>Masa Berlaku</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($daftar as $d)

                    @php
                        $m = $d->statusTampil();

                        $statusForm = $d->status_domain === 'aktif'
                            ? 'aktif'
                            : 'nonaktif';

                        $modalId = 'modalStatus' . $d->id;
                    @endphp

                    <tr>

                        {{-- Nama Domain --}}
                        <td>
                            <strong>{{ $d->nama_domain }}</strong>
                        </td>

                        {{-- Nama Desa --}}
                        <td>
                            {{ $d->desa?->nama_desa ?? '-' }}
                        </td>

                        {{-- Tanggal Aktif --}}
                        <td>
                            {{ $d->tanggal_aktif?->format('d/m/Y') ?? '-' }}
                        </td>

                        {{-- Masa Berlaku --}}
                        <td>
                            {{ $d->masa_berlaku?->format('d/m/Y') ?? '-' }}
                        </td>

                        {{-- Status --}}
                        <td>
                            <span class="badge {{ $m['color'] }}">
                                <b></b>{{ $m['label'] }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td>

                            <div style="display:flex; gap:8px; flex-wrap:wrap;">

                                <button
                                    type="button"
                                    class="btn-secondary"
                                    onclick="bukaModalStatus('{{ $modalId }}')">
                                    Ubah Status
                                </button>

                                @if ($d->status_domain === 'aktif')

                                    <form
                                        action="{{ route('admin.domain.monitor', $d->id) }}"
                                        method="POST">

                                        @csrf

                                        <button type="submit" class="btn-primary">
                                            Monitoring
                                        </button>

                                    </form>

                                @else

                                    <button
                                        type="button"
                                        class="btn-secondary"
                                        disabled
                                        title="Domain harus aktif untuk melakukan monitoring">
                                        Monitoring
                                    </button>

                                @endif

                            </div>

                        </td>

                    </tr>

                    {{-- Modal Ubah Status --}}
                    <div
                        class="modal-backdrop"
                        id="{{ $modalId }}"
                        hidden>

                        <div
                            class="modal"
                            role="dialog"
                            aria-modal="true"
                            aria-labelledby="judul{{ $d->id }}">

                            <h2 id="judul{{ $d->id }}">
                                Ubah Status Domain
                            </h2>

                            <p class="modal-sub">
                                Atur status dan masa berlaku domain
                                <strong>{{ $d->nama_domain }}</strong>.
                            </p>

                            <form
                                method="POST"
                                action="{{ route('admin.domain.updateStatus', $d->id) }}"
                                class="form-status-domain">

                                @csrf
                                @method('PUT')

                                {{-- Status Domain --}}
                                <div class="field">

                                    <label for="status_{{ $d->id }}">
                                        Status Domain
                                    </label>

                                    <select
                                        name="status_domain"
                                        id="status_{{ $d->id }}"
                                        class="status-select"
                                        required
                                        onchange="aturFieldTanggal(this)">

                                        <option
                                            value="aktif"
                                            {{ $statusForm === 'aktif' ? 'selected' : '' }}>
                                            Aktif
                                        </option>

                                        <option
                                            value="nonaktif"
                                            {{ $statusForm === 'nonaktif' ? 'selected' : '' }}>
                                            Nonaktif
                                        </option>

                                    </select>

                                </div>

                                {{-- Tanggal Aktif dan Masa Berlaku --}}
                                <div class="field-row">

                                    <div class="field">

                                        <label for="tanggal_aktif_{{ $d->id }}">
                                            Tanggal Aktif
                                        </label>

                                        <input
                                            type="date"
                                            name="tanggal_aktif"
                                            id="tanggal_aktif_{{ $d->id }}"
                                            class="tanggal-domain"
                                            value="{{ $d->tanggal_aktif?->format('Y-m-d') }}"
                                            {{ $statusForm === 'aktif' ? 'required' : '' }}>

                                    </div>

                                    <div class="field">

                                        <label for="masa_berlaku_{{ $d->id }}">
                                            Masa Berlaku Sampai
                                        </label>

                                        <input
                                            type="date"
                                            name="masa_berlaku"
                                            id="masa_berlaku_{{ $d->id }}"
                                            class="tanggal-domain"
                                            value="{{ $d->masa_berlaku?->format('Y-m-d') }}"
                                            {{ $statusForm === 'aktif' ? 'required' : '' }}>

                                    </div>

                                </div>

                                {{-- Keterangan --}}
                                <div class="field">

                                    <label for="keterangan_{{ $d->id }}">
                                        Keterangan (Opsional)
                                    </label>

                                    <textarea
                                        name="keterangan"
                                        id="keterangan_{{ $d->id }}"
                                        rows="3"
                                        placeholder="Masukkan keterangan perubahan domain...">{{ $d->keterangan }}</textarea>

                                </div>

                                {{-- Tombol --}}
                                <div class="modal-actions">

                                    <button
                                        type="submit"
                                        class="btn-primary">
                                        Simpan Perubahan
                                    </button>

                                    <button
                                        type="button"
                                        class="btn-secondary"
                                        onclick="tutupModalStatus('{{ $modalId }}')">
                                        Batal
                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                @empty

                    <tr>
                        <td colspan="6" class="empty">

                            {{ $q !== ''
                                ? 'Tidak ada domain yang cocok dengan pencarian.'
                                : 'Belum ada domain yang terdaftar. Domain akan muncul otomatis setelah permohonan disetujui.' }}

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
            dari {{ $daftar->total() }} domain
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


{{-- JavaScript Modal dan Status --}}
<script>

    function bukaModalStatus(id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.hidden = false;
        }
    }

    function tutupModalStatus(id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.hidden = true;
        }
    }

    // Tanggal wajib diisi hanya jika status Aktif
    function aturFieldTanggal(select) {

        const form = select.closest('form');

        const tanggal = form.querySelectorAll('.tanggal-domain');

        const aktif = select.value === 'aktif';

        tanggal.forEach(function(input) {

            input.required = aktif;

            if (!aktif) {
                input.removeAttribute('required');
            }

        });
    }

    // Tutup modal jika klik area luar
    document.querySelectorAll('.modal-backdrop').forEach(function(modal) {

        modal.addEventListener('click', function(event) {

            if (event.target === modal) {
                modal.hidden = true;
            }

        });

    });

    // Tutup modal menggunakan tombol Escape
    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            document.querySelectorAll('.modal-backdrop').forEach(function(modal) {
                modal.hidden = true;
            });

        }

    });

</script>

@endsection
