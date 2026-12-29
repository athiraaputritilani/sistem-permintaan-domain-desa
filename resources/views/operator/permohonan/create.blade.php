<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">



    <title>Ajukan Domain | SIPDD</title>



    <!-- Google Font -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">



    <!-- CSS Eksternal -->

    <link rel="stylesheet" href="{{ asset('css/operator-permohonan.css') }}?v=6">

    <link rel="stylesheet" href="{{ asset('css/operator-typography.css') }}?v=6">
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>


    <style>
        .menu a .menu-icon {
            width: 19px;
            height: 19px;
            flex: 0 0 19px;
            display: inline-block;
            color: #9299a9;
            stroke-width: 1.9;
        }
        .menu a:hover .menu-icon,
        .menu a.active .menu-icon {
            color: #5945e8;
        }
    
        /* =========================================
           TEMA SIPDD OPERATOR - NAVY & BIRU
           Khusus halaman Ajukan Domain
        ========================================= */
        .sidebar {
            background: #123B60 !important;
            border-right: 1px solid #0E3150 !important;
        }

        .brand {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 10px !important;
            padding: 5px 4px 22px !important;
            margin: 0 5px 24px !important;
            border-bottom: 1px solid rgba(220, 235, 248, .18) !important;
            text-align: center !important;
        }

        .brand-logo {
            width: 76px;
            height: 76px;
            object-fit: contain;
            display: block;
            flex-shrink: 0;
        }

        .brand-text h3 {
            color: #FFFFFF !important;
            font-size: 21px !important;
            line-height: 1.25;
            font-weight: 700 !important;
        }

        .brand-text p {
            color: #D5E4F1 !important;
            font-size: 11px !important;
        }

        .menu-title {
            color: #AFC3D5 !important;
        }

        .menu a {
            color: #E5EEF6 !important;
        }

        .menu a:hover,
        .menu a.active {
            background: #245C91 !important;
            color: #FFFFFF !important;
        }

        .menu a .menu-icon,
        .menu a:hover .menu-icon,
        .menu a.active .menu-icon {
            color: #FFFFFF !important;
        }

        .logout-btn {
            background: #245C91 !important;
            color: #FFFFFF !important;
        }

        .logout-btn:hover {
            background: #1B4A73 !important;
        }

        /* Hilangkan ruang kosong akibat grid yang meregangkan panel kanan. */
        .content-grid {
            align-items: start !important;
            grid-template-columns: minmax(0, 2.15fr) minmax(270px, .85fr) !important;
            gap: 18px !important;
        }

        .form-card {
            min-width: 0;
        }

        .requirements-card {
            align-self: start !important;
            height: fit-content !important;
            min-height: 0 !important;
            max-height: none !important;
            position: sticky;
            top: 18px;
            padding: 20px !important;
        }

        .requirement-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 13px;
            line-height: 1.55;
        }

        .requirement-number,
        .document-icon {
            background: #E8F0F7 !important;
            color: #245C91 !important;
            border-color: #D5E3F0 !important;
        }

        .document-item:focus-within {
            border-color: #9BB9D4 !important;
            background: #F8FBFE !important;
        }

        .upload-label {
            border-color: #C7D8E8 !important;
            color: #245C91 !important;
            background: #F3F7FB !important;
        }

        .upload-label:hover {
            background: #E5EEF6 !important;
            border-color: #9BB9D4 !important;
        }

        .check-btn,
        .submit-btn {
            background: #245C91 !important;
            border-color: #245C91 !important;
            color: #FFFFFF !important;
        }

        .check-btn:hover,
        .submit-btn:hover {
            background: #1B4A73 !important;
            border-color: #1B4A73 !important;
        }

        .tips {
            background: #EDF4FA !important;
            color: #526B82 !important;
        }

        .tips strong {
            color: #245C91 !important;
        }

        .legal-note {
            background: #F7FAFD;
            border-radius: 9px;
            padding: 13px !important;
            margin-top: 14px !important;
            border: 1px solid #E4EDF5 !important;
        }

        .legal-note strong {
            color: #245C91;
        }

        .avatar {
            background: #245C91 !important;
        }

        @media (max-width: 1050px) {
            .content-grid {
                grid-template-columns: minmax(0, 1fr) !important;
            }

            .requirements-card {
                position: static;
                order: -1;
                width: 100%;
            }
        }

        @media (max-width: 650px) {
            .brand {
                padding: 0 0 15px !important;
                margin: 0 0 18px !important;
            }

            .brand-logo {
                width: 42px;
                height: 42px;
            }
        }

    </style>

</head>



