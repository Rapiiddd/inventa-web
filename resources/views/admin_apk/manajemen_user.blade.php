<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Akun Mahasiswa | INVENTA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="{{ asset('css/admin_apk/manajemen_user.css') }}">

</head>
<body>

    @include('admin_apk/partials.icons')

    {{-- ===================== TOPBAR (hanya tampil di tablet/mobile) ===================== --}}
    <header class="topbar">
        <button type="button" class="topbar__toggle" data-sidebar-toggle aria-label="Buka menu" aria-controls="sidebar">
            <svg class="icon icon--lg" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
        <span class="topbar__brand">INVENTA</span>
    </header>

    <div class="backdrop" data-sidebar-toggle></div>

    {{-- ===================== SIDEBAR ===================== --}}
    <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
        <div class="sidebar__top">
            <a href="#" class="brand">
                <span class="brand__logo"><svg class="icon icon--lg"><use href="#i-logo"/></svg></span>
                <span class="brand__text">
                    <strong>INVENTA</strong>
                    <small>Admin Aplikasi</small>
                </span>
            </a>

            <p class="sidebar__label">Menu Utama</p>

            <nav class="nav">
                <div class="nav__group is-open">
                    <button type="button" class="nav__link nav__link--parent" data-submenu-toggle aria-expanded="true">
                        <svg class="icon"><use href="#i-database"/></svg>
                        <span>Master Data</span>
                        <svg class="icon nav__chevron"><use href="#i-chevron-nav"/></svg>
                    </button>

                    <ul class="nav__sub">
                        <li><a href="{{ route('manajemen_admin') }}" class="nav__link"><svg class="icon"><use href="#i-admin-ukm"/></svg><span>Admin UKM</span></a></li>
                        <li><a href="{{ route('manajemen_user') }}" class="nav__link is-active" aria-current="page"><svg class="icon"><use href="#i-users"/></svg><span>User Mahasiswa</span></a></li>
                        <li><a href="{{ route('ukm_masterdata') }}" class="nav__link"><svg class="icon"><use href="#i-ukm"/></svg><span>UKM</span></a></li>
                        <li><a href="{{ route('kategori') }}" class="nav__link"><svg class="icon"><use href="#i-kategori"/></svg><span>Kategori</span></a></li>
                    </ul>
                </div>

                <a href="{{ route('riwayat_peminjaman') }}" class="nav__link"><svg class="icon"><use href="#i-history"/></svg><span>Riwayat Peminjaman</span></a>
                <a href="{{ route('pengaturan_admin_apk') }}" class="nav__link"><svg class="icon"><use href="#i-settings"/></svg><span>Pengaturan</span></a>
            </nav>
        </div>

        <div class="sidebar__bottom">
            <div class="profile">
                <span class="avatar avatar--initials">RD</span>
                <div class="profile__info">
                    <strong>Raffael Deannova</strong>
                    <span class="profile__status"><i class="dot dot--online"></i>Aktif</span>
                </div>
                <form method="POST" action="{{ url('/logout') }}">
                    @csrf
                    <button type="submit" class="profile__logout" aria-label="Keluar">
                        <svg class="icon"><use href="#i-logout"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ===================== KONTEN UTAMA ===================== --}}
    <main class="main">
        <div class="container">

            {{-- Judul halaman --}}
            <div class="page-header">
                <div>
                    <h1 class="page-header__title">Manajemen Akun Mahasiswa</h1>
                    <p class="page-header__desc">Kelola akses dan status akun Mahasiswa</p>
                </div>
                <a href="#" class="btn btn--primary">
                    <svg class="icon"><use href="#i-user-plus"/></svg>
                    Tambah User Mahasiswa
                </a>
            </div>

            {{-- Kartu statistik --}}
            <section class="stats" aria-label="Ringkasan akun">
                <article class="stat">
                    <div class="stat__body">
                        <p class="stat__label">Total Akun Mahasiswa</p>
                        <p class="stat__value">104</p>
                    </div>
                    <span class="stat__icon stat__icon--total"><svg class="icon icon--lg"><use href="#i-users"/></svg></span>
                </article>

                <article class="stat">
                    <div class="stat__body">
                        <p class="stat__label">Akun Aktif</p>
                        <p class="stat__value">90</p>
                    </div>
                    <span class="stat__icon stat__icon--active"><svg class="icon icon--lg"><use href="#i-verified"/></svg></span>
                </article>

                <article class="stat">
                    <div class="stat__body">
                        <p class="stat__label">Akun Dinonaktifkan</p>
                        <p class="stat__value">14</p>
                    </div>
                    <span class="stat__icon stat__icon--inactive"><svg class="icon icon--lg"><use href="#i-user-off"/></svg></span>
                </article>
            </section>

            {{-- Toolbar: pencarian & filter --}}
            <form class="toolbar" method="GET" action="{{ url()->current() }}">
                <div class="field field--search">
                    <svg class="icon field__icon"><use href="#i-search"/></svg>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari Nama user, NIM, atau Email..." aria-label="Cari">
                </div>

                <div class="toolbar__filters">
                    <div class="field field--select">
                        <select name="ukm" aria-label="Filter UKM">
                            <option value="">Filter UKM (Semua)</option>
                            {{-- @foreach ($ukms as $ukm) <option value="{{ $ukm->id }}">{{ $ukm->nama }}</option> @endforeach --}}
                        </select>
                        <svg class="icon field__chevron"><use href="#i-chevron-down"/></svg>
                    </div>

                    <div class="field field--select">
                        <select name="status" aria-label="Filter status">
                            <option value="">Filter Status (Semua Status)</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                        <svg class="icon field__chevron"><use href="#i-chevron-down"/></svg>
                    </div>

                    <div class="field field--select">
                        <select name="urut" aria-label="Urutkan">
                            <option value="terkini">Urutkan: Terkini</option>
                            <option value="terlama">Urutkan: Terlama</option>
                            <option value="nama">Urutkan: Nama A-Z</option>
                        </select>
                        <svg class="icon field__chevron"><use href="#i-sort"/></svg>
                    </div>

                    <a href="{{ url()->current() }}" class="btn-icon btn-icon--filled" aria-label="Reset filter" title="Reset filter">
                        <svg class="icon"><use href="#i-refresh"/></svg>
                    </a>
                </div>
            </form>

            {{-- Tabel / kartu mahasiswa --}}
            <section class="card">
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Nama Mahasiswa &amp; NIM</th>
                                <th scope="col">Jurusan</th>
                                <th scope="col">Kontak / Email</th>
                                <th scope="col">Tanggal Dibuat</th>
                                <th scope="col">Terakhir Login</th>
                                <th scope="col">Status</th>
                                <th scope="col"><center>Aksi</center></th>
                            </tr>
                        </thead>

                        <tbody>
                            {{-- TODO: ganti baris statis ini dengan @foreach ($mahasiswas as $mhs) --}}
                            <tr>
                                <td class="cell-user">
                                    <div class="user">
                                        <img class="avatar" src="{{ asset('images/avatars/avatar-1.jpg') }}" alt="" width="36" height="36" loading="lazy">
                                        <div>
                                            <strong class="user__name">Achmad Hanafi</strong>
                                            <span class="user__nim">NIM: 2105346081</span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Jurusan">Teknik Elektro</td>
                                <td data-label="Kontak / Email">
                                    <div class="contact">
                                        <span class="contact__email">achmad.h@polines.ac.id</span>
                                        <span class="contact__phone">+62 812-4455-8901</span>
                                    </div>
                                </td>
                                <td data-label="Tanggal Dibuat" class="mono">24 April 2024</td>
                                <td data-label="Terakhir Login" class="mono">24 April 2024</td>
                                <td data-label="Status">
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="switch__track"></span>
                                        <span class="sr-only">Status akun Achmad Hanafi</span>
                                    </label>
                                </td>
                                <td class="cell-actions">
                                    <button type="button" class="btn-icon" aria-label="Edit"><svg class="icon"><use href="#i-edit"/></svg></button>
                                    <button type="button" class="btn-icon" aria-label="Reset password"><svg class="icon"><use href="#i-key"/></svg></button>
                                    <button type="button" class="btn-icon" aria-label="Hapus"><svg class="icon"><use href="#i-trash"/></svg></button>
                                </td>
                            </tr>

                            <tr>
                                <td class="cell-user">
                                    <div class="user">
                                        <img class="avatar" src="{{ asset('images/avatars/avatar-2.jpg') }}" alt="" width="36" height="36" loading="lazy">
                                        <div>
                                            <strong class="user__name">Haqqi Raya</strong>
                                            <span class="user__nim">NIM: 2105346081</span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Jurusan">Teknik Mesin</td>
                                <td data-label="Kontak / Email">
                                    <div class="contact">
                                        <span class="contact__email">haqqi.raya@polines.ac.id</span>
                                        <span class="contact__phone">+62 812-4455-8901</span>
                                    </div>
                                </td>
                                <td data-label="Tanggal Dibuat" class="mono">24 April 2024</td>
                                <td data-label="Terakhir Login" class="mono">24 April 2024</td>
                                <td data-label="Status">
                                    <label class="switch">
                                        <input type="checkbox">
                                        <span class="switch__track"></span>
                                        <span class="sr-only">Status akun Haqqi Raya</span>
                                    </label>
                                </td>
                                <td class="cell-actions">
                                    <button type="button" class="btn-icon" aria-label="Edit"><svg class="icon"><use href="#i-edit"/></svg></button>
                                    <button type="button" class="btn-icon" aria-label="Hapus"><svg class="icon"><use href="#i-trash"/></svg></button>
                                </td>
                            </tr>

                            <tr>
                                <td class="cell-user">
                                    <div class="user">
                                        <img class="avatar" src="{{ asset('images/avatars/avatar-1.jpg') }}" alt="" width="36" height="36" loading="lazy">
                                        <div>
                                            <strong class="user__name">Rafid A. Pratama</strong>
                                            <span class="user__nim">NIM: 2105346081</span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Jurusan">Teknik Bangunan</td>
                                <td data-label="Kontak / Email">
                                    <div class="contact">
                                        <span class="contact__email">rafid.p@polines.ac.id</span>
                                        <span class="contact__phone">+62 812-4455-8901</span>
                                    </div>
                                </td>
                                <td data-label="Tanggal Dibuat" class="mono">24 April 2024</td>
                                <td data-label="Terakhir Login" class="mono">24 April 2024</td>
                                <td data-label="Status">
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="switch__track"></span>
                                        <span class="sr-only">Status akun Rafid A. Pratama</span>
                                    </label>
                                </td>
                                <td class="cell-actions">
                                    <button type="button" class="btn-icon" aria-label="Edit"><svg class="icon"><use href="#i-edit"/></svg></button>
                                    <button type="button" class="btn-icon" aria-label="Reset password"><svg class="icon"><use href="#i-key"/></svg></button>
                                    <button type="button" class="btn-icon" aria-label="Hapus"><svg class="icon"><use href="#i-trash"/></svg></button>
                                </td>
                            </tr>

                            <tr>
                                <td class="cell-user">
                                    <div class="user">
                                        <img class="avatar" src="{{ asset('images/avatars/avatar-2.jpg') }}" alt="" width="36" height="36" loading="lazy">
                                        <div>
                                            <strong class="user__name">Raffael Deannova</strong>
                                            <span class="user__nim">NIM: 2105346081</span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Jurusan">Akuntansi</td>
                                <td data-label="Kontak / Email">
                                    <div class="contact">
                                        <span class="contact__email">raffael.d@polines.ac.id</span>
                                        <span class="contact__phone">+62 812-4455-8901</span>
                                    </div>
                                </td>
                                <td data-label="Tanggal Dibuat" class="mono">24 April 2024</td>
                                <td data-label="Terakhir Login" class="mono">24 April 2024</td>
                                <td data-label="Status">
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="switch__track"></span>
                                        <span class="sr-only">Status akun Raffael Deannova</span>
                                    </label>
                                </td>
                                <td class="cell-actions">
                                    <button type="button" class="btn-icon" aria-label="Edit"><svg class="icon"><use href="#i-edit"/></svg></button>
                                    <button type="button" class="btn-icon" aria-label="Reset password"><svg class="icon"><use href="#i-key"/></svg></button>
                                    <button type="button" class="btn-icon" aria-label="Hapus"><svg class="icon"><use href="#i-trash"/></svg></button>
                                </td>
                            </tr>

                            <tr>
                                <td class="cell-user">
                                    <div class="user">
                                        <span class="avatar avatar--initials" aria-hidden="true">DW</span>
                                        <div>
                                            <strong class="user__name">Dimas Wicaksono</strong>
                                            <span class="user__nim">NIM: 2105346081</span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Jurusan">Akuntansi</td>
                                <td data-label="Kontak / Email">
                                    <div class="contact">
                                        <span class="contact__email">dimas.w@polines.ac.id</span>
                                        <span class="contact__phone">+62 812-4455-8901</span>
                                    </div>
                                </td>
                                <td data-label="Tanggal Dibuat" class="mono">24 April 2024</td>
                                <td data-label="Terakhir Login" class="mono">24 April 2024</td>
                                <td data-label="Status">
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="switch__track"></span>
                                        <span class="sr-only">Status akun Dimas Wicaksono</span>
                                    </label>
                                </td>
                                <td class="cell-actions">
                                    <button type="button" class="btn-icon" aria-label="Edit"><svg class="icon"><use href="#i-edit"/></svg></button>
                                    <button type="button" class="btn-icon" aria-label="Reset password"><svg class="icon"><use href="#i-key"/></svg></button>
                                    <button type="button" class="btn-icon" aria-label="Hapus"><svg class="icon"><use href="#i-trash"/></svg></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Footer tabel: info & paginasi --}}
                <div class="card__footer">
                    <p class="card__info">Menampilkan <strong>5</strong> dari <strong>34</strong> Akun Admin</p>

                    <nav class="pagination" aria-label="Paginasi">
                        <span class="pagination__btn is-disabled" aria-disabled="true"><svg class="icon"><use href="#i-chevron-left"/></svg></span>
                        <a href="#" class="pagination__btn is-current" aria-current="page">1</a>
                        <a href="#" class="pagination__btn">2</a>
                        <a href="#" class="pagination__btn pagination__btn--hide-sm">3</a>
                        <span class="pagination__dots">&hellip;</span>
                        <a href="#" class="pagination__btn">7</a>
                        <a href="#" class="pagination__btn" aria-label="Halaman berikutnya"><svg class="icon"><use href="#i-chevron-right"/></svg></a>
                    </nav>
                </div>
            </section>

        </div>
    </main>

    <script src="{{ asset('js/admin_apk/manajemen_user.js') }}" defer></script>
</body>
</html>