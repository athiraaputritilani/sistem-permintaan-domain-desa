
@extends('layouts.admin')

@section('title', 'Verifikasi Permohonan')
@section('heading', 'Verifikasi Permohonan')
@section('subheading', 'Periksa data dan berkas sebelum menetapkan keputusan')

@section('content')

<style>
    /* ==============================
       DETAIL PERMOHONAN
    ============================== */

    .verif-head {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .verif-head strong {
        font-size: 17px;
        color: #17233c;
    }

    .surat-alert {
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 11px;
        font-size: 13px;
        border: 1px solid #dce6f5;
        background: #f3f6ff;
        color: #435477;
    }

    .surat-card {
        /* Surat berada setelah kartu Keputusan dan memakai lebar penuh grid. */
        grid-column: 1 / -1;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;

        background: #fff;
        border: 1px solid #e1e7f0;
        border-radius: 18px;
        padding: 26px;
        margin-top: 0;
        box-shadow: 0 8px 25px rgba(30, 41, 59, .045);
    }

    .surat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 23px;
    }

    .surat-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .surat-icon {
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

    .surat-heading h2 {
        font-size: 19px;
        font-weight: 700;
        color: #17233c;
        margin: 0 0 4px;
    }

    .surat-heading p {
        color: #71809a;
        font-size: 12px;
        margin: 0;
    }

    .surat-status {
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .surat-status::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .surat-status.draft {
        color: #b76b00;
        background: #fff3df;
    }

    .surat-status.terbit {
        color: #087e59;
        background: #e2f8ef;
    }

    .surat-info {
        background: #f7f8fc;
        border: 1px solid #edf0f6;
        border-radius: 13px;
        padding: 16px 18px;
        margin-bottom: 27px;
    }

    .surat-info-label {
        color: #5145e8;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .8px;
        margin-bottom: 7px;
    }

    .surat-info-domain {
        font-size: 16px;
        font-weight: 700;
        color: #17233c;
        margin-bottom: 4px;
    }

    .surat-info-desa {
        font-size: 12px;
        color: #71809a;
    }

    .surat-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #25334d;
        margin-bottom: 17px;
    }

    .surat-section-number {
        width: 30px;
        height: 30px;
        background: #eeecff;
        color: #5145e8;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
    }

    .surat-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 19px;
    }

    .surat-field {
        min-width: 0;
    }

    .surat-field.full {
        grid-column: 1 / -1;
    }

    .surat-field label {
        display: block;
        color: #475873;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .surat-required {
        color: #e05252;
    }

    .surat-field input,
    .surat-field textarea {
        display: block;
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #dce3ee;
        background: #fff;
        border-radius: 10px;
        padding: 12px 14px;
        color: #25334d;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .surat-field input {
        min-height: 44px;
    }

    .surat-field textarea {
        min-height: 95px;
        resize: vertical;
    }

    .surat-field input:focus,
    .surat-field textarea:focus {
        border-color: #6659ed;
        box-shadow: 0 0 0 3px rgba(81, 69, 232, .10);
    }

    .surat-field input::placeholder,
    .surat-field textarea::placeholder {
        color: #a1acc0;
    }

    .surat-error {
        display: block;
        color: #dc4444;
        font-size: 12px;
        margin-top: 6px;
    }

    .surat-divider {
        border: 0;
        border-top: 1px solid #edf0f5;
        margin: 25px 0;
    }

    .surat-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 16px;
        background: #f3f4ff;
        border: 1px solid #e5e3ff;
        border-radius: 11px;
        color: #5550a3;
        font-size: 12px;
        line-height: 1.6;
        margin-top: 23px;
    }

    .surat-note-icon {
        width: 21px;
        height: 21px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #5145e8;
        color: #fff;
        font-weight: 700;
        font-size: 12px;
    }

    .surat-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 24px;
    }

    .surat-actions-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .surat-btn {
        border: none;
        border-radius: 10px;
        padding: 12px 19px;
        font-size: 12px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: .2s ease;
    }

    .surat-btn-save {
        background: #5145e8;
        color: #fff;
    }

    .surat-btn-save:hover {
        background: #4035cb;
        transform: translateY(-1px);
    }

    .surat-btn-publish {
        background: #16a675;
        color: #fff;
    }

    .surat-btn-publish:hover {
        background: #10865e;
        transform: translateY(-1px);
    }

    .surat-btn-view {
        background: #eeecff;
        color: #5145e8;
    }

    .surat-btn-view:hover {
        background: #e2dfff;
    }

    .surat-hint {
        font-size: 11px;
        color: #8792a8;
    }

    .surat-published {
        background: #f1fbf6;
        border: 1px solid #d9f0e4;
        border-radius: 12px;
        padding: 16px;
        color: #315b49;
        margin-bottom: 24px;
        font-size: 13px;
        line-height: 1.6;
    }

    .surat-published strong {
        color: #087e59;
    }

    .surat-readonly {
        background: #f7f8fc;
        border: 1px solid #e6eaf1;
        padding: 12px 14px;
        border-radius: 10px;
        font-size: 13px;
        color: #33415c;
        min-height: 20px;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    @media (max-width: 650px) {
        .surat-card {
            grid-column: 1 / -1;
            padding: 18px;
        }

        .surat-form-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .surat-field.full {
            grid-column: auto;
        }

        .surat-actions,
        .surat-actions-right {
            flex-direction: column;
            align-items: stretch;
        }

        .surat-btn {
            width: 100%;
            box-sizing: border-box;
        }

        .surat-hint {
            text-align: center;
        }
    }

    /* =====================================
       MODAL PREVIEW BERKAS PERSYARATAN
    ===================================== */

    .dokumen-modal {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(12, 30, 48, .72);
        backdrop-filter: blur(4px);
    }

    .dokumen-modal[hidden] {
        display: none !important;
    }

    .dokumen-modal-content {
        width: 100%;
        max-width: 1050px;
        height: 88vh;
        max-height: 850px;
        display: flex;
        flex-direction: column;
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .25);
        animation: dokumenMasuk .2s ease;
    }

    .dokumen-modal-header {
        min-height: 60px;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-bottom: 1px solid #e5eaf0;
        background: #fff;
    }

    .dokumen-modal-title {
        min-width: 0;
        font-size: 14px;
        font-weight: 700;
        color: #19344d;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dokumen-modal-close {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border: none;
        border-radius: 9px;
        background: #edf3f8;
        color: #245c91;
        font-size: 23px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: .2s;
    }

    .dokumen-modal-close:hover {
        background: #245c91;
        color: #fff;
    }

    .dokumen-modal-body {
        flex: 1;
        min-height: 0;
        background: #e9eef4;
    }

    .dokumen-modal-frame {
        width: 100%;
        height: 100%;
        display: block;
        border: none;
        background: #fff;
    }

    @keyframes dokumenMasuk {
        from {
            opacity: 0;
            transform: translateY(12px) scale(.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @media (max-width: 650px) {
        .dokumen-modal {
            padding: 8px;
        }

        .dokumen-modal-content {
            height: 94vh;
            border-radius: 12px;
        }

        .dokumen-modal-header {
            padding: 10px 13px;
        }
    }

</style>


{{-- PESAN NOTIFIKASI --}}
@if (session('sukses'))
    <div class="alert-box">
        {{ session('sukses') }}
    </div>
@endif

@if (session('success'))
    <div class="alert-box">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert-box">
        {{ session('error') }}
    </div>
@endif


{{-- HEADER DETAIL PERMOHONAN --}}
<div class="verif-head">

    <a href="{{ route('admin.permohonan.index') }}" class="btn-back">
        Kembali
    </a>

    <strong>{{ $p->nama_domain_diajukan }}</strong>

    <span class="badge {{ $meta['color'] }}">
        <b></b>{{ $meta['label'] }}
    </span>

</div>


{{-- DATA PEMOHON DAN BERKAS --}}
<div class="detail-grid">

    {{-- DATA PEMOHON --}}
    <div class="card">

        <div class="card-head">
            <h2>Data Pemohon</h2>
        </div>

        <dl class="kv">

            <div>
                <dt>Desa / Kecamatan</dt>
                <dd>
                    {{ $p->desa?->nama_desa ?? $p->nama_desa ?? '-' }}
                    /
                    {{ $p->desa?->kecamatan?->nama_kecamatan ?? '-' }}
                </dd>
            </div>

            <div>
                <dt>Penanggung jawab</dt>
                <dd>{{ $p->nama_penanggung_jawab }}</dd>
            </div>

            <div>
                <dt>Kontak</dt>
                <dd>{{ $p->kontak_penanggung_jawab }}</dd>
            </div>

            <div>
                <dt>Nama domain</dt>
                <dd>{{ $p->nama_domain_diajukan }}</dd>
            </div>

            <div>
                <dt>Tanggal pengajuan</dt>
                <dd>
                    {{ $p->tanggal_pengajuan?->format('d/m/Y') ?? '-' }}
                </dd>
            </div>

            <div>
                <dt>Nomor permohonan</dt>
                <dd>{{ $p->nomor_permohonan }}</dd>
            </div>

        </dl>

    </div>


    
{{-- BERKAS PERSYARATAN --}}
<div class="card">

    <div class="card-head">
        <h2>Berkas Persyaratan</h2>
    </div>

    <ul class="files">

        @forelse ($p->dokumen as $d)

            <li>
                <span class="file-dot"></span>

                <span class="file-name">
                    {{ $d->nama_file_asli }}
                </span>

                <button
                    type="button"
                    class="btn-soft btn-preview-dokumen"
                    data-url="{{ route('admin.permohonan.dokumen.lihat', [
                        'id' => $p->id,
                        'dokumenId' => $d->id
                    ]) }}"
                    data-name="{{ $d->nama_file_asli }}"
                >
                    Lihat
                </button>
            </li>

        @empty

            <li class="muted">
                Belum ada berkas yang diunggah.
            </li>

        @endforelse

    </ul>

