<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Manajemen Inventaris Alat - INVENTA</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --pa-primary: #00288E;
      --pa-sidebar-bg: #1E40AF;
      --pa-bg: #FAF8FF;
      --pa-surface: #FFFFFF;
      --pa-text-dark: #131B2E;
      --pa-text-muted: #444653;
      --pa-border: #DAE2FD;
      --pa-blue-light: #EAEDFF;
      --pa-blue-box: #F2F3FF;
      --pa-green-dark: #003D27;
      --pa-green-btn: #009951;
      --pa-green-accent: #6FFBBE;
      --pa-red-btn: #BA1A1A;
      --pa-warn-bg: #FFDBCA;
      --pa-warn-text: #9D4300;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--pa-bg);
      color: var(--pa-text-dark);
      display: flex;
      min-height: 100vh;
    }

    /* --- SIDEBAR (Presisi 256px dengan Tombol Logout) --- */
    .pa-aside {
      width: 256px;
      min-width: 256px;
      max-width: 256px;
      background: var(--pa-sidebar-bg);
      box-shadow: 0px 1px 8px rgba(0, 0, 0, 0.08);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: fixed; left: 0; top: 0; bottom: 0; z-index: 10;
    }

    .pa-brand {
      height: 64px; padding: 0 16px;
      background: rgba(0, 40, 142, 0.25);
      display: flex; align-items: center; gap: 8px;
    }
    .pa-brand-icon {
      width: 36px; height: 36px; background: rgba(255, 255, 255, 0.10); border-radius: 8px;
      display: grid; place-items: center; flex-shrink: 0;
    }
    .pa-brand-title { color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 16px; line-height: 20px; }
    .pa-brand-sub { color: #B8C4FF; font-family: 'JetBrains Mono', monospace; font-size: 10px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; line-height: 10px; }

    .pa-menu-group { padding: 12px; }
    .pa-menu-label { color: rgba(184, 196, 255, 0.80); font-size: 11px; font-weight: 400; text-transform: uppercase; letter-spacing: 0.55px; margin-bottom: 8px; padding: 0 8px; }
    
    .pa-nav-link {
      display: flex; align-items: center; gap: 12px; padding: 8px 12px; border-radius: 4px;
      color: #DDE1FF; text-decoration: none; font-size: 14px; margin-bottom: 4px; transition: 0.2s;
    }
    .pa-nav-link.active { background: rgba(255, 255, 255, 0.20); color: #FFFFFF; font-weight: 700; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05); }
    .pa-nav-link:hover { background: rgba(255, 255, 255, 0.10); color: #FFFFFF; }

    .pa-user-brief { padding: 12px; background: rgba(0, 40, 142, 0.20); }
    .pa-user-brief-inner { background: rgba(255, 255, 255, 0.05); padding: 8px; border-radius: 8px; display: flex; align-items: center; gap: 8px; }
    .pa-avatar-sm { width: 36px; height: 36px; background: #3755C3; border-radius: 8px; color: #fff; display: grid; place-items: center; font-family: 'Plus Jakarta Sans'; font-weight: 700; font-size: 13px; flex-shrink: 0; }
    .pa-logout-btn { background: transparent; border: none; cursor: pointer; padding: 6px; border-radius: 6px; color: #B8C4FF; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
    .pa-logout-btn:hover { background: rgba(255, 255, 255, 0.15); color: #FFFFFF; }

    /* --- TOPBAR HEADER --- */
    .pa-header {
      position: fixed; left: 256px; top: 0; right: 0; height: 64px;
      background: rgba(255, 255, 255, 0.95);
      box-shadow: 0px 1px 8px rgba(0, 0, 0, 0.04); backdrop-filter: blur(12px);
      display: flex; align-items: center; justify-content: space-between; padding: 0 24px; z-index: 9;
    }
    .pa-search { width: 300px; padding: 7px 12px; background: #F8FAFC; border: 1.5px solid #94A3B8; border-radius: 8px; display: flex; align-items: center; gap: 8px; transition: border-color 0.2s, box-shadow 0.2s, background 0.2s; }
    .pa-search:focus-within { background: #FFFFFF; border-color: #1E40AF; box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14); }
    .pa-search input { border: none; outline: none; width: 100%; font-size: 13px; color: var(--pa-text-dark); background: transparent; }
    .pa-search input::placeholder { color: #64748B; }

    /* --- MAIN CONTENT WRAPPER --- */
    .pa-wrapper { margin-left: 256px; padding-top: 64px; width: calc(100% - 256px); }
    .pa-content { padding: 24px 24px 48px 24px; }

    /* PAGE HEADER & ACTION BUTTONS */
    .pa-page-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; }
    .pa-page-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 700; color: var(--pa-text-dark); line-height: 32px; }

    .pa-action-group { display: flex; align-items: center; gap: 8px; }
    .pa-btn-action {
      display: inline-flex; align-items: center; gap: 6px; padding: 8px 12px; border-radius: 4px;
      font-size: 13px; font-weight: 500; cursor: pointer; border: none; text-decoration: none; transition: 0.2s;
    }
    .pa-btn-white { background: #FFFFFF; color: var(--pa-text-dark); box-shadow: 0px 1px 2px rgba(0,0,0,0.05); border: 1px solid var(--pa-border); }
    .pa-btn-white:hover { background: var(--pa-blue-light); }
    .pa-btn-green-main { background: var(--pa-green-btn); color: #FFFFFF; font-weight: 600; box-shadow: 0px 2px 4px rgba(0,0,0,0.1); }
    .pa-btn-green-main:hover { background: #007D42; }

    /* STATS GRID */
    .pa-stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 24px; }
    .pa-stat-card {
      background: #FFFFFF; border-radius: 8px; padding: 20px;
      box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05); position: relative; overflow: hidden;
      display: flex; flex-direction: column; justify-content: space-between; height: 110px;
    }
    .pa-stat-head { display: flex; justify-content: space-between; align-items: center; }
    .pa-stat-label { font-size: 13px; font-weight: 500; color: var(--pa-text-muted); }
    .pa-stat-icon { width: 36px; height: 36px; border-radius: 8px; display: grid; place-items: center; }
    .pa-stat-value { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 28px; font-weight: 700; line-height: 34px; }

    /* INVENTORY TABLE CONTAINER */
    .pa-table-card { background: #FFFFFF; border-radius: 8px; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05); overflow: hidden; }
    
    /* FILTER TOOLBAR */
    .pa-toolbar { padding: 14px 16px; display: flex; justify-content: space-between; align-items: center; gap: 12px; border-bottom: 1px solid #F2F3FF; }
    .pa-search-input-wrap { flex: 1; max-width: 576px; position: relative; }
    .pa-search-input-wrap input {
      width: 100%; height: 40px; padding: 0 12px 0 40px; background: #FFFFFF; border: 1.5px solid #94A3B8;
      border-radius: 8px; outline: none; font-size: 13px; color: var(--pa-text-dark);
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .pa-search-input-wrap input::placeholder { color: #64748B; }
    .pa-search-input-wrap input:focus { border-color: #1E40AF; box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14); }
    .pa-search-icon-pos { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); display: flex; align-items: center; pointer-events: none; }

    .pa-filter-actions { display: flex; align-items: center; gap: 8px; }
    .pa-select-filter {
      height: 40px; padding: 0 12px; background: #FFFFFF; border: 1.5px solid #94A3B8; border-radius: 8px;
      font-size: 13px; font-weight: 500; color: var(--pa-text-dark); outline: none; cursor: pointer;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .pa-select-filter:focus { border-color: #1E40AF; box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14); }

    /* DATA TABLE STYLING */
    .pa-table-wrapper { width: 100%; overflow-x: auto; }
    table.pa-table { width: 100%; border-collapse: collapse; text-align: left; }
    table.pa-table th {
      background: #F2F3FF; padding: 12px; font-size: 11px; font-family: 'Inter', sans-serif;
      font-weight: 700; text-transform: uppercase; color: var(--pa-text-muted); letter-spacing: 0.55px;
    }
    table.pa-table td { padding: 16px 12px; border-top: 1px solid #F2F3FF; font-size: 13px; vertical-align: middle; }
    table.pa-table tr:hover { background-color: #FAF8FF; }

    .pa-code-badge {
      background: #E2E7FF; padding: 4px 8px; border-radius: 4px; display: inline-flex;
      align-items: center; gap: 6px; font-family: 'JetBrains Mono', monospace; font-size: 12px; font-weight: 600; color: #00288E;
      border: none; cursor: pointer; transition: 0.2s;
    }
    .pa-code-badge:hover {
      background: #00288E; color: #FFFFFF;
    }
    
    .pa-item-info { display: flex; align-items: center; gap: 12px; }
    .pa-item-img { width: 48px; height: 48px; border-radius: 4px; object-fit: cover; background: #E2E7FF; flex-shrink: 0; box-shadow: 0px 1px 2px rgba(0,0,0,0.05); }
    .pa-item-initials { width: 48px; height: 48px; border-radius: 4px; background: #3755C3; color: #fff; display: grid; place-items: center; font-family: 'Plus Jakarta Sans'; font-weight: 700; font-size: 14px; flex-shrink: 0; }

    .pa-badge-pill { display: inline-flex; align-items: center; gap: 6px; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; }
    .pa-badge-ready { background: rgba(0, 86, 58, 0.15); color: #003D27; }
    .pa-badge-unavailable { background: #FFDBCA; color: #9D4300; }
    .pa-badge-dot { width: 8px; height: 8px; border-radius: 50%; }

    /* ACTION BUTTONS IN TABLE */
    .pa-row-actions { display: flex; align-items: center; justify-content: flex-end; gap: 4px; }
    .pa-btn-icon-sq { width: 32px; height: 32px; border-radius: 4px; border: none; background: transparent; cursor: pointer; display: grid; place-items: center; transition: 0.2s; text-decoration: none; }
    .pa-btn-icon-sq:hover { background: #E2E7FF; }

    /* PAGINATION */
    .pa-pagination {
      padding: 12px; background: rgba(242, 243, 255, 0.40); display: flex;
      justify-content: space-between; align-items: center; font-size: 12px; color: var(--pa-text-muted);
    }
    .pa-page-numbers { display: flex; align-items: center; gap: 4px; }
    .pa-page-btn {
      width: 32px; height: 32px; border-radius: 2px; border: none; background: #FFFFFF;
      font-size: 12px; font-weight: 500; color: var(--pa-text-dark); cursor: pointer; display: grid; place-items: center; text-decoration: none;
    }
    .pa-page-btn.active { background: #3755C3; color: #FFFFFF; font-weight: 600; box-shadow: 0px 1px 2px rgba(0,0,0,0.05); }

    /* MODAL LOGOUT, QR & HAPUS */
    .pa-modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(19, 27, 46, 0.52); backdrop-filter: blur(4px); display: none; place-items: center; padding: 16px; z-index: 100; opacity: 0; transition: opacity 0.2s ease; }
    .pa-modal-overlay.active { display: grid; opacity: 1; }
    .pa-modal-box { background: #FFFFFF; border-radius: 14px; padding: 26px 24px 24px; width: 100%; max-width: 420px; box-shadow: 0px 20px 40px rgba(19, 27, 46, 0.18); text-align: center; animation: paModalPop 0.18s ease-out; }
    @keyframes paModalPop {
      from { opacity: 0; transform: scale(0.95) translateY(6px); }
      to { opacity: 1; transform: scale(1) translateY(0); }
    }
    .pa-modal-icon { width: 56px; height: 56px; border-radius: 50%; background: #FFDAD6; color: #BA1A1A; display: grid; place-items: center; margin: 0 auto 16px auto; box-shadow: 0 0 0 6px #FFF1F0; }
    .pa-modal-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 18px; font-weight: 700; color: var(--pa-text-dark); margin-bottom: 8px; }
    .pa-modal-desc { font-size: 13px; color: var(--pa-text-muted); line-height: 20px; margin-bottom: 20px; }
    .pa-modal-item-chip { display: inline-flex; align-items: center; gap: 8px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 8px 12px; margin-bottom: 14px; font-size: 13px; font-weight: 600; color: var(--pa-text-dark); max-width: 100%; }
    .pa-modal-item-code { font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 700; color: #00288E; background: #E2E7FF; padding: 2px 7px; border-radius: 4px; flex-shrink: 0; }
    .pa-modal-actions { display: flex; gap: 12px; }
    .pa-modal-btn { flex: 1; height: 42px; border-radius: 8px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.15s ease; }
    .pa-modal-cancel { background: var(--pa-blue-box); color: var(--pa-text-dark); }
    .pa-modal-cancel:hover { background: #E2E7FF; }
    .pa-modal-confirm-red { background: var(--pa-red-btn); color: #FFFFFF; }
    .pa-modal-confirm-red:hover { background: #991313; }
  </style>
</head>
<body>

  @php
    $authName = auth()->user()->nama ?? 'Admin UKM';
    $nameParts = explode(' ', trim($authName));
    $authInitials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
  @endphp

  <!-- SIDEBAR -->
  <aside class="pa-aside">
    <div>
      <div class="pa-brand">
        <div class="pa-brand-icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="3" y="6" width="18" height="14" rx="2" stroke="#DDE1FF" stroke-width="2"/>
            <path d="M7 6V4C7 2.89543 7.89543 2 9 2H15C16.1046 2 17 2.89543 17 4V6" stroke="#DDE1FF" stroke-width="2"/>
            <line x1="9" y1="11" x2="15" y2="11" stroke="#DDE1FF" stroke-width="2" stroke-linecap="round"/>
          </svg>
        </div>
        <div>
          <div class="pa-brand-title">INVENTA</div>
          <div class="pa-brand-sub">ADMIN UKM</div>
        </div>
      </div>

      <div class="pa-menu-group">
        <div class="pa-menu-label">MENU UTAMA</div>
        
        <a href="{{ route('dashboard_admin_ukm') }}" class="pa-nav-link">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#DDE1FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
          </svg>
          <div>Antrian<br/>Approval</div>
        </a>

        <a href="{{ route('manajemen_inventaris') }}" class="pa-nav-link active">
          <svg width="16" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
          </svg>
          <div>Manajemen<br/>Inventaris</div>
        </a>

        <div style="height:1px; background:#1E40AF; margin: 8px 0;"></div>

        <a href="{{ route('profil_ukm') }}" class="pa-nav-link">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#DDE1FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="4" y1="21" x2="4" y2="14"></line>
            <line x1="4" y1="10" x2="4" y2="3"></line>
            <line x1="12" y1="21" x2="12" y2="12"></line>
            <line x1="12" y1="8" x2="12" y2="3"></line>
            <line x1="20" y1="21" x2="20" y2="16"></line>
            <line x1="20" y1="12" x2="20" y2="3"></line>
            <line x1="1" y1="14" x2="7" y2="14"></line>
            <line x1="9" y1="8" x2="15" y2="8"></line>
            <line x1="17" y1="16" x2="23" y2="16"></line>
          </svg>
          <div>Profil UKM & Pengaturan</div>
        </a>
      </div>
    </div>

    <!-- User Profile & Logout Button Footer -->
    <div class="pa-user-brief">
      <div class="pa-user-brief-inner">
        <div class="pa-avatar-sm">{{ $authInitials }}</div>
        <div style="flex:1;">
          <div style="color:white; font-size:13px; font-weight:600;">{{ $authName }}</div>
          <div style="color:#B8C4FF; font-size:11px; display:flex; align-items:center; gap:4px;">
            <span style="width:6px; height:6px; background:#6FFBBE; border-radius:12px;"></span> Aktif
          </div>
        </div>
        <button type="button" class="pa-logout-btn" onclick="openLogoutModal()" title="Keluar">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
            <polyline points="16 17 21 12 16 7"></polyline>
            <line x1="21" y1="12" x2="9" y2="12"></line>
          </svg>
        </button>
      </div>
    </div>
  </aside>

  <!-- MAIN WRAPPER -->
  <div class="pa-wrapper">
    <!-- TOP HEADER -->
    <header class="pa-header">
      <form method="GET" action="{{ route('manajemen_inventaris') }}" class="pa-search">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama alat, kode aset...">
      </form>
      @include('admin_ukm.partials.header_right')
    </header>

    <!-- CONTENT BODY -->
    <div class="pa-content">
      
      <!-- PAGE HEADER TOP -->
      <div class="pa-page-top">
        <h1 class="pa-page-title">Manajemen Inventaris Alat</h1>

        <div class="pa-action-group">
          <a href="{{ route('alat.cetak_semua_qr') }}" target="_blank" class="pa-btn-action pa-btn-white">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#00288E" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><rect x="7" y="7" width="10" height="10" rx="1"/></svg>
            Cetak Barcode / Label QR
          </a>
          <a href="{{ route('form_tambah_barang') }}" class="pa-btn-action pa-btn-green-main">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Tambah Alat Baru
          </a>
        </div>
      </div>

      <!-- STATS GRID CARD (Dinamis dari Database) -->
      <div class="pa-stats-grid">
        <!-- Stat 1 -->
        <div class="pa-stat-card">
          <div class="pa-stat-head">
            <span class="pa-stat-label">Total Aset Alat</span>
            <div class="pa-stat-icon" style="background: #E2E7FF;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#00288E" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
            </div>
          </div>
          <div class="pa-stat-value">
            {{ $stats->total_aset ?? 0 }} <span style="font-size:13px; font-weight:500; color:var(--pa-text-muted);">Unit Fisik</span>
          </div>
        </div>

        <!-- Stat 2 -->
        <div class="pa-stat-card">
          <div class="pa-stat-head">
            <span class="pa-stat-label">Tersedia</span>
            <div class="pa-stat-icon" style="background: rgba(0, 86, 58, 0.15);">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#003D27" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
          </div>
          <div class="pa-stat-value" style="color: #003D27;">
            {{ $stats->tersedia ?? 0 }} <span style="font-size:13px; font-weight:500; color:var(--pa-text-muted);">Unit</span>
          </div>
        </div>

        <!-- Stat 3 -->
        <div class="pa-stat-card">
          <div class="pa-stat-head">
            <span class="pa-stat-label">Tidak Tersedia</span>
            <div class="pa-stat-icon" style="background: #FFDBCA;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#9D4300" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
          </div>
          <div class="pa-stat-value" style="color: #9D4300;">
            {{ $stats->tidak_tersedia ?? 0 }} <span style="font-size:13px; font-weight:500; color:var(--pa-text-muted);">Unit</span>
          </div>
        </div>

        <!-- Stat 4 -->
        <div class="pa-stat-card">
          <div class="pa-stat-head">
            <span class="pa-stat-label">Perbaikan / Kalibrasi</span>
            <div class="pa-stat-icon" style="background: #E2E7FF;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1E40AF" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
            </div>
          </div>
          <div class="pa-stat-value" style="color: #1E40AF;">
            {{ $stats->perbaikan ?? 0 }} <span style="font-size:13px; font-weight:500; color:var(--pa-text-muted);">Unit</span>
          </div>
        </div>
      </div>

      <!-- INVENTORY TABLE SECTION -->
      <div class="pa-table-card">
        <!-- FILTER TOOLBAR -->
        <form method="GET" action="{{ route('manajemen_inventaris') }}">
          <div class="pa-toolbar">
            <div class="pa-search-input-wrap">
              <div class="pa-search-icon-pos">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#444653" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              </div>
              <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama alat, kode inventaris, nomor seri...">
            </div>

            <div class="pa-filter-actions">
              <select class="pa-select-filter" name="status" onchange="this.form.submit()">
                <option value="">Status: Semua</option>
                <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="tidak_tersedia" {{ request('status') == 'tidak_tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                <option value="perbaikan" {{ request('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan / Kalibrasi</option>
              </select>
              
              <select class="pa-select-filter" name="kategori" onchange="this.form.submit()">
                <option value="">Kategori: Semua</option>
                @foreach($kategoris ?? [] as $kat)
                  <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                @endforeach
              </select>

              <button type="submit" class="pa-btn-action pa-btn-white" style="height:40px; padding:0 14px;">Cari</button>
            </div>
          </div>
        </form>

        <!-- TABLE CONTENT (Dinamis dari Database) -->
        <div class="pa-table-wrapper">
          <table class="pa-table">
            <thead>
              <tr>
                <th style="width: 40px; text-align: center;"></th>
                <th style="width: 140px;">Kode & QR</th>
                <th>Foto & Nama Alat</th>
                <th style="width: 170px;">Kategori</th>
                <th style="width: 160px;">Status Ketersediaan</th>
                <th style="width: 120px; text-align: right;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($alats as $alat)
                @php
                  $namaAlat = $alat->nama_alat ?? 'Nama Alat';
                  $alatParts = explode(' ', trim($namaAlat));
                  $alatInitials = strtoupper(substr($alatParts[0], 0, 1) . (isset($alatParts[1]) ? substr($alatParts[1], 0, 1) : ''));
                  $kodeAset = $alat->kode_aset ?? 'AST-' . str_pad($alat->id, 4, '0', STR_PAD_LEFT);
                @endphp
                <tr>
                  <td style="text-align: center;"></td>
                  <td>
                    <button type="button"
                            class="pa-code-badge"
                            title="Klik untuk melihat QR Code"
                            onclick="openQrModal('{{ $kodeAset }}', '{{ addslashes($namaAlat) }}', '{{ $alat->kategori->nama ?? 'Umum' }}', '{{ route('alat.cetak_qr', $alat->id) }}', 'qr-svg-{{ $alat->id }}')">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"/>
                        <rect x="14" y="3" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/>
                        <rect x="3" y="14" width="7" height="7"/>
                      </svg>
                      {{ $kodeAset }}
                    </button>

                    <div id="qr-svg-{{ $alat->id }}" style="display: none;">
                      {!! QrCode::size(180)->color(19, 27, 46)->generate($kodeAset) !!}
                    </div>
                  </td>
                  <td>
                    <div class="pa-item-info">
                      @if ($alat->foto_url)
                        <img src="{{ $alat->foto_url }}" alt="{{ $namaAlat }}" class="pa-item-img">
                      @else
                        <div class="pa-item-initials">{{ $alatInitials }}</div>
                      @endif
                      <div>
                        <div style="font-family:'Plus Jakarta Sans'; font-weight:600; color:var(--pa-text-dark); font-size:15px;">{{ $namaAlat }}</div>
                        <div style="font-size:13px; color:var(--pa-text-muted);">{{ $alat->deskripsi_singkat ?? $alat->merk ?? '-' }}</div>
                        <div style="margin-top:4px; font-size:12px; font-weight:600; color:{{ ($alat->biaya_pinjam ?? 0) > 0 ? '#005A3C' : '#64748B' }};">
                          {{ ($alat->biaya_pinjam ?? 0) > 0 ? 'Sewa: Rp ' . number_format($alat->biaya_pinjam, 0, ',', '.') : 'Gratis' }}
                        </div>
                      </div>
                    </div>
                  </td>
                  <td><span style="display:inline-flex; align-items:center; white-space:nowrap; background:#E2E7FF; color:#00288E; padding:5px 11px; border-radius:9999px; font-size:12px; font-weight:600;">{{ $alat->kategori->nama ?? 'Umum' }}</span></td>
                  <td>
                    @php
                      $status = strtolower($alat->status ?? 'tersedia');
                    @endphp
                    @if($status == 'tersedia')
                      <span class="pa-badge-pill pa-badge-ready">
                        <span class="pa-badge-dot" style="background:#003D27;"></span> Tersedia
                      </span>
                    @elseif($status == 'perbaikan')
                      <span class="pa-badge-pill" style="background:#E2E7FF; color:#1E40AF;">
                        <span class="pa-badge-dot" style="background:#1E40AF;"></span> Perbaikan
                      </span>
                    @else
                      <span class="pa-badge-pill pa-badge-unavailable">
                        <span class="pa-badge-dot" style="background:#9D4300;"></span> Tidak Tersedia
                      </span>
                    @endif
                  </td>
                  <td>
                    <div class="pa-row-actions">
                      <a href="{{ route('alat.show', $alat->id) }}" class="pa-btn-icon-sq" title="Detail">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#444653" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                      </a>
                      <a href="{{ route('alat.edit', $alat->id) }}" class="pa-btn-icon-sq" title="Edit">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#444653" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                      </a>
                      <button type="button"
                              class="pa-btn-icon-sq"
                              title="Hapus"
                              onclick="openDeleteModal('{{ route('alat.destroy', $alat->id) }}', '{{ addslashes($namaAlat) }}', '{{ $kodeAset }}')">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#BA1A1A" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" style="text-align: center; padding: 30px; color: var(--pa-text-muted);">
                    Tidak ada data inventaris alat yang ditemukan.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- PAGINATION FOOTER -->
        @if(method_exists($alats, 'links'))
          <div class="pa-pagination">
            <div>
              Menampilkan <strong style="color:var(--pa-text-dark);">{{ $alats->firstItem() ?? 0 }} - {{ $alats->lastItem() ?? 0 }}</strong> dari <strong style="color:var(--pa-text-dark);">{{ $alats->total() ?? 0 }}</strong> alat
            </div>
            <div>
              {{ $alats->links('partials.pagination') }}
            </div>
          </div>
        @endif
      </div>

    </div>
  </div>

  <!-- MODAL POPUP LOGOUT -->
  <div class="pa-modal-overlay" id="logoutModal">
    <div class="pa-modal-box">
      <div class="pa-modal-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
          <line x1="12" y1="9" x2="12" y2="13"></line>
          <line x1="12" y1="17" x2="12.01" y2="17"></line>
        </svg>
      </div>
      <h3 class="pa-modal-title">Konfirmasi Keluar</h3>
      <p class="pa-modal-desc">Apakah Anda yakin ingin keluar dari sistem INVENTA?</p>
      <div class="pa-modal-actions">
        <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeLogoutModal()">Batal</button>
        <form action="{{ route('logout') }}" method="POST" style="flex:1;">
          @csrf
          <button type="submit" class="pa-modal-btn pa-modal-confirm-red" style="width:100%;">Ya, Keluar</button>
        </form>
      </div>
    </div>
  </div>

  <!-- MODAL POPUP PREVIEW QR CODE -->
  <div class="pa-modal-overlay" id="qrModal" onclick="if(event.target === this) closeQrModal()">
    <div class="pa-modal-box" style="max-width: 360px;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <span style="font-size: 12px; font-weight: 700; color: #00288E; background: #E2E7FF; padding: 4px 10px; border-radius: 4px; font-family: 'JetBrains Mono', monospace;" id="modalQrKode">AST-0000</span>
        <button type="button" onclick="closeQrModal()" style="background: transparent; border: none; font-size: 20px; color: #444653; cursor: pointer; line-height: 1;">&times;</button>
      </div>

      <div id="modalQrContainer" style="background: #F8FAFC; border: 1.5px dashed #CBD5E1; border-radius: 10px; padding: 20px; display: grid; place-items: center; margin-bottom: 16px;">
      </div>

      <h3 class="pa-modal-title" id="modalQrNama" style="font-size: 16px; margin-bottom: 4px;">Nama Alat</h3>
      <p class="pa-modal-desc" id="modalQrKategori" style="margin-bottom: 20px;">Kategori: Umum</p>

      <div class="pa-modal-actions">
        <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeQrModal()">Tutup</button>
        <a href="#" id="modalQrPrintLink" target="_blank" class="pa-modal-btn" style="background: #00288E; color: #FFFFFF;">
          Cetak Label
        </a>
      </div>
    </div>
  </div>

  <!-- MODAL POPUP HAPUS ALAT -->
  <div class="pa-modal-overlay" id="deleteModal" onclick="if(event.target === this) closeDeleteModal()">
    <div class="pa-modal-box">
      <div class="pa-modal-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="3 6 5 6 21 6"></polyline>
          <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
          <line x1="10" y1="11" x2="10" y2="17"></line>
          <line x1="14" y1="11" x2="14" y2="17"></line>
        </svg>
      </div>
      <h3 class="pa-modal-title">Hapus Alat Inventaris?</h3>
      <div class="pa-modal-item-chip">
        <span class="pa-modal-item-code" id="deleteModalKode">AST-0000</span>
        <span id="deleteModalNama" style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Nama Alat</span>
      </div>
      <p class="pa-modal-desc">Alat yang dihapus akan hilang dari daftar inventaris dan tindakan ini tidak dapat dibatalkan.</p>
      <div class="pa-modal-actions">
        <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeDeleteModal()">Batal</button>
        <form id="deleteModalForm" action="" method="POST" style="flex:1;">
          @csrf
          @method('DELETE')
          <button type="submit" class="pa-modal-btn pa-modal-confirm-red" style="width:100%;">Ya, Hapus Alat</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    function openLogoutModal() {
      document.getElementById('logoutModal').classList.add('active');
    }
    function closeLogoutModal() {
      document.getElementById('logoutModal').classList.remove('active');
    }

    function openDeleteModal(actionUrl, nama, kode) {
      document.getElementById('deleteModalForm').action = actionUrl;
      document.getElementById('deleteModalNama').textContent = nama;
      document.getElementById('deleteModalKode').textContent = kode;
      document.getElementById('deleteModal').classList.add('active');
    }
    function closeDeleteModal() {
      document.getElementById('deleteModal').classList.remove('active');
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closeDeleteModal();
        closeQrModal();
        closeLogoutModal();
      }
    });

    function openQrModal(kode, nama, kategori, printUrl, svgElementId) {
      document.getElementById('modalQrKode').textContent = kode;
      document.getElementById('modalQrNama').textContent = nama;
      document.getElementById('modalQrKategori').textContent = 'Kategori: ' + kategori;
      document.getElementById('modalQrPrintLink').href = printUrl;
      
      const svgHtml = document.getElementById(svgElementId).innerHTML;
      document.getElementById('modalQrContainer').innerHTML = svgHtml;

      document.getElementById('qrModal').classList.add('active');
    }
    function closeQrModal() {
      document.getElementById('qrModal').classList.remove('active');
    }
  </script>
</body>
</html>