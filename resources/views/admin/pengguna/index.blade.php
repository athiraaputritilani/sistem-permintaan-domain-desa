@extends('layouts.admin')

@section('title', 'Data Pengguna')
@section('heading', 'Data Pengguna')
@section('subheading', 'Kelola akun operator desa dan petugas')

@section('content')

@php
    $me = auth()->id();
    $reopen = $errors->any() && old('_mode');
@endphp

<div class="card">

    @if (session('sukses'))
        <div class="flash">{{ session('sukses') }}</div>
    @endif
    @if (session('galat'))
        <div class="alert-box">{{ session('galat') }}</div>
    @endif

    <div class="toolbar">
        <form method="GET" action="{{ route('admin.pengguna.index') }}" class="searchbox">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau email...">
        </form>
        <button type="button" class="btn-primary" id="btnTambah">+ Tambah Pengguna</button>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $u)
                    <tr>
                        <td><strong>{{ $u->name }}</strong></td>
                        <td>{{ $u->email }}</td>
                        <td>
                            {{ $peran[$u->role] ?? $u->role }}
                            @if ($u->role === 'pemerintah_desa' && $u->desa)
                                <span class="sub">{{ $u->desa->nama_desa }}</span>
                            @endif
                        </td>
                        <td>
                            @if ($u->is_active)
                                <span class="badge green"><b></b>Aktif</span>
                            @else
                                <span class="badge red"><b></b>Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="row-actions">
                                <button type="button" class="btn-mini soft btn-ubah"
                                        data-update="{{ route('admin.pengguna.update', $u) }}"
                                        data-id="{{ $u->id }}"
                                        data-name="{{ $u->name }}"
                                        data-email="{{ $u->email }}"
                                        data-hp="{{ $u->no_hp }}"
                                        data-role="{{ $u->role }}"
                                        data-desa="{{ $u->desa_id }}">Ubah</button>

                                <button type="button" class="btn-mini outline btn-status"
                                        data-url="{{ route('admin.pengguna.status', $u) }}"
                                        data-nama="{{ $u->name }}"
                                        data-aktif="{{ $u->is_active ? 1 : 0 }}"
                                        @disabled($u->id === $me)
                                        @if ($u->id === $me) title="Akun Anda sendiri" @endif>
                                    {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">
                        {{ $q !== '' ? 'Tidak ada pengguna yang cocok dengan pencarian.' : 'Belum ada pengguna.' }}
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pager">
        <span>Menampilkan {{ $daftar->firstItem() ?? 0 }}–{{ $daftar->lastItem() ?? 0 }} dari {{ $daftar->total() }} pengguna</span>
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
        <h2 id="formTitle">Tambah Pengguna</h2>
        <p class="modal-sub" id="formSub">Lengkapi data pengguna yang akan diberi akses ke sistem.</p>

        <form method="POST" id="formUser" action="{{ route('admin.pengguna.store') }}">
            @csrf
            <input type="hidden" name="_method" id="fMethod" value="PUT" disabled>
            <input type="hidden" name="_mode" id="fMode" value="{{ old('_mode', 'tambah') }}">
            <input type="hidden" name="_id" id="fId" value="{{ old('_id') }}">
            <input type="hidden" name="q" value="{{ $q }}">

            <div class="field">
                <label for="fName">Nama lengkap</label>
                <input id="fName" type="text" name="name" value="{{ old('name') }}" placeholder="Nama pengguna" required
                       class="{{ $errors->has('name') ? 'is-invalid' : '' }}">
                @error('name') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="fEmail">Email</label>
                <input id="fEmail" type="email" name="email" value="{{ old('email') }}" placeholder="nama@desa.go.id" required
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
                    <label for="fRole">Peran</label>
                    <select id="fRole" name="role" required class="{{ $errors->has('role') ? 'is-invalid' : '' }}">
                        <option value="">Pilih peran...</option>
                        @foreach ($peran as $k => $label)
                            <option value="{{ $k }}" @selected(old('role') === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('role') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="field" id="fDesaWrap" hidden>
                <label for="fDesa">Desa</label>
                <select id="fDesa" name="desa_id" class="{{ $errors->has('desa_id') ? 'is-invalid' : '' }}">
                    <option value="">Pilih desa...</option>
                    @foreach ($desas as $d)
                        <option value="{{ $d->id }}" @selected((string) old('desa_id') === (string) $d->id)>
                            {{ $d->nama_desa }} — {{ $d->kecamatan->nama_kecamatan }}
                        </option>
                    @endforeach
                </select>
                @error('desa_id') <span class="error">{{ $message }}</span> @enderror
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

            <div class="modal-actions">
                <button type="submit" class="btn-primary">Simpan</button>
                <button type="button" class="btn-secondary" data-tutup="modalForm">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- ===== Modal Konfirmasi Aktif / Nonaktif ===== --}}