</div>



{{-- KEPUTUSAN ADMIN --}}
<div class="card">

    <div class="card-head">
        <h2>Keputusan</h2>
    </div>

    @if ($bisaDiputuskan)

        <form method="POST"
              action="{{ route('admin.permohonan.keputusan', $p->id) }}">

            @csrf

            <label for="keterangan" class="label">
                Keterangan / alasan
                (wajib diisi jika ditolak atau perlu revisi)
            </label>

            <textarea
                id="keterangan"
                name="keterangan"
                rows="4"
                placeholder="Tulis keterangan di sini..."
                class="{{ $errors->has('keterangan') ? 'is-invalid' : '' }}"
            >{{ old('keterangan') }}</textarea>

            @error('keterangan')
                <span class="error">{{ $message }}</span>
            @enderror

            @error('aksi')
                <span class="error">{{ $message }}</span>
            @enderror

            @error('permohonan')
                <span class="error">{{ $message }}</span>
            @enderror

            <div class="decision-actions">

                <button type="submit"
                        name="aksi"
                        value="setujui"
                        class="btn-act green">
                    Setujui
                </button>

                <button type="submit"
                        name="aksi"
                        value="revisi"
                        class="btn-act amber">
                    Minta Revisi
                </button>

                <button type="submit"
                        name="aksi"
                        value="tolak"
                        class="btn-act red">
                    Tolak
                </button>

            </div>

        </form>

    @else

        <p class="muted">

            Permohonan ini berstatus
            <strong>{{ $meta['label'] }}</strong>,
            sehingga tidak dapat diputuskan lagi dari halaman ini.

            @if ($p->alasan_keputusan)
                <br><br>
                <strong>Keterangan petugas:</strong>
                {{ $p->alasan_keputusan }}
            @endif

        </p>

    @endif

