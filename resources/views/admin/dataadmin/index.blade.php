@extends('layouts.admin')

@section('title', 'Data Admin')
@section('heading', 'Data Admin Diskominfo')
@section('subheading', 'Kelola akun petugas Diskominfo yang dapat mengakses sistem')

@section('content')

@php
    $me = auth()->id();
    $reopen = $errors->any() && old('_mode');
    $filter = [
        ['key' => null,       'label' => 'Semua'],
        ['key' => 'aktif',    'label' => 'Aktif'],
        ['key' => 'nonaktif', 'label' => 'Nonaktif'],
    ];
@endphp

<div class="stats three">
    <div class="card stat">
        <div class="stat-top">
            <span class="stat-icon blue"><i></i></span>
            <span class="note">akun</span>
        </div>
        <div class="stat-value">{{ $ringkas['total'] }}</div>
        <div class="stat-label">Total Admin</div>
    </div>
    <div class="card stat">
        <div class="stat-top">
            <span class="stat-icon green"><i></i></span>
            <span class="note">aktif</span>
        </div>
        <div class="stat-value">{{ $ringkas['aktif'] }}</div>
        <div class="stat-label">Admin Aktif</div>
    </div>
    <div class="card stat">
        <div class="stat-top">
            <span class="stat-icon red"><i></i></span>
            <span class="note">nonaktif</span>
        </div>
        <div class="stat-value">{{ $ringkas['nonaktif'] }}</div>
        <div class="stat-label">Admin Nonaktif</div>
    </div>
</div>

