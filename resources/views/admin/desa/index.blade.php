@extends('layouts.admin')

@section('title', 'Data Desa')
@section('heading', 'Data Desa dan Kecamatan')
@section('subheading', 'Master data wilayah pemohon domain')

@section('content')

@php $reopen = $errors->any() && old('_mode'); @endphp

<div class="card">

    @if (session('sukses'))
        <div class="flash">{{ session('sukses') }}</div>
    @endif
    @if (session('galat'))
        <div class="alert-box">{{ session('galat') }}</div>
    @endif

    <div class="toolbar">
        <form method="GET" action="{{ route('admin.desa.index') }}" class="searchbox">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari desa atau kecamatan...">
        </form>
        <button type="button" class="btn-primary" id="btnTambah">+ Tambah Desa</button>
    </div>

    <div class="table-wrap">
        <table class="table stack">
            <thead>
                <tr>
                    <th>Kecamatan</th>
                    <th>Desa</th>
                    <th>Operator Desa</th>
                    <th>Penanggung Jawab</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $d)
                    @php $terpakai = $d->users_count > 0 || $d->permohonan_count > 0; @endphp
                    <tr>
                        <td data-label="Kecamatan">{{ $d->kecamatan->nama_kecamatan }}</td>
                        <td data-label="Desa">
                            <strong>{{ $d->nama_desa }}</strong>
                            @if ($d->kode_desa) <span class="sub">Kode {{ $d->kode_desa }}</span> @endif
                        </td>
                        <td data-label="Operator Desa">
                            @forelse ($d->users as $operator)
                                <div style="margin-bottom: 6px;">
                                    <strong>{{ $operator->name }}</strong>
                                    <span class="sub">{{ $operator->email }}</span>

                                    @if (!$operator->is_active)
                                        <span class="sub">Tidak aktif</span>
                                    @endif
                                </div>
                            @empty
                                <span class="sub">Belum ada operator</span>
                            @endforelse </td>

                        <td data-label="Penanggung Jawab">{{ $d->nama_kepala_desa ?: '-' }}</td>
                        <td data-label="Kontak">{{ $d->no_telepon ?: '-' }}</td>
                        <td data-label="Aksi">
                            <div class="row-actions">
                                <button type="button" class="btn-mini soft btn-ubah"
                                        data-id="{{ $d->id }}"
                                        data-kec="{{ $d->kecamatan_id }}"
                                        data-nama="{{ $d->nama_desa }}"
                                        data-kode="{{ $d->kode_desa }}"
                                        data-kepala="{{ $d->nama_kepala_desa }}"
                                        data-telp="{{ $d->no_telepon }}"
                                        data-email="{{ $d->email_resmi }}"
                                        data-alamat="{{ $d->alamat }}">Ubah</button>

                                <button type="button" class="btn-mini outline btn-hapus"
                                        data-url="{{ route('admin.desa.destroy', $d) }}"
                                        data-nama="{{ $d->nama_desa }}"
                                        @disabled($terpakai)
                                        @if ($terpakai) title="Sudah memiliki akun atau permohonan" @endif>Hapus</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">
                        {{ $q !== '' ? 'Tidak ada desa yang cocok dengan pencarian.' : 'Belum ada data desa.' }}
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pager">
        <span>Menampilkan {{ $daftar->firstItem() ?? 0 }}–{{ $daftar->lastItem() ?? 0 }} dari {{ $daftar->total() }} desa</span>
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
        <h2 id="formTitle">Tambah Desa</h2>
        <p class="modal-sub" id="formSub">Isi data desa yang akan menggunakan layanan permintaan domain.</p>

        <form method="POST" id="formDesa" action="{{ route('admin.desa.store') }}">
            @csrf
            <input type="hidden" name="_method" id="fMethod" value="PUT" disabled>
            <input type="hidden" name="_mode" id="fMode" value="{{ old('_mode', 'tambah') }}">
            <input type="hidden" name="_id" id="fId" value="{{ old('_id') }}">
            <input type="hidden" name="q" value="{{ $q }}">

            <div class="field">
                <label for="fKec">Kecamatan</label>
                <select id="fKec" name="kecamatan_id" required class="{{ $errors->has('kecamatan_id') ? 'is-invalid' : '' }}">
                    <option value="">Pilih kecamatan...</option>
                    @foreach ($kecamatans as $k)
                        <option value="{{ $k->id }}" @selected((string) old('kecamatan_id') === (string) $k->id)>{{ $k->nama_kecamatan }}</option>
                    @endforeach
                    <option value="baru" @selected(old('kecamatan_id') === 'baru')>+ Kecamatan baru...</option>
                </select>
                @error('kecamatan_id') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field" id="fKecBaruWrap" hidden>
                <label for="fKecBaru">Nama kecamatan baru</label>
                <input id="fKecBaru" type="text" name="kecamatan_baru" value="{{ old('kecamatan_baru') }}" placeholder="Nama kecamatan"
                       class="{{ $errors->has('kecamatan_baru') ? 'is-invalid' : '' }}">
                @error('kecamatan_baru') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="fNama">Nama desa</label>
                    <input id="fNama" type="text" name="nama_desa" value="{{ old('nama_desa') }}" placeholder="Nama desa" required
                           class="{{ $errors->has('nama_desa') ? 'is-invalid' : '' }}">
                    @error('nama_desa') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="fKode">Kode desa (opsional)</label>
                    <input id="fKode" type="text" name="kode_desa" value="{{ old('kode_desa') }}" placeholder="Kode desa">
                    @error('kode_desa') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="fKepala">Penanggung jawab (opsional)</label>
                    <input id="fKepala" type="text" name="nama_kepala_desa" value="{{ old('nama_kepala_desa') }}" placeholder="Nama kepala desa">
                    @error('nama_kepala_desa') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="fTelp">Kontak (opsional)</label>
                    <input id="fTelp" type="text" name="no_telepon" value="{{ old('no_telepon') }}" placeholder="08xxxxxxxxxx"
                           class="{{ $errors->has('no_telepon') ? 'is-invalid' : '' }}">
                    @error('no_telepon') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="field">
                <label for="fEmail">Email resmi desa (opsional)</label>
                <input id="fEmail" type="email" name="email_resmi" value="{{ old('email_resmi') }}" placeholder="desa@contoh.go.id"
                       class="{{ $errors->has('email_resmi') ? 'is-invalid' : '' }}">
                @error('email_resmi') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="fAlamat">Alamat kantor desa (opsional)</label>
                <textarea id="fAlamat" name="alamat" rows="3" placeholder="Alamat kantor desa">{{ old('alamat') }}</textarea>
                @error('alamat') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-primary">Simpan</button>
                <button type="button" class="btn-secondary" data-tutup="modalForm">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- ===== Modal Konfirmasi Hapus ===== --}}