<body>



    @php

        $user = Auth::user();

        $desa = $user->desa;



        $namaOperator = preg_split('/\s+/', trim($user->name));



        $inisial = strtoupper(

            substr($namaOperator[0] ?? 'U', 0, 1) .

            substr($namaOperator[1] ?? '', 0, 1)

        );

    @endphp





    <!-- =====================================

         SIDEBAR

    ====================================== -->



    <aside class="sidebar">



        <div class="brand">



            <img src="{{ asset('images/logo_diskominfo-removebg-preview.png') }}" alt="Logo Diskominfotik Kabupaten Indragiri Hulu" class="brand-logo">



            <div class="brand-text">

                <h3>SIPDD</h3>

                <p>Diskominfo Inhu</p>

            </div>



        </div>





        <nav class="menu">



            <p class="menu-title">MENU</p>



            <!-- Dashboard -->

            <a href="{{ route('operator.dashboard') }}">

                <i data-lucide="layout-dashboard" class="menu-icon"></i>

                <span>Dashboard</span>

            </a>



            <!-- Ajukan Domain -->

            <a href="{{ route('operator.permohonan.create') }}" class="active">

                <i data-lucide="file-plus-2" class="menu-icon"></i>

                <span>Ajukan Domain</span>

            </a>



            <!-- Status dan Riwayat -->

            <a href="{{ route('operator.status') }}">

                <i data-lucide="history" class="menu-icon"></i>

                <span>Status & Riwayat</span>

            </a>



        </nav>





        <!-- Logout -->

        <div class="sidebar-bottom">



            <form action="{{ route('logout') }}" method="POST">

                @csrf



                <button type="submit" class="logout-btn">

                    Keluar

                </button>

            </form>



        </div>



    </aside>







    <!-- =====================================

         KONTEN UTAMA

    ====================================== -->



    <main class="main">





        <!-- HEADER -->



        <header class="header">



            <div class="header-title">

                <h1>Ajukan Domain</h1>

                <p>Isi data dan unggah berkas persyaratan</p>

            </div>





            <div class="header-right">



                <input

                    type="text"

                    class="search-box"

                    placeholder="Cari..."

                >



                <div class="avatar">

                    {{ $inisial }}

                </div>



                <div class="profile-info">

                    <strong>{{ $user->name }}</strong>

                    <br>

                    <span class="online">Online</span>

                </div>



            </div>



        </header>







        <!-- =====================================

             FORM PENGAJUAN DAN PERSYARATAN

        ====================================== -->



        <div class="content-grid">





            <!-- =================================

                 FORM DATA PEMOHON

            ================================== -->



            <section class="form-card">



                <h2 class="card-title">

                    Data Pemohon dan Domain

                </h2>





                <form

                    id="formPengajuan"

                    method="POST"

                    action="{{ route('operator.permohonan.store') }}"

                    enctype="multipart/form-data"    

                >



                    @csrf



                    @if ($errors->any())

    <div class="alert alert-danger" style="margin-bottom: 15px;">

        <strong>Pengajuan belum bisa dikirim:</strong>

        <ul>

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif



@if (session('error'))

    <div class="alert alert-danger" style="margin-bottom: 15px;">

        {{ session('error') }}

    </div>