<div class="card">

    @if (session('sukses'))
        <div class="flash">{{ session('sukses') }}</div>
    @endif
    @if (session('galat'))
        <div class="alert-box">{{ session('galat') }}</div>
    @endif

    <div class="toolbar">
        <div class="tb-left">
            <form method="GET" action="{{ route('admin.dataadmin.index') }}" class="searchbox">
                @if ($status) <input type="hidden" name="status" value="{{ $status }}"> @endif
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau email admin...">
            </form>
            <div class="chips">
                @foreach ($filter as $f)
                    <a href="{{ route('admin.dataadmin.index', array_filter(['status' => $f['key'], 'q' => $q])) }}"
                       class="chip {{ $status === $f['key'] ? 'active' : '' }}">{{ $f['label'] }}</a>
                @endforeach
            </div>
        </div>
        <button type="button" class="btn-primary" id="btnTambah">+ Tambah Admin</button>
    </div>

    <div class="table-wrap">
        <table class="table stack">
            <thead>
                <tr>
                    <th>Admin</th>
                    <th>Jabatan</th>
                    <th>No. HP</th>
                    <th>Terakhir login</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $a)
                    <tr>
                        <td data-label="Admin">
                            <div class="who-cell">
                                <span class="avatar sm">{{ mb_strtoupper(mb_substr($a->name, 0, 1)) }}</span>
                                <div>
                                    <strong>{{ $a->name }}</strong>
                                    <small>{{ $a->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td data-label="Jabatan">{{ $a->jabatan ?: '-' }}</td>
                        <td data-label="No. HP">{{ $a->no_hp ?: '-' }}</td>
                        <td data-label="Terakhir login">
                            {{ $a->last_login_at ? \Illuminate\Support\Carbon::parse($a->last_login_at)->format('d/m/Y H.i') : '-' }}
                        </td>
                        <td data-label="Status">
                            @if ($a->is_active)
                                <span class="badge green"><b></b>Aktif</span>
                            @else
                                <span class="badge red"><b></b>Nonaktif</span>
                            @endif
                        </td>
                        <td data-label="Aksi">
                            <div class="row-actions">
                                <button type="button" class="btn-mini soft btn-ubah"
                                        data-id="{{ $a->id }}"
                                        data-name="{{ $a->name }}"
                                        data-email="{{ $a->email }}"
                                        data-hp="{{ $a->no_hp }}"
                                        data-jabatan="{{ $a->jabatan }}">Ubah</button>

                                <button type="button" class="btn-mini outline btn-status"
                                        data-url="{{ route('admin.dataadmin.status', $a) }}"
                                        data-nama="{{ $a->name }}"
                                        data-aktif="{{ $a->is_active ? 1 : 0 }}"
                                        @disabled($a->id === $me)
                                        @if ($a->id === $me) title="Akun Anda sendiri" @endif>
                                    {{ $a->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">
                        {{ ($q !== '' || $status) ? 'Tidak ada admin yang cocok dengan pencarian atau filter.' : 'Belum ada admin.' }}
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pager">
        <span>Menampilkan {{ $daftar->firstItem() ?? 0 }}–{{ $daftar->lastItem() ?? 0 }} dari {{ $daftar->total() }} admin</span>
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

{{-- ===== Modal Tambah / Ubah ===== --}}
<div class="modal-backdrop" id="modalForm" hidden>
    <div class="modal" role="dialog" aria-modal="true">
        <h2 id="formTitle">Tambah Admin Diskominfo</h2>
        <p class="modal-sub" id="formSub">Lengkapi data petugas yang akan diberi akses ke sistem.</p>

        <form method="POST" id="formAdmin" action="{{ route('admin.dataadmin.store') }}">
            @csrf
            <input type="hidden" name="_method" id="fMethod" value="PUT" disabled>
            <input type="hidden" name="_mode" id="fMode" value="{{ old('_mode', 'tambah') }}">
            <input type="hidden" name="_id" id="fId" value="{{ old('_id') }}">
            <input type="hidden" name="q" value="{{ $q }}">
            @if ($status) <input type="hidden" name="status" value="{{ $status }}"> @endif

            <div class="field">
                <label for="fName">Nama lengkap</label>
                <input id="fName" type="text" name="name" value="{{ old('name') }}" placeholder="Nama petugas" required
                       class="{{ $errors->has('name') ? 'is-invalid' : '' }}">
                @error('name') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="fEmail">Email</label>
                <input id="fEmail" type="email" name="email" value="{{ old('email') }}" placeholder="nama@diskominfo.go.id" required
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                @error('email') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="fHp">No. HP (opsional)</label>
                    <input id="fHp" type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx"
                           class="{{ $errors->has('no_hp') ? 'is-invalid' : '' }}">
                    @error('no_hp') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="fJabatan">Jabatan</label>
                    <select id="fJabatan" name="jabatan" required class="{{ $errors->has('jabatan') ? 'is-invalid' : '' }}">
                        <option value="">Pilih jabatan...</option>
                        @foreach ($jabatan as $j)
                            <option value="{{ $j }}" @selected(old('jabatan') === $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                    @error('jabatan') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="fPass" id="lblPass">Kata sandi</label>
                    <input id="fPass" type="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password"
                           class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                    @error('password') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="fPass2">Konfirmasi kata sandi</label>
                    <input id="fPass2" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" autocomplete="new-password">
                </div>
            </div>

            <div class="info-box">Admin akan mendapat akses untuk memeriksa permohonan, mencatat domain, dan melihat laporan.</div>

            <div class="modal-actions">
                <button type="submit" class="btn-primary">Simpan Admin</button>
                <button type="button" class="btn-secondary" data-tutup="modalForm">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- ===== Modal Konfirmasi Aktif / Nonaktif ===== --}}
<div class="modal-backdrop" id="modalStatus" hidden>
    <div class="modal modal-sm" role="dialog" aria-modal="true">
        <h2 id="stJudul">Nonaktifkan Admin?</h2>
        <p class="modal-sub" id="stTeks"></p>
        <form method="POST" id="formStatus" action="">
            @csrf
            @method('PATCH')
            <div class="modal-actions">
                <button type="submit" class="btn-danger" id="stTombol">Nonaktifkan</button>
                <button type="button" class="btn-secondary" data-tutup="modalStatus">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    const $ = (id) => document.getElementById(id);
    const updateBase = @json(route('admin.dataadmin.update', '__ID__'));
    const storeUrl   = @json(route('admin.dataadmin.store'));
    const reopen     = @json($reopen ? ['mode' => old('_mode'), 'id' => old('_id')] : null);

    const modalForm = $('modalForm'), modalStatus = $('modalStatus');
    const form = $('formAdmin');

    const tutup = (el) => { el.hidden = true; };
    document.querySelectorAll('[data-tutup]').forEach(b =>
        b.addEventListener('click', () => tutup($(b.dataset.tutup))));
    [modalForm, modalStatus].forEach(m =>
        m.addEventListener('click', (e) => { if (e.target === m) tutup(m); }));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') { tutup(modalForm); tutup(modalStatus); }
    });

    function mode(tipe, id) {
        const ubah = tipe === 'ubah';
        $('fMode').value = ubah ? 'ubah' : 'tambah';
        $('fId').value = ubah ? id : '';
        $('fMethod').disabled = !ubah;
        form.action = ubah ? updateBase.replace('__ID__', id) : storeUrl;
        $('formTitle').textContent = ubah ? 'Ubah Admin Diskominfo' : 'Tambah Admin Diskominfo';
        $('formSub').textContent = ubah
            ? 'Perbarui data petugas. Kosongkan kata sandi jika tidak ingin menggantinya.'
            : 'Lengkapi data petugas yang akan diberi akses ke sistem.';
        $('lblPass').textContent = ubah ? 'Kata sandi baru (opsional)' : 'Kata sandi';
        $('fPass').required = !ubah;
    }

    function bersihkan() {
        form.querySelectorAll('.error').forEach(e => e.remove());
        form.querySelectorAll('.is-invalid').forEach(e => e.classList.remove('is-invalid'));
    }

    $('btnTambah').addEventListener('click', () => {
        bersihkan();
        mode('tambah');
        ['fName', 'fEmail', 'fHp', 'fPass', 'fPass2'].forEach(i => $(i).value = '');
        $('fJabatan').value = '';
        modalForm.hidden = false;
        $('fName').focus();
    });

    document.querySelectorAll('.btn-ubah').forEach(b => b.addEventListener('click', () => {
        bersihkan();
        mode('ubah', b.dataset.id);
        $('fName').value = b.dataset.name;
        $('fEmail').value = b.dataset.email;
        $('fHp').value = b.dataset.hp || '';
        $('fJabatan').value = b.dataset.jabatan || '';
        $('fPass').value = ''; $('fPass2').value = '';
        modalForm.hidden = false;
        $('fName').focus();
    }));

    document.querySelectorAll('.btn-status').forEach(b => b.addEventListener('click', () => {
        const aktif = b.dataset.aktif === '1';
        $('formStatus').action = b.dataset.url;
        $('stJudul').textContent = aktif ? 'Nonaktifkan Admin?' : 'Aktifkan Admin?';
        $('stTeks').textContent = aktif
            ? b.dataset.nama + ' tidak dapat login sampai diaktifkan kembali, dan sesi yang sedang berjalan akan diakhiri.'
            : b.dataset.nama + ' akan dapat login kembali ke sistem.';
        const tombol = $('stTombol');
        tombol.textContent = aktif ? 'Nonaktifkan' : 'Aktifkan';
        tombol.className = aktif ? 'btn-danger' : 'btn-primary';
        modalStatus.hidden = false;
    }));

    // Buka kembali formulir bila validasi gagal
    if (reopen) {
        mode(reopen.mode, reopen.id);
        modalForm.hidden = false;
    }
})();
</script>

@endsection