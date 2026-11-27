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
    @vite(['resources/js/app.js'])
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
                @php
                    $authUser = auth()->user();
                    $authName = $authUser->nama ?? 'Admin';
                    $nameParts = explode(' ', trim($authName));
                    $authInitials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
                @endphp
                @if($authUser && $authUser->foto_profil && \Illuminate\Support\Facades\Storage::disk('public')->exists($authUser->foto_profil))
                    <div class="avatar" style="width:36px;height:36px;border-radius:8px;overflow:hidden;padding:0;flex:none;display:grid;place-items:center;">
                        <img src="{{ asset('storage/' . $authUser->foto_profil) }}" alt="{{ $authName }}" style="width:100%;height:100%;object-fit:cover;border-radius:8px;display:block;">
                    </div>
                @else
                    <span class="avatar avatar--initials">{{ $authInitials }}</span>
                @endif
                <div class="profile__info">
                    <strong>{{ $authName }}</strong>
                    <span class="profile__status"><i class="dot dot--online"></i>Aktif</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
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
                <a href="{{ route('create_mahasiswa') }}" class="btn btn--primary">
                    <svg class="icon"><use href="#i-user-plus"/></svg>
                    Tambah User Mahasiswa
                </a>
            </div>

            {{-- Kartu statistik --}}
            <section class="stats" aria-label="Ringkasan akun">
                <article class="stat">
                    <div class="stat__body">
                        <p class="stat__label">Total Akun Mahasiswa</p>
                        <p class="stat__value">{{ number_format($stats->total, 0, ',', '.') }}</p>
                    </div>
                    <span class="stat__icon stat__icon--total"><svg class="icon icon--lg"><use href="#i-users"/></svg></span>
                </article>

                <article class="stat">
                    <div class="stat__body">
                        <p class="stat__label">Akun Aktif</p>
                        <p class="stat__value">{{ number_format($stats->aktif, 0, ',', '.') }}</p>
                    </div>
                    <span class="stat__icon stat__icon--active"><svg class="icon icon--lg"><use href="#i-verified"/></svg></span>
                </article>

                <article class="stat">
                    <div class="stat__body">
                        <p class="stat__label">Akun Dinonaktifkan</p>
                        <p class="stat__value">{{ number_format($stats->nonaktif, 0, ',', '.') }}</p>
                    </div>
                    <span class="stat__icon stat__icon--inactive"><svg class="icon icon--lg"><use href="#i-user-off"/></svg></span>
                </article>
            </section>

            {{-- Toolbar: pencarian & filter --}}
            <form class="toolbar" method="GET" action="{{ route('manajemen_user') }}">
                <div class="field field--search">
                    <svg class="icon field__icon"><use href="#i-search"/></svg>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari Nama user, NIM, atau Email..." aria-label="Cari">
                </div>

                <div class="toolbar__filters">
                    <div class="field field--select">
                        <select name="status" aria-label="Filter status" onchange="this.form.submit()">
                            <option value="" {{ request('status') == '' ? 'selected' : '' }}>Filter Status (Semua Status)</option>
                            <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        <svg class="icon field__chevron"><use href="#i-chevron-down"/></svg>
                    </div>

                    <div class="field field--select">
                        <select name="sort" aria-label="Urutkan" onchange="this.form.submit()">
                            <option value="terbaru" {{ request('sort', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Urutkan: Terkini</option>
                            <option value="terlama" {{ request('sort') === 'terlama' ? 'selected' : '' }}>Urutkan: Terlama</option>
                            <option value="nama_asc" {{ request('sort') === 'nama_asc' ? 'selected' : '' }}>Urutkan: Nama A-Z</option>
                            <option value="nama_desc" {{ request('sort') === 'nama_desc' ? 'selected' : '' }}>Urutkan: Nama Z-A</option>
                        </select>
                        <svg class="icon field__chevron"><use href="#i-sort"/></svg>
                    </div>

                    <a href="{{ route('manajemen_user') }}" class="btn-icon btn-icon--filled" aria-label="Reset filter" title="Reset filter">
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
                                <th scope="col">Kontak / Email</th>
                                <th scope="col">Tanggal Dibuat</th>
                                <th scope="col">Terakhir Login</th>
                                <th scope="col">Status</th>
                                <th scope="col"><center>Aksi</center></th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($mahasiswas as $mhs)
                                @php
                                    $nameParts = explode(' ', trim($mhs->nama));
                                    $initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
                                @endphp
                                <tr>
                                    <td class="cell-user">
                                        <div class="user">
                                            @if ($mhs->foto_profil && \Illuminate\Support\Facades\Storage::disk('public')->exists($mhs->foto_profil))
                                                <img class="avatar" src="{{ asset('storage/' . $mhs->foto_profil) }}" alt="" width="36" height="36" loading="lazy">
                                            @else
                                                <span class="avatar avatar--initials" aria-hidden="true">{{ $initials }}</span>
                                            @endif
                                            <div>
                                                <strong class="user__name">{{ $mhs->nama }}</strong>
                                                <span class="user__nim">NIM: {{ $mhs->nim ? $mhs->nim : '-' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Kontak / Email">
                                        <div class="contact">
                                            <span class="contact__email">{{ $mhs->email }}</span>
                                            <span class="contact__phone">{{ $mhs->no_hp ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td data-label="Tanggal Dibuat" class="mono">
                                        {{ $mhs->created_at ? $mhs->created_at->locale('id')->isoFormat('D MMMM Y') : '-' }}
                                    </td>
                                    <td data-label="Terakhir Login" class="mono">
                                        {{ $mhs->last_login_at ? $mhs->last_login_at->locale('id')->isoFormat('D MMMM Y') : '-' }}
                                    </td>
                                    <td data-label="Status">
                                        <form id="status-form-{{ $mhs->id }}" action="{{ route('mahasiswa.status', $mhs->id) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            @method('PATCH')
                                            <label class="switch">
                                                <input type="checkbox" role="switch" class="status-toggle-input"
                                                       data-mhs-id="{{ $mhs->id }}"
                                                       data-mhs-name="{{ $mhs->nama }}"
                                                       data-is-active="{{ $mhs->aktif ? '1' : '0' }}"
                                                       aria-label="Status akun {{ $mhs->nama }}" {{ $mhs->aktif ? 'checked' : '' }}>
                                                <span class="switch__track"></span>
                                                <span class="sr-only">Status akun {{ $mhs->nama }}</span>
                                            </label>
                                        </form>
                                    </td>
                                    <td class="cell-actions">
                                        {{--
                                        <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn-icon" aria-label="Edit {{ $mhs->nama }}" title="Edit">
                                            <svg class="icon"><use href="#i-edit"/></svg>
                                        </a>
                                        --}}

                                        <form id="reset-form-{{ $mhs->id }}" action="{{ route('mahasiswa.reset_password', $mhs->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="button" class="btn-icon btn-reset-password"
                                                    data-mhs-id="{{ $mhs->id }}"
                                                    data-mhs-name="{{ $mhs->nama }}"
                                                    aria-label="Reset password {{ $mhs->nama }}" title="Reset password">
                                                <svg class="icon"><use href="#i-key"/></svg>
                                            </button>
                                        </form>
                                        <!--
                                        <form id="delete-form-{{ $mhs->id }}" action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn-icon btn-delete-mhs"
                                                    data-mhs-id="{{ $mhs->id }}"
                                                    data-mhs-name="{{ $mhs->nama }}"
                                                    aria-label="Hapus {{ $mhs->nama }}" title="Hapus">
                                                <svg class="icon"><use href="#i-trash"/></svg>
                                            </button>
                                        </form>
                                        -->
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 32px; color: #757684;">
                                        Tidak ada akun mahasiswa yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Footer tabel: info & paginasi --}}
                <div class="card__footer">
                    <p class="card__info">
                        Menampilkan <strong>{{ $mahasiswas->count() }}</strong> dari <strong>{{ $mahasiswas->total() }}</strong> akun mahasiswa
                    </p>

                    {{ $mahasiswas->links('partials.pagination_user') }}
                </div>
            </section>

        </div>
    </main>

    @include('partials.alerts')

    <script src="{{ asset('js/admin_apk/manajemen_user.js') }}" defer></script>
</body>
</html>
