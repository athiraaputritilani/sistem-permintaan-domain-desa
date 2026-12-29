
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') | SIPDD Diskominfo Inhu</title>

    <!-- Google Font Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- CSS Admin -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>

    <style>
        /* Logo resmi Diskominfo pada sidebar */
        .brand-logo {
            width: 54px;
            height: 54px;
            flex: 0 0 54px;
            display: block;
            object-fit: contain;
            border-radius: 50%;
        }

        /* Nama pengguna pada header */
        .profile-btn .who strong {
            font-size: 14px;
        }

        .profile-btn .who small {
            font-size: 12px;
        }

        /* Identitas dropdown */
        .dropdown .dropdown-head strong {
            font-size: 14px;
        }

        .dropdown .dropdown-head small {
            font-size: 12px;
        }

        /* Menu dropdown */
        .dropdown .dd-item {
            font-size: 13px;
        }

        .dropdown .dd-item i {
            width: 16px;
            height: 16px;
        }

        /* Tombol keluar */
        .dropdown .logout {
            font-size: 13px;
        }

        .dropdown .logout i {
            width: 16px;
            height: 16px;
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();

    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');
@endphp

<div class="app">

    <!-- Overlay Sidebar Mobile -->
    <div class="overlay" id="overlay"></div>

    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar" id="sidebar">

        <!-- Brand -->
        <div class="brand">
            <img
                src="{{ asset('images/logo_diskominfo-removebg-preview.png') }}"
                alt="Logo Dinas Komunikasi, Informatika dan Statistik Kabupaten Indragiri Hulu"
                class="brand-logo"
            >

            <div>
                <strong>SIPDD</strong>
                <small>Diskominfo Inhu</small>
            </div>
        </div>

        <!-- Menu Label -->
        <p class="menu-label">MENU</p>

        <!-- Navigasi berdasarkan hak akses -->
        <nav class="menu">

            {{-- ================================= --}}
            {{-- MENU ADMIN DISKOMINFO --}}
            {{-- ================================= --}}

            @if ($user->role === 'admin')

                <!-- Dashboard -->
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                >
                    <i data-lucide="layout-dashboard"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Permohonan Domain -->
                <a
                    href="{{ route('admin.permohonan.index') }}"
                    class="{{ request()->routeIs('admin.permohonan.*') ? 'active' : '' }}"
                >
                    <i data-lucide="clipboard-list"></i>
                    <span>Permohonan Domain</span>
                </a>

                <!-- Data Domain -->
                <a
                    href="{{ route('admin.domain.index') }}"
                    class="{{ request()->routeIs('admin.domain.*') ? 'active' : '' }}"
                >
                    <i data-lucide="globe"></i>
                    <span>Data Domain</span>
                </a>

                <!-- Laporan -->
                <a
                    href="{{ route('admin.laporan.index') }}"
                    class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}"
                >
                    <i data-lucide="chart-column-increasing"></i>
                    <span>Laporan</span>
                </a>

                <!-- Data Pengguna -->
                <a
                    href="{{ route('admin.pengguna.index') }}"
                    class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"
                >
                    <i data-lucide="users"></i>
                    <span>Data Pengguna</span>
                </a>

                <!-- Data Admin -->
                <a
                    href="{{ route('admin.dataadmin.index') }}"
                    class="{{ request()->routeIs('admin.dataadmin.*') ? 'active' : '' }}"
                >
                    <i data-lucide="shield-check"></i>
                    <span>Data Admin</span>
                </a>

                <!-- Data Desa -->
                <a
                    href="{{ route('admin.desa.index') }}"
                    class="{{ request()->routeIs('admin.desa.*') ? 'active' : '' }}"
                >
                    <i data-lucide="landmark"></i>
                    <span>Data Desa</span>
                </a>


            {{-- ================================= --}}
            {{-- MENU OPERATOR DESA --}}
            {{-- ================================= --}}

            @elseif ($user->role === 'operator')

                <!-- Dashboard Operator -->
                <a
                    href="{{ route('operator.dashboard') }}"
                    class="{{ request()->routeIs('operator.dashboard') ? 'active' : '' }}"
                >
                    <i data-lucide="layout-dashboard"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Permohonan Domain -->
                <a
                    href="{{ route('operator.permohonan.create') }}"
                    class="{{ request()->routeIs('operator.permohonan.create', 'operator.permohonan.revisi', 'operator.permohonan.revisi.submit') ? 'active' : '' }}"
                >
                    <i data-lucide="file-plus"></i>
                    <span>Permohonan Domain</span>
                </a>

                <!-- Status Permohonan -->
                <a
                    href="{{ route('operator.status') }}"
                    class="{{ request()->routeIs('operator.status', 'operator.status.detail') ? 'active' : '' }}"
                >
                    <i data-lucide="clipboard-check"></i>
                    <span>Status Permohonan</span>
                </a>

            @endif

        </nav>
    </aside>


    <!-- ================= KONTEN UTAMA ================= -->
    <div class="main">

        <!-- Header -->
        <header class="topbar">

            <div class="top-left">

                <!-- Tombol Sidebar -->
                <button
                    type="button"
                    class="hamburger"
                    id="menuBtn"
                    aria-label="Buka menu"
                >
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <div>
                    <h1>@yield('heading')</h1>
                    <p>@yield('subheading')</p>
                </div>

            </div>


            <!-- Header Actions -->
            <div class="top-actions">

                <div class="search">
                    Cari...
                </div>

                <span class="bell">
                    <i data-lucide="bell"></i>
                </span>


                <!-- Profil Pengguna -->
                <div class="profile" id="profile">

                    <button
                        type="button"
                        class="profile-btn"
                        id="profileBtn"
                        aria-label="Menu profil"
                    >

                        <span class="avatar">
                            {{ $initials }}
                        </span>

                        <span class="who">
                            <strong>{{ $user->name }}</strong>
                            <small>Online</small>
                        </span>

                    </button>


                    <!-- Dropdown Profil -->
                    <div class="dropdown" id="profileMenu" hidden>

                        <div class="dropdown-head">

                            <span class="avatar sm">
                                {{ $initials }}
                            </span>

                            <div>
                                <strong>Akun Saya</strong>
                                <small>{{ $user->email }}</small>
                            </div>

                        </div>

                        <!-- Profil Saya -->
                        <a
                            href="{{ route('profil.index') }}"
                            class="dd-item"
                        >
                            <i data-lucide="user-round"></i>
                            Profil Saya
                        </a>

                        <!-- Pengaturan -->
                        <a href="#" class="dd-item soon">
                            <i data-lucide="settings"></i>
                            Pengaturan
                        </a>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit" class="logout">
                                <i data-lucide="log-out"></i>
                                Keluar
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </header>


        <!-- ================= ISI HALAMAN ================= -->
        <section class="content">
            @yield('content')
        </section>

    </div>
