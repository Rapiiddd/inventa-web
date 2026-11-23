<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Riwayat Peminjaman | INVENTA</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/admin_apk/riwayat_peminjaman.css') }}">
</head>
<body>

  @include('admin_apk/partials.icons')

  <!-- Overlay untuk menutup sidebar di layar kecil -->
  <div class="sidebar-backdrop" id="sidebarBackdrop" data-sidebar-toggle></div>

  <!-- ===================== SIDEBAR ===================== -->
  <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
    <div class="sidebar__top">
      <div class="brand">
        <div class="brand__logo"><svg class="icon icon--lg"><use href="#i-logo"/></svg></div>
        <div class="brand__text">
          <span class="brand__name">INVENTA</span>
          <span class="brand__role">Admin Aplikasi</span>
        </div>
        <button class="sidebar__close" id="sidebarClose" type="button" aria-label="Tutup menu">&times;</button>
      </div>

      <div class="nav-label">Menu Utama</div>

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
            <li><a href="{{ route('ukm_masterdata') }}" class="nav__link"><svg class="icon"><use href="#i-ukm"/></svg><span>UKM</span></a></li>
            <li><a href="{{ route('kategori') }}" class="nav__link"><svg class="icon"><use href="#i-kategori"/></svg><span>Kategori</span></a></li>
          </ul>
        </div>

        <a href="{{ route('riwayat_peminjaman') }}" class="nav__link is-active" aria-current="page">
          <svg class="icon"><use href="#i-history"/></svg>
          <span>Riwayat Peminjaman</span>
        </a>

        <a href="{{ route('pengaturan_admin_apk') }}" class="nav__link">
          <svg class="icon"><use href="#i-settings"/></svg>
          <span>Pengaturan</span>
        </a>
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
          <img class="profile__avatar" src="{{ asset('storage/' . $authUser->foto_profil) }}" alt="{{ $authName }}" style="width:36px;height:36px;border-radius:8px;object-fit:cover;flex-shrink:0;">
        @else
          <div class="profile__avatar">{{ $authInitials }}</div>
        @endif
        <div class="profile__info">
          <div class="profile__name">{{ $authName }}</div>
          <div class="profile__status"><svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="6" height="6" rx="3" fill="#6FFBBE"/></svg><span>Aktif</span></div>
        </div>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
          @csrf
          <button type="submit" class="profile__logout" title="Keluar" aria-label="Keluar" style="background:none;border:none;cursor:pointer;padding:0;display:flex;align-items:center;">
            <svg class="icon"><use href="#i-logout"/></svg>
          </button>
        </form>
      </div>
    </div>
  </aside>

  <!-- ===================== KONTEN ===================== -->
  <div class="layout">

    <!-- Topbar (hanya tampil di layar kecil) -->
    <header class="topbar">
      <button class="topbar__toggle" id="sidebarToggle" type="button" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
      <span class="topbar__title">INVENTA</span>
    </header>

    <main class="main">

      <!-- Header + statistik -->
      <section class="card card--header">
        <div class="card__glow"></div>
        <h1 class="page-title">Riwayat Peminjaman</h1>

        <div class="stats">
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Total Peminjaman</span><svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M1.5 15C1.0875 15 0.734375 14.8531 0.440625 14.5594C0.146875 14.2656 0 13.9125 0 13.5V3C0 2.5875 0.146875 2.23438 0.440625 1.94062C0.734375 1.64687 1.0875 1.5 1.5 1.5H2.25V0H3.75V1.5H9.75V0H11.25V1.5H12C12.4125 1.5 12.7656 1.64687 13.0594 1.94062C13.3531 2.23438 13.5 2.5875 13.5 3V13.5C13.5 13.9125 13.3531 14.2656 13.0594 14.5594C12.7656 14.8531 12.4125 15 12 15H1.5V15M1.5 13.5H12V13.5V13.5V6H1.5V13.5V13.5V13.5V13.5M1.5 4.5H12V3V3V3H1.5V3V3V4.5V4.5M1.5 4.5V3V3V3V3V3V3V4.5V4.5V4.5M3 9V7.5H10.5V9H3V9M3 12V10.5H8.25V12H3V12" fill="#00288E"/></svg></div>
            <div class="stat__value">1.248</div>
          </div>
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Approval</span><svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M5.7 15.75L4.275 13.35L1.575 12.75L1.8375 9.975L0 7.875L1.8375 5.775L1.575 3L4.275 2.4L5.7 0L8.25 1.0875L10.8 0L12.225 2.4L14.925 3L14.6625 5.775L16.5 7.875L14.6625 9.975L14.925 12.75L12.225 13.35L10.8 15.75L8.25 14.6625L5.7 15.75V15.75M6.3375 13.8375L8.25 13.0125L10.2 13.8375L11.25 12.0375L13.3125 11.55L13.125 9.45L14.5125 7.875L13.125 6.2625L13.3125 4.1625L11.25 3.7125L10.1625 1.9125L8.25 2.7375L6.3 1.9125L5.25 3.7125L3.1875 4.1625L3.375 6.2625L1.9875 7.875L3.375 9.45L3.1875 11.5875L5.25 12.0375L6.3375 13.8375V13.8375M8.25 7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875M7.4625 10.5375L11.7 6.3L10.65 5.2125L7.4625 8.4L5.85 6.825L4.8 7.875L7.4625 10.5375V10.5375" fill="#00563A"/></svg></div>
            <div class="stat__value">342</div>
          </div>
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Pending</span><svg width="17" height="15" viewBox="0 0 17 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M0 14.25L8.25 0L16.5 14.25H0V14.25M2.5875 12.75H13.9125L8.25 3L2.5875 12.75V12.75M8.25 12C8.4625 12 8.64062 11.9281 8.78438 11.7844C8.92813 11.6406 9 11.4625 9 11.25C9 11.0375 8.92813 10.8594 8.78438 10.7156C8.64062 10.5719 8.4625 10.5 8.25 10.5C8.0375 10.5 7.85938 10.5719 7.71562 10.7156C7.57187 10.8594 7.5 11.0375 7.5 11.25C7.5 11.4625 7.57187 11.6406 7.71562 11.7844C7.85938 11.9281 8.0375 12 8.25 12V12M7.5 9.75H9V6H7.5V9.75V9.75M8.25 7.875V7.875V7.875V7.875V7.875" fill="#9D4300"/></svg></div>
            <div class="stat__value">14</div>
          </div>
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Belum Kembali</span><span class="stat__alert">!</span></div>
            <div class="stat__value">1</div>
          </div>
        </details>
      </section>

      <!-- Pencarian & filter -->
      <section class="card card--filters">
        <div class="toolbar">
          <label class="search">
            <span class="search__icon"><svg width="14" height="18" viewBox="0 0 14 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12.45 13.5L7.725 8.775C7.35 9.075 6.91875 9.3125 6.43125 9.4875C5.94375 9.6625 5.425 9.75 4.875 9.75C3.5125 9.75 2.35938 9.27813 1.41562 8.33438C0.471875 7.39063 0 6.2375 0 4.875C0 3.5125 0.471875 2.35938 1.41562 1.41562C2.35938 0.471875 3.5125 0 4.875 0C6.2375 0 7.39063 0.471875 8.33438 1.41562C9.27813 2.35938 9.75 3.5125 9.75 4.875C9.75 5.425 9.6625 5.94375 9.4875 6.43125C9.3125 6.91875 9.075 7.35 8.775 7.725L13.5 12.45L12.45 13.5V13.5M4.875 8.25C5.8125 8.25 6.60938 7.92188 7.26562 7.26562C7.92188 6.60938 8.25 5.8125 8.25 4.875C8.25 3.9375 7.92188 3.14062 7.26562 2.48438C6.60938 1.82812 5.8125 1.5 4.875 1.5C3.9375 1.5 3.14062 1.82812 2.48438 2.48438C1.82812 3.14062 1.5 3.9375 1.5 4.875C1.5 5.8125 1.82812 6.60938 2.48438 7.26562C3.14062 7.92188 3.9375 8.25 4.875 8.25V8.25" fill="#444653"/></svg></span>
            <input type="search" class="search__input" placeholder="Cari user,kategori, atau ID Peminjaman...">
          </label>
          <button type="button" class="btn-date">
            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M1.5 15C1.0875 15 0.734375 14.8531 0.440625 14.5594C0.146875 14.2656 0 13.9125 0 13.5V3C0 2.5875 0.146875 2.23438 0.440625 1.94062C0.734375 1.64687 1.0875 1.5 1.5 1.5H2.25V0H3.75V1.5H9.75V0H11.25V1.5H12C12.4125 1.5 12.7656 1.64687 13.0594 1.94062C13.3531 2.23438 13.5 2.5875 13.5 3V13.5C13.5 13.9125 13.3531 14.2656 13.0594 14.5594C12.7656 14.8531 12.4125 15 12 15H1.5V15M1.5 13.5H12V13.5V13.5V6H1.5V13.5V13.5V13.5V13.5M1.5 4.5H12V3V3V3H1.5V3V3V4.5V4.5M1.5 4.5V3V3V3V3V3V3V4.5V4.5V4.5" fill="#444653"/></svg>
            <span>Hari ini (26 Sep 2024)</span>
            <svg width="8" height="5" viewBox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 4.93333L0 0.933333L0.933333 0L4 3.06667L7.06667 0L8 0.933333L4 4.93333V4.93333" fill="#444653"/></svg>
          </button>
        </div>

        <div class="chips">
          <span class="chips__label">Filter Kategori:</span>
          <button type="button" class="chip chip--active">Semua Aktivitas (1,248)</button>
          <button type="button" class="chip">Approval (342)</button>
          <button type="button" class="chip">Peminjaman (589)</button>
          <button type="button" class="chip">Master Data (214)</button>
          <button type="button" class="chip">Autentikasi &amp; Akun (103)</button>
        </div>
      </section>

      <!-- Tabel -->
      <section class="card card--table">
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Kategori</th>
                <th>Pengguna</th>
                <th class="col-desc">Deskripsi Aktivitas &amp; Objek Target</th>
                <th>ID Peminjaman</th>
                <th class="text-right">Aksi</th>
              </tr>
            </thead>
            <tbody>

              <!-- Baris 1 -->
              <tr>
                <td class="c-waktu" data-label="Waktu">
                  <span class="mono">26 September 2026</span>
                </td>
                <td class="c-kategori" data-label="Kategori">
                  <span class="badge badge--green"><svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="6" height="6" rx="3" fill="#00563A"/></svg>Approval</span>
                </td>
                <td class="c-user" data-label="Pengguna">
                  <div class="user__name">Achmad Hanafi</div>
                  <div class="user__role">Admin UKM Fotografi</div>
                </td>
                <td class="c-desc" data-label="Deskripsi">
                  <p class="desc">Menyetujui pengajuan peminjaman <span class="hl">Kamera DSLR Canon EOS 80D</span> oleh peminjam Raffael Deannova (NIM: 2104111)</p>
                  <div class="meta">
                    <span class="meta__item"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M7.75833 8.575L8.575 7.75833L6.41667 5.6V2.91667H5.25V6.06667L7.75833 8.575V8.575M5.83333 11.6667C5.02639 11.6667 4.26806 11.5135 3.55833 11.2073C2.84861 10.901 2.23125 10.4854 1.70625 9.96042C1.18125 9.43542 0.765625 8.81806 0.459375 8.10833C0.153125 7.39861 0 6.64028 0 5.83333C0 5.02639 0.153125 4.26806 0.459375 3.55833C0.765625 2.84861 1.18125 2.23125 1.70625 1.70625C2.23125 1.18125 2.84861 0.765625 3.55833 0.459375C4.26806 0.153125 5.02639 0 5.83333 0C6.64028 0 7.39861 0.153125 8.10833 0.459375C8.81806 0.765625 9.43542 1.18125 9.96042 1.70625C10.4854 2.23125 10.901 2.84861 11.2073 3.55833C11.5135 4.26806 11.6667 5.02639 11.6667 5.83333C11.6667 6.64028 11.5135 7.39861 11.2073 8.10833C10.901 8.81806 10.4854 9.43542 9.96042 9.96042C9.43542 10.4854 8.81806 10.901 8.10833 11.2073C7.39861 11.5135 6.64028 11.6667 5.83333 11.6667V11.6667M5.83333 5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333M5.83333 10.5C7.12639 10.5 8.22743 10.0455 9.13646 9.13646C10.0455 8.22743 10.5 7.12639 10.5 5.83333C10.5 4.54028 10.0455 3.43924 9.13646 2.53021C8.22743 1.62118 7.12639 1.16667 5.83333 1.16667C4.54028 1.16667 3.43924 1.62118 2.53021 2.53021C1.62118 3.43924 1.16667 4.54028 1.16667 5.83333C1.16667 7.12639 1.62118 8.22743 2.53021 9.13646C3.43924 10.0455 4.54028 10.5 5.83333 10.5V10.5" fill="#444653"/></svg>Durasi: 3 Hari (27-30 Sep)</span>
                    <span class="meta__dot">&bull;</span>
                    <span class="meta__item"><svg width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4.43333 8.77917L8.54583 4.66667L7.72917 3.85L4.43333 7.14583L2.77083 5.48333L1.95417 6.3L4.43333 8.77917V8.77917M1.16667 11.6667C0.845833 11.6667 0.571181 11.5524 0.342708 11.324C0.114236 11.0955 0 10.8208 0 10.5V2.33333C0 2.0125 0.114236 1.73785 0.342708 1.50937C0.571181 1.2809 0.845833 1.16667 1.16667 1.16667H3.61667C3.74306 0.816667 3.95451 0.534722 4.25104 0.320833C4.54757 0.106944 4.88056 0 5.25 0C5.61944 0 5.95243 0.106944 6.24896 0.320833C6.54549 0.534722 6.75694 0.816667 6.88333 1.16667H9.33333C9.65417 1.16667 9.92882 1.2809 10.1573 1.50937C10.3858 1.73785 10.5 2.0125 10.5 2.33333V10.5C10.5 10.8208 10.3858 11.0955 10.1573 11.324C9.92882 11.5524 9.65417 11.6667 9.33333 11.6667H1.16667V11.6667M1.16667 10.5H9.33333V10.5V10.5V2.33333V2.33333V2.33333H1.16667V2.33333V2.33333V10.5V10.5V10.5V10.5M5.25 1.89583C5.37639 1.89583 5.4809 1.85451 5.56354 1.77188C5.64618 1.68924 5.6875 1.58472 5.6875 1.45833C5.6875 1.33194 5.64618 1.22743 5.56354 1.14479C5.4809 1.06215 5.37639 1.02083 5.25 1.02083C5.12361 1.02083 5.0191 1.06215 4.93646 1.14479C4.85382 1.22743 4.8125 1.33194 4.8125 1.45833C4.8125 1.58472 4.85382 1.68924 4.93646 1.77188C5.0191 1.85451 5.12361 1.89583 5.25 1.89583V1.89583M1.16667 10.5V10.5V10.5V2.33333V2.33333V2.33333V2.33333V2.33333V2.33333V10.5V10.5V10.5V10.5V10.5" fill="#444653"/></svg>Status Berkas: Lengkap</span>
                  </div>
                </td>
                <td class="c-id" data-label="ID">
                  <span class="tag mono">#REQ-2024-0981</span>
                </td>
                <td class="c-aksi">
                  <a href="#" class="btn-detail">Detail <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3.06667 4L0 0.933333L0.933333 0L4.93333 4L0.933333 8L0 7.06667L3.06667 4V4" fill="#131B2E"/></svg></a>
                </td>
              </tr>

              <!-- Baris 2 -->
              <tr>
                <td class="c-waktu" data-label="Waktu">
                  <span class="mono">26 September 2026</span>
                </td>
                <td class="c-kategori" data-label="Kategori">
                  <span class="badge badge--blue"><svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="6" height="6" rx="3" fill="#00288E"/></svg>Pengajuan</span>
                </td>
                <td class="c-user" data-label="Pengguna">
                  <div class="user__name">Raffael Deannova</div>
                  <div class="user__role">Mahasiswa (NIM: 2104111)</div>
                </td>
                <td class="c-desc" data-label="Deskripsi">
                  <p class="desc">Mengajukan permohonan peminjaman unit <span class="hl">Kamera DSLR &amp; Tripod</span> untuk kegiatan pameran UKM Fotografi</p>
                  <div class="meta">
                    <span class="meta__item"><svg width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M2.33333 9.33333H7V8.16667H2.33333V9.33333V9.33333M2.33333 7H7V5.83333H2.33333V7V7M1.16667 11.6667C0.845833 11.6667 0.571181 11.5524 0.342708 11.324C0.114236 11.0955 0 10.8208 0 10.5V1.16667C0 0.845833 0.114236 0.571181 0.342708 0.342708C0.571181 0.114236 0.845833 0 1.16667 0H5.83333L9.33333 3.5V10.5C9.33333 10.8208 9.2191 11.0955 8.99063 11.324C8.76215 11.5524 8.4875 11.6667 8.16667 11.6667H1.16667V11.6667M5.25 4.08333V1.16667H1.16667V1.16667V1.16667V10.5V10.5V10.5H8.16667V10.5V10.5V4.08333H5.25V4.08333M1.16667 1.16667V1.16667V4.08333V4.08333V1.16667V4.08333V4.08333V10.5V10.5V10.5V10.5V10.5V10.5V1.16667V1.16667V1.16667V1.16667" fill="#444653"/></svg>Surat Rekomendasi Terlampir</span>
                  </div>
                </td>
                <td class="c-id" data-label="ID">
                  <span class="tag mono">#REQ-2024-0981</span>
                </td>
                <td class="c-aksi">
                  <a href="#" class="btn-detail">Detail <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3.06667 4L0 0.933333L0.933333 0L4.93333 4L0.933333 8L0 7.06667L3.06667 4V4" fill="#131B2E"/></svg></a>
                </td>
              </tr>

              <!-- Baris 3 -->
              <tr>
                <td class="c-waktu" data-label="Waktu">
                  <span class="mono">22 September 2026</span>
                </td>
                <td class="c-kategori" data-label="Kategori">
                  <span class="badge badge--indigo"><svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="6" height="6" rx="3" fill="#00288E"/></svg>Inventory</span>
                </td>
                <td class="c-user" data-label="Pengguna">
                  <div class="user__name">Haqqi Raya</div>
                  <div class="user__role">Admin UKM Musik</div>
                </td>
                <td class="c-desc" data-label="Deskripsi">
                  <p class="desc">Menambahkan unit alat inventaris baru ke katalog UKM Musik: <span class="hl">Sound Mixer Audio Yamaha MG12XU</span> (Total 5 Unit Baru)</p>
                  <div class="meta">
                    <span class="meta__item"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M11.3167 7.14583L7.14583 11.3167C7.02917 11.4333 6.89792 11.5208 6.75208 11.5792C6.60625 11.6375 6.46042 11.6667 6.31458 11.6667C6.16875 11.6667 6.02292 11.6375 5.87708 11.5792C5.73125 11.5208 5.6 11.4333 5.48333 11.3167L0.335417 6.16875C0.228472 6.06181 0.145833 5.93785 0.0875 5.79688C0.0291667 5.6559 0 5.50764 0 5.35208V1.16667C0 0.845833 0.114236 0.571181 0.342708 0.342708C0.571181 0.114236 0.845833 0 1.16667 0H5.35208C5.50764 0 5.65833 0.0315972 5.80417 0.0947917C5.95 0.157986 6.07639 0.243056 6.18333 0.35L11.3167 5.49792C11.4333 5.61458 11.5184 5.74583 11.5719 5.89167C11.6253 6.0375 11.6521 6.18333 11.6521 6.32917C11.6521 6.475 11.6253 6.6184 11.5719 6.75938C11.5184 6.90035 11.4333 7.02917 11.3167 7.14583V7.14583M6.31458 10.5L10.4854 6.32917V6.32917V6.32917L5.3375 1.16667H1.16667V1.16667V1.16667V5.3375V5.3375V5.3375L6.31458 10.5V10.5V10.5V10.5M2.625 3.5C2.86806 3.5 3.07465 3.41493 3.24479 3.24479C3.41493 3.07465 3.5 2.86806 3.5 2.625C3.5 2.38194 3.41493 2.17535 3.24479 2.00521C3.07465 1.83507 2.86806 1.75 2.625 1.75C2.38194 1.75 2.17535 1.83507 2.00521 2.00521C1.83507 2.17535 1.75 2.38194 1.75 2.625C1.75 2.86806 1.83507 3.07465 2.00521 3.24479C2.17535 3.41493 2.38194 3.5 2.625 3.5V3.5M5.83333 5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333" fill="#444653"/></svg>Kategori: Audio Pro</span>
                    <span class="meta__dot">&bull;</span>
                    <span class="meta__item"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M1.75 9.33333V5.25H2.91667V9.33333H1.75V9.33333M5.25 9.33333V5.25H6.41667V9.33333H5.25V9.33333M0 11.6667V10.5H11.6667V11.6667H0V11.6667M8.75 9.33333V5.25H9.91667V9.33333H8.75V9.33333M0 4.08333V2.91667L5.83333 0L11.6667 2.91667V4.08333H0V4.08333M2.59583 2.91667H5.83333H9.07083H2.59583V2.91667M2.59583 2.91667H9.07083L5.83333 1.3125L2.59583 2.91667V2.91667" fill="#444653"/></svg>Sumber: Hibah Rektorat 2024</span>
                  </div>
                </td>
                <td class="c-id" data-label="ID">
                  <span class="tag mono">#INV-MUS-042</span>
                </td>
                <td class="c-aksi">
                  <a href="#" class="btn-detail">Detail <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3.06667 4L0 0.933333L0.933333 0L4.93333 4L0.933333 8L0 7.06667L3.06667 4V4" fill="#131B2E"/></svg></a>
                </td>
              </tr>

              <!-- Baris 4 -->
              <tr>
                <td class="c-waktu" data-label="Waktu">
                  <span class="mono">20 September 2026</span>
                </td>
                <td class="c-kategori" data-label="Kategori">
                  <span class="badge badge--red"><svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="6" height="6" rx="3" fill="#BA1A1A"/></svg>Penolakan</span>
                </td>
                <td class="c-user" data-label="Pengguna">
                  <div class="user__name">Rafid A.</div>
                  <div class="user__role">Admin UKM Olahraga</div>
                </td>
                <td class="c-desc" data-label="Deskripsi">
                  <p class="desc">Menolak pengajuan sewa alat <span class="hl">Matras Senam Lantai (Set 8pcs)</span> oleh Siti Nurhaliza</p>
                  <div class="alert-reason">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M6 10H7.33333V6H6V10V10M6.66667 4.66667C6.85556 4.66667 7.01389 4.60278 7.14167 4.475C7.26944 4.34722 7.33333 4.18889 7.33333 4C7.33333 3.81111 7.26944 3.65278 7.14167 3.525C7.01389 3.39722 6.85556 3.33333 6.66667 3.33333C6.47778 3.33333 6.31944 3.39722 6.19167 3.525C6.06389 3.65278 6 3.81111 6 4C6 4.18889 6.06389 4.34722 6.19167 4.475C6.31944 4.60278 6.47778 4.66667 6.66667 4.66667V4.66667M6.66667 13.3333C5.74444 13.3333 4.87778 13.1583 4.06667 12.8083C3.25556 12.4583 2.55 11.9833 1.95 11.3833C1.35 10.7833 0.875 10.0778 0.525 9.26667C0.175 8.45555 0 7.58889 0 6.66667C0 5.74444 0.175 4.87778 0.525 4.06667C0.875 3.25556 1.35 2.55 1.95 1.95C2.55 1.35 3.25556 0.875 4.06667 0.525C4.87778 0.175 5.74444 0 6.66667 0C7.58889 0 8.45555 0.175 9.26667 0.525C10.0778 0.875 10.7833 1.35 11.3833 1.95C11.9833 2.55 12.4583 3.25556 12.8083 4.06667C13.1583 4.87778 13.3333 5.74444 13.3333 6.66667C13.3333 7.58889 13.1583 8.45555 12.8083 9.26667C12.4583 10.0778 11.9833 10.7833 11.3833 11.3833C10.7833 11.9833 10.0778 12.4583 9.26667 12.8083C8.45555 13.1583 7.58889 13.3333 6.66667 13.3333V13.3333M6.66667 12C8.15556 12 9.41667 11.4833 10.45 10.45C11.4833 9.41667 12 8.15556 12 6.66667C12 5.17778 11.4833 3.91667 10.45 2.88333C9.41667 1.85 8.15556 1.33333 6.66667 1.33333C5.17778 1.33333 3.91667 1.85 2.88333 2.88333C1.85 3.91667 1.33333 5.17778 1.33333 6.66667C1.33333 8.15556 1.85 9.41667 2.88333 10.45C3.91667 11.4833 5.17778 12 6.66667 12V12M6.66667 6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667" fill="#93000A"/></svg>
                    <span>Alasan Penolakan: Bentrok Jadwal Kompetisi POMDA Wilayah II</span>
                  </div>
                </td>
                <td class="c-id" data-label="ID">
                  <span class="tag mono">#REQ-2024-0974</span>
                </td>
                <td class="c-aksi">
                  <a href="#" class="btn-detail">Detail <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3.06667 4L0 0.933333L0.933333 0L4.93333 4L0.933333 8L0 7.06667L3.06667 4V4" fill="#131B2E"/></svg></a>
                </td>
              </tr>

            </tbody>
          </table>
        </div>

        <!-- Paginasi -->
        <nav class="pagination" aria-label="Paginasi">
          <button type="button" class="page-btn page-btn--icon" disabled aria-label="Sebelumnya"><svg width="6" height="9" viewBox="0 0 6 9" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4.5 9L0 4.5L4.5 0L5.55 1.05L2.1 4.5L5.55 7.95L4.5 9V9" fill="#444653"/></svg></button>
          <button type="button" class="page-btn page-btn--active" aria-current="page">1</button>
          <button type="button" class="page-btn">2</button>
          <button type="button" class="page-btn">3</button>
          <span class="page-dots">...</span>
          <button type="button" class="page-btn">208</button>
          <button type="button" class="page-btn page-btn--icon" aria-label="Berikutnya"><svg width="6" height="9" viewBox="0 0 6 9" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3.45 4.5L0 1.05L1.05 0L5.55 4.5L1.05 9L0 7.95L3.45 4.5V4.5" fill="#131B2E"/></svg></button>
        </nav>
      </section>

    </main>
  </div>

  <script>
    (function () {
      var body = document.body;
      var toggle = document.getElementById('sidebarToggle');
      var closeBtn = document.getElementById('sidebarClose');
      var backdrop = document.getElementById('sidebarBackdrop');

      function setOpen(open) {
        body.classList.toggle('sidebar-open', open);
        if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      }

      if (toggle) toggle.addEventListener('click', function () { setOpen(!body.classList.contains('sidebar-open')); });
      if (closeBtn) closeBtn.addEventListener('click', function () { setOpen(false); });
      if (backdrop) backdrop.addEventListener('click', function () { setOpen(false); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
      window.addEventListener('resize', function () { if (window.innerWidth > 1024) setOpen(false); });

      // Submenu toggle (Master Data)
      document.querySelectorAll('[data-submenu-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var group = btn.closest('.nav__group');
          var open = group.classList.toggle('is-open');
          btn.setAttribute('aria-expanded', String(open));
        });
      });
    })();
  </script>
</body>
</html>
