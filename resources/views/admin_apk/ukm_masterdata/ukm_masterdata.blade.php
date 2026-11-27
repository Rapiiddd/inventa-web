<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Master Data UKM · Inventa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&family=Plus+Jakarta+Sans:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin_apk/ukm_masterdata.css') }}">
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
                        <li><a href="{{ route('ukm.index') }}" class="nav__link is-active" aria-current="page"><svg class="icon"><use href="#i-ukm"/></svg><span>UKM</span></a></li>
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

  <div class="page">
    <main class="main">
      <header class="page-head">
        <div class="page-head__text">
          <h1>Master Data UKM</h1>
          <p>Pengelolaan UKM secara realtime</p>
        </div>
        <a href="{{ route('ukm.create') }}" style="text-decoration: none;">
          <button type="button" class="btn btn--success">
            <div data-svg-wrapper data-layer="Icon" class="Icon">
              <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.75 11.25H8.25V8.25H11.25V6.75H8.25V3.75H6.75V6.75H3.75V8.25H6.75V11.25V11.25M7.5 15C6.4625 15 5.4875 14.8031 4.575 14.4094C3.6625 14.0156 2.86875 13.4812 2.19375 12.8062C1.51875 12.1312 0.984375 11.3375 0.590625 10.425C0.196875 9.5125 0 8.5375 0 7.5C0 6.4625 0.196875 5.4875 0.590625 4.575C0.984375 3.6625 1.51875 2.86875 2.19375 2.19375C2.86875 1.51875 3.6625 0.984375 4.575 0.590625C5.4875 0.196875 6.4625 0 7.5 0C8.5375 0 9.5125 0.196875 10.425 0.590625C11.3375 0.984375 12.1312 1.51875 12.8062 2.19375C13.4812 2.86875 14.0156 3.6625 14.4094 4.575C14.8031 5.4875 15 6.4625 15 7.5C15 8.54167 14.8031 9.5125 14.4094 10.425C14.0156 11.3375 13.4812 12.1312 12.8062 12.8062C12.1312 13.4812 11.3375 14.0156 10.425 14.4094C9.5125 14.8031 8.5375 15 7.5 15V15M7.5 13.5C9.175 13.5 10.5938 12.9188 11.7563 11.7563C12.9188 10.5938 13.5 9.175 13.5 7.5C13.5 5.825 12.9188 4.40625 11.7563 3.24375C10.5938 2.08125 9.175 1.5 7.5 1.5C5.825 1.5 4.40625 2.08125 3.24375 3.24375C2.08125 4.40625 1.5 5.825 1.5 7.5C1.5 9.175 2.08125 10.5938 3.24375 11.7563C4.40625 12.9188 5.825 13.5 7.5 13.5V13.5M7.5 7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5" fill="white"/>
              </svg>
            </div>
            <span>Tambah UKM</span>
          </button>
        </a>
      </header>

      <section class="kpis" aria-label="Ringkasan">
         <article class="kpi">
          <div class="kpi__body">
            <p class="kpi__label">Total UKM</p>
            <p class="kpi__value">{{ number_format($stats->total_ukm, 0, ',', '.') }}</p>
          </div>
          <span class="kpi__icon kpi__icon--blue-soft"><svg class="icon" aria-hidden="true" focusable="false" width="19" height="17" viewBox="0 0 19 17" fill="none"> <path d="M0 16.5V0H9.16667V3.66667H18.3333V16.5H0V16.5M1.83333 14.6667H7.33333V12.8333H1.83333V14.6667V14.6667M1.83333 11H7.33333V9.16667H1.83333V11V11M1.83333 7.33333H7.33333V5.5H1.83333V7.33333V7.33333M1.83333 3.66667H7.33333V1.83333H1.83333V3.66667V3.66667M9.16667 14.6667H16.5V5.5H9.16667V14.6667V14.6667M11 9.16667V7.33333H14.6667V9.16667H11V9.16667M11 12.8333V11H14.6667V12.8333H11V12.8333" fill="currentColor"/> </svg></span>
        </article>
        <article class="kpi">
          <div class="kpi__body">
            <p class="kpi__label">UKM Aktif</p>
            <p class="kpi__value">{{ number_format($stats->admin_ukm, 0, ',', '.') }}</p>
          </div>
          <span class="kpi__icon kpi__icon--green"><svg class="icon" aria-hidden="true" focusable="false" width="22" height="16" viewBox="0 0 22 16" fill="none"> <path d="M0 16V13.2C0 12.6333 0.145833 12.1125 0.4375 11.6375C0.729167 11.1625 1.11667 10.8 1.6 10.55C2.63333 10.0333 3.68333 9.64583 4.75 9.3875C5.81667 9.12917 6.9 9 8 9C9.1 9 10.1833 9.12917 11.25 9.3875C12.3167 9.64583 13.3667 10.0333 14.4 10.55C14.8833 10.8 15.2708 11.1625 15.5625 11.6375C15.8542 12.1125 16 12.6333 16 13.2V16H0ZM18 16V13C18 12.2667 17.7958 11.5625 17.3875 10.8875C16.9792 10.2125 16.4 9.63333 15.65 9.15C16.5 9.25 17.3 9.42083 18.05 9.6625C18.8 9.90417 19.5 10.2 20.15 10.55C20.75 10.8833 21.2083 11.2542 21.525 11.6625C21.8417 12.0708 22 12.5167 22 13V16H18ZM8 8C6.9 8 5.95833 7.60833 5.175 6.825C4.39167 6.04167 4 5.1 4 4C4 2.9 4.39167 1.95833 5.175 1.175C5.95833 0.391667 6.9 0 8 0C9.1 0 10.0417 0.391667 10.825 1.175C11.6083 1.95833 12 2.9 12 4C12 5.1 11.6083 6.04167 10.825 6.825C10.0417 7.60833 9.1 8 8 8ZM18 4C18 5.1 17.6083 6.04167 16.825 6.825C16.0417 7.60833 15.1 8 14 8C13.8167 8 13.5833 7.97917 13.3 7.9375C13.0167 7.89583 12.7833 7.85 12.6 7.8C13.05 7.26667 13.3958 6.675 13.6375 6.025C13.8792 5.375 14 4.7 14 4C14 3.3 13.8792 2.625 13.6375 1.975C13.3958 1.325 13.05 0.733333 12.6 0.2C12.8333 0.116667 13.0667 0.0625 13.3 0.0375C13.5333 0.0125 13.7667 0 14 0C15.1 0 16.0417 0.391667 16.825 1.175C17.6083 1.95833 18 2.9 18 4ZM2 14H14V13.2C14 13.0167 13.9542 12.85 13.8625 12.7C13.7708 12.55 13.65 12.4333 13.5 12.35C12.6 11.9 11.6917 11.5625 10.775 11.3375C9.85833 11.1125 8.93333 11 8 11C7.06667 11 6.14167 11.1125 5.225 11.3375C4.30833 11.5625 3.4 11.9 2.5 12.35C2.35 12.4333 2.22917 12.55 2.1375 12.7C2.04583 12.85 2 13.0167 2 13.2V14ZM8 6C8.55 6 9.02083 5.80417 9.4125 5.4125C9.80417 5.02083 10 4.55 10 4C10 3.45 9.80417 2.97917 9.4125 2.5875C9.02083 2.19583 8.55 2 8 2C7.45 2 6.97917 2.19583 6.5875 2.5875C6.19583 2.97917 6 3.45 6 4C6 4.55 6.19583 5.02083 6.5875 5.4125C6.97917 5.80417 7.45 6 8 6Z" fill="currentColor"/> </svg></span>
        </article>
        <article class="kpi">
          <div class="kpi__body">
            <p class="kpi__label">UKM Nonaktif</p>
            <p class="kpi__value">{{ number_format($stats->mahasiswa, 0, ',', '.') }}</p>
          </div>
          <span class="kpi__icon kpi__icon--blue"><svg class="icon" aria-hidden="true" focusable="false" width="22" height="16" viewBox="0 0 22 16" fill="none"> <path d="M0 16V13.2C0 12.6333 0.145833 12.1125 0.4375 11.6375C0.729167 11.1625 1.11667 10.8 1.6 10.55C2.63333 10.0333 3.68333 9.64583 4.75 9.3875C5.81667 9.12917 6.9 9 8 9C9.1 9 10.1833 9.12917 11.25 9.3875C12.3167 9.64583 13.3667 10.0333 14.4 10.55C14.8833 10.8 15.2708 11.1625 15.5625 11.6375C15.8542 12.1125 16 12.6333 16 13.2V16H0V16M18 16V13C18 12.2667 17.7958 11.5625 17.3875 10.8875C16.9792 10.2125 16.4 9.63333 15.65 9.15C16.5 9.25 17.3 9.42083 18.05 9.6625C18.8 9.90417 19.5 10.2 20.15 10.55C20.75 10.8833 21.2083 11.2542 21.525 11.6625C21.8417 12.0708 22 12.5167 22 13V16H18V16M8 8C6.9 8 5.95833 7.60833 5.175 6.825C4.39167 6.04167 4 5.1 4 4C4 2.9 4.39167 1.95833 5.175 1.175C5.95833 0.391667 6.9 0 8 0C9.1 0 10.0417 0.391667 10.825 1.175C11.6083 1.95833 12 2.9 12 4C12 5.1 11.6083 6.04167 10.825 6.825C10.0417 7.60833 9.1 8 8 8V8M18 4C18 5.1 17.6083 6.04167 16.825 6.825C16.0417 7.60833 15.1 8 14 8C13.8167 8 13.5833 7.97917 13.3 7.9375C13.0167 7.89583 12.7833 7.85 12.6 7.8C13.05 7.26667 13.3958 6.675 13.6375 6.025C13.8792 5.375 14 4.7 14 4C14 3.3 13.8792 2.625 13.6375 1.975C13.3958 1.325 13.05 0.733333 12.6 0.2C12.8333 0.116667 13.0667 0.0625 13.3 0.0375C13.5333 0.0125 13.7667 0 14 0C15.1 0 16.0417 0.391667 16.825 1.175C17.6083 1.95833 18 2.9 18 4V4M2 14H14V13.2C14 13.0167 13.9542 12.85 13.8625 12.7C13.7708 12.55 13.65 12.4333 13.5 12.35C12.6 11.9 11.6917 11.5625 10.775 11.3375C9.85833 11.1125 8.93333 11 8 11C7.06667 11 6.14167 11.1125 5.225 11.3375C4.30833 11.5625 3.4 11.9 2.5 12.35C2.35 12.4333 2.22917 12.55 2.1375 12.7C2.04583 12.85 2 13.0167 2 13.2V14V14M8 6C8.55 6 9.02083 5.80417 9.4125 5.4125C9.80417 5.02083 10 4.55 10 4C10 3.45 9.80417 2.97917 9.4125 2.5875C9.02083 2.19583 8.55 2 8 2C7.45 2 6.97917 2.19583 6.5875 2.5875C6.19583 2.97917 6 3.45 6 4C6 4.55 6.19583 5.02083 6.5875 5.4125C6.97917 5.80417 7.45 6 8 6V6M8 14V14V14V14V14V14V14V14V14V14V14V14V14V14M8 4V4V4V4V4V4V4V4V4V4" fill="currentColor"/> </svg></span>
        </article>
        <article class="kpi">
          <div class="kpi__body">
            <p class="kpi__label">Total Alat</p>
            <p class="kpi__value">{{ number_format($stats->total_alat, 0, ',', '.') }}</p>
          </div>
          <span class="kpi__icon kpi__icon--blue-soft"><svg class="icon" aria-hidden="true" focusable="false" width="19" height="15" viewBox="0 0 19 15" fill="none"> <path d="M9.16667 5.95833V5.95833V5.95833V5.95833V5.95833V5.95833V5.95833V5.95833V5.95833V5.95833V5.95833V5.95833M0 14.6667V12.8333H9.16667V14.6667H0V14.6667M2.75 11.9167C2.24583 11.9167 1.81424 11.7372 1.45521 11.3781C1.09618 11.0191 0.916667 10.5875 0.916667 10.0833V1.83333C0.916667 1.32917 1.09618 0.897569 1.45521 0.538542C1.81424 0.179514 2.24583 0 2.75 0H15.5833C16.0875 0 16.5191 0.179514 16.8781 0.538542C17.2372 0.897569 17.4167 1.32917 17.4167 1.83333H2.75V1.83333V1.83333V10.0833V10.0833V10.0833H9.16667V11.9167H2.75V11.9167M16.5 12.8333V5.5V5.5V5.5H12.8333V5.5V5.5V12.8333V12.8333V12.8333H16.5V12.8333V12.8333V12.8333M12.375 14.6667C11.9931 14.6667 11.6684 14.533 11.401 14.2656C11.1337 13.9983 11 13.6736 11 13.2917V5.04167C11 4.65972 11.1337 4.33507 11.401 4.06771C11.6684 3.80035 11.9931 3.66667 12.375 3.66667H16.9583C17.3403 3.66667 17.6649 3.80035 17.9323 4.06771C18.1997 4.33507 18.3333 4.65972 18.3333 5.04167V13.2917C18.3333 13.6736 18.1997 13.9983 17.9323 14.2656C17.6649 14.533 17.3403 14.6667 16.9583 14.6667H12.375V14.6667M14.6667 7.79167C14.8653 7.79167 15.0295 7.72292 15.1594 7.58542C15.2892 7.44792 15.3542 7.2875 15.3542 7.10417C15.3542 6.90556 15.2892 6.74132 15.1594 6.61146C15.0295 6.4816 14.8653 6.41667 14.6667 6.41667C14.4833 6.41667 14.3229 6.4816 14.1854 6.61146C14.0479 6.74132 13.9792 6.90556 13.9792 7.10417C13.9792 7.2875 14.0479 7.44792 14.1854 7.58542C14.3229 7.72292 14.4833 7.79167 14.6667 7.79167V7.79167M14.6667 9.16667V9.16667V9.16667V9.16667V9.16667V9.16667V9.16667V9.16667V9.16667V9.16667V9.16667V9.16667" fill="currentColor"/> </svg></span>
        </article>
      </section>

      <section class="panel" aria-labelledby="tbl-title">
        <h2 id="tbl-title" class="sr-only">Aktivitas dan performa per UKM</h2>

        <form id="filter-form" method="GET" action="{{ route('ukm.index') }}">
          <div class="panel__tools">
            <div class="search">
              <svg class="icon" aria-hidden="true" focusable="false" width="14" height="18" viewBox="0 0 14 18" fill="none"> <path d="M12.45 13.5L7.725 8.775C7.35 9.075 6.91875 9.3125 6.43125 9.4875C5.94375 9.6625 5.425 9.75 4.875 9.75C3.5125 9.75 2.35938 9.27813 1.41562 8.33438C0.471875 7.39063 0 6.2375 0 4.875C0 3.5125 0.471875 2.35938 1.41562 1.41562C2.35938 0.471875 3.5125 0 4.875 0C6.2375 0 7.39063 0.471875 8.33438 1.41562C9.27813 2.35938 9.75 3.5125 9.75 4.875C9.75 5.425 9.6625 5.94375 9.4875 6.43125C9.3125 6.91875 9.075 7.35 8.775 7.725L13.5 12.45L12.45 13.5V13.5M4.875 8.25C5.8125 8.25 6.60938 7.92188 7.26562 7.26562C7.92188 6.60938 8.25 5.8125 8.25 4.875C8.25 3.9375 7.92188 3.14062 7.26562 2.48438C6.60938 1.82812 5.8125 1.5 4.875 1.5C3.9375 1.5 3.14062 1.82812 2.48438 2.48438C1.82812 3.14062 1.5 3.9375 1.5 4.875C1.5 5.8125 1.82812 6.60938 2.48438 7.26562C3.14062 7.92188 3.9375 8.25 4.875 8.25V8.25" fill="currentColor"/> </svg>
              <input type="search" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama UKM..." aria-label="Cari nama UKM" autocomplete="off">
            </div>
            <div class="filters">
              <select class="select" id="filter-admin-status" name="status_admin" aria-label="Filter status admin" onchange="this.form.submit()">
                <option value="" {{ empty($filters['status_admin']) ? 'selected' : '' }}>Filter Status Admin (Semua Status)</option>
                <option value="aktif" {{ ($filters['status_admin'] ?? '') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ ($filters['status_admin'] ?? '') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                <option value="belum_ada" {{ ($filters['status_admin'] ?? '') === 'belum_ada' ? 'selected' : '' }}>Belum ada admin</option>
              </select>
              <select class="select" id="filter-ukm-status" name="status_ukm" aria-label="Filter status UKM" onchange="this.form.submit()">
                <option value="" {{ empty($filters['status_ukm']) ? 'selected' : '' }}>Filter Status UKM (Semua Status)</option>
                <option value="aktif" {{ ($filters['status_ukm'] ?? '') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ ($filters['status_ukm'] ?? '') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
              </select>
            </div>
          </div>
        </form>

        <div class="table-wrap">
          <table class="table" id="ukm-table">
            <thead>
              <tr>
                <th scope="col"><strong>Nama</strong></th>
                <th scope="col"><strong>Status admin</strong></th>
                <th scope="col" class="num"><strong>Total alat</strong></th>
                <th scope="col" class="num"><strong>Pinjaman aktif</strong></th>
                <th scope="col" class="center"><strong>Menunggu approval</strong></th>
                <th scope="col" class="num"><strong>Belum kembali</strong></th>
                <th scope="col"><strong>Status</strong></th>
                <th scope="col" class="num col-aksi"><strong>Aksi</strong></th>
              </tr>
            </thead>
            <tbody>
              @forelse ($ukms as $ukm)
                @php
                  $words = explode(' ', trim($ukm->nama_ukm));
                  $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                  
                  // Status admin diturunkan dari admin
                  if (!$ukm->admin_id || !$ukm->admin) {
                      $badgeClass = 'badge--empty';
                      $badgeText = 'Belum ada admin';
                  } elseif ($ukm->admin->aktif) {
                      $badgeClass = 'badge--active';
                      $badgeText = 'Aktif';
                  } else {
                      $badgeClass = 'badge--inactive';
                      $badgeText = 'Nonaktif';
                  }
                @endphp
                <tr>
                  <td class="col-ukm" data-label="UKM">
                    <div class="ukm">
                      @if ($ukm->logo && Storage::disk('public')->exists($ukm->logo))
                        <img src="{{ asset('storage/' . $ukm->logo) }}" alt="{{ $ukm->nama_ukm }}" width="36" height="36" style="border-radius: 8px; object-fit: cover; flex: none;">
                      @else
                        <span class="ukm__icon" style="font-weight: 600; font-size: 13px;">{{ $initials }}</span>
                      @endif
                      <span class="ukm__text">
                        <span class="ukm__name">{{ $ukm->nama_ukm }}</span>
                        <span class="ukm__loc">{{ $ukm->lokasi ?? '-' }}</span>
                      </span>
                    </div>
                  </td>

                  <td data-label="Status admin">
                    <span class="badge {{ $badgeClass }}">
                      <span class="badge__dot"></span>{{ $badgeText }}
                    </span>
                  </td>
                  <td class="num num--mono" data-label="Total alat"><center>{{ $ukm->total_alat ?? 0 }}</center></td>
                  <td class="num num--green" data-label="Pinjaman aktif"><center>{{ $ukm->pinjaman_aktif ?? 0 }}</center></td>
                  <td class="center num--orange" data-label="Menunggu approval"><center>{{ $ukm->menunggu_approval ?? 0 }}</center></td>
                  <td class="num num--red" data-label="Belum kembali"><center>{{ $ukm->belum_kembali ?? 0 }}</center></td>
                  <td class="cell-status" data-label="Status">
                    <form id="status-form-{{ $ukm->id }}" action="{{ route('ukm.status', $ukm->id) }}" method="POST" style="margin: 0;">
                      @csrf
                      @method('PATCH')
                      <label class="switch">
                        <input type="checkbox" role="switch" class="status-toggle-input" 
                               data-admin-id="{{ $ukm->id }}"
                               data-admin-name="{{ $ukm->nama_ukm }}"
                               data-is-active="{{ $ukm->aktif ? '1' : '0' }}"
                               aria-label="Status {{ $ukm->nama_ukm }}" {{ $ukm->aktif ? 'checked' : '' }}>
                        <span class="switch__track" aria-hidden="true"></span>
                      </label>
                    </form>
                  </td>
                  <td class="col-aksi t-right" data-label="Aksi">
                    <a href="{{ route('ukm.edit', $ukm->id) }}" class="icon-btn" aria-label="Kelola {{ $ukm->nama_ukm }}">
                      <svg class="icon" width="14" height="14"><use href="#i-edit"/></svg>
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" style="text-align: center; padding: 32px; color: var(--ink-mute);">
                    Tidak ada data UKM yang ditemukan.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
          <p class="empty" id="empty" hidden>Tidak ada UKM yang cocok.</p>
        </div>

        <footer class="panel__foot">
          <p class="count">
            Menampilkan <strong>{{ $ukms->firstItem() ?? 0 }} - {{ $ukms->lastItem() ?? 0 }}</strong> dari <strong>{{ $ukms->total() }} UKM</strong>
          </p>
          {{ $ukms->links('partials.pagination') }}
        </footer>
      </section>
    </main>
  </div>

  @include('partials.alerts')

  <script src="{{ asset('js/admin_apk/ukm_masterdata.js') }}" defer></script>
</body>
</html>