</div>


{{-- ==================================================
     SURAT TINDAK LANJUT
================================================== --}}

@if (in_array($p->status, ['disetujui', 'selesai']) && $surat)

    <div class="surat-card">

        {{-- HEADER SURAT --}}
        <div class="surat-header">

            <div class="surat-heading">

                <div class="surat-icon">
                    <span>▤</span>
                </div>

                <div>
                    <h2>Surat Tindak Lanjut</h2>
                    <p>Pengelolaan dokumen penerbitan domain desa</p>
                </div>

            </div>

            <span class="surat-status {{ $surat->status === 'terbit' ? 'terbit' : 'draft' }}">
                {{ $surat->status === 'terbit' ? 'Sudah Diterbitkan' : 'Draft Surat' }}
            </span>

        </div>


        {{-- INFORMASI PERMOHONAN --}}
        <div class="surat-info">

            <div class="surat-info-label">
                INFORMASI PERMOHONAN
            </div>

            <div class="surat-info-domain">
                {{ $p->nama_domain_diajukan }}
            </div>

            <div class="surat-info-desa">
                {{ $p->desa?->nama_desa ?? '-' }}
                ·
                {{ $p->desa?->kecamatan?->nama_kecamatan ?? '-' }}
            </div>

        </div>


        {{-- FORM DRAFT --}}
        @if ($surat->status === 'draft')

            <form method="POST"
                  action="{{ route('admin.surat-tindak-lanjut.update', $surat->id) }}">

                @csrf
                @method('PUT')


                {{-- BAGIAN 1 --}}
                <div class="surat-section-title">
                    <span class="surat-section-number">01</span>
                    Informasi Surat Resmi
                </div>

                <div class="surat-form-grid">

                    <div class="surat-field">

                        <label for="nomor_surat">
                            Nomor Surat Resmi
                            <span class="surat-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="nomor_surat"
                            name="nomor_surat"
                            value="{{ old('nomor_surat', $surat->nomor_surat) }}"
                            placeholder="Contoh: 800/123/DISKOMINFO/2026"
                            required
                        >

                        @error('nomor_surat')
                            <span class="surat-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <div class="surat-field">

                        <label for="tanggal_surat">
                            Tanggal Surat
                            <span class="surat-required">*</span>
                        </label>

                        <input
                            type="date"
                            id="tanggal_surat"
                            name="tanggal_surat"
                            value="{{ old('tanggal_surat', $surat->tanggal_surat?->format('Y-m-d')) }}"
                            required
                        >

                        @error('tanggal_surat')
                            <span class="surat-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <div class="surat-field full">

                        <label for="tujuan_surat">
                            Tujuan Surat
                            <span class="surat-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="tujuan_surat"
                            name="tujuan_surat"
                            value="{{ old('tujuan_surat', $surat->tujuan_surat) }}"
                            placeholder="Contoh: Yth. Camat Peranap"
                            required
                        >

                        @error('tujuan_surat')
                            <span class="surat-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <div class="surat-field full">

                        <label for="alamat_tujuan">
                            Alamat Tujuan
                        </label>

                        <textarea
                            id="alamat_tujuan"
                            name="alamat_tujuan"
                            placeholder="Masukkan alamat lengkap tujuan surat..."
                        >{{ old('alamat_tujuan', $surat->alamat_tujuan) }}</textarea>

                        @error('alamat_tujuan')
                            <span class="surat-error">{{ $message }}</span>
                        @enderror

                    </div>

                </div>


                <hr class="surat-divider">


                {{-- BAGIAN 2 --}}
                <div class="surat-section-title">
                    <span class="surat-section-number">02</span>
                    Referensi Surat Camat
                </div>

                <div class="surat-form-grid">

                    <div class="surat-field">

                        <label for="nomor_surat_referensi">
                            Nomor Surat Referensi
                        </label>

                        <input
                            type="text"
                            id="nomor_surat_referensi"
                            name="nomor_surat_referensi"
                            value="{{ old('nomor_surat_referensi', $surat->nomor_surat_referensi) }}"
                            placeholder="Masukkan nomor surat referensi"
                        >

                        @error('nomor_surat_referensi')
                            <span class="surat-error">{{ $message }}</span>
                        @enderror

                    </div>


                    <div class="surat-field">

                        <label for="tanggal_surat_referensi">
                            Tanggal Surat Referensi
                        </label>

                        <input
                            type="date"
                            id="tanggal_surat_referensi"
                            name="tanggal_surat_referensi"
                            value="{{ old('tanggal_surat_referensi', $surat->tanggal_surat_referensi?->format('Y-m-d')) }}"
                        >

                        @error('tanggal_surat_referensi')
                            <span class="surat-error">{{ $message }}</span>
                        @enderror

                    </div>

                </div>


                <hr class="surat-divider">


                {{-- BAGIAN 3 --}}
                <div class="surat-section-title">
                    <span class="surat-section-number">03</span>
                    Konfigurasi Domain
                </div>

                <div class="surat-form-grid">

                    <div class="surat-field full">

                        <label for="nameserver">
                            Nameserver Domain
                            <span class="surat-required">*</span>
                        </label>

                        <textarea
                            id="nameserver"
                            name="nameserver"
                            placeholder="Masukkan nameserver, satu nameserver per baris..."
                            required
                        >{{ old('nameserver', $surat->nameserver ?? $surat->domain?->nameserver) }}</textarea>

                        @error('nameserver')
                            <span class="surat-error">{{ $message }}</span>
                        @enderror

                    </div>

                </div>


                {{-- INFORMASI --}}
                <div class="surat-note">

                    <span class="surat-note-icon">i</span>

                    <div>
                        <strong>Informasi penerbitan</strong><br>

                        Pastikan nomor surat resmi, tanggal, tujuan,
                        dan konfigurasi domain sudah benar.
                        Surat baru dianggap resmi setelah Admin
                        menekan tombol Terbitkan Surat.
                    </div>

                </div>


                {{-- SIMPAN DRAFT --}}
                <div class="surat-actions">

                    <span class="surat-hint">
                        Simpan perubahan sebelum menerbitkan surat.
                    </span>

                    <button type="submit"
                            class="surat-btn surat-btn-save">
                        Simpan Draft Surat
                    </button>

                </div>

            </form>


            <hr class="surat-divider">


            {{-- TERBITKAN SURAT --}}
            <form method="POST"
                  action="{{ route('admin.surat-tindak-lanjut.terbitkan', $surat->id) }}"
                  onsubmit="return confirm('Pastikan semua informasi surat sudah benar. Terbitkan surat resmi sekarang?')">

                @csrf

                <div class="surat-actions" style="margin-top: 0;">

                    <span class="surat-hint">
                        Pastikan draft sudah disimpan dan diperiksa.
                    </span>

                    <button type="submit"
                            class="surat-btn surat-btn-publish">
                        Terbitkan Surat Resmi
                    </button>

                </div>

            </form>


        @else

            {{-- SURAT SUDAH TERBIT --}}
            <div class="surat-published">
                <strong>Surat berhasil diterbitkan.</strong>
                <div>
                    Surat ini telah diterbitkan oleh Admin.
                    Data surat tidak dapat diubah melalui formulir draft.
                </div>
            </div>


            <div class="surat-section-title">
                <span class="surat-section-number">01</span>
                Informasi Surat Resmi
            </div>

            <div class="surat-form-grid">

                <div class="surat-field">
                    <label>Nomor Surat</label>
                    <div class="surat-readonly">
                        {{ $surat->nomor_surat ?? '-' }}
                    </div>
                </div>

                <div class="surat-field">
                    <label>Tanggal Surat</label>
                    <div class="surat-readonly">
                        {{ $surat->tanggal_surat?->format('d/m/Y') ?? '-' }}
                    </div>
                </div>

                <div class="surat-field full">
                    <label>Tujuan Surat</label>
                    <div class="surat-readonly">
                        {{ $surat->tujuan_surat ?? '-' }}
                    </div>
                </div>

                <div class="surat-field full">
                    <label>Alamat Tujuan</label>
                    <div class="surat-readonly">
                        {{ $surat->alamat_tujuan ?? '-' }}
                    </div>
                </div>

            </div>


            <hr class="surat-divider">


            <div class="surat-section-title">
                <span class="surat-section-number">02</span>
                Referensi Surat Camat
            </div>

            <div class="surat-form-grid">

                <div class="surat-field">
                    <label>Nomor Surat Referensi</label>
                    <div class="surat-readonly">
                        {{ $surat->nomor_surat_referensi ?? '-' }}
                    </div>
                </div>

                <div class="surat-field">
                    <label>Tanggal Surat Referensi</label>
                    <div class="surat-readonly">
                        {{ $surat->tanggal_surat_referensi?->format('d/m/Y') ?? '-' }}
                    </div>
                </div>

            </div>


            <hr class="surat-divider">


            <div class="surat-section-title">
                <span class="surat-section-number">03</span>
                Konfigurasi Domain
            </div>

            <div class="surat-field">
                <label>Nameserver Domain</label>
                <div class="surat-readonly">{{ $surat->nameserver ?? '-' }}</div>
            </div>


            <div class="surat-actions">

                <span class="surat-hint">
                    Surat telah diterbitkan.
                </span>

                <a href="{{ route('surat-tindak-lanjut.akses', $surat->id) }}"
                   class="surat-btn surat-btn-view">
                    Lihat Surat
                </a>

            </div>

        @endif

    </div>


