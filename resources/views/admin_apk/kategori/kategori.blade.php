@php
    $total = $kategoris->total();
    $dari = $kategoris->firstItem() ?? 0;
    $hingga = $kategoris->lastItem() ?? 0;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kategori Alat | INVENTA Admin Portal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin_apk/kategori.css') }}">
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
                        <li><a href="{{ route('manajemen_user') }}" class="nav__link"><svg class="icon"><use href="#i-users"/></svg><span>User Mahasiswa</span></a></li>
                        <li><a href="{{ route('ukm.index') }}" class="nav__link"><svg class="icon"><use href="#i-ukm"/></svg><span>UKM</span></a></li>
                        <li><a href="{{ route('kategori') }}" class="nav__link is-active" aria-current="page"><svg class="icon"><use href="#i-kategori"/></svg><span>Kategori</span></a></li>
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

    {{-- ================= AREA UTAMA ================= --}}
    <main class="main" id="konten">
        <div class="container">

            <div class="page-head">
                <h1 class="page-head__title">Kategori Alat</h1>
                <a href="{{ route('create_kategori') }}" class="btn btn--success">
                    <svg class="icon"><use href="#i-plus"/></svg>
                    Tambah Kategori Baru
                </a>
            </div>

            <section class="card" aria-labelledby="judul-tabel">
                <h2 id="judul-tabel" class="sr-only">Daftar kategori alat</h2>

                <div class="toolbar">
                    <form id="searchForm" method="GET" action="{{ route('kategori') }}" style="margin: 0; width: 100%; display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                        <label class="search search--card" style="flex: 1; min-width: 200px;">
                            <svg class="icon search__icon"><use href="#i-search"/></svg>
                            <input type="search" id="searchKategori" name="search" value="{{ request('search', request('q', '')) }}"
                                   placeholder="Cari kategori, deskripsi atau nama alat..." aria-label="Cari kategori atau atribut alat">
                        </label>
                        <select name="status" id="filterStatus" aria-label="Filter status kategori"
                                onchange="this.form.submit()"
                                style="padding: 0 14px; height: 40px; border: 1.5px solid var(--border, #e2e4ee); border-radius: 10px; background: var(--surface, #fff); color: var(--text, #1a1a2e); font-size: 0.875rem; font-family: inherit; cursor: pointer; outline: none; min-width: 140px;">
                            <option value="">Semua Status</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </form>
                </div>

                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Nama</th>
                                <th scope="col">Deskripsi</th>                                
                                <th scope="col">Alat</th>
                                <th scope="col" class="t-center">Jumlah</th>
                                <th scope="col" class="t-center">Status</th>
                                <th scope="col" class="t-right">Kelola</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kategoris as $k)
                            <tr>
                                <td class="col-kategori">
                                    <div class="kategori">
                                        <div class="kategori__text">
                                            <p class="kategori__name">{{ $k->nama }}</p>
                                        </div>
                                    </div>
                                </td>
                               <td class="col-kategori">
                                    <div class="kategori">
                                        <div class="kategori__text">
                                            <p class="kategori__desc">{{ $k->deskripsi ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-alat" data-label="Alat">
                                    @php
                                        $alatItems = $k->alat_list ?? [];
                                        $shownAlat = array_slice($alatItems, 0, 4);
                                        $remainingCount = count($alatItems) - 4;
                                    @endphp
                                    <ul class="tags">
                                        @forelse ($shownAlat as $alatNama)
                                            <li>{{ $alatNama }}</li>
                                        @empty
                                            <li style="background: none; border: none; color: #757684; padding: 0;">-</li>
                                        @endforelse
                                        @if ($remainingCount > 0)
                                            <li style="font-weight: 600;">+{{ $remainingCount }}</li>
                                        @endif
                                    </ul>
                                </td>
                                <td class="col-jumlah t-center" data-label="Jumlah">
                                    <span class="jumlah">{{ number_format($k->jumlah_unit ?? 0, 0, ',', '.') }}</span>
                                    <span class="jumlah__unit">Unit</span>
                                </td>
                                <td class="col-status t-center" data-label="Status">
                                    <form id="status-form-{{ $k->id }}" action="{{ route('kategori.status', $k->id) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <label class="switch">
                                            <input type="checkbox" class="kategori-toggle-input"
                                                   data-kategori-id="{{ $k->id }}"
                                                   data-kategori-name="{{ $k->nama }}"
                                                   data-unit-count="{{ $k->jumlah_unit ?? 0 }}"
                                                   @checked($k->aktif) aria-label="Status aktif {{ $k->nama }}">
                                            <span class="switch__track"></span>
                                        </label>
                                    </form>
                                </td>
                                <td class="col-aksi t-right">
                                    <a href="{{ route('kategori.edit', $k->id) }}" class="icon-btn" aria-label="Kelola {{ $k->nama }}">
                                        <svg class="icon"><use href="#i-edit"/></svg>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 32px; color: #757684;">
                                    Tidak ada data kategori yang ditemukan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <p class="table-footer__info">Menampilkan {{ $dari }} - {{ $hingga }} dari total {{ $total }} kategori</p>
                    {{ $kategoris->links('partials.pagination_kategori') }}
                </div>
            </section>
        </div>
    </main>

@include('partials.alerts')

<script>
    (function () {
        'use strict';
        var body = document.body;

        // Sidebar drawer (tablet/mobile)
        function setSidebar(open) {
            body.classList.toggle('sidebar-open', open);
            document.querySelectorAll('.topbar__toggle').forEach(function (btn) {
                btn.setAttribute('aria-expanded', String(open));
            });
        }
        document.querySelectorAll('[data-sidebar-toggle]').forEach(function (el) {
            el.addEventListener('click', function () {
                setSidebar(!body.classList.contains('sidebar-open'));
            });
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setSidebar(false); });
        window.matchMedia('(min-width: 1024px)').addEventListener('change', function (e) {
            if (e.matches) setSidebar(false);
        });

        // Submenu toggle
        document.querySelectorAll('[data-submenu-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var group = btn.closest('.nav__group');
                var open = group.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', String(open));
            });
        });
    })();
</script>
<script src="{{ asset('js/admin_apk/kategori.js') }}" defer></script>
</body>
</html>
