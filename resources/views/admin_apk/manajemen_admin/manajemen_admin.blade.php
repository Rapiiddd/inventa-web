<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Manajemen Akun Admin UKM | INVENTA</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin_apk/manajemen_admin.css') }}">
  @vite(['resources/js/app.js'])
</head>
<body>
  @include('admin_apk/partials.icons')

  <a class="skip-link" href="#konten">Lewati ke konten utama</a>

  <!-- ================= SIDEBAR ================= -->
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
            <li><a href="{{ route('manajemen_admin') }}" class="nav__link is-active" aria-current="page"><svg class="icon"><use href="#i-admin-ukm"/></svg><span>Admin UKM</span></a></li>
            <li><a href="{{ route('manajemen_user') }}" class="nav__link"><svg class="icon"><use href="#i-users"/></svg><span>User Mahasiswa</span></a></li>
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
          <span class="profile__status"><i class="dot dot--online" style="background:#6ffbbe;width:6px;height:6px;border-radius:50%;display:inline-block;"></i>Aktif</span>
        </div>
        <form action="{{ route('logout') }}" method="POST" style="margin: 0; display: inline;">
          @csrf
          <button type="submit" class="profile__logout" title="Keluar" aria-label="Keluar">
            <svg class="icon"><use href="#i-logout"/></svg>
          </button>
        </form>
      </div>
    </div>
  </aside>
  <div class="backdrop" data-nav-close></div>

  <!-- ================= KONTEN ================= -->
  <div class="content">
    <header class="topbar">
      <button type="button" class="topbar__menu" data-nav-open aria-controls="sidebar" aria-expanded="false" aria-label="Buka menu">
        <svg class="icon" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M3 5h14M3 10h14M3 15h14"/></svg>
      </button>
      <span class="topbar__title">INVENTA</span>
    </header>

    <main class="main" id="konten">
      <div class="page">

        <header class="page-header">
          <div>
            <h1 class="page-title">Manajemen Akun Admin UKM</h1>
            <p class="page-subtitle">Kelola akses dan status akun Admin UKM.</p>
          </div>
          <a href="{{ route('create_adminukm') }}"><button type="button" class="btn btn--primary"><svg class="icon" width="17" height="12" viewBox="0 0 17 12" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12.75 7.5V5.25H10.5V3.75H12.75V1.5H14.25V3.75H16.5V5.25H14.25V7.5H12.75V7.5M6 6C5.175 6 4.46875 5.70625 3.88125 5.11875C3.29375 4.53125 3 3.825 3 3C3 2.175 3.29375 1.46875 3.88125 0.88125C4.46875 0.29375 5.175 0 6 0C6.825 0 7.53125 0.29375 8.11875 0.88125C8.70625 1.46875 9 2.175 9 3C9 3.825 8.70625 4.53125 8.11875 5.11875C7.53125 5.70625 6.825 6 6 6V6M0 12V9.9C0 9.475 0.109375 9.08437 0.328125 8.72812C0.546875 8.37187 0.8375 8.1 1.2 7.9125C1.975 7.525 2.7625 7.23438 3.5625 7.04063C4.3625 6.84688 5.175 6.75 6 6.75C6.825 6.75 7.6375 6.84688 8.4375 7.04063C9.2375 7.23438 10.025 7.525 10.8 7.9125C11.1625 8.1 11.4531 8.37187 11.6719 8.72812C11.8906 9.08437 12 9.475 12 9.9V12H0V12M1.5 10.5H10.5V9.9C10.5 9.7625 10.4656 9.6375 10.3969 9.525C10.3281 9.4125 10.2375 9.325 10.125 9.2625C9.45 8.925 8.76875 8.67188 8.08125 8.50313C7.39375 8.33438 6.7 8.25 6 8.25C5.3 8.25 4.60625 8.33438 3.91875 8.50313C3.23125 8.67188 2.55 8.925 1.875 9.2625C1.7625 9.325 1.67188 9.4125 1.60312 9.525C1.53437 9.6375 1.5 9.7625 1.5 9.9V10.5V10.5M6 4.5C6.4125 4.5 6.76562 4.35312 7.05937 4.05937C7.35312 3.76562 7.5 3.4125 7.5 3C7.5 2.5875 7.35312 2.23438 7.05937 1.94062C6.76562 1.64687 6.4125 1.5 6 1.5C5.5875 1.5 5.23438 1.64687 4.94063 1.94062C4.64688 2.23438 4.5 2.5875 4.5 3C4.5 3.4125 4.64688 3.76562 4.94063 4.05937C5.23438 4.35312 5.5875 4.5 6 4.5V4.5M6 3V3V3V3V3V3V3V3V3V3M6 10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5" fill="white"/></svg><span>Tambah Admin UKM</span></button></a>
        </header>

        <section class="stats" aria-label="Ringkasan akun">
          <div class="stat">
            <div>
              <p class="stat__label">Total Akun Admin</p>
              <p class="stat__value">{{ $stats->total }}</p>
            </div>
            <div class="stat__icon stat__icon--total"><svg class="icon" width="22" height="16" viewBox="0 0 22 16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M0 16V13.2C0 12.6333 0.145833 12.1125 0.4375 11.6375C0.729167 11.1625 1.11667 10.8 1.6 10.55C2.63333 10.0333 3.68333 9.64583 4.75 9.3875C5.81667 9.12917 6.9 9 8 9C9.1 9 10.1833 9.12917 11.25 9.3875C12.3167 9.64583 13.3667 10.0333 14.4 10.55C14.8833 10.8 15.2708 11.1625 15.5625 11.6375C15.8542 12.1125 16 12.6333 16 13.2V16H0V16M18 16V13C18 12.2667 17.7958 11.5625 17.3875 10.8875C16.9792 10.2125 16.4 9.63333 15.65 9.15C16.5 9.25 17.3 9.42083 18.05 9.6625C18.8 9.90417 19.5 10.2 20.15 10.55C20.75 10.8833 21.2083 11.2542 21.525 11.6625C21.8417 12.0708 22 12.5167 22 13V16H18V16M8 8C6.9 8 5.95833 7.60833 5.175 6.825C4.39167 6.04167 4 5.1 4 4C4 2.9 4.39167 1.95833 5.175 1.175C5.95833 0.391667 6.9 0 8 0C9.1 0 10.0417 0.391667 10.825 1.175C11.6083 1.95833 12 2.9 12 4C12 5.1 11.6083 6.04167 10.825 6.825C10.0417 7.60833 9.1 8 8 8V8M18 4C18 5.1 17.6083 6.04167 16.825 6.825C16.0417 7.60833 15.1 8 14 8C13.8167 8 13.5833 7.97917 13.3 7.9375C13.0167 7.89583 12.7833 7.85 12.6 7.8C13.05 7.26667 13.3958 6.675 13.6375 6.025C13.8792 5.375 14 4.7 14 4C14 3.3 13.8792 2.625 13.6375 1.975C13.3958 1.325 13.05 0.733333 12.6 0.2C12.8333 0.116667 13.0667 0.0625 13.3 0.0375C13.5333 0.0125 13.7667 0 14 0C15.1 0 16.0417 0.391667 16.825 1.175C17.6083 1.95833 18 2.9 18 4V4M2 14H14V13.2C14 13.0167 13.9542 12.85 13.8625 12.7C13.7708 12.55 13.65 12.4333 13.5 12.35C12.6 11.9 11.6917 11.5625 10.775 11.3375C9.85833 11.1125 8.93333 11 8 11C7.06667 11 6.14167 11.1125 5.225 11.3375C4.30833 11.5625 3.4 11.9 2.5 12.35C2.35 12.4333 2.22917 12.55 2.1375 12.7C2.04583 12.85 2 13.0167 2 13.2V14V14M8 6C8.55 6 9.02083 5.80417 9.4125 5.4125C9.80417 5.02083 10 4.55 10 4C10 3.45 9.80417 2.97917 9.4125 2.5875C9.02083 2.19583 8.55 2 8 2C7.45 2 6.97917 2.19583 6.5875 2.5875C6.19583 2.97917 6 3.45 6 4C6 4.55 6.19583 5.02083 6.5875 5.4125C6.97917 5.80417 7.45 6 8 6V6M8 14V14V14V14V14V14V14V14V14V14V14V14V14V14M8 4V4V4V4V4V4V4V4V4V4"/></svg></div>
          </div>
          <div class="stat">
            <div>
              <p class="stat__label">Akun Aktif</p>
              <p class="stat__value">{{ $stats->aktif }}</p>
            </div>
            <div class="stat__icon stat__icon--active"><svg class="icon" width="22" height="21" viewBox="0 0 22 21" fill="currentColor" aria-hidden="true" focusable="false"><path d="M7.6 21L5.7 17.8L2.1 17L2.45 13.3L0 10.5L2.45 7.7L2.1 4L5.7 3.2L7.6 0L11 1.45L14.4 0L16.3 3.2L19.9 4L19.55 7.7L22 10.5L19.55 13.3L19.9 17L16.3 17.8L14.4 21L11 19.55L7.6 21V21M9.95 14.05L15.6 8.4L14.2 6.95L9.95 11.2L7.8 9.1L6.4 10.5L9.95 14.05V14.05"/></svg></div>
          </div>
          <div class="stat">
            <div>
              <p class="stat__label">Akun Dinonaktifkan</p>
              <p class="stat__value">{{ $stats->nonaktif }}</p>
            </div>
            <div class="stat__icon stat__icon--inactive"><svg class="icon" width="20" height="20" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><path d="M18.4 19.825L15.775 17.2H2.625V14.4C2.625 13.8333 2.77083 13.3125 3.0625 12.8375C3.35417 12.3625 3.74167 12 4.225 11.75C4.975 11.3667 5.7375 11.0583 6.5125 10.825C7.2875 10.5917 8.075 10.4167 8.875 10.3V10.3V10.3L0 1.425L1.425 0L19.825 18.4L18.4 19.825V19.825M4.625 15.2H13.775L10.775 12.2C10.7417 12.2 10.7167 12.2 10.7 12.2C10.6833 12.2 10.6583 12.2 10.625 12.2C9.69167 12.2 8.76667 12.3125 7.85 12.5375C6.93333 12.7625 6.025 13.1 5.125 13.55C4.975 13.6333 4.85417 13.75 4.7625 13.9C4.67083 14.05 4.625 14.2167 4.625 14.4V15.2V15.2M17.025 11.75C17.5083 11.9833 17.8917 12.3375 18.175 12.8125C18.4583 13.2875 18.6083 13.8 18.625 14.35V14.35L15.275 11C15.575 11.1167 15.8708 11.2333 16.1625 11.35C16.4542 11.4667 16.7417 11.6 17.025 11.75V11.75M12.825 8.55L11.35 7.075C11.7333 6.925 12.0417 6.67917 12.275 6.3375C12.5083 5.99583 12.625 5.61667 12.625 5.2C12.625 4.65 12.4292 4.17917 12.0375 3.7875C11.6458 3.39583 11.175 3.2 10.625 3.2C10.2083 3.2 9.82917 3.31667 9.4875 3.55C9.14583 3.78333 8.9 4.09167 8.75 4.475L7.275 3C7.65833 2.43333 8.14167 1.99167 8.725 1.675C9.30833 1.35833 9.94167 1.2 10.625 1.2C11.725 1.2 12.6667 1.59167 13.45 2.375C14.2333 3.15833 14.625 4.1 14.625 5.2C14.625 5.88333 14.4667 6.51667 14.15 7.1C13.8333 7.68333 13.3917 8.16667 12.825 8.55V8.55M13.775 15.2H4.625V15.2C4.625 15.2 4.67083 15.2 4.7625 15.2C4.85417 15.2 4.975 15.2 5.125 15.2C5.575 15.2 6.04167 15.2 6.525 15.2C7.00833 15.2 7.57917 15.2 8.2375 15.2C8.89583 15.2 9.67083 15.2 10.5625 15.2C11.4542 15.2 12.525 15.2 13.775 15.2V15.2V15.2V15.2V15.2M10.05 5.775V5.775V5.775V5.775V5.775V5.775V5.775V5.775V5.775"/></svg></div>
          </div>
        </section>

        <!-- Search and Filter Form -->
        <form id="filterForm" method="GET" action="{{ route('manajemen_admin') }}">
          <section class="toolbar" aria-label="Pencarian dan filter">
            <div class="search">
              <svg class="icon search__icon" width="14" height="18" viewBox="0 0 14 18" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12.45 13.5L7.725 8.775C7.35 9.075 6.91875 9.3125 6.43125 9.4875C5.94375 9.6625 5.425 9.75 4.875 9.75C3.5125 9.75 2.35938 9.27813 1.41562 8.33438C0.471875 7.39063 0 6.2375 0 4.875C0 3.5125 0.471875 2.35938 1.41562 1.41562C2.35938 0.471875 3.5125 0 4.875 0C6.2375 0 7.39063 0.471875 8.33438 1.41562C9.27813 2.35938 9.75 3.5125 9.75 4.875C9.75 5.425 9.6625 5.94375 9.4875 6.43125C9.3125 6.91875 9.075 7.35 8.775 7.725L13.5 12.45L12.45 13.5V13.5M4.875 8.25C5.8125 8.25 6.60938 7.92188 7.26562 7.26562C7.92188 6.60938 8.25 5.8125 8.25 4.875C8.25 3.9375 7.92188 3.14062 7.26562 2.48438C6.60938 1.82812 5.8125 1.5 4.875 1.5C3.9375 1.5 3.14062 1.82812 2.48438 2.48438C1.82812 3.14062 1.5 3.9375 1.5 4.875C1.5 5.8125 1.82812 6.60938 2.48438 7.26562C3.14062 7.92188 3.9375 8.25 4.875 8.25V8.25"/></svg>
              <input class="search__input" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari Nama Admin,email, atau UKM..." aria-label="Cari admin">
            </div>
            <div class="filters">
              <select class="select" name="ukm_id" aria-label="Filter UKM" onchange="this.form.submit()">
                <option value="">Filter UKM (Semua)</option>
                @foreach (($ukms ?? []) as $ukmItem)
                  <option value="{{ $ukmItem->id }}" {{ (string)($filters['ukm_id'] ?? '') === (string)$ukmItem->id ? 'selected' : '' }}>
                    {{ $ukmItem->nama_ukm }}
                  </option>
                @endforeach
              </select>
              <select class="select" name="status" aria-label="Filter status" onchange="this.form.submit()">
                <option value="" {{ empty($filters['status']) ? 'selected' : '' }}>Filter Status (Semua Status)</option>
                <option value="aktif" {{ ($filters['status'] ?? '') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ ($filters['status'] ?? '') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
              </select>
              <select class="select" name="sort" aria-label="Urutkan" onchange="this.form.submit()">
                <option value="terbaru" {{ ($filters['sort'] ?? '') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                <option value="terlama" {{ ($filters['sort'] ?? '') === 'terlama' ? 'selected' : '' }}>Terlama</option>
                <option value="nama_asc" {{ ($filters['sort'] ?? '') === 'nama_asc' ? 'selected' : '' }}>Nama A-Z</option>
                <option value="nama_desc" {{ ($filters['sort'] ?? '') === 'nama_desc' ? 'selected' : '' }}>Nama Z-A</option>
              </select>
              <a href="{{ route('manajemen_admin') }}" class="btn-reset" aria-label="Atur ulang filter" style="text-decoration: none;">
                <svg class="icon" width="12" height="12" viewBox="0 0 12 12" fill="currentColor" aria-hidden="true" focusable="false"><path d="M6 12C4.325 12 2.90625 11.4188 1.74375 10.2563C0.58125 9.09375 0 7.675 0 6C0 4.325 0.58125 2.90625 1.74375 1.74375C2.90625 0.58125 4.325 0 6 0C6.8625 0 7.6875 0.178125 8.475 0.534375C9.2625 0.890625 9.9375 1.4 10.5 2.0625V0H12V5.25H6.75V3.75H9.9C9.5 3.05 8.95312 2.5 8.25937 2.1C7.56562 1.7 6.8125 1.5 6 1.5C4.75 1.5 3.6875 1.9375 2.8125 2.8125C1.9375 3.6875 1.5 4.75 1.5 6C1.5 7.25 1.9375 8.3125 2.8125 9.1875C3.6875 10.0625 4.75 10.5 6 10.5C6.9625 10.5 7.83125 10.225 8.60625 9.675C9.38125 9.125 9.925 8.4 10.2375 7.5H11.8125C11.4625 8.825 10.75 9.90625 9.675 10.7437C8.6 11.5812 7.375 12 6 12V12"/></svg>
                <span class="btn-reset__label">Atur ulang</span>
              </a>
            </div>
          </section>
        </form>

        <section class="table-card" aria-label="Daftar akun admin UKM">
          <div class="table-wrap">
            <table class="table">
              <thead>
                <tr>
                  <th scope="col">UKM</th>
                  <th scope="col">Nama Admin</th>
                  <th scope="col">Kontak / Email</th>
                  <th scope="col" class="col-created">Tanggal dibuat</th>
                  <th scope="col" class="col-login">Terakhir login</th>
                  <th scope="col">Status</th>
                  <th scope="col"><center>Aksi</center></th>
                </tr>
              </thead>
              <tbody>
                @forelse ($admins as $admin)
                  @php
                    $nameParts = explode(' ', trim($admin->nama));
                    $initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
                  @endphp
                  <tr>
                    <td class="cell-ukm" data-label="UKM">
                      <span class="chip">{{ $admin->ukm->nama_ukm ?? '-' }}</span>
                    </td>
                    <td class="cell-admin" data-label="Nama Admin &amp; NIM">
                      <div class="user">
                        @if ($admin->foto_profil && Storage::disk('public')->exists($admin->foto_profil))
                          <img class="avatar" src="{{ asset('storage/' . $admin->foto_profil) }}" alt="" width="36" height="36" loading="lazy">
                        @else
                          <span class="avatar avatar--initials" aria-hidden="true">{{ $initials }}</span>
                        @endif
                        <div class="user__text">
                          <div class="user__name">{{ $admin->nama }}</div>
                          <!-- <div class="user__nim">{{ $admin->nim ? 'NIM: ' . $admin->nim : 'NIM: -' }}</div> -->
                        </div>
                      </div>
                    </td>
                    <td class="cell-contact" data-label="Kontak / Email">
                      <div class="contact__email">{{ $admin->email }}</div>
                      <div class="contact__phone">{{ $admin->no_hp ?? '-' }}</div>
                    </td>
                    <td class="col-created" data-label="Tanggal dibuat">
                      <span class="date">{{ $admin->created_at ? $admin->created_at->translatedFormat('d F Y') : '-' }}</span>
                    </td>
                    <td class="col-login" data-label="Terakhir login">
                      <span class="date">{{ $admin->last_login_at ? $admin->last_login_at->translatedFormat('d F Y') : '-' }}</span>
                    </td>
                    <td class="cell-status" data-label="Status">
                      <form id="status-form-{{ $admin->id }}" action="{{ route('toggle_status_adminukm', $admin->id) }}" method="POST" style="margin: 0;">
                        @csrf
                        @method('PATCH')
                        <label class="switch">
                          <input type="checkbox" role="switch" class="status-toggle-input" 
                                 data-admin-id="{{ $admin->id }}"
                                 data-admin-name="{{ $admin->nama }}"
                                 data-is-active="{{ $admin->aktif ? '1' : '0' }}"
                                 aria-label="Status akun {{ $admin->nama }}" {{ $admin->aktif ? 'checked' : '' }}>
                          <span class="switch__track" aria-hidden="true"></span>
                        </label>
                      </form>
                    </td>
                    <td class="cell-actions" data-label="Aksi">
                      <div class="actions">
                        <a href="{{ route('edit_adminukm', $admin->id) }}" class="icon-btn" title="Edit" aria-label="Edit {{ $admin->nama }}">
                          <svg class="icon" width="14" height="14" viewBox="0 0 14 14" fill="currentColor" aria-hidden="true" focusable="false"><path d="M1.5 12H2.56875L9.9 4.66875L8.83125 3.6L1.5 10.9312V12V12M0 13.5V10.3125L9.9 0.43125C10.05 0.29375 10.2156 0.1875 10.3969 0.1125C10.5781 0.0375 10.7688 0 10.9688 0C11.1687 0 11.3625 0.0375 11.55 0.1125C11.7375 0.1875 11.9 0.3 12.0375 0.45L13.0688 1.5C13.2188 1.6375 13.3281 1.8 13.3969 1.9875C13.4656 2.175 13.5 2.3625 13.5 2.55C13.5 2.75 13.4656 2.94062 13.3969 3.12188C13.3281 3.30313 13.2188 3.46875 13.0688 3.61875L3.1875 13.5H0V13.5M12 2.55V2.55L10.95 1.5V1.5L12 2.55V2.55M9.35625 4.14375L8.83125 3.6V3.6L9.9 4.66875V4.66875L9.35625 4.14375V4.14375"/></svg>
                        </a>

                        <form id="reset-form-{{ $admin->id }}" action="{{ route('reset_password_adminukm', $admin->id) }}" method="POST" style="display: inline;">
                          @csrf
                          <button type="button" class="icon-btn btn-reset-password" 
                                  data-admin-id="{{ $admin->id }}"
                                  data-admin-name="{{ $admin->nama }}"
                                  title="Reset kata sandi" aria-label="Reset kata sandi {{ $admin->nama }}">
                            <svg class="icon" width="18" height="9" viewBox="0 0 18 9" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4.5 6C4.0875 6 3.73438 5.85312 3.44062 5.55937C3.14687 5.26562 3 4.9125 3 4.5C3 4.0875 3.14687 3.73438 3.44062 3.44062C3.73438 3.14687 4.0875 3 4.5 3C4.9125 3 5.26562 3.14687 5.55937 3.44062C5.85312 3.73438 6 4.0875 6 4.5C6 4.9125 5.85312 5.26562 5.55937 5.55937C5.26562 5.85312 4.9125 6 4.5 6V6M4.5 9C3.25 9 2.1875 8.5625 1.3125 7.6875C0.4375 6.8125 0 5.75 0 4.5C0 3.25 0.4375 2.1875 1.3125 1.3125C2.1875 0.4375 3.25 0 4.5 0C5.3375 0 6.09687 0.20625 6.77812 0.61875C7.45937 1.03125 8 1.575 8.4 2.25H15L17.25 4.5L13.875 7.875L12.375 6.75L10.875 7.875L9.28125 6.75H8.4C8 7.425 7.45937 7.96875 6.77812 8.38125C6.09687 8.79375 5.3375 9 4.5 9V9M4.5 7.5C5.2 7.5 5.81563 7.2875 6.34688 6.8625C6.87813 6.4375 7.23125 5.9 7.40625 5.25H9.75L10.8375 6.01875L12.375 4.875L13.7063 5.90625L15.1125 4.5L14.3625 3.75H7.40625C7.23125 3.1 6.87813 2.5625 6.34688 2.1375C5.81563 1.7125 5.2 1.5 4.5 1.5C3.675 1.5 2.96875 1.79375 2.38125 2.38125C1.79375 2.96875 1.5 3.675 1.5 4.5C1.5 5.325 1.79375 6.03125 2.38125 6.61875C2.96875 7.20625 3.675 7.5 4.5 7.5V7.5"/></svg>
                          </button>
                        </form>

                        <!--
                        <form id="delete-form-{{ $admin->id }}" action="{{ route('destroy_adminukm', $admin->id) }}" method="POST" style="display: inline;">
                          @csrf
                          @method('DELETE')
                          <button type="button" class="icon-btn icon-btn--danger btn-delete-admin" 
                                  data-admin-id="{{ $admin->id }}"
                                  data-admin-name="{{ $admin->nama }}"
                                  title="Hapus" aria-label="Hapus {{ $admin->nama }}">
                            <svg class="icon" width="12" height="14" viewBox="0 0 12 14" fill="currentColor" aria-hidden="true" focusable="false"><path d="M2.25 13.5C1.8375 13.5 1.48438 13.3531 1.19062 13.0594C0.896875 12.7656 0.75 12.4125 0.75 12V2.25H0V0.75H3.75V0H8.25V0.75H12V2.25H11.25V12C11.25 12.4125 11.1031 12.7656 10.8094 13.0594C10.5156 13.3531 10.1625 13.5 9.75 13.5H2.25V13.5M9.75 2.25H2.25V12V12V12H9.75V12V12V2.25V2.25M3.75 10.5H5.25V3.75H3.75V10.5V10.5M6.75 10.5H8.25V3.75H6.75V10.5V10.5M2.25 2.25V2.25V12V12V12V12V12V12V2.25V2.25"/></svg>
                          </button>
                        </form>
                        -->
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" style="text-align: center; padding: 32px; color: #757684;">
                      Tidak ada data akun Admin UKM yang ditemukan.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <div class="table-footer">
            <p class="table-footer__info">
              Menampilkan <strong>{{ $admins->count() }}</strong> dari <strong>{{ $admins->total() }}</strong> Akun Admin
            </p>
            {{ $admins->links('partials.pagination') }}
          </div>
        </section>

      </div>
    </main>
  </div>

  @include('partials.alerts')

  <script src="{{ asset('js/admin_apk/manajemen_admin.js') }}" defer></script>
</body>
</html>