@endif





                    <div class="form-grid">





                        <!-- NAMA DESA -->



                        <div class="field">



                            <label for="nama_desa">

                                Nama Desa

                            </label>



                            <input

                                type="text"

                                id="nama_desa"

                                value="{{ $desa?->nama_desa ?? '' }}"

                                placeholder="Nama desa"

                                disabled

                            >



                        </div>







                        <!-- KECAMATAN -->



                        <div class="field">



                            <label for="kecamatan">

                                Kecamatan

                            </label>



                            <input

                                type="text"

                                id="kecamatan"

                                value="{{ $desa?->kecamatan?->nama_kecamatan ?? '' }}"

                                placeholder="Nama kecamatan"

                                disabled

                            >



                        </div>







                        <!-- NAMA PENANGGUNG JAWAB -->



                        <div class="field">



                            <label for="nama_penanggung_jawab">

                                Nama Penanggung Jawab

                            </label>



                            <input

                                type="text"

                                id="nama_penanggung_jawab"

                                name="nama_penanggung_jawab"

                                value="{{ old('nama_penanggung_jawab', $user->name) }}"

                                placeholder="Masukkan nama penanggung jawab"

                            >



                        </div>







                        <!-- NOMOR HP / EMAIL -->



                        <div class="field">



                            <label for="kontak">

                                No. HP / Email

                            </label>



                            <input

                                type="text"

                                id="kontak"

                                name="kontak_penanggung_jawab"

                                value="{{ old('kontak_penanggung_jawab', $user->no_hp ?? $user->email) }}"

                                placeholder="Masukkan nomor HP atau email"

                            >

                        </div>







                        <!-- NAMA DOMAIN -->



                        <div class="field full">



                            <label for="nama_domain">

                                Nama Domain yang Diinginkan

                                <span class="required">*</span>

                            </label>





                            <div class="domain-row">



                                <input

                                    type="text"

                                    id="nama_domain"

                                    name="nama_domain"

                                    placeholder="contoh: gumanti.desa.id"

                                    autocomplete="off"

                                    required

                                >



                                <button

                                    type="button"

                                    class="check-btn"

                                    id="checkDomain"

                                >

                                    Cek Format

                                </button>



                            </div>





                            <span

                                id="domainMessage"

                                class="domain-message info"

                                aria-live="polite"

                            >

                                Masukkan nama domain yang diinginkan.

                            </span>





                            <small class="helper">

                                Pastikan nama domain sesuai dengan identitas desa.

                            </small>



                        </div>



                    </div>







                    <!-- PEMISAH -->



                    <hr class="section-divider">







                    <!-- =================================

                         DOKUMEN PERSYARATAN

                    ================================== -->



                    <h3 class="document-title">

                        Unggah Persyaratan Dokumen

                    </h3>



                    <p class="document-subtitle">
    Unggah enam dokumen persyaratan sesuai ketentuan
    pendaftaran Nama Domain Desa. Setiap dokumen wajib
    dilampirkan.
</p>

<p style="
    font-size: 12px;
    color: #64748b;
    margin-top: 8px;
    margin-bottom: 15px;
    background: #EDF4FA;
    padding: 10px 13px;
    border-radius: 8px;
">
    <i data-lucide="info" style="width: 15px; height: 15px; vertical-align: middle;"></i>
    Format berkas: PDF, JPG, JPEG, atau PNG.
    Ukuran maksimal <strong>2 MB untuk setiap berkas</strong>.