@elseif (in_array($p->status, ['disetujui', 'selesai']) && !$surat)

    <div class="surat-card">

        <div class="surat-header">
            <div class="surat-heading">
                <div class="surat-icon">▤</div>

                <div>
                    <h2>Surat Tindak Lanjut</h2>
                    <p>Dokumen penerbitan domain desa</p>
                </div>
            </div>

            <span class="surat-status draft">
                Draft belum tersedia
            </span>
        </div>

        <div class="surat-alert">
            Permohonan sudah disetujui, tetapi data draft surat belum tersedia.
            Periksa kembali data domain dan relasi surat pada database.
        </div>

    </div>

@endif


{{-- =====================================
     MODAL PREVIEW BERKAS PERSYARATAN
===================================== --}}

<div
    class="dokumen-modal"
    id="modalDokumen"
    hidden
    aria-hidden="true"
>
    <div
        class="dokumen-modal-content"
        role="dialog"
        aria-modal="true"
        aria-labelledby="judulDokumen"
    >
        <div class="dokumen-modal-header">
            <div class="dokumen-modal-title" id="judulDokumen">
                Preview Dokumen
            </div>

            <button
                type="button"
                class="dokumen-modal-close"
                id="tutupDokumen"
                aria-label="Tutup preview dokumen"
            >
                &times;
            </button>
        </div>

        <div class="dokumen-modal-body">
            <iframe
                id="frameDokumen"
                class="dokumen-modal-frame"
                src="about:blank"
                title="Preview Berkas Persyaratan"
            ></iframe>
        </div>
    </div>
