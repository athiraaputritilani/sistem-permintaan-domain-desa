
@extends('layouts.admin')

@section('title', 'Detail Surat Tindak Lanjut')

@section('heading', 'Detail Surat Tindak Lanjut')

@section('subheading', 'Periksa dan lengkapi data surat sebelum diterbitkan.')

@section('content')

<style>
    .stl-wrapper {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .stl-card {
        background: #fff;
        border: 1px solid #e1e7f0;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 8px 25px rgba(30, 41, 59, .045);
    }

    .stl-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 16px;
        border-radius: 11px;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .stl-alert.success {
        color: #087e59;
        background: #eaf8f1;
        border: 1px solid #cceedd;
    }

    .stl-alert.error {
        color: #c43e4b;
        background: #fff0f1;
        border: 1px solid #ffd5d9;
    }

    .stl-alert-icon {
        font-weight: 800;
        flex-shrink: 0;
    }

    .stl-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .stl-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .stl-icon {
        width: 47px;
        height: 47px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eeecff;
        color: #5145e8;
        border-radius: 13px;
        font-size: 22px;
        flex-shrink: 0;
    }

    .stl-heading h2 {
        margin: 0 0 5px;
        color: #17233c;
        font-size: 19px;
        font-weight: 700;
    }

    .stl-heading p {
        margin: 0;
        color: #71809a;
        font-size: 12px;
    }

    .stl-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .stl-badge::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .stl-badge.draft {
        background: #fff3df;
        color: #b76b00;
    }

    .stl-badge.terbit {
        background: #e2f8ef;
        color: #087e59;
    }

    .stl-info-box {
        background: #f7f8fc;
        border: 1px solid #edf0f6;
        border-radius: 13px;
        padding: 18px;
    }

    .stl-info-title {
        color: #5145e8;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .8px;
        margin-bottom: 14px;
    }

    .stl-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 19px 25px;
    }

    .stl-info-item label {
        display: block;
        font-size: 12px;
        color: #71809a;
        margin-bottom: 5px;
    }

    .stl-info-item p {
        color: #25334d;
        font-size: 14px;
        font-weight: 600;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .stl-section {
        margin-top: 27px;
    }

    .stl-section:first-child {
        margin-top: 0;
    }

    .stl-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 18px;
    }

    .stl-section-number {
        width: 31px;
        height: 31px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eeecff;
        color: #5145e8;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .stl-section-heading h3 {
        color: #25334d;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .stl-section-heading p {
        color: #8a96aa;
        font-size: 11px;
        margin: 3px 0 0;
    }

    .stl-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 20px;
    }

    .stl-field {
        min-width: 0;
    }

    .stl-field.full {
        grid-column: 1 / -1;
    }

    .stl-field label {
        display: block;
        color: #475873;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .stl-required {
        color: #e05252;
    }

    .stl-field input,
    .stl-field textarea {
        width: 100%;
        box-sizing: border-box;
        display: block;
        padding: 12px 14px;
        border: 1px solid #dce3ee;
        background: #fff;
        border-radius: 10px;
        color: #25334d;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: .2s ease;
    }

    .stl-field input {
        min-height: 45px;
    }

    .stl-field textarea {
        min-height: 100px;
        resize: vertical;
    }

    .stl-field input:focus,
    .stl-field textarea:focus {
        border-color: #6659ed;
        box-shadow: 0 0 0 3px rgba(81, 69, 232, .10);
    }

    .stl-field input::placeholder,
    .stl-field textarea::placeholder {
        color: #a1acc0;
    }

    .stl-error {
        display: block;
        color: #dc4444;
        font-size: 11px;
        margin-top: 6px;
    }

    .stl-divider {
        border: 0;
        border-top: 1px solid #edf0f5;
        margin: 26px 0;
    }

    .stl-note {
        display: flex;
        gap: 11px;
        align-items: flex-start;
        background: #f3f4ff;
        border: 1px solid #e5e3ff;
        border-radius: 11px;
        padding: 14px 16px;
        color: #5550a3;
        font-size: 12px;
        line-height: 1.6;
        margin-top: 25px;
    }

    .stl-note-icon {
        width: 21px;
        height: 21px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        background: #5145e8;
        color: #fff;
        font-weight: 800;
    }

    .stl-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 24px;
    }

    .stl-actions-right {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .stl-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 19px;
        border: 0;
        border-radius: 10px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .stl-btn-primary {
        background: #5145e8;
        color: #fff;
    }

    .stl-btn-primary:hover {
        background: #4035cb;
        transform: translateY(-1px);
    }

    .stl-btn-success {
        background: #16a675;
        color: #fff;
    }

    .stl-btn-success:hover {
        background: #10865e;
        transform: translateY(-1px);
    }

    .stl-btn-light {
        background: #eeecff;
        color: #5145e8;
    }

    .stl-btn-light:hover {
        background: #e2dfff;
    }

    .stl-hint {
        color: #8792a8;
        font-size: 11px;
    }

    .stl-readonly {
        background: #f7f8fc;
        border: 1px solid #e6eaf1;
        border-radius: 10px;
        padding: 13px 14px;
        color: #33415c;
        font-size: 13px;
        min-height: 19px;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    .stl-published {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        padding: 16px;
        border: 1px solid #d9f0e4;
        border-radius: 12px;
        background: #f1fbf6;
        color: #315b49;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    .stl-published strong {
        display: block;
        color: #087e59;
        margin-bottom: 3px;
    }

    @media (max-width: 650px) {
        .stl-card {
            padding: 18px;
        }

        .stl-info-grid,
        .stl-form-grid {
            grid-template-columns: 1fr;
        }

        .stl-field.full {
            grid-column: auto;
        }

        .stl-actions,
        .stl-actions-right {
            flex-direction: column;
            align-items: stretch;
        }

        .stl-btn {
            width: 100%;
        }

        .stl-hint {
            text-align: center;
        }
    }

    /* POPUP PREVIEW SURAT ADMIN */
    .stl-preview-overlay[hidden] {
        display: none !important;
    }

    .stl-preview-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .72);
        backdrop-filter: blur(3px);
    }

    .stl-preview-modal {
        width: min(1250px, 100%);
        height: min(94vh, 950px);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .28);
    }

    .stl-preview-header {
        min-height: 64px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 10px 20px;
        border-bottom: 1px solid #e5eaf1;
        background: #fff;
    }

    .stl-preview-title {
        min-width: 0;
        color: #25334d;
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .stl-preview-tools {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-shrink: 0;
    }

    .stl-preview-download,
    .stl-preview-close {
        min-height: 38px;
        border: 0;
        border-radius: 9px;
        cursor: pointer;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
    }

    .stl-preview-download {
        padding: 0 14px;
        color: #fff;
        background: #245c91;
    }

    .stl-preview-download:hover {
        background: #174d7b;
    }

    .stl-preview-close {
        width: 38px;
        color: #475569;
        background: #eef2f7;
        font-size: 22px;
        line-height: 1;
    }

    .stl-preview-close:hover {
        color: #b42318;
        background: #fee4e2;
    }

    .stl-preview-body {
        position: relative;
        flex: 1;
        min-height: 0;
        background: #e9eef4;
    }

    .stl-preview-frame {
        display: block;
        width: 100%;
        height: 100%;
        border: 0;
        background: #e9eef4;
    }

    .stl-preview-loading {
        position: absolute;
        inset: 0;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        background: #e9eef4;
        font-size: 13px;
        pointer-events: none;
    }

    .stl-preview-loading.is-hidden {
        display: none;
    }

    @media (max-width: 650px) {
        .stl-preview-overlay {
            padding: 0;
        }

        .stl-preview-modal {
            width: 100%;
            height: 100vh;
            border-radius: 0;
        }

        .stl-preview-header {
            padding: 10px 12px;
        }

        .stl-preview-download {
            padding: 0 9px;
            font-size: 11px;
        }
    }

</style>


@php
    $desa = $surat->permohonan?->desa;
    $domain = $surat->domain;
    $isDraft = $surat->status === 'draft';
@endphp


<div class="stl-wrapper">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="stl-alert success">
            <span class="stl-alert-icon">✓</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="stl-alert error">
            <span class="stl-alert-icon">!</span>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="stl-alert error">
            <span class="stl-alert-icon">!</span>
            <div>
                <strong>Periksa kembali data yang kamu masukkan.</strong>
                <ul style="margin:6px 0 0;padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif


    {{-- INFORMASI PERMOHONAN --}}
    <div class="stl-card">

        <div class="stl-header">

            <div class="stl-heading">
                <div class="stl-icon">▤</div>

                <div>
                    <h2>Informasi Permohonan</h2>
                    <p>Data permohonan dan domain yang berkaitan dengan surat.</p>
                </div>
            </div>

            <span class="stl-badge {{ $isDraft ? 'draft' : 'terbit' }}">
                {{ $isDraft ? 'Draft' : 'Terbit' }}
            </span>

        </div>

        <div class="stl-info-box">

            <div class="stl-info-title">
                DATA PERMOHONAN DOMAIN
            </div>

            <div class="stl-info-grid">

                <div class="stl-info-item">
                    <label>Nomor Permohonan</label>
                    <p>{{ $surat->permohonan?->nomor_permohonan ?? '-' }}</p>
                </div>

                <div class="stl-info-item">
                    <label>Nama Desa</label>
                    <p>{{ $desa?->nama_desa ?? '-' }}</p>
                </div>

                <div class="stl-info-item">
                    <label>Kecamatan</label>
                    <p>{{ $desa?->kecamatan?->nama_kecamatan ?? '-' }}</p>
                </div>

                <div class="stl-info-item">
                    <label>Nama Domain</label>
                    <p>{{ $domain?->nama_domain ?? $surat->permohonan?->nama_domain_diajukan ?? '-' }}</p>
                </div>

            </div>

        </div>

    </div>


    {{-- DATA SURAT --}}
    <div class="stl-card">

        <div class="stl-header">

            <div class="stl-heading">
                <div class="stl-icon">✉</div>

                <div>
                    <h2>Data Surat Tindak Lanjut</h2>
                    <p>Lengkapi informasi untuk membuat surat resmi Diskominfo.</p>
                </div>
            </div>

            <span class="stl-badge {{ $isDraft ? 'draft' : 'terbit' }}">
                {{ $isDraft ? 'Belum Diterbitkan' : 'Sudah Diterbitkan' }}
            </span>

        </div>


        @if($isDraft)

            {{-- FORM SIMPAN DRAFT --}}
            <form method="POST"
                  action="{{ route('admin.surat-tindak-lanjut.update', $surat->id) }}">

                @csrf
                @method('PUT')


                {{-- INFORMASI SURAT RESMI --}}
                <div class="stl-section">

                    <div class="stl-section-heading">
                        <span class="stl-section-number">01</span>
                        <div>
                            <h3>Informasi Surat Resmi</h3>
                            <p>Nomor dan tujuan surat yang diterbitkan instansi.</p>
                        </div>
                    </div>

                    <div class="stl-form-grid">

                        <div class="stl-field">
                            <label for="nomor_surat">
                                Nomor Surat Resmi <span class="stl-required">*</span>
                            </label>

                            <input
                                type="text"
                                id="nomor_surat"
                                name="nomor_surat"
                                value="{{ old('nomor_surat', $surat->nomor_surat) }}"
                                placeholder="Contoh: 500.12.15.1/DISKOMINFO/2026"
                                required
                            >

                            @error('nomor_surat')
                                <small class="stl-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="stl-field">
                            <label for="tanggal_surat">
                                Tanggal Surat <span class="stl-required">*</span>
                            </label>

                            <input
                                type="date"
                                id="tanggal_surat"
                                name="tanggal_surat"
                                value="{{ old('tanggal_surat', $surat->tanggal_surat?->format('Y-m-d')) }}"
                                required
                            >

                            @error('tanggal_surat')
                                <small class="stl-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="stl-field full">
                            <label for="tujuan_surat">
                                Tujuan Surat <span class="stl-required">*</span>
                            </label>

                            <input
                                type="text"
                                id="tujuan_surat"
                                name="tujuan_surat"
                                value="{{ old('tujuan_surat', $surat->tujuan_surat) }}"
                                placeholder="Contoh: Yth. Kepala Desa Gumanti"
                                required
                            >

                            @error('tujuan_surat')
                                <small class="stl-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="stl-field full">
                            <label for="alamat_tujuan">Alamat Tujuan</label>

                            <textarea
                                id="alamat_tujuan"
                                name="alamat_tujuan"
                                rows="3"
                                placeholder="Masukkan alamat lengkap tujuan surat..."
                            >{{ old('alamat_tujuan', $surat->alamat_tujuan) }}</textarea>

                            @error('alamat_tujuan')
                                <small class="stl-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                </div>


                <hr class="stl-divider">


                {{-- REFERENSI SURAT CAMAT --}}
                <div class="stl-section">

                    <div class="stl-section-heading">
                        <span class="stl-section-number">02</span>
                        <div>
                            <h3>Referensi Surat Camat</h3>
                            <p>Informasi surat pengantar atau referensi dari Kecamatan.</p>
                        </div>
                    </div>

                    <div class="stl-form-grid">

                        <div class="stl-field">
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
                                <small class="stl-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="stl-field">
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
                                <small class="stl-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                </div>


                <hr class="stl-divider">


                {{-- NAMESERVER --}}
                <div class="stl-section">

                    <div class="stl-section-heading">
                        <span class="stl-section-number">03</span>
                        <div>
                            <h3>Konfigurasi Domain</h3>
                            <p>Informasi nameserver domain desa.</p>
                        </div>
                    </div>

                    <div class="stl-form-grid">

                        <div class="stl-field full">
                            <label for="nameserver">
                                Nameserver <span class="stl-required">*</span>
                            </label>

                            <textarea
                                id="nameserver"
                                name="nameserver"
                                rows="4"
                                placeholder="Contoh:&#10;ns1.example.id&#10;ns2.example.id"
                                required
                            >{{ old('nameserver', $surat->nameserver ?? $domain?->nameserver) }}</textarea>

                            @error('nameserver')
                                <small class="stl-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                </div>


                {{-- INFORMASI --}}
                <div class="stl-note">
                    <span class="stl-note-icon">i</span>

                    <div>
                        <strong>Periksa kembali informasi surat.</strong><br>
                        Nomor surat diisi secara manual sesuai penomoran
                        resmi instansi. Pastikan seluruh data benar sebelum
                        menerbitkan surat.
                    </div>
                </div>


                {{-- SIMPAN --}}
                <div class="stl-actions">

                    <a href="{{ route('admin.surat-tindak-lanjut.index') }}"
                       class="stl-btn stl-btn-light">
                        Kembali ke Daftar
                    </a>

                    <div class="stl-actions-right">
                        <button type="submit" class="stl-btn stl-btn-primary">
                            Simpan Draft Surat
                        </button>
                    </div>

                </div>

            </form>


            {{-- FORM TERBITKAN --}}
            <hr class="stl-divider">

            <form method="POST"
                  action="{{ route('admin.surat-tindak-lanjut.terbitkan', $surat->id) }}"
                  onsubmit="return confirm('Apakah seluruh informasi surat sudah benar dan siap diterbitkan?')">

                @csrf

                <div class="stl-note">
                    <span class="stl-note-icon">!</span>

                    <div>
                        <strong>Penerbitan surat resmi</strong><br>
                        Pastikan draft telah disimpan terlebih dahulu.
                        Setelah diterbitkan, data surat akan dikunci
                        dari perubahan melalui formulir ini.
                    </div>
                </div>

                <div class="stl-actions">

                    <span class="stl-hint">
                        Surat belum resmi sebelum diterbitkan.
                    </span>

                    <button type="submit" class="stl-btn stl-btn-success">
                        Terbitkan Surat Resmi
                    </button>

                </div>

            </form>


        @else

            {{-- INFORMASI SURAT TERBIT --}}
            <div class="stl-published">
                <div>✓</div>
                <div>
                    <strong>Surat berhasil diterbitkan.</strong>
                    Dokumen telah berstatus resmi dan tidak dapat diubah
                    melalui formulir draft.
                </div>
            </div>


            <div class="stl-section">

                <div class="stl-section-heading">
                    <span class="stl-section-number">01</span>
                    <div>
                        <h3>Informasi Surat Resmi</h3>
                        <p>Data surat yang sudah diterbitkan.</p>
                    </div>
                </div>

                <div class="stl-form-grid">

                    <div class="stl-field">
                        <label>Nomor Surat</label>
                        <div class="stl-readonly">
                            {{ $surat->nomor_surat ?? '-' }}
                        </div>
                    </div>

                    <div class="stl-field">
                        <label>Tanggal Surat</label>
                        <div class="stl-readonly">
                            {{ $surat->tanggal_surat?->format('d-m-Y') ?? '-' }}
                        </div>
                    </div>

                    <div class="stl-field full">
                        <label>Tujuan Surat</label>
                        <div class="stl-readonly">
                            {{ $surat->tujuan_surat ?? '-' }}
                        </div>
                    </div>

                    <div class="stl-field full">
                        <label>Alamat Tujuan</label>
                        <div class="stl-readonly">
                            {{ $surat->alamat_tujuan ?? '-' }}
                        </div>
                    </div>

                </div>

            </div>


            <hr class="stl-divider">


            <div class="stl-section">

                <div class="stl-section-heading">
                    <span class="stl-section-number">02</span>
                    <div>
                        <h3>Referensi Surat Camat</h3>
                        <p>Informasi surat referensi yang digunakan.</p>
                    </div>
                </div>

                <div class="stl-form-grid">

                    <div class="stl-field">
                        <label>Nomor Surat Referensi</label>
                        <div class="stl-readonly">
                            {{ $surat->nomor_surat_referensi ?? '-' }}
                        </div>
                    </div>

                    <div class="stl-field">
                        <label>Tanggal Surat Referensi</label>
                        <div class="stl-readonly">
                            {{ $surat->tanggal_surat_referensi?->format('d-m-Y') ?? '-' }}
                        </div>
                    </div>

                </div>

            </div>


            <hr class="stl-divider">


            <div class="stl-section">

                <div class="stl-section-heading">
                    <span class="stl-section-number">03</span>
                    <div>
                        <h3>Konfigurasi Domain</h3>
                        <p>Nameserver yang tercatat pada surat.</p>
                    </div>
                </div>

                <div class="stl-field">
                    <label>Nameserver</label>
                    <div class="stl-readonly">
                        {{ $surat->nameserver ?? '-' }}
                    </div>
                </div>

            </div>


            <hr class="stl-divider">


            <div class="stl-form-grid">

                <div class="stl-info-item">
                    <label>Diterbitkan Oleh</label>
                    <p>{{ $surat->penerbit?->name ?? '-' }}</p>
                </div>

                <div class="stl-info-item">
                    <label>Waktu Penerbitan</label>
                    <p>
                        {{ $surat->diterbitkan_pada?->format('d-m-Y H:i') ?? '-' }}
                    </p>
                </div>

            </div>


            <div class="stl-actions">

                <a href="{{ route('admin.surat-tindak-lanjut.index') }}"
                   class="stl-btn stl-btn-light">
                    Kembali ke Daftar
                </a>

                <button
                    type="button"
                    class="stl-btn stl-btn-primary"
                    id="btnPreviewSuratAdmin"
                    data-surat-url="{{ route('surat-tindak-lanjut.akses', $surat->id) }}"
                    data-surat-nomor="{{ $surat->nomor_surat ?? 'Surat Tindak Lanjut' }}"
                    onclick="event.preventDefault(); document.getElementById('modalPreviewSuratAdmin').hidden = false; document.body.style.overflow = 'hidden'; document.getElementById('framePreviewSuratAdmin').src = this.dataset.suratUrl; return false;"
                >
                    Lihat Surat
                </button>

            </div>

        @endif

    </div>

</div>


{{-- POPUP PREVIEW SURAT TINDAK LANJUT --}}
<div class="stl-preview-overlay" id="modalPreviewSuratAdmin" hidden>
    <section
        class="stl-preview-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="judulPreviewSuratAdmin"
    >
        <header class="stl-preview-header">
            <div class="stl-preview-title" id="judulPreviewSuratAdmin">
                Preview Surat Tindak Lanjut
            </div>

            <div class="stl-preview-tools">

                <button
                    type="button"
                    class="stl-preview-close"
                    id="btnTutupPreviewSuratAdmin"
                    aria-label="Tutup preview"
                >
                    &times;
                </button>
            </div>
        </header>

        <div class="stl-preview-body">
            <div class="stl-preview-loading" id="loadingPreviewSuratAdmin">
                Memuat surat...
            </div>

            <iframe
                class="stl-preview-frame"
                id="framePreviewSuratAdmin"
                src="about:blank"
                title="Preview Surat Tindak Lanjut"
            ></iframe>
        </div>
    </section>
</div>

<script>
(function () {
    const tombolLihat = document.getElementById('btnPreviewSuratAdmin');
    const modal = document.getElementById('modalPreviewSuratAdmin');
    const frame = document.getElementById('framePreviewSuratAdmin');
    const tombolTutup = document.getElementById('btnTutupPreviewSuratAdmin');
    const judul = document.getElementById('judulPreviewSuratAdmin');

    function bukaPreviewSurat() {
        if (!tombolLihat || !modal || !frame) return;

        const url = tombolLihat.dataset.suratUrl;
        const nomor = tombolLihat.dataset.suratNomor || 'Surat Tindak Lanjut';

        if (!url) {
            alert('Alamat surat tidak ditemukan.');
            return;
        }

        if (judul) {
            judul.textContent = 'Preview - ' + nomor;
        }

        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        frame.src = url;
    }

    function tutupPreviewSurat() {
        if (!modal || !frame) return;

        modal.hidden = true;
        frame.src = 'about:blank';
        document.body.style.overflow = '';
    }

    if (tombolLihat) {
        tombolLihat.addEventListener('click', function (event) {
            event.preventDefault();
            bukaPreviewSurat();
        });
    }

    if (tombolTutup) {
        tombolTutup.addEventListener('click', tutupPreviewSurat);
    }

    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                tutupPreviewSurat();
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal && !modal.hidden) {
            tutupPreviewSurat();
        }
    });
})();
</script>

@endsection
