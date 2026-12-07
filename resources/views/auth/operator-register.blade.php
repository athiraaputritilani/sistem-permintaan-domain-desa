
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Operator Desa | SIPDD</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Pengaturan dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f5fa;
            min-height: 100vh;
        }

        /* Layout utama full screen */
        .wrapper {
            width: 100%;
            min-height: 100vh;
            display: flex;
            background: #f5f6fb;
            overflow: hidden;
        }

        /* Panel kiri */
        .left {
            width: 46%;
            min-height: 100vh;
            padding: 55px 5%;
            background: linear-gradient(135deg, #3926a8, #6632d8, #8838ef);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .circle {
            position: absolute;
            width: 270px;
            height: 270px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
        }

        .circle.one {
            top: -80px;
            right: -100px;
        }

        .circle.two {
            bottom: -160px;
            left: -120px;
        }

        .left-content {
            position: relative;
            z-index: 1;
            width: 100%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
            font-size: 13px;
            font-weight: 700;
        }

        .brand-icon {
            width: 35px;
            height: 35px;
            border-radius: 10px;
            background: white;
            color: #5635c9;
            display: grid;
            place-items: center;
            font-size: 18px;
        }

        .left h1 {
            font-size: clamp(25px, 3vw, 42px);
            line-height: 1.3;
            margin-bottom: 15px;
        }

        .left p {
            font-size: 13px;
            color: #e6ddff;
            line-height: 1.8;
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 22px;
        }

        .features span {
            padding: 8px 14px;
            background: rgba(255, 255, 255, 0.17);
            border-radius: 20px;
            font-size: 11px;
        }

        /* Panel kanan */
        .right {
            width: 54%;
            min-height: 100vh;
            padding: 35px 6%;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-y: auto;
        }

        /* Kartu registrasi */
        .register-card {
            width: 100%;
            max-width: 560px;
            padding: 35px;
            border-radius: 18px;
            background: white;
            box-shadow: 0 8px 25px rgba(35, 30, 80, 0.08);
        }

        h2 {
            font-size: 23px;
            color: #20243a;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #8990a5;
            font-size: 11px;
            margin-bottom: 22px;
        }

        /* Pesan kesalahan */
        .alert {
            background: #fff0f0;
            color: #c0392b;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 11px;
            margin-bottom: 15px;
        }

        .alert ul {
            padding-left: 15px;
        }

        /* Form registrasi */
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px 13px;
        }

        .field {
            min-width: 0;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 11px;
            color: #525c78;
            margin-bottom: 7px;
        }

        input,
        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #e5e8f0;
            border-radius: 8px;
            outline: none;
            background: white;
            font-family: inherit;
            font-size: 11px;
            color: #4e5368;
        }

        input:focus,
        select:focus {
            border-color: #5945e8;
            box-shadow: 0 0 0 3px rgba(89, 69, 232, 0.08);
        }

        input:disabled,
        select:disabled {
            background: #f5f5f8;
            cursor: not-allowed;
        }

        .error {
            color: #d93030;
            font-size: 10px;
            margin-top: 4px;
        }

        /* Tombol daftar */
        .btn {
            width: 100%;
            margin-top: 22px;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #5145e8;
            color: white;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 5px 12px rgba(81, 69, 232, 0.2);
        }

        .btn:hover {
            background: #4032c8;
        }

        /* Link login */
        .login-link {
            text-align: center;
            font-size: 11px;
            color: #8990a5;
            margin-top: 18px;
        }

        .login-link a {
            color: #5145e8;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* Tampilan tablet dan HP */
        @media (max-width: 750px) {
            .wrapper {
                flex-direction: column;
            }

            .left,
            .right {
                width: 100%;
                min-height: auto;
            }

            .left {
                padding: 40px 25px;
            }

            .right {
                padding: 30px 20px;
                flex: 1;
            }

            .register-card {
                padding: 27px 22px;
            }
        }

        @media (max-width: 430px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .left h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

    <div class="wrapper">

        <!-- Panel kiri -->
        <section class="left">
            <div class="circle one"></div>
            <div class="circle two"></div>

            <div class="left-content">

                <div class="brand">
                    <div class="brand-icon">S</div>
                    SIPDD
                </div>

                <h1>
                    Permintaan Domain Desa,<br>
                    Lebih Mudah dan Transparan
                </h1>

                <p>
                    Dinas Komunikasi dan Informatika<br>
                    Kabupaten Indragiri Hulu
                </p>

                <div class="features">
                    <span>Ajukan daring</span>
                    <span>Pantau status</span>
                    <span>Unduh laporan</span>
                </div>

            </div>
        </section>

        <!-- Panel kanan -->
        <section class="right">

            <div class="register-card">

                <h2>Buat Akun Pemerintah Desa</h2>
                <p class="subtitle">
                    Lengkapi data operator desa Anda.
                </p>

                <!-- Pesan kesalahan validasi -->
                @if ($errors->any())
                    <div class="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form registrasi -->
                <form action="{{ route('operator.register.submit') }}" method="POST">
                    @csrf

                    <div class="grid">

                        <!-- Nama operator -->
                        <div class="field full">
                            <label for="name">
                                Nama Operator / Penanggung Jawab
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Nama lengkap"
                                required
                            >
                        </div>

                        <!-- Kecamatan -->
                        <div class="field">
                            <label for="kecamatan">Kecamatan</label>

                            <select
                                name="kecamatan_id"
                                id="kecamatan"
                                required
                            >
                                <option value="">Pilih kecamatan</option>

                                @foreach ($kecamatans as $kecamatan)
                                    <option
                                        value="{{ $kecamatan->id }}"
                                        @selected(old('kecamatan_id') == $kecamatan->id)
                                    >
                                        {{ $kecamatan->nama_kecamatan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Desa -->
                        <div class="field">
                            <label for="desa">Desa</label>

                            <select
                                name="desa_id"
                                id="desa"
                                required
                                disabled
                            >
                                <option value="">Pilih desa</option>
                            </select>
                        </div>

                        <!-- Email -->
                        <div class="field">
                            <label for="email">Email</label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@desa.go.id"
                                required
                            >
                        </div>

                        <!-- Nomor HP -->
                        <div class="field">
                            <label for="no_hp">No. HP</label>

                            <input
                                type="text"
                                id="no_hp"
                                name="no_hp"
                                value="{{ old('no_hp') }}"
                                placeholder="08xxxxxxxxxx"
                                required
                            >
                        </div>

                        <!-- Password -->
                        <div class="field">
                            <label for="password">Kata sandi</label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                required
                            >
                        </div>

                        <!-- Konfirmasi password -->
                        <div class="field">
                            <label for="password_confirmation">
                                Konfirmasi kata sandi
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi kata sandi"
                                required
                            >
                        </div>

                    </div>

                    <button type="submit" class="btn">
                        Daftar
                    </button>

                </form>

                <!-- Link menuju login -->
                <div class="login-link">
                    Sudah punya akun?
                    <a href="{{ route('operator.login') }}">Masuk</a>
                </div>

            </div>

        </section>

    </div>

    <!-- JavaScript dropdown kecamatan dan desa -->
    <script>
        const kecamatanSelect = document.getElementById('kecamatan');
        const desaSelect = document.getElementById('desa');

        const daftarDesa = @json(
            $kecamatans->map(fn($k) => [
                'id' => $k->id,
                'desas' => $k->desas->map(fn($d) => [
                    'id' => $d->id,
                    'nama' => $d->nama_desa
                ])->values()
            ])->values()
        );

        const desaLama = @json(old('desa_id'));

        // Menampilkan desa berdasarkan kecamatan
        function tampilkanDesa(kecamatanId, desaTerpilih = '') {
            desaSelect.innerHTML = '<option value="">Pilih desa</option>';

            const kecamatan = daftarDesa.find(
                item => String(item.id) === String(kecamatanId)
            );

            if (!kecamatan || kecamatan.desas.length === 0) {
                desaSelect.disabled = true;
                return;
            }

            kecamatan.desas.forEach(desa => {
                const option = document.createElement('option');

                option.value = desa.id;
                option.textContent = desa.nama;

                if (String(desa.id) === String(desaTerpilih)) {
                    option.selected = true;
                }

                desaSelect.appendChild(option);
            });

            desaSelect.disabled = false;
        }

        // Ketika kecamatan berubah
        kecamatanSelect.addEventListener('change', function () {
            tampilkanDesa(this.value);
        });

        // Memulihkan pilihan desa setelah validasi gagal
        if (kecamatanSelect.value) {
            tampilkanDesa(kecamatanSelect.value, desaLama);
        }
    </script>

</body>
</html>