<div class="modal-backdrop" id="modalHapus" hidden>
    <div class="modal modal-sm" role="dialog" aria-modal="true">
        <h2>Hapus Desa?</h2>
        <p class="modal-sub" id="hpTeks"></p>
        <form method="POST" id="formHapus" action="">
            @csrf
            @method('DELETE')
            <div class="modal-actions">
                <button type="submit" class="btn-danger">Hapus</button>
                <button type="button" class="btn-secondary" data-tutup="modalHapus">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    const $ = (id) => document.getElementById(id);
    const updateBase = @json(route('admin.desa.update', '__ID__'));
    const storeUrl   = @json(route('admin.desa.store'));
    const reopen     = @json($reopen ? ['mode' => old('_mode'), 'id' => old('_id')] : null);

    const modalForm = $('modalForm'), modalHapus = $('modalHapus');
    const form = $('formDesa');

    const tutup = (el) => { el.hidden = true; };
    document.querySelectorAll('[data-tutup]').forEach(b =>
        b.addEventListener('click', () => tutup($(b.dataset.tutup))));
    [modalForm, modalHapus].forEach(m =>
        m.addEventListener('click', (e) => { if (e.target === m) tutup(m); }));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') { tutup(modalForm); tutup(modalHapus); }
    });

    function aturKecamatan() {
        const baru = $('fKec').value === 'baru';
        $('fKecBaruWrap').hidden = !baru;
        $('fKecBaru').required = baru;
    }
    $('fKec').addEventListener('change', aturKecamatan);

    function mode(tipe, id) {
        const ubah = tipe === 'ubah';
        $('fMode').value = ubah ? 'ubah' : 'tambah';
        $('fId').value = ubah ? id : '';
        $('fMethod').disabled = !ubah;
        form.action = ubah ? updateBase.replace('__ID__', id) : storeUrl;
        $('formTitle').textContent = ubah ? 'Ubah Data Desa' : 'Tambah Desa';
        $('formSub').textContent = ubah
            ? 'Perbarui data desa yang dipilih.'
            : 'Isi data desa yang akan menggunakan layanan permintaan domain.';
    }

    function bersihkan() {
        form.querySelectorAll('.error').forEach(e => e.remove());
        form.querySelectorAll('.is-invalid').forEach(e => e.classList.remove('is-invalid'));
    }

    const isi = (nilai) => ({
        fKec: nilai.kec || '', fKecBaru: '', fNama: nilai.nama || '', fKode: nilai.kode || '',
        fKepala: nilai.kepala || '', fTelp: nilai.telp || '', fEmail: nilai.email || '', fAlamat: nilai.alamat || '',
    });

    function terapkan(nilai) {
        Object.entries(isi(nilai)).forEach(([id, v]) => { $(id).value = v; });
        aturKecamatan();
    }

    $('btnTambah').addEventListener('click', () => {
        bersihkan();
        mode('tambah');
        terapkan({});
        modalForm.hidden = false;
        $('fKec').focus();
    });

    document.querySelectorAll('.btn-ubah').forEach(b => b.addEventListener('click', () => {
        bersihkan();
        mode('ubah', b.dataset.id);
        terapkan(b.dataset);
        modalForm.hidden = false;
        $('fNama').focus();
    }));

    document.querySelectorAll('.btn-hapus').forEach(b => b.addEventListener('click', () => {
        $('formHapus').action = b.dataset.url;
        $('hpTeks').textContent = 'Data desa ' + b.dataset.nama + ' akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.';
        modalHapus.hidden = false;
    }));

    // Buka kembali formulir bila validasi gagal
    if (reopen) {
        mode(reopen.mode, reopen.id);
        aturKecamatan();
        modalForm.hidden = false;
    }
})();
</script>

@endsection