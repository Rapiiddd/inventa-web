<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Antrian Approval Peminjaman - INVENTA</title>
  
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
      --pa-orange-bg: #FFDBCA;
      --pa-orange-text: #9D4300;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--pa-bg);
      color: var(--pa-text-dark);
      display: flex;
      min-height: 100vh;
    }

    /* SIDEBAR */
    .pa-aside {
      width: 256px; min-width: 256px; max-width: 256px;
      background: var(--pa-sidebar-bg); box-shadow: 0px 1px 8px rgba(0, 0, 0, 0.08);
      display: flex; flex-direction: column; justify-content: space-between;
      position: fixed; left: 0; top: 0; bottom: 0; z-index: 10;
    }
    .pa-brand { height: 64px; padding: 0 16px; background: rgba(0, 40, 142, 0.25); display: flex; align-items: center; gap: 8px; }
    .pa-brand-icon { width: 36px; height: 36px; background: rgba(255, 255, 255, 0.10); border-radius: 8px; display: grid; place-items: center; flex-shrink: 0; }
    .pa-brand-title { color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 16px; line-height: 20px; }
    .pa-brand-sub { color: #B8C4FF; font-family: 'JetBrains Mono', monospace; font-size: 10px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; line-height: 10px; }
    .pa-menu-group { padding: 12px; }
    .pa-menu-label { color: rgba(184, 196, 255, 0.80); font-size: 11px; font-weight: 400; text-transform: uppercase; letter-spacing: 0.55px; margin-bottom: 8px; padding: 0 8px; }
    .pa-nav-link { display: flex; align-items: center; gap: 12px; padding: 8px 12px; border-radius: 4px; color: #DDE1FF; text-decoration: none; font-size: 14px; margin-bottom: 4px; transition: 0.2s; }
    .pa-nav-link.active { background: rgba(255, 255, 255, 0.20); color: #FFFFFF; font-weight: 700; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05); }
    .pa-nav-link:hover { background: rgba(255, 255, 255, 0.10); color: #FFFFFF; }
    
    .pa-user-brief { padding: 12px; background: rgba(0, 40, 142, 0.20); }
    .pa-user-brief-inner { background: rgba(255, 255, 255, 0.05); padding: 8px; border-radius: 8px; display: flex; align-items: center; gap: 8px; }
    .pa-avatar-sm { width: 36px; height: 36px; background: #3755C3; border-radius: 8px; color: #fff; display: grid; place-items: center; font-family: 'Plus Jakarta Sans'; font-weight: 700; font-size: 13px; flex-shrink: 0; }
    
    .pa-logout-btn { background: transparent; border: none; cursor: pointer; padding: 6px; border-radius: 6px; color: #B8C4FF; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
    .pa-logout-btn:hover { background: rgba(255, 255, 255, 0.15); color: #FFFFFF; }

    /* HEADER & CONTENT LAYOUT */
    .pa-header { position: fixed; left: 256px; top: 0; right: 0; height: 64px; background: rgba(255, 255, 255, 0.95); box-shadow: 0px 1px 8px rgba(0, 0, 0, 0.04); backdrop-filter: blur(12px); display: flex; align-items: center; justify-content: space-between; padding: 0 24px; z-index: 9; }
    .pa-search { width: 300px; padding: 7px 12px; background: #F8FAFC; border: 1.5px solid #94A3B8; border-radius: 8px; display: flex; align-items: center; gap: 8px; transition: border-color 0.2s, box-shadow 0.2s, background 0.2s; }
    .pa-search:focus-within { background: #FFFFFF; border-color: #1E40AF; box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14); }
    .pa-search input { border: none; outline: none; width: 100%; font-size: 13px; color: var(--pa-text-dark); background: transparent; }
    .pa-search input::placeholder { color: #64748B; }
    
    .pa-wrapper { margin-left: 256px; padding-top: 64px; width: calc(100% - 256px); }
    .pa-content { padding: 24px; }
    
    .pa-page-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 700; color: var(--pa-text-dark); line-height: 32px; margin-bottom: 24px; }

    /* ALERT FLASH MESSAGE */
    .pa-flash-alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 10px; }
    .pa-flash-success { background: rgba(0, 86, 58, 0.12); border: 1px solid rgba(0, 86, 58, 0.3); color: var(--pa-green-dark); }
    .pa-flash-error { background: #FFDAD6; border: 1px solid rgba(186, 26, 26, 0.3); color: #BA1A1A; }

    /* STATS GRID RESPONSIVE */
    .pa-stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-bottom: 24px; }
    .pa-stat-card { background: #FFFFFF; border-radius: 8px; padding: 16px; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05); display: flex; align-items: flex-start; justify-content: space-between; min-height: 98px; border: 1px solid #F2F3FF; }
    .pa-stat-info { display: flex; flex-direction: column; justify-content: space-between; height: 100%; }
    .pa-stat-label { font-size: 12px; font-weight: 600; color: var(--pa-text-muted); }
    .pa-stat-value { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 700; line-height: 28px; margin-top: 4px; }
    .pa-stat-icon-box { width: 36px; height: 36px; border-radius: 8px; display: grid; place-items: center; flex-shrink: 0; }

    /* TAB FILTER SUB-STATUS */
    .pa-filter-tabs { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; flex-wrap: wrap; }
    .pa-tab-btn { padding: 8px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; transition: 0.2s; background: #FFFFFF; color: var(--pa-text-muted); border: 1px solid var(--pa-border); }
    .pa-tab-btn.active { background: #00288E; color: #FFFFFF; border-color: #00288E; }
    .pa-tab-badge { padding: 1px 6px; border-radius: 10px; font-size: 11px; font-weight: 700; }
    .pa-tab-btn.active .pa-tab-badge { background: rgba(255, 255, 255, 0.25); color: #FFFFFF; }
    .pa-tab-btn:not(.active) .pa-tab-badge { background: #F2F3FF; color: var(--pa-primary); }
    .pa-tab-btn.tab-highlight { border-color: #009951; }
    .pa-tab-btn.tab-highlight:not(.active) { color: #003D27; }

    /* TOOLBAR SEARCH & DROPDOWN FILTER */
    .pa-filter-bar { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; }
    .pa-search-input-wrap { flex: 1; max-width: 460px; position: relative; }
    .pa-search-input-wrap input { width: 100%; height: 40px; padding: 0 12px 0 38px; background: #FFFFFF; border: 1.5px solid #94A3B8; border-radius: 8px; outline: none; font-size: 13px; color: var(--pa-text-dark); transition: border-color 0.2s, box-shadow 0.2s; }
    .pa-search-input-wrap input::placeholder { color: #64748B; }
    .pa-search-input-wrap input:focus { border-color: #1E40AF; box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14); }
    .pa-search-icon-pos { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); display: flex; align-items: center; pointer-events: none; }
    
    .pa-select-group { display: flex; align-items: center; gap: 8px; }
    .pa-select-filter { height: 40px; padding: 0 12px; background: #FFFFFF; border: 1.5px solid #94A3B8; border-radius: 8px; font-size: 13px; color: var(--pa-text-dark); outline: none; cursor: pointer; transition: border-color 0.2s, box-shadow 0.2s; }
    .pa-select-filter:focus { border-color: #1E40AF; box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14); }
    .pa-btn-icon-only { width: 40px; height: 40px; border-radius: 8px; border: 1.5px solid #94A3B8; background: #FFFFFF; cursor: pointer; display: grid; place-items: center; color: var(--pa-text-muted); }

    /* LIST CARD APPROVAL ITEM */
    .pa-list-card {
      background: #FFFFFF;
      border-radius: 8px;
      box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05);
      padding: 20px;
      margin-bottom: 16px;
      display: grid;
      grid-template-columns: 280px 1fr auto;
      align-items: center;
      gap: 24px;
      border: 1px solid #F2F3FF;
    }
    
    .pa-user-info-col { display: flex; align-items: center; gap: 14px; }
    .pa-avatar-img-wrap { position: relative; flex-shrink: 0; }
    .pa-avatar-img { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; }
    .pa-avatar-initials { width: 48px; height: 48px; border-radius: 50%; background: #3755C3; color: #fff; display: grid; place-items: center; font-family: 'Plus Jakarta Sans'; font-weight: 700; font-size: 15px; }
    .pa-avatar-status-icon { position: absolute; bottom: -2px; right: -2px; width: 16px; height: 16px; border-radius: 50%; background: #009951; border: 2px solid #FFFFFF; display: grid; place-items: center; }

    .pa-badge-subtext { display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; margin-top: 6px; }
    .pa-badge-pending { background: #FFECD6; color: #9D4300; }
    .pa-badge-pickup { background: #FFE8B2; color: #9D4300; border: 1px solid #FFD072; }
    .pa-badge-borrowed { background: #E2E7FF; color: #00288E; }
    .pa-badge-return-pending { background: #E0F2FE; color: #0369A1; }
    .pa-badge-returned { background: rgba(0, 86, 58, 0.12); color: #003D27; }
    .pa-badge-rejected { background: #FFDAD6; color: #BA1A1A; }

    .pa-code-badge { font-family: 'JetBrains Mono', monospace; font-size: 10px; font-weight: 700; background: var(--pa-blue-box); color: var(--pa-primary); padding: 2px 6px; border-radius: 4px; display: inline-block; margin-bottom: 4px; }

    .pa-item-info-col {
      padding-left: 24px;
      border-left: 1px solid #F2F3FF;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }
    .pa-qty-pill { background: #E2E7FF; color: #00288E; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; display: inline-block; width: fit-content; margin: 4px 0; }
    
    .pa-meta-detail {
      font-size: 12px;
      color: var(--pa-text-muted);
      display: flex;
      align-items: flex-start;
      gap: 6px;
      line-height: 18px;
    }
    .pa-meta-detail svg { flex-shrink: 0; margin-top: 2px; }

    /* BUTTON ACTION GROUP */
    .pa-btn-action-group { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
    .pa-closed-state { display: flex; flex-direction: column; align-items: flex-end; gap: 6px; }
    .pa-closed-caption { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 600; line-height: 16px; background: transparent; border: none; padding: 0; cursor: default; user-select: none; }
    .pa-closed-caption.done { color: #059669; }
    .pa-closed-caption.rejected { color: #BA1A1A; }
    .pa-closed-caption.canceled { color: #64748B; }
    .pa-btn { padding: 9px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; text-decoration: none; transition: 0.2s; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
    .pa-btn-red { background: var(--pa-red-btn); color: #fff; }
    .pa-btn-red:hover { background: #93000A; }
    .pa-btn-green { background: var(--pa-green-btn); color: #fff; }
    .pa-btn-green:hover { background: #007D42; }
    .pa-btn-outline { background: #FFFFFF; border: 1px solid var(--pa-border); color: var(--pa-text-dark); }
    .pa-btn-outline:hover { background: var(--pa-blue-light); }

    /* PAGINATION FOOTER */
    .pa-pagination { padding-top: 16px; display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: var(--pa-text-muted); }

    /* STYLING SEMUA MODAL POPUP */
    .pa-modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(19, 27, 46, 0.5); backdrop-filter: blur(4px); display: none; place-items: center; z-index: 1000; opacity: 0; transition: opacity 0.2s ease; }
    .pa-modal-overlay.active { display: grid; opacity: 1; }
    .pa-modal-box { background: #FFFFFF; border-radius: 12px; padding: 24px; width: 100%; max-width: 460px; box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.15); transform: translateY(10px); transition: transform 0.2s ease; text-align: left; }
    .pa-modal-overlay.active .pa-modal-box { transform: translateY(0); }
    
    .pa-modal-icon { width: 52px; height: 52px; border-radius: 50%; display: grid; place-items: center; margin: 0 auto 16px auto; }
    .pa-modal-icon.red { background: #FFDAD6; color: #BA1A1A; }
    .pa-modal-icon.green { background: rgba(0, 86, 58, 0.12); color: #009951; }
    .pa-modal-icon.blue { background: #E2E7FF; color: #00288E; }
    
    .pa-modal-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 18px; font-weight: 700; color: var(--pa-text-dark); margin-bottom: 8px; text-align: center; }
    .pa-modal-desc { font-size: 13px; color: var(--pa-text-muted); line-height: 20px; margin-bottom: 18px; text-align: center; }
    .pa-modal-info-box { background: var(--pa-blue-box); border-radius: 8px; padding: 12px 14px; margin-bottom: 16px; font-size: 13px; }
    .pa-modal-label { font-size: 12px; font-weight: 600; color: var(--pa-text-dark); margin-bottom: 4px; display: block; }
    .pa-modal-input { width: 100%; height: 38px; border: 1px solid var(--pa-border); border-radius: 6px; padding: 0 12px; font-size: 13px; color: var(--pa-text-dark); background: #fff; outline: none; margin-bottom: 12px; }
    .pa-modal-textarea { width: 100%; height: 72px; border: 1px solid var(--pa-border); border-radius: 6px; padding: 8px 12px; font-size: 13px; color: var(--pa-text-dark); background: #fff; outline: none; font-family: inherit; resize: none; margin-bottom: 16px; }

    .pa-modal-actions { display: flex; gap: 12px; margin-top: 16px; }
    .pa-modal-btn { flex: 1; height: 40px; border-radius: 8px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; justify-content: center; }
    .pa-modal-cancel { background: var(--pa-blue-box); color: var(--pa-text-dark); }
    .pa-modal-cancel:hover { background: var(--pa-blue-light); }
    .pa-modal-confirm-red { background: var(--pa-red-btn); color: #FFFFFF; }
    .pa-modal-confirm-red:hover { background: #93000A; }
    .pa-modal-confirm-green { background: var(--pa-green-btn); color: #FFFFFF; }
    .pa-modal-confirm-green:hover { background: #007D42; }
  </style>
</head>
<body>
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
        
        <a href="{{ route('dashboard_admin_ukm') }}" class="pa-nav-link {{ request()->routeIs('dashboard_admin_ukm', 'peminjaman_aktif*') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
          </svg>
          <div>Antrian<br/>Approval</div>
        </a>
        <a href="{{ route('manajemen_inventaris') }}" class="pa-nav-link {{ request()->routeIs('manajemen_inventaris', 'form_tambah_barang') ? 'active' : '' }}">
          <svg width="16" height="13" viewBox="0 0 24 24" fill="none" stroke="#DDE1FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
          </svg>
          <div>Manajemen<br/>Inventaris</div>
        </a>
        <div style="height:1px; background:#1E40AF; margin: 8px 0;"></div>
        <a href="{{ route('profil_ukm') }}" class="pa-nav-link {{ request()->routeIs('profil_ukm', 'edit_profile') ? 'active' : '' }}">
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
    <div class="pa-user-brief">
      @php
        $authName = auth()->user()->nama ?? 'Admin UKM';
        $nameParts = explode(' ', trim($authName));
        $authInitials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
      @endphp
      <div class="pa-user-brief-inner">
        <div class="pa-avatar-sm">{{ $authInitials }}</div>
        <div style="flex:1;">
          <div style="color:white; font-size:13px; font-weight:600;">{{ $authName }}</div>
          <div style="color:#B8C4FF; font-size:11px; display:flex; align-items:center; gap:4px;">
            <span style="width:6px; height:6px; background:var(--pa-green-accent); border-radius:12px;"></span> Aktif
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
    <!-- TOP HEADER BAR -->
    <header class="pa-header">
      <form method="GET" action="{{ route('dashboard_admin_ukm') }}" class="pa-search">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor permohonan, aset...">
      </form>

      <div style="display:flex; align-items:center; gap:16px;">
        <!-- IKON LONCENG NOTIFIKASI -->
        <div class="pa-notif-dropdown-wrapper" style="position:relative;">
          <button type="button" id="notifBellBtn" onclick="toggleNotifDropdown(event)" style="position:relative; width:38px; height:38px; border-radius:8px; border:1px solid var(--pa-border); background:#fff; cursor:pointer; display:grid; place-items:center; color:var(--pa-text-muted); transition:0.2s;" title="Notifikasi">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
              <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
            @if (($unreadNotifCount ?? 0) > 0)
              <span id="notifBadge" style="position:absolute; top:-4px; right:-4px; background:#BA1A1A; color:#FFFFFF; border-radius:10px; font-size:10px; font-weight:700; padding:1px 5px; min-width:16px; height:16px; display:flex; align-items:center; justify-content:center; border:2px solid #FFFFFF;">
                {{ $unreadNotifCount }}
              </span>
            @endif
          </button>

          <!-- DROPDOWN NOTIFIKASI -->
          <div id="notifDropdownMenu" style="display:none; position:absolute; right:0; top:46px; width:340px; background:#FFFFFF; border:1px solid var(--pa-border); border-radius:8px; box-shadow:0 10px 25px rgba(0,0,0,0.12); z-index:1000; overflow:hidden;">
            <div style="padding:12px 16px; border-bottom:1px solid #F2F3FF; display:flex; justify-content:space-between; align-items:center; background:#FAF8FF;">
              <span style="font-size:13px; font-weight:700; color:var(--pa-text-dark);">Notifikasi</span>
              <span id="notifHeaderCount" style="font-size:11px; font-weight:600; color:var(--pa-primary);">{{ $unreadNotifCount ?? 0 }} belum dibaca</span>
            </div>
            <div style="max-height:360px; overflow-y:auto;">
              @forelse ($notifikasiList ?? [] as $notif)
                @php
                  $notifUrl = !empty($notif->peminjaman_id)
                      ? route('peminjaman_aktif.detail', $notif->peminjaman_id)
                      : '';
                @endphp
                <div class="pa-notif-item" onclick="markNotifAsRead({{ $notif->id }}, this, '{{ $notifUrl }}')" data-id="{{ $notif->id }}" style="padding:12px 16px; border-bottom:1px solid #F2F3FF; cursor:pointer; background: {{ $notif->dibaca ? '#FFFFFF' : '#F2F3FF' }}; transition: background 0.2s;">
                  <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:4px;">
                    <strong style="font-size:12px; color:var(--pa-text-dark);">{{ $notif->judul }}</strong>
                    @if (!$notif->dibaca)
                      <span class="pa-unread-dot" style="width:7px; height:7px; border-radius:50%; background:#00288E; display:inline-block; margin-top:3px;"></span>
                    @endif
                  </div>
                  <p style="font-size:12px; color:var(--pa-text-muted); line-height:16px; margin:0 0 6px 0;">{{ $notif->pesan }}</p>
                  <span style="font-size:10px; color:#888;">{{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}</span>
                </div>
              @empty
                <div style="padding:24px 16px; text-align:center; font-size:12px; color:var(--pa-text-muted);">
                  Tidak ada notifikasi baru
                </div>
              @endforelse
            </div>
          </div>
        </div>

        <div style="display:flex; align-items:center; gap:8px;">
          <div style="text-align:right;">
            <div style="font-size:13px; font-weight:600; color:var(--pa-text-dark);">{{ $authName }}</div>
            <div style="font-size:12px; color:var(--pa-text-muted);">{{ $ukm->nama_ukm ?? 'Admin UKM' }}</div>
          </div>
          <div style="width:32px; height:32px; background:var(--pa-primary); border-radius:12px; color:white; display:grid; place-items:center; font-weight:700; font-size:12px;">{{ $authInitials }}</div>
        </div>
      </div>
    </header>

    <!-- CONTENT BODY -->
    <div class="pa-content">
      <h1 class="pa-page-title">Antrian Approval Peminjaman & Pengambilan Barang</h1>

      <!-- ALERT FLASH MESSAGE -->
      @if (session('success'))
        <div class="pa-flash-alert pa-flash-success">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
          <div>{{ session('success') }}</div>
        </div>
      @endif
      @if (session('error'))
        <div class="pa-flash-alert pa-flash-error">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
          <div>{{ session('error') }}</div>
        </div>
      @endif

      <!-- 6 KARTU STATISTIK WORKFLOW LENGKAP -->
      <div class="pa-stats-grid">
        <!-- 1. Menunggu Approval -->
        <div class="pa-stat-card">
          <div class="pa-stat-info">
            <span class="pa-stat-label">Approval Peminjaman</span>
            <div class="pa-stat-value" style="color:#9D4300;">
              {{ $stats->approval_peminjaman ?? 0 }} 
              <span style="font-size:11px; font-weight:500; color:var(--pa-text-muted);">Pengajuan</span>
            </div>
          </div>
          <div class="pa-stat-icon-box" style="background: #FFECD6;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#9D4300" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
          </div>
        </div>

        <!-- 2. Menunggu Pengambilan -->
        <div class="pa-stat-card">
          <div class="pa-stat-info">
            <span class="pa-stat-label">Menunggu Pengambilan</span>
            <div class="pa-stat-value" style="color:var(--pa-primary);">
              {{ $stats->menunggu_pengambilan ?? 0 }} 
              <span style="font-size:11px; font-weight:500; color:var(--pa-text-muted);">Siap Diambil</span>
            </div>
          </div>
          <div class="pa-stat-icon-box" style="background: #E2E7FF;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#00288E" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
          </div>
        </div>

        <!-- 3. Sedang Dipinjam / Sudah Diambil -->
        <div class="pa-stat-card">
          <div class="pa-stat-info">
            <span class="pa-stat-label">Sedang Dipinjam</span>
            <div class="pa-stat-value" style="color:#1E40AF;">
              {{ $stats->sedang_dipinjam ?? 0 }} 
              <span style="font-size:11px; font-weight:500; color:var(--pa-text-muted);">Unit</span>
            </div>
          </div>
          <div class="pa-stat-icon-box" style="background: #EAEDFF;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1E40AF" stroke-width="2"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
          </div>
        </div>

        <!-- 4. Menunggu Pengembalian -->
        <div class="pa-stat-card">
          <div class="pa-stat-info">
            <span class="pa-stat-label">Approval Pengembalian</span>
            <div class="pa-stat-value" style="color:var(--pa-green-dark);">
              {{ $stats->menunggu_pengembalian ?? 0 }} 
              <span style="font-size:11px; font-weight:500; color:var(--pa-text-muted);">Unit</span>
            </div>
          </div>
          <div class="pa-stat-icon-box" style="background: rgba(0, 86, 58, 0.12);">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#003D27" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
          </div>
        </div>

        <!-- 5. Sudah Dikembalikan (Selesai) -->
        <div class="pa-stat-card">
          <div class="pa-stat-info">
            <span class="pa-stat-label">Sudah Dikembalikan</span>
            <div class="pa-stat-value" style="color:#009951;">
              {{ $stats->sudah_dikembalikan ?? 0 }} 
              <span style="font-size:11px; font-weight:500; color:var(--pa-text-muted);">Selesai</span>
            </div>
          </div>
          <div class="pa-stat-icon-box" style="background: #E8F8F0;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#009951" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
          </div>
        </div>

        <!-- 6. Terlambat -->
        <div class="pa-stat-card">
          <div class="pa-stat-info">
            <span class="pa-stat-label">Pengembalian Terlambat</span>
            <div class="pa-stat-value" style="color:var(--pa-red-btn);">
              {{ $stats->terlambat ?? 0 }} 
              <span style="font-size:11px; font-weight:500; color:var(--pa-text-muted);">Pengajuan</span>
            </div>
          </div>
          <div class="pa-stat-icon-box" style="background: #FFDAD6;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#BA1A1A" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
          </div>
        </div>
      </div>

      <!-- TAB FILTER SUB-STATUS (TERMASUK TAB BARU: PENGAMBILAN BARANG) -->
      <div class="pa-filter-tabs">
        <a href="{{ route('dashboard_admin_ukm') }}" class="pa-tab-btn {{ request('filter') == '' ? 'active' : '' }}">
          Semua Antrian <span class="pa-tab-badge">{{ $stats->total_antrian ?? 0 }}</span>
        </a>

        <a href="{{ route('dashboard_admin_ukm', ['filter' => 'approval']) }}" class="pa-tab-btn {{ in_array(request('filter'), ['approval', 'sewa']) ? 'active' : '' }}">
          Menunggu Approval <span class="pa-tab-badge">{{ $stats->approval_peminjaman ?? 0 }}</span>
        </a>

        <a href="{{ route('dashboard_admin_ukm', ['filter' => 'pengambilan']) }}" class="pa-tab-btn {{ request('filter') == 'pengambilan' ? 'active' : '' }}">
          Pengambilan Barang <span class="pa-tab-badge">{{ $stats->menunggu_pengambilan ?? 0 }}</span>
        </a>

        <a href="{{ route('dashboard_admin_ukm', ['filter' => 'dipinjam']) }}" class="pa-tab-btn {{ in_array(request('filter'), ['dipinjam', 'sedang_dipinjam']) ? 'active' : '' }}">
          Sedang Dipinjam <span class="pa-tab-badge">{{ $stats->sedang_dipinjam ?? 0 }}</span>
        </a>

        <a href="{{ route('dashboard_admin_ukm', ['filter' => 'pengembalian']) }}" class="pa-tab-btn {{ request('filter') == 'pengembalian' ? 'active' : '' }}">
          Pengembalian <span class="pa-tab-badge">{{ $stats->menunggu_pengembalian ?? 0 }}</span>
        </a>

        <a href="{{ route('dashboard_admin_ukm', ['filter' => 'selesai']) }}" class="pa-tab-btn {{ in_array(request('filter'), ['selesai', 'dikembalikan']) ? 'active' : '' }}">
          Sudah Dikembalikan <span class="pa-tab-badge">{{ $stats->sudah_dikembalikan ?? 0 }}</span>
        </a>

        <a href="{{ route('dashboard_admin_ukm', ['filter' => 'terlambat']) }}" class="pa-tab-btn {{ request('filter') == 'terlambat' ? 'active' : '' }}">
          Belum Kembali <span class="pa-tab-badge" style="background:#FFDAD6; color:#BA1A1A;">{{ $stats->terlambat ?? 0 }}</span>
        </a>
      </div>

      <!-- TOOLBAR SEARCH & DROPDOWN FILTER -->
      <form method="GET" action="{{ route('dashboard_admin_ukm') }}">
        @if(request('filter'))
          <input type="hidden" name="filter" value="{{ request('filter') }}">
        @endif
        <div class="pa-filter-bar">
          <div class="pa-search-input-wrap">
            <div class="pa-search-icon-pos">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#444653" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama peminjam, NIM, nama alat, atau #ID...">
          </div>
          <div class="pa-select-group">
            <select class="pa-select-filter" name="kategori" onchange="this.form.submit()">
              <option value="">Semua Kategori</option>
              @foreach($kategoris ?? [] as $kat)
                <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori ?? $kat->nama }}</option>
              @endforeach
            </select>
            <button type="submit" class="pa-btn pa-btn-outline" style="height: 40px; padding: 0 16px; border: 1.5px solid #94A3B8; border-radius: 8px;">Cari</button>
            @if(request('search') || request('kategori') || request('filter'))
              <a href="{{ route('dashboard_admin_ukm') }}" class="pa-btn pa-btn-outline" style="height: 40px; padding: 0 12px; border: 1.5px solid #FCA5A5; border-radius: 8px; color:var(--pa-red-btn);" title="Reset Filter">Reset</a>
            @endif
          </div>
        </div>
      </form>

      <!-- DAFTAR KARTU PEMINJAMAN & PENGAMBILAN BARANG -->
      @forelse ($peminjamans as $item)
        @php
          $namaUser = $item->user->nama ?? 'Mahasiswa';
          $nimUser = $item->user->nim ?? '-';
          $nameParts = explode(' ', trim($namaUser));
          $initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
          $status = strtolower($item->status ?? 'menunggu');
        @endphp
        <div class="pa-list-card" id="card-peminjaman-{{ $item->id }}">
          <!-- KOLOM KIRI: IDENTITAS PEMINJAM & NOMOR PEMINJAMAN -->
          <div class="pa-user-info-col">
            <div class="pa-avatar-img-wrap">
              @if ($item->user?->foto_profil_url)
                <img src="{{ $item->user->foto_profil_url }}" alt="{{ $namaUser }}" class="pa-avatar-img">
              @else
                <div class="pa-avatar-initials">{{ $initials }}</div>
              @endif
              <div class="pa-avatar-status-icon">
                <svg width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
              </div>
            </div>
            <div>
              <span class="pa-code-badge">#PMJ-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span>
              <div style="font-weight:700; font-size:15px; color:var(--pa-text-dark);">{{ $namaUser }}</div>
              <div style="font-size:12px; color:var(--pa-text-muted); margin-top:2px;">
                <strong style="color:var(--pa-primary);">NIM: {{ $nimUser }}</strong>
              </div>

              <!-- STATUS BADGE SESUAI ALUR KERJA -->
              @if (in_array($status, ['menunggu', 'pending', 'menunggu_approval']))
                <span class="pa-badge-subtext pa-badge-pending">
                  <span style="width:5px; height:5px; border-radius:50%; background:#9D4300;"></span> Menunggu Approval
                </span>
              @elseif (in_array($status, ['menunggu_pengambilan', 'disetujui']))
                <span class="pa-badge-subtext pa-badge-pickup">
                  <span style="width:5px; height:5px; border-radius:50%; background:#9D4300;"></span> Menunggu Pengambilan
                </span>
              @elseif (in_array($status, ['sudah_diambil', 'dipinjam']))
                <span class="pa-badge-subtext pa-badge-borrowed">
                  <span style="width:5px; height:5px; border-radius:50%; background:#00288E;"></span> Sedang Dipinjam
                </span>
              @elseif (in_array($status, ['menunggu_pengembalian', 'pengembalian']))
                <span class="pa-badge-subtext pa-badge-return-pending">
                  <span style="width:5px; height:5px; border-radius:50%; background:#0369A1;"></span> Menunggu Pengembalian
                </span>
              @elseif (in_array($status, ['sudah_dikembalikan', 'selesai']))
                <span class="pa-badge-subtext pa-badge-returned">
                  <span style="width:5px; height:5px; border-radius:50%; background:#003D27;"></span> Sudah Dikembalikan
                </span>
              @elseif ($status === 'ditolak')
                <span class="pa-badge-subtext pa-badge-rejected">
                  <span style="width:5px; height:5px; border-radius:50%; background:#BA1A1A;"></span> Ditolak
                </span>
              @elseif ($status === 'dibatalkan')
                <span class="pa-badge-subtext" style="background:#F1F5F9; color:#475569;">
                  <span style="width:5px; height:5px; border-radius:50%; background:#64748B;"></span> Dibatalkan
                </span>
              @else
                <span class="pa-badge-subtext pa-badge-pending">
                  {{ ucfirst($status) }}
                </span>
              @endif
            </div>
          </div>

          <!-- KOLOM TENGAH: NAMA BARANG, JUMLAH, TANGGAL & KEPERLUAN -->
          <div class="pa-item-info-col">
            <div style="font-weight:700; font-size:15px; color:var(--pa-text-dark);">
              {{ $item->alat->nama_alat ?? 'Nama Alat' }}
            </div>
            <div>
              <span class="pa-qty-pill">{{ $item->jumlah ?? 1 }} Unit</span>
              <span style="font-size:11px; color:var(--pa-text-muted); margin-left:6px;">{{ $item->alat->kategori->nama_kategori ?? $item->alat->kategori->nama ?? '' }}</span>
              @php
                $totalBiayaItem = $item->effectiveTotalBiaya();
                $statusBayarItem = $item->effectiveStatusPembayaran();
                $isLockedItem = $item->isPengambilanLocked();
              @endphp
              @if ($totalBiayaItem > 0)
                <span style="display:inline-flex; align-items:center; gap:4px; margin-left:6px; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700; background:{{ $statusBayarItem === 'lunas' ? '#D1FADF' : '#FEF3C7' }}; color:{{ $statusBayarItem === 'lunas' ? '#027A48' : '#9D4300' }};">
                  Sewa: Rp {{ number_format($totalBiayaItem, 0, ',', '.') }} • {{ $statusBayarItem === 'lunas' ? 'Lunas' : 'Belum Konfirmasi Biaya' }}
                </span>
              @else
                <span style="display:inline-flex; align-items:center; margin-left:6px; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:600; background:#F1F5F9; color:#475569;">
                  Gratis (Rp 0)
                </span>
              @endif
            </div>

            <!-- TANGGAL PENGAJUAN & TANGGAL PENGAMBILAN -->
            <div class="pa-meta-detail">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              <div>
                <strong>Diajukan:</strong> {{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                <span style="margin: 0 4px; color:#CBD5E1;">•</span>
                <strong>Jadwal Pengambilan:</strong> {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') : '-' }}
                @if($item->tanggal_diambil)
                  <span style="color:var(--pa-green-dark); font-weight:600;">(Diambil: {{ \Carbon\Carbon::parse($item->tanggal_diambil)->format('d M Y') }})</span>
                @endif
              </div>
            </div>

            <!-- BATAS WAKTU PENGEMBALIAN -->
            <div class="pa-meta-detail">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              <div>
                <strong>Batas Kembali:</strong> 
                <span style="{{ ($item->tanggal_kembali && $item->tanggal_kembali < date('Y-m-d') && in_array($status, ['sudah_diambil', 'dipinjam'])) ? 'color:var(--pa-red-btn); font-weight:700;' : '' }}">
                  {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') : '-' }}
                </span>
                @if($item->tanggal_dikembalikan)
                  <span style="color:var(--pa-green-dark); font-weight:600;">(Selesai: {{ \Carbon\Carbon::parse($item->tanggal_dikembalikan)->format('d M Y') }})</span>
                @endif
              </div>
            </div>

            <!-- KEPERLUAN -->
            <div class="pa-meta-detail">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
              <div><strong>Keperluan:</strong> {{ $item->keperluan ?? '-' }}</div>
            </div>

            <!-- CATATAN ADMIN JIKA ADA -->
            @if(!empty($item->catatan_admin))
              <div class="pa-meta-detail" style="color:var(--pa-primary);">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <div><strong>Catatan Admin:</strong> {{ $item->catatan_admin }}</div>
              </div>
            @endif
          </div>

          <!-- KOLOM KANAN: TOMBOL AKSI ADMIN SESUAI WORKFLOW -->
          <div class="pa-btn-action-group">
            @if (in_array($status, ['menunggu', 'pending', 'menunggu_approval']))
              <!-- STAGE 1: APPROVAL PERMOHONAN -->
              <button type="button" class="pa-btn pa-btn-red" onclick="openTolakModal('{{ addslashes($namaUser) }}', '{{ addslashes($item->alat->nama_alat ?? 'Alat') }}', '{{ route('peminjaman.tolak', $item->id) }}')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                Tolak
              </button>

              <a href="{{ route('peminjaman_aktif', ['id' => $item->id]) }}" class="pa-btn pa-btn-outline">Lihat Detail</a>

              <button type="button" class="pa-btn pa-btn-green" onclick="openSetujuModal('{{ addslashes($namaUser) }}', '{{ addslashes($item->alat->nama_alat ?? 'Alat') }}', '{{ route('peminjaman.setuju', $item->id) }}')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Setujui Pengajuan
              </button>

            @elseif (in_array($status, ['menunggu_pengambilan', 'disetujui']))
              <!-- STAGE 2: PENGAMBILAN BARANG + PENGUNCIAN BIAYA SEWA -->
              <a href="{{ route('peminjaman_aktif', ['id' => $item->id]) }}" class="pa-btn pa-btn-outline">Lihat Detail</a>

              @if ($isLockedItem)
                <button type="button" class="pa-btn" style="background:#D97706; color:#FFFFFF;" onclick="openKonfirmasiBiayaModal('{{ addslashes($namaUser) }}', '{{ addslashes($nimUser) }}', '{{ addslashes($item->alat->nama_alat ?? 'Alat') }}', {{ $item->jumlah ?? 1 }}, 'Rp {{ number_format($totalBiayaItem, 0, ',', '.') }}', '{{ route('peminjaman.konfirmasi_biaya', $item->id) }}')">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                  Konfirmasi Biaya
                </button>

                <button type="button" class="pa-btn" disabled title="Konfirmasi biaya sewa terlebih dahulu untuk mengaktifkan tombol ini" style="background:#E2E8F0; color:#64748B; cursor:not-allowed; opacity:0.85;">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                  Konfirmasi Pengambilan
                </button>
              @else
                <button type="button" class="pa-btn pa-btn-green" onclick="openPengambilanModal({{ $item->id }}, '{{ addslashes($namaUser) }}', '{{ addslashes($nimUser) }}', '{{ addslashes($item->alat->nama_alat ?? 'Alat') }}', {{ $item->jumlah ?? 1 }}, '{{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('Y-m-d') : date('Y-m-d') }}', '{{ route('peminjaman.konfirmasi_pengambilan', $item->id) }}')">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                  Konfirmasi Pengambilan
                </button>
              @endif

            @elseif (in_array($status, ['sudah_diambil', 'dipinjam']))
              <!-- STAGE 3: SEDANG DIPINJAM / SUDAH DIAMBIL -->
              <a href="{{ route('peminjaman_aktif', ['id' => $item->id]) }}" class="pa-btn pa-btn-outline">Lihat Detail</a>

              <button type="button" class="pa-btn pa-btn-outline" style="border-color:#1E40AF; color:#1E40AF;" onclick="openPengembalianModal({{ $item->id }}, '{{ addslashes($namaUser) }}', '{{ addslashes($item->alat->nama_alat ?? 'Alat') }}', '{{ route('peminjaman.konfirmasi_pengembalian', $item->id) }}')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Konfirmasi Pengembalian
              </button>

            @elseif (in_array($status, ['menunggu_pengembalian', 'pengembalian']))
              <!-- STAGE 4: MENUNGGU PENGEMBALIAN -->
              @php
                $buktiPath = 'pengembalian/bukti_' . $item->id . '.jpg';
                $metaPath = 'pengembalian/meta_' . $item->id . '.json';
                $buktiUrl = \Illuminate\Support\Facades\Storage::disk('public')->exists($buktiPath)
                    ? asset('storage/' . $buktiPath) . '?v=' . time()
                    : '';
                $metaData = \Illuminate\Support\Facades\Storage::disk('public')->exists($metaPath)
                    ? json_decode(\Illuminate\Support\Facades\Storage::disk('public')->get($metaPath), true)
                    : null;
                $metaSummary = $metaData
                    ? ('Kondisi: ' . strtoupper(str_replace('_', ' ', $metaData['kondisi'] ?? 'baik'))
                        . (isset($metaData['jarak_meter']) ? ' • Jarak GPS: ' . $metaData['jarak_meter'] . ' m' : '')
                        . (!empty($metaData['catatan']) ? ' • Catatan: ' . $metaData['catatan'] : ''))
                    : '';
              @endphp
              <a href="{{ route('peminjaman_aktif', ['id' => $item->id]) }}" class="pa-btn pa-btn-outline">Lihat Detail</a>

              <button type="button" class="pa-btn pa-btn-outline-red" onclick="openTolakPengembalianModal('{{ addslashes($namaUser) }}', '{{ addslashes($item->alat->nama_alat ?? 'Alat') }}', '{{ route('peminjaman.tolak_pengembalian', $item->id) }}')">
                Tolak
              </button>

              <button type="button" class="pa-btn pa-btn-green" onclick="openPengembalianModal({{ $item->id }}, '{{ addslashes($namaUser) }}', '{{ addslashes($item->alat->nama_alat ?? 'Alat') }}', '{{ route('peminjaman.konfirmasi_pengembalian', $item->id) }}', '{{ $buktiUrl }}', '{{ addslashes($metaSummary) }}')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Terima Pengembalian
              </button>

            @elseif (in_array($status, ['sudah_dikembalikan', 'selesai']))
              <!-- STAGE 5: SELESAI (TEKS INDIKATOR NON-BUTTON + TOMBOL DETAIL) -->
              <div class="pa-closed-state">
                <span class="pa-closed-caption done">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                  Transaksi Selesai
                </span>
                <a href="{{ route('peminjaman_aktif', ['id' => $item->id]) }}" class="pa-btn pa-btn-outline">Lihat Detail</a>
              </div>

            @elseif ($status === 'dibatalkan')
              <div class="pa-closed-state">
                <span class="pa-closed-caption canceled">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                  Dibatalkan Peminjam
                </span>
                <a href="{{ route('peminjaman_aktif', ['id' => $item->id]) }}" class="pa-btn pa-btn-outline">Lihat Detail</a>
              </div>

            @else
              <div class="pa-closed-state">
                <span class="pa-closed-caption rejected">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                  Pengajuan Ditolak
                </span>
                <a href="{{ route('peminjaman_aktif', ['id' => $item->id]) }}" class="pa-btn pa-btn-outline">Lihat Detail</a>
              </div>
            @endif
          </div>
        </div>
      @empty
        <div style="background: #FFFFFF; border-radius: 8px; padding: 48px; text-align: center; color: var(--pa-text-muted); border: 1px solid var(--pa-border);">
          <div style="font-size: 36px; margin-bottom: 8px;">📦</div>
          <div style="font-size: 15px; font-weight: 700; color: var(--pa-text-dark); margin-bottom: 4px;">Tidak Ada Data Peminjaman</div>
          <p style="font-size: 13px;">Tidak ditemukan data peminjaman untuk kriteria atau tab filter ini.</p>
        </div>
      @endforelse

      <!-- PAGINATION FOOTER -->
      @if(method_exists($peminjamans, 'links'))
        <div class="pa-pagination">
          <div>
            Menampilkan <strong style="color:var(--pa-text-dark);">{{ $peminjamans->firstItem() ?? 0 }} - {{ $peminjamans->lastItem() ?? 0 }}</strong> dari <strong style="color:var(--pa-text-dark);">{{ $peminjamans->total() ?? 0 }}</strong> total pengajuan
          </div>
          <div>
            {{ $peminjamans->links('partials.pagination') }}
          </div>
        </div>
      @endif

    </div>
  </div>

  <!-- 1. MODAL LOGOUT -->
  <div class="pa-modal-overlay" id="logoutModal">
    <div class="pa-modal-box">
      <div class="pa-modal-icon red">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
          <line x1="12" y1="9" x2="12" y2="13"></line>
          <line x1="12" y1="17" x2="12.01" y2="17"></line>
        </svg>
      </div>
      <h3 class="pa-modal-title">Konfirmasi Keluar</h3>
      <p class="pa-modal-desc">Apakah Anda yakin ingin keluar dari sistem INVENTA?</p>
      <div class="pa-modal-actions">
        <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('logoutModal')">Batal</button>
        <form action="{{ route('logout') }}" method="POST" style="flex:1;">
          @csrf
          <button type="submit" class="pa-modal-btn pa-modal-confirm-red" style="width:100%;">Ya, Keluar</button>
        </form>
      </div>
    </div>
  </div>

  <!-- 2. MODAL TOLAK PERMOHONAN -->
  <div class="pa-modal-overlay" id="tolakModal">
    <div class="pa-modal-box">
      <div class="pa-modal-icon red">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"/>
          <line x1="15" y1="9" x2="9" y2="15"/>
          <line x1="9" y1="9" x2="15" y2="15"/>
        </svg>
      </div>
      <h3 class="pa-modal-title">Tolak Permohonan</h3>
      <p class="pa-modal-desc">
        Apakah Anda yakin ingin menolak permohonan peminjaman <strong id="tolakNamaAlat" style="color:var(--pa-text-dark);">[Nama Alat]</strong> oleh <strong id="tolakNamaUser" style="color:var(--pa-text-dark);">[Nama Peminjam]</strong>?
      </p>
      <form id="formTolakAction" method="POST">
        @csrf
        @method('PATCH')
        <label class="pa-modal-label">Alasan Penolakan (Opsional):</label>
        <textarea name="alasan" class="pa-modal-textarea" placeholder="Contoh: Alat sedang dalam pemeliharaan berkala atau jadwal bentrok..."></textarea>
        <div class="pa-modal-actions">
          <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('tolakModal')">Batal</button>
          <button type="submit" class="pa-modal-btn pa-modal-confirm-red">Ya, Tolak Permohonan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 3. MODAL SETUJUI PENGAJUAN -->
  <div class="pa-modal-overlay" id="setujuModal">
    <div class="pa-modal-box">
      <div class="pa-modal-icon green">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
      </div>
      <h3 class="pa-modal-title">Setujui Pengajuan Peminjaman</h3>
      <p class="pa-modal-desc">
        Konfirmasi persetujuan peminjaman <strong id="setujuNamaAlat" style="color:var(--pa-text-dark);">[Nama Alat]</strong> untuk mahasiswa <strong id="setujuNamaUser" style="color:var(--pa-text-dark);">[Nama Peminjam]</strong>.
      </p>
      <div class="pa-modal-info-box">
        ℹ️ Setelah disetujui, pengajuan akan otomatis dipindahkan ke tab <strong>Pengambilan Barang</strong> untuk menunggu proses serah terima barang fisik.
      </div>
      <div class="pa-modal-actions">
        <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('setujuModal')">Batal</button>
        <form id="formSetujuAction" method="POST" style="flex:1;">
          @csrf
          @method('PATCH')
          <button type="submit" class="pa-modal-btn pa-modal-confirm-green" style="width:100%;">Ya, Setujui Pengajuan</button>
        </form>
      </div>
    </div>
  </div>

  <!-- 3B. MODAL KONFIRMASI BIAYA SEWA -->
  <div class="pa-modal-overlay" id="konfirmasiBiayaModal">
    <div class="pa-modal-box">
      <div class="pa-modal-icon" style="background:#FEF3C7; color:#D97706;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <rect x="2" y="5" width="20" height="14" rx="2"/>
          <line x1="2" y1="10" x2="22" y2="10"/>
        </svg>
      </div>
      <h3 class="pa-modal-title">Konfirmasi Pembayaran Biaya Sewa</h3>
      <p class="pa-modal-desc">
        Pastikan mahasiswa telah melunasi biaya sewa alat secara tunai atau QRIS di sekretariat UKM. Setelah dikonfirmasi, tombol <strong>Konfirmasi Pengambilan</strong> akan terbuka.
      </p>
      <div class="pa-modal-info-box">
        <div style="margin-bottom:6px;">
          <span style="color:var(--pa-text-muted);">Peminjam:</span>
          <strong id="biayaNamaUser" style="color:var(--pa-text-dark);">[Nama]</strong>
          (<span id="biayaNimUser" style="font-family:'JetBrains Mono'; font-weight:600;">[NIM]</span>)
        </div>
        <div style="margin-bottom:6px;">
          <span style="color:var(--pa-text-muted);">Barang:</span>
          <strong id="biayaNamaAlat" style="color:var(--pa-text-dark);">[Alat]</strong>
          • <span id="biayaJumlahAlat" style="font-weight:700; color:var(--pa-primary);">1</span> Unit
        </div>
        <div style="padding-top:6px; border-top:1px dashed #CBD5E1; display:flex; justify-content:space-between; align-items:center;">
          <span style="color:var(--pa-text-muted); font-weight:600;">Total Tagihan Sewa:</span>
          <strong id="biayaTotalNominal" style="color:#005A3C; font-size:15px;">Rp 0</strong>
        </div>
      </div>
      <div class="pa-modal-actions">
        <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('konfirmasiBiayaModal')">Batal</button>
        <form id="formKonfirmasiBiayaAction" method="POST" style="flex:1;">
          @csrf
          @method('PATCH')
          <button type="submit" class="pa-modal-btn pa-modal-confirm-green" style="width:100%;">Ya, Konfirmasi Lunas</button>
        </form>
      </div>
    </div>
  </div>

  <!-- 4. MODAL KONFIRMASI PENGAMBILAN BARANG (FITUR BARU) -->
  <div class="pa-modal-overlay" id="pengambilanModal">
    <div class="pa-modal-box">
      <div class="pa-modal-icon blue">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
          <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
          <line x1="12" y1="22.08" x2="12" y2="12"></line>
        </svg>
      </div>
      <h3 class="pa-modal-title">Konfirmasi Pengambilan Barang</h3>
      <p class="pa-modal-desc">
        Pastikan mahasiswa telah menerima fisik barang secara lengkap sebelum mengonfirmasi serah terima.
      </p>

      <form id="formPengambilanAction" method="POST">
        @csrf
        @method('PATCH')

        <!-- RINGKASAN DATA PEMINJAM & BARANG -->
        <div class="pa-modal-info-box">
          <div style="margin-bottom:6px;">
            <span style="color:var(--pa-text-muted);">Peminjam:</span> 
            <strong id="pengambilanNamaUser" style="color:var(--pa-text-dark);">[Nama]</strong> 
            (<span id="pengambilanNimUser" style="font-family:'JetBrains Mono'; font-weight:600;">[NIM]</span>)
          </div>
          <div>
            <span style="color:var(--pa-text-muted);">Barang:</span> 
            <strong id="pengambilanNamaAlat" style="color:var(--pa-text-dark);">[Nama Alat]</strong> 
            • <span id="pengambilanJumlahAlat" style="font-weight:700; color:var(--pa-primary);">1</span> Unit
          </div>
        </div>

        <label class="pa-modal-label">Tanggal Pengambilan (Serah Terima):</label>
        <input type="date" name="tanggal_diambil" id="pengambilanTanggal" class="pa-modal-input" required>

        <label class="pa-modal-label">Catatan Serah Terima (Opsional):</label>
        <textarea name="catatan_admin" class="pa-modal-textarea" placeholder="Contoh: Unit diserahkan dalam kondisi fisik mulus, baterai 100%, kelengkapan kabel charger dan tas lengkap..."></textarea>

        <div class="pa-modal-actions">
          <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('pengambilanModal')">Batal</button>
          <button type="submit" class="pa-modal-btn pa-modal-confirm-green">Konfirmasi Pengambilan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 5. MODAL KONFIRMASI PENGEMBALIAN BARANG -->
  <div class="pa-modal-overlay" id="pengembalianModal">
    <div class="pa-modal-box">
      <div class="pa-modal-icon green">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
        </svg>
      </div>
      <h3 class="pa-modal-title">Konfirmasi Penerimaan Kembali</h3>
      <p class="pa-modal-desc">
        Konfirmasi bahwa barang <strong id="pengembalianNamaAlat" style="color:var(--pa-text-dark);">[Alat]</strong> telah dikembalikan oleh mahasiswa <strong id="pengembalianNamaUser" style="color:var(--pa-text-dark);">[User]</strong> dalam kondisi baik.
      </p>

      <form id="formPengembalianAction" method="POST">
        @csrf
        @method('PATCH')

        <div id="pengembalianBuktiWrap" style="display:none; margin-bottom:14px;">
          <label class="pa-modal-label" style="margin-bottom:6px;">Bukti Foto & Lokasi Pengembalian Mahasiswa:</label>
          <img id="pengembalianBuktiImg" src="" alt="Bukti Pengembalian" style="width:100%; max-height:220px; object-fit:cover; border-radius:8px; border:1px solid #E2E8F0; margin-bottom:6px;">
          <div id="pengembalianMetaText" style="font-size:12px; color:var(--pa-text-muted); background:#F8FAFC; padding:8px 10px; border-radius:6px; border:1px solid #E2E8F0;"></div>
        </div>

        <label class="pa-modal-label">Nominal Denda Keterlambatan / Kerusakan (Rp, Opsional):</label>
        <input type="number" name="denda" min="0" step="500" class="pa-modal-input" placeholder="0 (isi jika ada denda sesuai aturan UKM)">

        <label class="pa-modal-label">Catatan Kondisi Barang Saat Kembali (Opsional):</label>
        <textarea name="catatan_admin" class="pa-modal-textarea" placeholder="Contoh: Barang dikembalikan tepat waktu, bersih, fungsi normal..."></textarea>

        <div class="pa-modal-actions">
          <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('pengembalianModal')">Batal</button>
          <button type="submit" class="pa-modal-btn pa-modal-confirm-green">Terima Pengembalian</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 6. MODAL TOLAK BUKTI PENGEMBALIAN -->
  <div class="pa-modal-overlay" id="tolakPengembalianModal">
    <div class="pa-modal-box">
      <div class="pa-modal-icon red">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
        </svg>
      </div>
      <h3 class="pa-modal-title">Tolak Bukti Pengembalian?</h3>
      <p class="pa-modal-desc">
        Tolak pengembalian <strong id="tolakPengembalianNamaAlat" style="color:var(--pa-text-dark);">[Alat]</strong> dari <strong id="tolakPengembalianNamaUser" style="color:var(--pa-text-dark);">[User]</strong> agar mahasiswa mengunggah ulang bukti yang valid.
      </p>

      <form id="formTolakPengembalianAction" method="POST">
        @csrf
        @method('PATCH')
        <label class="pa-modal-label">Alasan Penolakan (Wajib):</label>
        <textarea name="alasan" class="pa-modal-textarea" required placeholder="Contoh: Foto buram, barang belum lengkap, atau belum diserahkan ke sekretariat..."></textarea>

        <div class="pa-modal-actions">
          <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('tolakPengembalianModal')">Batal</button>
          <button type="submit" class="pa-modal-btn pa-modal-confirm-red">Tolak Pengembalian</button>
        </div>
      </form>
    </div>
  </div>

  <!-- JAVASCRIPT CONTROL MODALS & NOTIFIKASI -->
  <script>
    function openLogoutModal() {
      document.getElementById('logoutModal').classList.add('active');
    }

    function openTolakModal(namaUser, namaAlat, actionUrl) {
      document.getElementById('tolakNamaUser').innerText = namaUser;
      document.getElementById('tolakNamaAlat').innerText = namaAlat;
      document.getElementById('formTolakAction').action = actionUrl;
      document.getElementById('tolakModal').classList.add('active');
    }

    function openSetujuModal(namaUser, namaAlat, actionUrl) {
      document.getElementById('setujuNamaUser').innerText = namaUser;
      document.getElementById('setujuNamaAlat').innerText = namaAlat;
      document.getElementById('formSetujuAction').action = actionUrl;
      document.getElementById('setujuModal').classList.add('active');
    }

    function openKonfirmasiBiayaModal(namaUser, nimUser, namaAlat, jumlah, totalNominal, actionUrl) {
      document.getElementById('biayaNamaUser').innerText = namaUser;
      document.getElementById('biayaNimUser').innerText = nimUser;
      document.getElementById('biayaNamaAlat').innerText = namaAlat;
      document.getElementById('biayaJumlahAlat').innerText = jumlah;
      document.getElementById('biayaTotalNominal').innerText = totalNominal;
      document.getElementById('formKonfirmasiBiayaAction').action = actionUrl;
      document.getElementById('konfirmasiBiayaModal').classList.add('active');
    }

    function openPengambilanModal(id, namaUser, nimUser, namaAlat, jumlah, tanggalPinjam, actionUrl) {
      document.getElementById('pengambilanNamaUser').innerText = namaUser;
      document.getElementById('pengambilanNimUser').innerText = nimUser;
      document.getElementById('pengambilanNamaAlat').innerText = namaAlat;
      document.getElementById('pengambilanJumlahAlat').innerText = jumlah;
      document.getElementById('pengambilanTanggal').value = tanggalPinjam || new Date().toISOString().split('T')[0];
      document.getElementById('formPengambilanAction').action = actionUrl;
      document.getElementById('pengambilanModal').classList.add('active');
    }

    function openPengembalianModal(id, namaUser, namaAlat, actionUrl, buktiUrl = '', metaSummary = '') {
      document.getElementById('pengembalianNamaUser').innerText = namaUser;
      document.getElementById('pengembalianNamaAlat').innerText = namaAlat;
      document.getElementById('formPengembalianAction').action = actionUrl;

      const wrap = document.getElementById('pengembalianBuktiWrap');
      const img = document.getElementById('pengembalianBuktiImg');
      const meta = document.getElementById('pengembalianMetaText');
      if (buktiUrl) {
        img.src = buktiUrl;
        meta.innerText = metaSummary || 'Bukti foto terlampir.';
        wrap.style.display = 'block';
      } else {
        wrap.style.display = 'none';
      }

      document.getElementById('pengembalianModal').classList.add('active');
    }

    function openTolakPengembalianModal(namaUser, namaAlat, actionUrl) {
      document.getElementById('tolakPengembalianNamaUser').innerText = namaUser;
      document.getElementById('tolakPengembalianNamaAlat').innerText = namaAlat;
      document.getElementById('formTolakPengembalianAction').action = actionUrl;
      document.getElementById('tolakPengembalianModal').classList.add('active');
    }

    function closeModal(modalId) {
      document.getElementById(modalId).classList.remove('active');
    }

    // Dropdown Notifikasi
    function toggleNotifDropdown(e) {
      e.stopPropagation();
      const menu = document.getElementById('notifDropdownMenu');
      if (menu) {
        menu.style.display = (menu.style.display === 'none' || menu.style.display === '') ? 'block' : 'none';
      }
    }

    document.addEventListener('click', function(e) {
      const menu = document.getElementById('notifDropdownMenu');
      const btn = document.getElementById('notifBellBtn');
      if (menu && menu.style.display === 'block') {
        if (!menu.contains(e.target) && (!btn || !btn.contains(e.target))) {
          menu.style.display = 'none';
        }
      }
    });

    function markNotifAsRead(notifId, el, targetUrl = '') {
      fetch('{{ url("/notifikasi/mark-read") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ id: notifId })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          if (el) {
            el.style.backgroundColor = '#FFFFFF';
            const dot = el.querySelector('.pa-unread-dot');
            if (dot) dot.remove();
          }
          const badge = document.getElementById('notifBadge');
          if (badge) {
            if (data.unread_count > 0) {
              badge.innerText = data.unread_count;
            } else {
              badge.remove();
            }
          }
          const headerCount = document.getElementById('notifHeaderCount');
          if (headerCount) {
            headerCount.innerText = data.unread_count + ' belum dibaca';
          }
        }
        if (targetUrl) {
          window.location.href = targetUrl;
        }
      })
      .catch(err => {
        console.error('Error marking as read:', err);
        if (targetUrl) {
          window.location.href = targetUrl;
        }
      });
    }
  </script>
</body>
</html>