</p>






                    <div class="document-list">





                        <!-- 1. SURAT PERMOHONAN -->



                        <div class="document-item">



                            <div class="document-info">



                                <div class="document-icon">1</div>



                                <div>

                                    <strong>

                                        Surat Permohonan Nama Domain Desa

                                        <span class="required">*</span>

                                    </strong>



                                    <small>

                                        Surat permohonan ditujukan kepada

                                        Kementerian Komunikasi dan Informatika

                                        cq. Dinas.

                                    </small>

                                </div>



                            </div>





                            <div class="upload-control">



                                <input

                                    type="file"

                                    id="surat_permohonan"

                                    name="surat_permohonan"

                                    accept=".pdf,.jpg,.jpeg,.png"

                                    required

                                >



                                <label

                                    for="surat_permohonan"

                                    class="upload-label"

                                >

                                    Pilih Berkas

                                </label>



                                <span

                                    class="file-name"

                                    id="name_surat_permohonan"

                                >

                                    Belum ada berkas

                                </span>



                            </div>



                        </div>







                        <!-- 2. SURAT KUASA -->



                        <div class="document-item">



                            <div class="document-info">



                                <div class="document-icon">2</div>



                                <div>

                                    <strong>

                                        Surat Kuasa Pengajuan Pendaftaran

                                        Nama Domain Desa

                                        <span class="required">*</span>

                                    </strong>



                                    <small>

                                        Surat kuasa pengajuan pendaftaran

                                        Nama Domain Desa.

                                    </small>

                                </div>



                            </div>





                            <div class="upload-control">



                                <input

                                    type="file"

                                    id="surat_kuasa"

                                    name="surat_kuasa"

                                    accept=".pdf,.jpg,.jpeg,.png"

                                    required

                                >



                                <label

                                    for="surat_kuasa"

                                    class="upload-label"

                                >

                                    Pilih Berkas

                                </label>



                                <span

                                    class="file-name"

                                    id="name_surat_kuasa"

                                >

                                    Belum ada berkas

                                </span>



                            </div>



                        </div>







                        <!-- 3. SURAT PENUNJUKAN PENGELOLA -->



                        <div class="document-item">



                            <div class="document-info">



                                <div class="document-icon">3</div>



                                <div>

                                    <strong>

                                        Surat Penunjukan Pengelola

                                        Nama Domain

                                        <span class="required">*</span>

                                    </strong>



                                    <small>

                                        Surat penunjukan Pengelola

                                        Nama Domain Desa.

                                    </small>

                                </div>



                            </div>





                            <div class="upload-control">



                                <input

                                    type="file"

                                    id="surat_penunjukan"

                                    name="surat_penunjukan"

                                    accept=".pdf,.jpg,.jpeg,.png"

                                    required

                                >



                                <label

                                    for="surat_penunjukan"

                                    class="upload-label"

                                >

                                    Pilih Berkas

                                </label>



                                <span

                                    class="file-name"

                                    id="name_surat_penunjukan"

                                >

                                    Belum ada berkas

                                </span>



                            </div>



                        </div>







                        <!-- 4. IDENTITAS KEPALA DESA -->



                        <div class="document-item">



                            <div class="document-info">



                                <div class="document-icon">4</div>



                                <div>

                                    <strong>

                                        Kartu Identitas Kepala Desa

                                        <span class="required">*</span>

                                    </strong>



                                    <small>

                                        Salinan kartu identitas Kepala Desa.

                                    </small>

                                </div>



                            </div>





                            <div class="upload-control">



                                <input

                                    type="file"

                                    id="ktp_kepala_desa"

                                    name="ktp_kepala_desa"

                                    accept=".pdf,.jpg,.jpeg,.png"

                                    required

                                >



                                <label

                                    for="ktp_kepala_desa"

                                    class="upload-label"

                                >

                                    Pilih Berkas

                                </label>



                                <span

                                    class="file-name"

                                    id="name_ktp_kepala_desa"

                                >

                                    Belum ada berkas

                                </span>



                            </div>



                        </div>







                        <!-- 5. SK PENGANGKATAN KEPALA DESA -->



                        <div class="document-item">



                            <div class="document-info">



                                <div class="document-icon">5</div>



                                <div>

                                    <strong>

                                        SK Pengangkatan Kepala Desa

                                        <span class="required">*</span>

                                    </strong>



                                    <small>

                                        Surat Keputusan Pengangkatan Kepala Desa.

                                    </small>

                                </div>



                            </div>





                            <div class="upload-control">



                                <input

                                    type="file"

                                    id="sk_kepala_desa"

                                    name="sk_kepala_desa"

                                    accept=".pdf,.jpg,.jpeg,.png"

                                    required

                                >



                                <label

                                    for="sk_kepala_desa"

                                    class="upload-label"

                                >

                                    Pilih Berkas

                                </label>



                                <span

                                    class="file-name"

                                    id="name_sk_kepala_desa"

                                >

                                    Belum ada berkas

                                </span>



                            </div>



                        </div>







                        <!-- 6. SK PENGANGKATAN APARAT DESA -->



                        <div class="document-item">



                            <div class="document-info">



                                <div class="document-icon">6</div>



                                <div>

                                    <strong>

                                        SK Pengangkatan Aparat Desa

                                        <span class="required">*</span>

                                    </strong>



                                    <small>

                                        Surat Keputusan Pengangkatan Aparat Desa.

                                    </small>

                                </div>



                            </div>





                            <div class="upload-control">



                                <input

                                    type="file"

                                    id="sk_aparat_desa"

                                    name="sk_aparat_desa"

                                    accept=".pdf,.jpg,.jpeg,.png"

                                    required

                                >



                                <label

                                    for="sk_aparat_desa"

                                    class="upload-label"

                                >

                                    Pilih Berkas

                                </label>



                                <span

                                    class="file-name"

                                    id="name_sk_aparat_desa"

                                >

                                    Belum ada berkas

                                </span>



                            </div>



                        </div>



                    </div>







                    <!-- =================================

                         TOMBOL FORM

                    ================================== -->



                    <div class="form-actions">



                        <button

                            type="submit"

                            class="submit-btn"

                        >

                            Kirim Permohonan

                        </button>



                        <a

                            href="{{ route('operator.dashboard') }}"

                            class="cancel-btn"

                        >

                            Batal

                        </a>



                    </div>



                </form>



            </section>







            <!-- =================================

                 PANEL PERSYARATAN

            ================================== -->



            <aside class="requirements-card">



                <h3>Persyaratan Berkas</h3>





                <div class="requirement-item">

                    <span class="requirement-number">1</span>

                    <span>

                        Surat permohonan Nama Domain Desa.

                    </span>

                </div>





                <div class="requirement-item">

                    <span class="requirement-number">2</span>

                    <span>

                        Surat kuasa pengajuan pendaftaran

                        Nama Domain Desa.

                    </span>

                </div>





                <div class="requirement-item">

                    <span class="requirement-number">3</span>

                    <span>

                        Surat penunjukan Pengelola Nama Domain.

                    </span>

                </div>





                <div class="requirement-item">

                    <span class="requirement-number">4</span>

                    <span>

                        Kartu Identitas Kepala Desa.

                    </span>

                </div>





                <div class="requirement-item">

                    <span class="requirement-number">5</span>

                    <span>

                        Surat Keputusan Pengangkatan Kepala Desa.

                    </span>

                </div>





                <div class="requirement-item">

                    <span class="requirement-number">6</span>

                    <span>

                        Surat Keputusan Pengangkatan Aparat Desa.

                    </span>

                </div>







                <!-- TIPS -->

                <div class="tips">



                    <strong>Tips Pengajuan</strong>



                    Pastikan seluruh dokumen telah dipindai dengan jelas,

                    tidak terpotong, dan sesuai dengan data Pemerintah Desa.



                </div>







                <!-- CATATAN PERATURAN -->

                <div class="legal-note">



                    <strong>Ketentuan Berkas</strong>

                    <br>



                    Dokumen yang diunggah harus sesuai dengan persyaratan

                    pendaftaran Nama Domain Desa pada peraturan yang

                    menjadi acuan pengajuan.



                </div>



            </aside>



        </div>



    </main>







    <!-- =====================================

         JAVASCRIPT

    ====================================== -->



    <script>



    document.addEventListener('DOMContentLoaded', function () {

        if (window.lucide) {
            window.lucide.createIcons();
        }



        // ======================================

        // 1. MENAMPILKAN NAMA FILE YANG DIPILIH

        // ======================================



   // ======================================
// 1. MENAMPILKAN NAMA FILE DAN VALIDASI UKURAN
// ======================================

const fileInputs = [
    'surat_permohonan',
    'surat_kuasa',
    'surat_penunjukan',
    'ktp_kepala_desa',
    'sk_kepala_desa',
    'sk_aparat_desa'
];

const MAX_FILE_SIZE = 2 * 1024 * 1024; // Maksimal 2 MB

fileInputs.forEach(function (id) {

    const input = document.getElementById(id);
    const output = document.getElementById('name_' + id);

    if (!input || !output) {
        console.error('Input dokumen tidak ditemukan:', id);
        return;
    }

    input.addEventListener('change', function () {

        if (this.files && this.files.length > 0) {

            const file = this.files[0];

            // Validasi ukuran file
            if (file.size > MAX_FILE_SIZE) {

                alert(
                    'Ukuran file "' + file.name +
                    '" melebihi batas maksimal 2 MB. Silakan pilih file yang lebih kecil.'
                );

                this.value = '';

                output.textContent = 'Ukuran file melebihi 2 MB';
                output.style.color = '#dc2626';

                return;
            }

            // Jika ukuran sesuai
            output.textContent = file.name;
            output.style.color = '#08a879';

        } else {

            output.textContent = 'Belum ada berkas';
            output.style.color = '#8992a5';

        }

    });

});




        // ======================================

        // 2. VALIDASI FORMAT DOMAIN

        // ======================================



        const domainInput = document.getElementById('nama_domain');

        const checkDomain = document.getElementById('checkDomain');

        const domainMessage = document.getElementById('domainMessage');

        const formPengajuan = document.getElementById('formPengajuan');



        const domainPattern = /^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.desa\.id$/i;



        if (checkDomain && domainInput && domainMessage) {

            checkDomain.addEventListener('click', function () {

                const domain = domainInput.value.trim().toLowerCase();

                domainInput.value = domain;



                if (!domain) {

                    domainMessage.textContent =

                        'Masukkan nama domain terlebih dahulu.';

                    domainMessage.className = 'domain-message error';

                    return;

                }



                if (domainPattern.test(domain)) {

                    domainMessage.textContent =

                        'Format domain sesuai. Ketersediaan tetap perlu diverifikasi admin.';

                    domainMessage.className = 'domain-message success';

                } else {

                    domainMessage.textContent =

                        'Format belum sesuai. Contoh: gumanti.desa.id';

                    domainMessage.className = 'domain-message error';

                }

            });

        }





        // ======================================

        // 3. VALIDASI SEBELUM FORM DIKIRIM

        // ======================================



        if (formPengajuan && domainInput) {

            formPengajuan.addEventListener('submit', function (event) {

                const domain = domainInput.value.trim().toLowerCase();

                domainInput.value = domain;



                if (!domainPattern.test(domain)) {

                    event.preventDefault();



                    domainMessage.textContent =

                        'Format domain harus seperti gumanti.desa.id.';

                    domainMessage.className = 'domain-message error';



                    domainInput.focus();

                }



                // Jika format benar, form dikirim ke Laravel.

                // Jangan tambahkan event.preventDefault() di kondisi berhasil.

            });

        }



    });



    </script>



</body>

</html>


