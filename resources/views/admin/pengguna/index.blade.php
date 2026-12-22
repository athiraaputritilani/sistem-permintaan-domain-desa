
@extends('layouts.admin')

@section('title', 'Data Pengguna')
@section('heading', 'Data Pengguna')
@section('subheading', 'Kelola akun Operator Desa')

@section('content')

@php
    $me = auth()->id();
    $reopen = $errors->any() && old('_mode');
@endphp

<div class="card">

    {{-- NOTIFIKASI --}}
    @if (session('sukses'))
        <div class="flash">{{ session('sukses') }}</div>
    @endif

    @if (session('galat'))
        <div class="alert-box">{{ session('galat') }}</div>
    @endif

    {{-- TOOLBAR --}}
    <div class="toolbar">
        <form method="GET"
              action="{{ route('admin.pengguna.index') }}"
              class="searchbox">

            <input
                type="text"
                name="q"
                value="{{ $q }}"
                placeholder="Cari nama, email, atau desa..."
            >
        </form>

        <button type="button" class="btn-primary" id="btnTambah">
            + Tambah Operator
        </button>
    </div>

    {{-- TABEL DATA PENGGUNA --}}
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Operator</th>
                    <th>Email</th>
                    <th>Desa</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($daftar as $u)
                    <tr>
                        <td>
                            <strong>{{ $u->name }}</strong>
                        </td>

                        <td>{{ $u->email }}</td>

                        <td>
                            @if ($u->desa)
                                <strong>{{ $u->desa->nama_desa }}</strong>
                                <span class="sub">
                                    {{ $u->desa->kecamatan->nama_kecamatan ?? '-' }}
                                </span>
                            @else
                                <span class="sub">Belum terhubung dengan desa</span>
                            @endif
                        </td>

                        <td>Operator Desa</td>

                        <td>
                            @if ($u->is_active)
                                <span class="badge green">
                                    <b></b>Aktif
                                </span>
                            @else
                                <span class="badge red">
                                    <b></b>Nonaktif
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="row-actions">

                                <button
                                    type="button"
                                    class="btn-mini soft btn-ubah"
                                    data-update="{{ route('admin.pengguna.update', $u) }}"
                                    data-id="{{ $u->id }}"
                                    data-name="{{ $u->name }}"
                                    data-email="{{ $u->email }}"
                                    data-hp="{{ $u->no_hp }}"
                                    data-desa="{{ $u->desa_id }}"
                                >
                                    Ubah
                                </button>

                                <button
                                    type="button"
                                    class="btn-mini outline btn-status"
                                    data-url="{{ route('admin.pengguna.status', $u) }}"
                                    data-nama="{{ $u->name }}"
                                    data-aktif="{{ $u->is_active ? 1 : 0 }}"
                                    @disabled($u->id === $me)
                                    @if ($u->id === $me)
                                        title="Akun Anda sendiri"
                                    @endif
                                >
                                    {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            {{ $q !== ''
                                ? 'Tidak ada Operator Desa yang cocok dengan pencarian.'
                                : 'Belum ada akun Operator Desa.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="pager">
        <span>
            Menampilkan {{ $daftar->firstItem() ?? 0 }}–{{ $daftar->lastItem() ?? 0 }}
            dari {{ $daftar->total() }} Operator Desa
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


{{-- ==========================================
     MODAL TAMBAH / UBAH OPERATOR DESA
========================================== --}}

<div class="modal-backdrop" id="modalForm" hidden>

    <div class="modal" role="dialog" aria-modal="true">

        <h2 id="formTitle">Tambah Operator Desa</h2>

        <p class="modal-sub" id="formSub">
            Lengkapi data Operator Desa yang akan diberi akses ke sistem.
        </p>

        <form
            method="POST"
            id="formUser"
            action="{{ route('admin.pengguna.store') }}"
        >
            @csrf

            <input
                type="hidden"
                name="_method"
                id="fMethod"
                value="PUT"
                disabled
            >

            <input
                type="hidden"
                name="_mode"
                id="fMode"
                value="{{ old('_mode', 'tambah') }}"
            >

            <input
                type="hidden"
                name="_id"
                id="fId"
                value="{{ old('_id') }}"
            >

            <input type="hidden" name="q" value="{{ $q }}">

            {{-- NAMA --}}
            <div class="field">
                <label for="fName">Nama lengkap</label>

                <input
                    id="fName"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                    class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                >

                @error('name')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div class="field">
                <label for="fEmail">Email</label>

                <input
                    id="fEmail"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@desa.go.id"
                    required
                    class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                >

                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            {{-- NOMOR HP --}}
            <div class="field">
                <label for="fHp">Nomor HP (opsional)</label>

                <input
                    id="fHp"
                    type="text"
                    name="no_hp"
                    value="{{ old('no_hp') }}"
                    placeholder="08xxxxxxxxxx"
                    class="{{ $errors->has('no_hp') ? 'is-invalid' : '' }}"
                >

                @error('no_hp')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            {{-- DESA --}}
            <div class="field">
                <label for="fDesa">Desa</label>

                <select
                    id="fDesa"
                    name="desa_id"
                    required
                    class="{{ $errors->has('desa_id') ? 'is-invalid' : '' }}"
                >
                    <option value="">Pilih desa...</option>

                    @foreach ($desas as $d)
                        <option
                            value="{{ $d->id }}"
                            @selected((string) old('desa_id') === (string) $d->id)
                        >
                            {{ $d->nama_desa }}
                            — {{ $d->kecamatan->nama_kecamatan ?? '-' }}
                        </option>
                    @endforeach
                </select>

                @error('desa_id')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            {{-- PASSWORD --}}
            <div class="field-row">

                <div class="field">
                    <label for="fPass" id="lblPass">Kata sandi</label>

                    <input
                        id="fPass"
                        type="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    >

                    @error('password')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="fPass2">Konfirmasi kata sandi</label>

                    <input
                        id="fPass2"
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi kata sandi"
                        autocomplete="new-password"
                    >
                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="modal-actions">
                <button type="submit" class="btn-primary">
                    Simpan
                </button>

                <button
                    type="button"
                    class="btn-secondary"
                    data-tutup="modalForm"
                >
                    Batal
                </button>
            </div>

        </form>
    </div>
</div>


{{-- ==========================================
     MODAL KONFIRMASI STATUS AKUN
========================================== --}}

<div class="modal-backdrop" id="modalStatus" hidden>

    <div class="modal modal-sm" role="dialog" aria-modal="true">

        <h2 id="stJudul">Nonaktifkan Operator?</h2>

        <p class="modal-sub" id="stTeks"></p>

        <form method="POST" id="formStatus" action="">
            @csrf
            @method('PATCH')

            <div class="modal-actions">

                <button
                    type="submit"
                    class="btn-danger"
                    id="stTombol"
                >
                    Nonaktifkan
                </button>

                <button
                    type="button"
                    class="btn-secondary"
                    data-tutup="modalStatus"
                >
                    Batal
                </button>

            </div>
        </form>
    </div>
</div>


{{-- JAVASCRIPT --}}
<script>
(function () {

    const $ = (id) => document.getElementById(id);

    const updateBase = @json(route('admin.pengguna.update', '__ID__'));
    const storeUrl = @json(route('admin.pengguna.store'));

    const reopen = @json(
        $reopen
            ? ['mode' => old('_mode'), 'id' => old('_id')]
            : null
    );

    const modalForm = $('modalForm');
    const modalStatus = $('modalStatus');
    const form = $('formUser');

    // MENUTUP MODAL
    const tutup = (el) => {
        el.hidden = true;
    };

    document.querySelectorAll('[data-tutup]').forEach(button => {
        button.addEventListener('click', () => {
            tutup($(button.dataset.tutup));
        });
    });

    [modalForm, modalStatus].forEach(modal => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                tutup(modal);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            tutup(modalForm);
            tutup(modalStatus);
        }
    });


    // MODE TAMBAH / UBAH
    function mode(tipe, id = '') {

        const ubah = tipe === 'ubah';

        $('fMode').value = ubah ? 'ubah' : 'tambah';
        $('fId').value = ubah ? id : '';

        $('fMethod').disabled = !ubah;

        form.action = ubah
            ? updateBase.replace('__ID__', id)
            : storeUrl;

        $('formTitle').textContent = ubah
            ? 'Ubah Operator Desa'
            : 'Tambah Operator Desa';

        $('formSub').textContent = ubah
            ? 'Perbarui data Operator Desa. Kosongkan kata sandi jika tidak ingin menggantinya.'
            : 'Lengkapi data Operator Desa yang akan diberi akses ke sistem.';

        $('lblPass').textContent = ubah
            ? 'Kata sandi baru (opsional)'
            : 'Kata sandi';

        $('fPass').required = !ubah;

        $('fPass2').required = false;
    }


    // MEMBERSIHKAN ERROR SEBELUM MODAL DIBUKA
    function bersihkan() {

        form.querySelectorAll('.error').forEach(element => {
            element.remove();
        });

        form.querySelectorAll('.is-invalid').forEach(element => {
            element.classList.remove('is-invalid');
        });
    }


    // TOMBOL TAMBAH OPERATOR
    $('btnTambah').addEventListener('click', () => {

        bersihkan();

        mode('tambah');

        [
            'fName',
            'fEmail',
            'fHp',
            'fPass',
            'fPass2'
        ].forEach(id => {
            $(id).value = '';
        });

        $('fDesa').value = '';

        modalForm.hidden = false;

        $('fName').focus();
    });


    // TOMBOL UBAH OPERATOR
    document.querySelectorAll('.btn-ubah').forEach(button => {

        button.addEventListener('click', () => {

            bersihkan();

            mode('ubah', button.dataset.id);

            $('fName').value = button.dataset.name;
            $('fEmail').value = button.dataset.email;
            $('fHp').value = button.dataset.hp || '';
            $('fDesa').value = button.dataset.desa || '';

            $('fPass').value = '';
            $('fPass2').value = '';

            modalForm.hidden = false;

            $('fName').focus();
        });

    });


    // TOMBOL AKTIF / NONAKTIF
    document.querySelectorAll('.btn-status').forEach(button => {

        button.addEventListener('click', () => {

            const aktif = button.dataset.aktif === '1';

            $('formStatus').action = button.dataset.url;

            $('stJudul').textContent = aktif
                ? 'Nonaktifkan Operator Desa?'
                : 'Aktifkan Operator Desa?';

            $('stTeks').textContent = aktif
                ? button.dataset.nama + ' tidak akan bisa login sampai diaktifkan kembali. Sesi yang sedang berjalan juga akan diakhiri.'
                : button.dataset.nama + ' akan dapat login kembali ke sistem.';

            const tombol = $('stTombol');

            tombol.textContent = aktif
                ? 'Nonaktifkan'
                : 'Aktifkan';

            tombol.className = aktif
                ? 'btn-danger'
                : 'btn-primary';

            modalStatus.hidden = false;
        });

    });


    // MEMBUKA KEMBALI FORM JIKA VALIDASI GAGAL
    if (reopen) {

        mode(reopen.mode, reopen.id);

        modalForm.hidden = false;
    }

})();
</script>

@endsection