</div>

<script>
(function () {
    // Delegasi event supaya tombol tetap berfungsi meskipun script
    // dijalankan setelah DOMContentLoaded.
    const modal = document.getElementById('modalDokumen');
    const frame = document.getElementById('frameDokumen');
    const judul = document.getElementById('judulDokumen');
    const tombolTutup = document.getElementById('tutupDokumen');

    if (!modal || !frame || !judul || !tombolTutup) {
        console.error('Elemen modal preview dokumen tidak ditemukan.');
        return;
    }

    function bukaModal(url, nama) {
        if (!url) {
            console.error('URL dokumen tidak ditemukan.');
            return;
        }

        judul.textContent = nama || 'Preview Dokumen';
        modal.hidden = false;
        modal.removeAttribute('hidden');
        modal.setAttribute('aria-hidden', 'false');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';

        // Muat dokumen setelah modal ditampilkan.
        frame.src = url;
        tombolTutup.focus();
    }

    function tutupModal() {
        modal.hidden = true;
        modal.setAttribute('hidden', '');
        modal.setAttribute('aria-hidden', 'true');
        modal.style.display = 'none';
        frame.src = 'about:blank';
        document.body.style.overflow = '';
    }

    // Event delegation: tangani klik tombol Lihat dari daftar berkas.
    document.addEventListener('click', function (event) {
        const tombol = event.target.closest('.btn-preview-dokumen');
        if (tombol) {
            event.preventDefault();
            bukaModal(tombol.getAttribute('data-url'), tombol.getAttribute('data-name'));
            return;
        }

        if (event.target === tombolTutup) {
            event.preventDefault();
            tutupModal();
            return;
        }

        if (event.target === modal) {
            tutupModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !modal.hidden) {
            tutupModal();
        }
    });
})();
</script>

@endsection