<div class="modal-backdrop" id="modalStatus" hidden>
    <div class="modal modal-sm" role="dialog" aria-modal="true">
        <h2 id="stJudul">Nonaktifkan Pengguna?</h2>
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
    const updateBase = @json(route('admin.pengguna.update', '__ID__'));
    const storeUrl   = @json(route('admin.pengguna.store'));
    const reopen     = @json($reopen ? ['mode' => old('_mode'), 'id' => old('_id')] : null);

    const modalForm = $('modalForm'), modalStatus = $('modalStatus');
    const form = $('formUser');

    const tutup = (el) => { el.hidden = true; };
    document.querySelectorAll('[data-tutup]').forEach(b =>
        b.addEventListener('click', () => tutup($(b.dataset.tutup))));
    [modalForm, modalStatus].forEach(m =>
        m.addEventListener('click', (e) => { if (e.target === m) tutup(m); }));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') { tutup(modalForm); tutup(modalStatus); }
    });

    function aturDesa() {
        const wajib = $('fRole').value === 'pemerintah_desa';
        $('fDesaWrap').hidden = !wajib;
        $('fDesa').required = wajib;
    }
    $('fRole').addEventListener('change', aturDesa);

    function mode(tipe, id) {
        const ubah = tipe === 'ubah';
        $('fMode').value = ubah ? 'ubah' : 'tambah';
        $('fId').value = ubah ? id : '';
        $('fMethod').disabled = !ubah;
        form.action = ubah ? updateBase.replace('__ID__', id) : storeUrl;
        $('formTitle').textContent = ubah ? 'Ubah Pengguna' : 'Tambah Pengguna';
        $('formSub').textContent = ubah
            ? 'Perbarui data pengguna. Kosongkan kata sandi jika tidak ingin menggantinya.'
            : 'Lengkapi data pengguna yang akan diberi akses ke sistem.';
        $('lblPass').textContent = ubah ? 'Kata sandi baru (opsional)' : 'Kata sandi';
        $('fPass').required = !ubah;
        $('fPass2').required = false;
    }

    function bersihkan() {
        form.querySelectorAll('.error').forEach(e => e.remove());
        form.querySelectorAll('.is-invalid').forEach(e => e.classList.remove('is-invalid'));
    }

    $('btnTambah').addEventListener('click', () => {
        bersihkan();
        mode('tambah');
        ['fName', 'fEmail', 'fHp', 'fPass', 'fPass2'].forEach(i => $(i).value = '');
        $('fRole').value = ''; $('fDesa').value = '';
        aturDesa();
        modalForm.hidden = false;
        $('fName').focus();
    });

    document.querySelectorAll('.btn-ubah').forEach(b => b.addEventListener('click', () => {
        bersihkan();
        mode('ubah', b.dataset.id);
        $('fName').value = b.dataset.name;
        $('fEmail').value = b.dataset.email;
        $('fHp').value = b.dataset.hp || '';
        $('fRole').value = b.dataset.role;
        $('fDesa').value = b.dataset.desa || '';
        $('fPass').value = ''; $('fPass2').value = '';
        aturDesa();
        modalForm.hidden = false;
        $('fName').focus();
    }));

    document.querySelectorAll('.btn-status').forEach(b => b.addEventListener('click', () => {
        const aktif = b.dataset.aktif === '1';
        $('formStatus').action = b.dataset.url;
        $('stJudul').textContent = aktif ? 'Nonaktifkan Pengguna?' : 'Aktifkan Pengguna?';
        $('stTeks').textContent = aktif
            ? b.dataset.nama + ' tidak akan bisa login sampai diaktifkan kembali, dan sesi yang sedang berjalan akan diakhiri.'
            : b.dataset.nama + ' akan dapat login kembali ke sistem.';
        const tombol = $('stTombol');
        tombol.textContent = aktif ? 'Nonaktifkan' : 'Aktifkan';
        tombol.className = aktif ? 'btn-danger' : 'btn-primary';
        modalStatus.hidden = false;
    }));

    // Buka kembali formulir bila validasi gagal
    if (reopen) {
        mode(reopen.mode, reopen.id);
        aturDesa();
        modalForm.hidden = false;
    }
})();
</script>

@endsection