</div>


<!-- ================= JAVASCRIPT ================= -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Membuat ikon Lucide
    if (window.lucide) {
        lucide.createIcons();
    }


    // ================= MENU PROFIL =================

    const btn = document.getElementById('profileBtn');
    const menu = document.getElementById('profileMenu');
    const profile = document.getElementById('profile');

    if (btn && menu && profile) {

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            menu.hidden = !menu.hidden;
        });

        document.addEventListener('click', function (e) {
            if (!profile.contains(e.target)) {
                menu.hidden = true;
            }
        });

    }


    // ================= LINK YANG BELUM AKTIF =================

    document.querySelectorAll('.menu a.soon, .dd-item.soon')
        .forEach(function (a) {
            a.addEventListener('click', function (e) {
                e.preventDefault();
            });
        });


    // ================= SIDEBAR RESPONSIF =================

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuBtn = document.getElementById('menuBtn');

    const closeMenu = function () {

        if (sidebar) {
            sidebar.classList.remove('open');
        }

        if (overlay) {
            overlay.classList.remove('show');
        }

    };


    if (menuBtn && sidebar && overlay) {

        menuBtn.addEventListener('click', function () {

            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');

        });

        overlay.addEventListener('click', closeMenu);

    }


    // Tutup sidebar menggunakan tombol Escape
    document.addEventListener('keydown', function (e) {

        if (e.key === 'Escape') {
            closeMenu();
        }

    });

});
</script>

</body>
</html>
