<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Detail Pengajuan Peminjaman - INVENTA</title>
  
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

    /* SIDEBAR KONSISTEN DENGAN LOGOUT BUTTON */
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

    /* HEADER & MAIN WRAPPER */
    .pa-header { position: fixed; left: 256px; top: 0; right: 0; height: 64px; background: rgba(255, 255, 255, 0.95); box-shadow: 0px 1px 8px rgba(0, 0, 0, 0.04); backdrop-filter: blur(12px); display: flex; align-items: center; justify-content: space-between; padding: 0 24px; z-index: 9; }
    .pa-search { width: 300px; padding: 7px 12px; background: #F8FAFC; border: 1.5px solid #94A3B8; border-radius: 8px; display: flex; align-items: center; gap: 8px; transition: border-color 0.2s, box-shadow 0.2s, background 0.2s; }
    .pa-search:focus-within { background: #FFFFFF; border-color: #1E40AF; box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14); }
    .pa-search input { border: none; outline: none; width: 100%; font-size: 13px; color: var(--pa-text-dark); background: transparent; }
    .pa-search input::placeholder { color: #64748B; }
    .pa-wrapper { margin-left: 256px; padding-top: 64px; width: calc(100% - 256px); }
    .pa-content { padding: 24px 24px 48px 24px; }

    .pa-back-link { display: inline-flex; align-items: center; gap: 6px; color: var(--pa-text-muted); font-size: 13px; font-weight: 500; text-decoration: none; margin-bottom: 8px; }
    .pa-back-link:hover { color: var(--pa-primary); }
    .pa-page-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 700; color: var(--pa-text-dark); margin-bottom: 8px; }
    .pa-status-tag { display: inline-block; background: var(--pa-orange-bg); color: var(--pa-orange-text); font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 4px 10px; border-radius: 12px; letter-spacing: 0.5px; margin-bottom: 24px; }

    /* GRID LAYOUT DETAIL PEMINJAMAN */
    .pa-grid-layout { display: grid; grid-template-columns: 1fr 340px; gap: 24px; }
    .pa-card { background: #FFFFFF; border-radius: 8px; box-shadow: 0px 1px 2px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 20px; border: 1px solid #F2F3FF; }
    .pa-card-title { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 700; color: var(--pa-text-dark); margin-bottom: 16px; }

    /* IDENTITAS PEMINJAM */
    .pa-user-card-top { display: flex; align-items: flex-start; gap: 16px; margin-bottom: 16px; }
    .pa-user-avatar { width: 56px; height: 56px; border-radius: 50%; object-fit: cover; }
    .pa-avatar-initials { width: 56px; height: 56px; border-radius: 50%; background: #3755C3; color: #fff; display: grid; place-items: center; font-family: 'Plus Jakarta Sans'; font-weight: 700; font-size: 18px; flex-shrink: 0; }
    .pa-user-info-name { font-size: 16px; font-weight: 700; color: var(--pa-text-dark); }
    .pa-user-info-sub { font-size: 12px; color: var(--pa-text-muted); margin-top: 2px; }
    .pa-user-contact { display: flex; gap: 16px; font-size: 12px; color: var(--pa-text-muted); margin-top: 6px; }
    .pa-nim-badge { font-family: 'JetBrains Mono', monospace; background: var(--pa-blue-box); padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; color: var(--pa-primary); margin-left: auto; }
    
    .pa-alert-box { background: rgba(0, 86, 58, 0.1); border: 1px solid rgba(0, 86, 58, 0.2); border-radius: 8px; padding: 12px 14px; display: flex; align-items: center; gap: 10px; margin-bottom: 16px; }
    .pa-alert-box p { font-size: 12px; color: var(--pa-green-dark); font-weight: 500; }

    .pa-doc-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .pa-doc-item { background: var(--pa-blue-box); border-radius: 8px; padding: 12px; display: flex; align-items: center; gap: 12px; }
    .pa-doc-thumb { width: 48px; height: 34px; background: #CBD5E1; border-radius: 4px; overflow: hidden; flex-shrink: 0; }
    .pa-doc-thumb img { width: 100%; height: 100%; object-fit: cover; }

    /* SPESIFIKASI BARANG & BUNDLE */
    .pa-item-banner { background: var(--pa-blue-box); border-radius: 8px; padding: 16px; display: flex; gap: 16px; margin-bottom: 16px; position: relative; }
    .pa-item-img { width: 130px; height: 95px; border-radius: 6px; object-fit: cover; background: #CBD5E1; flex-shrink: 0; }
    .pa-item-tag { display: inline-block; background: var(--pa-blue-light); color: var(--pa-primary); font-size: 10px; font-weight: 700; text-transform: uppercase; padding: 2px 6px; border-radius: 4px; margin-bottom: 4px; }
    .pa-asset-code-badge { position: absolute; left: 24px; bottom: 20px; background: rgba(0,0,0,0.75); color: #FFF; font-family: 'JetBrains Mono', monospace; font-size: 10px; padding: 2px 6px; border-radius: 4px; }

    .pa-bundle-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 8px; }
    .pa-bundle-item { background: var(--pa-blue-box); border-radius: 6px; padding: 10px 12px; display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--pa-text-dark); font-weight: 500; }
    .pa-check-icon { width: 16px; height: 16px; background: var(--pa-blue-light); color: var(--pa-primary); border-radius: 4px; display: grid; place-items: center; font-size: 10px; font-weight: 700; flex-shrink: 0; }

    /* JADWAL */
    .pa-schedule-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }
    .pa-schedule-box { background: var(--pa-blue-box); border-radius: 8px; padding: 14px; }
    .pa-schedule-label { font-size: 11px; font-weight: 600; color: var(--pa-text-muted); margin-bottom: 6px; }
    .pa-schedule-date { font-size: 14px; font-weight: 700; color: var(--pa-primary); }

    /* KOLOM KANAN (PETUGAS & LOG) */
    .pa-admin-notes { background: var(--pa-blue-box); border-radius: 6px; padding: 10px 12px; font-size: 12px; color: var(--pa-text-muted); margin-bottom: 16px; line-height: 16px; }
    .pa-checklist-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px; }
    .pa-checklist-item { background: var(--pa-blue-box); border-radius: 6px; padding: 10px 12px; display: flex; align-items: flex-start; gap: 8px; font-size: 12px; color: var(--pa-primary); font-weight: 500; line-height: 16px; }
    .pa-checklist-item input { margin-top: 2px; }

    .pa-btn-group { display: flex; flex-direction: column; gap: 8px; }
    .pa-btn { width: 100%; height: 40px; border-radius: 6px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; text-decoration: none; transition: 0.2s; }
    .pa-btn-green { background: var(--pa-green-btn); color: #FFFFFF; }
    .pa-btn-green:hover { background: #007D42; }
    .pa-btn-red { background: var(--pa-red-btn); color: #FFFFFF; }
    .pa-btn-red:hover { background: #93000A; }
    .pa-btn-wa { background: var(--pa-blue-box); color: var(--pa-primary); border: 1px solid var(--pa-border); }
    .pa-btn-wa:hover { background: var(--pa-blue-light); }

    .pa-log-list { display: flex; flex-direction: column; gap: 16px; position: relative; padding-left: 16px; margin-top: 8px; }
    .pa-log-list::before { content: ''; position: absolute; left: 5px; top: 4px; bottom: 4px; width: 2px; background: var(--pa-border); }
    .pa-log-item { position: relative; font-size: 12px; }
    .pa-log-dot { position: absolute; left: -16px; top: 2px; width: 10px; height: 10px; border-radius: 50%; background: var(--pa-primary); }
    .pa-log-dot.green { background: var(--pa-green-btn); }
    .pa-log-dot.orange { background: var(--pa-orange-text); }

    /* STYLING MODAL POPUP */
    .pa-modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(19, 27, 46, 0.5); backdrop-filter: blur(4px); display: none; place-items: center; z-index: 1000; opacity: 0; transition: opacity 0.2s ease; }
    .pa-modal-overlay.active { display: grid; opacity: 1; }
    .pa-modal-box { background: #FFFFFF; border-radius: 12px; padding: 24px; width: 100%; max-width: 420px; box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.15); text-align: center; transform: translateY(10px); transition: transform 0.2s ease; }
    .pa-modal-overlay.active .pa-modal-box { transform: translateY(0); }
    
    .pa-modal-icon { width: 52px; height: 52px; border-radius: 50%; display: grid; place-items: center; margin: 0 auto 16px auto; }
    .pa-modal-icon.red { background: #FFDAD6; color: #BA1A1A; }
    .pa-modal-icon.green { background: rgba(0, 86, 58, 0.12); color: #009951; }
    
    .pa-modal-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 18px; font-weight: 700; color: var(--pa-text-dark); margin-bottom: 8px; }
    .pa-modal-desc { font-size: 13px; color: var(--pa-text-muted); line-height: 20px; margin-bottom: 20px; text-align: left; }
    .pa-modal-actions { display: flex; gap: 12px; }
    .pa-modal-btn { flex: 1; height: 40px; border-radius: 8px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; justify-content: center; }
    .pa-modal-cancel { background: var(--pa-blue-box); color: var(--pa-text-dark); }
    .pa-modal-cancel:hover { background: var(--pa-blue-light); }
    .pa-modal-confirm-red { background: var(--pa-red-btn); color: #FFFFFF; }
    .pa-modal-confirm-red:hover { background: #93000A; }
    .pa-modal-confirm-green { background: var(--pa-green-btn); color: #FFFFFF; }
    .pa-modal-confirm-green:hover { background: #007D42; }

    .pa-textarea-reason { width: 100%; height: 80px; padding: 10px; border: 1px solid var(--pa-border); border-radius: 6px; font-family: 'Inter', sans-serif; font-size: 13px; outline: none; margin-top: 8px; resize: none; }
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
        
        <a href="{{ route('dashboard_admin_ukm') }}" class="pa-nav-link {{ request()->routeIs('dashboard_admin_ukm', 'peminjaman_aktif') ? 'active' : '' }}">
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
    <header class="pa-header">
      <form method="GET" action="{{ route('dashboard_admin_ukm') }}" class="pa-search">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" name="search" placeholder="Cari nomor permohonan, aset...">
      </form>
      @include('admin_ukm.partials.header_right')
    </header>

    <div class="pa-content">
      <a href="{{ route('dashboard_admin_ukm') }}" class="pa-back-link">‹ Antrian Approval</a>
      <h1 class="pa-page-title">Detail Pengajuan Peminjaman</h1>
      @php
        $status = strtolower($peminjaman->status ?? 'menunggu');
      @endphp
      @if (in_array($status, ['menunggu', 'pending', 'menunggu_approval']))
        <span class="pa-status-tag" style="background:var(--pa-orange-bg); color:var(--pa-orange-text);">● MENUNGGU APPROVAL</span>
      @elseif (in_array($status, ['menunggu_pengambilan', 'disetujui']))
        <span class="pa-status-tag" style="background:#FFE8B2; color:#9D4300; border:1px solid #FFD072;">● MENUNGGU PENGAMBILAN</span>
      @elseif (in_array($status, ['sudah_diambil', 'dipinjam']))
        <span class="pa-status-tag" style="background:#E2E7FF; color:#00288E;">● SEDANG DIPINJAM (SUDAH DIAMBIL)</span>
      @elseif (in_array($status, ['menunggu_pengembalian', 'pengembalian']))
        <span class="pa-status-tag" style="background:#E0F2FE; color:#0369A1;">● MENUNGGU PENGEMBALIAN</span>
      @elseif (in_array($status, ['sudah_dikembalikan', 'selesai']))
        <span class="pa-status-tag" style="background:rgba(0, 86, 58, 0.15); color:var(--pa-green-dark);">● SUDAH DIKEMBALIKAN (SELESAI)</span>
      @elseif ($status === 'ditolak')
        <span class="pa-status-tag" style="background:#FFDAD6; color:#BA1A1A;">● DITOLAK</span>
      @else
        <span class="pa-status-tag">● {{ strtoupper($status) }}</span>
      @endif

      @if (session('success'))
        <div style="background: rgba(0, 86, 58, 0.12); border: 1px solid rgba(0, 86, 58, 0.3); color: var(--pa-green-dark); padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; font-weight: 600;">
          {{ session('success') }}
        </div>
      @endif
      @if (session('error'))
        <div style="background: #FFDAD6; border: 1px solid rgba(186, 26, 26, 0.3); color: #BA1A1A; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; font-weight: 600;">
          {{ session('error') }}
        </div>
      @endif

      <div class="pa-grid-layout">
        <!-- KOLOM KIRI -->
        <div>
          <!-- 1. IDENTITAS PEMINJAM -->
          <div class="pa-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
              <div class="pa-card-title" style="margin-bottom:0;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--pa-primary)" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Identitas Peminjam & Legalitas
              </div>
              <span style="background:rgba(0, 86, 58, 0.15); color:var(--pa-green-dark); font-size:10px; font-weight:700; padding:3px 8px; border-radius:4px; letter-spacing:0.5px;">VERIFIKASI SISTEM AKTIF</span>
            </div>
            
            @php
              $namaPeminjam = $peminjaman->user->nama ?? 'Nama Peminjam';
              $userParts = explode(' ', trim($namaPeminjam));
              $userInitials = strtoupper(substr($userParts[0], 0, 1) . (isset($userParts[1]) ? substr($userParts[1], 0, 1) : ''));
            @endphp
            <div class="pa-user-card-top">
              @if ($peminjaman->user?->foto_profil_url)
                <img src="{{ $peminjaman->user->foto_profil_url }}" alt="{{ $namaPeminjam }}" class="pa-user-avatar">
              @else
                <div class="pa-avatar-initials">{{ $userInitials }}</div>
              @endif
              <div style="flex:1;">
                <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                  <div>
                    <div class="pa-user-info-name">{{ $namaPeminjam }}</div>
                  </div>
                  <span class="pa-nim-badge">NIM: {{ $peminjaman->user->nim ?? '-' }}</span>
                </div>
                <div class="pa-user-contact">
                  <span>💬 {{ $peminjaman->user->no_hp ?? '-' }}</span>
                  <span>✉️ {{ $peminjaman->user->email ?? '-' }}</span>
                </div>
              </div>
            </div>

            <div class="pa-alert-box">
              <div style="width:24px; height:24px; background:var(--pa-green-dark); color:#FFF; border-radius:50%; display:grid; place-items:center; font-size:11px; flex-shrink:0;">✓</div>
              <div>
                <strong style="font-size:12px; color:var(--pa-green-dark);">Reputasi Inventaris Peminjam</strong>
                <p>Status akun terverifikasi dan memenuhi syarat peminjaman unit.</p>
              </div>
            </div>

            <!-- DOKUMEN VERIFIKASI KAMPUS -->
            @php
              $ktmRaw = $peminjaman->user->foto_ktm ?? null;
              $ktmUrl = null;
              if (!empty($ktmRaw)) {
                  if (str_starts_with($ktmRaw, 'http://') || str_starts_with($ktmRaw, 'https://')) {
                      $ktmUrl = $ktmRaw;
                  } elseif (file_exists(public_path('images/foto_ktm/' . $ktmRaw))) {
                      $ktmUrl = asset('images/foto_ktm/' . $ktmRaw);
                  } elseif (file_exists(public_path($ktmRaw))) {
                      $ktmUrl = asset($ktmRaw);
                  } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($ktmRaw)) {
                      $ktmUrl = asset('storage/' . $ktmRaw);
                  }
              }

              $lampiranRaw = $peminjaman->surat_izin ?? $peminjaman->lampiran ?? $peminjaman->dokumen ?? null;
              $lampiranUrl = null;
              $lampiranName = null;
              $lampiranType = 'pdf';
              if (!empty($lampiranRaw)) {
                  if (str_starts_with($lampiranRaw, 'http://') || str_starts_with($lampiranRaw, 'https://')) {
                      $lampiranUrl = $lampiranRaw;
                  } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($lampiranRaw)) {
                      $lampiranUrl = asset('storage/' . $lampiranRaw);
                  } elseif (file_exists(public_path($lampiranRaw))) {
                      $lampiranUrl = asset($lampiranRaw);
                  }
                  if ($lampiranUrl) {
                      $lampiranName = basename($lampiranRaw);
                      $ext = strtolower(pathinfo($lampiranName, PATHINFO_EXTENSION));
                      $lampiranType = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']) ? 'image' : 'pdf';
                  }
              }
            @endphp
            <div style="font-size:11px; font-weight:700; color:var(--pa-text-muted); text-transform:uppercase; letter-spacing:0.5px; margin:16px 0 8px 0;">DOKUMEN VERIFIKASI KAMPUS</div>
            <div class="pa-doc-grid">
              @if ($ktmUrl)
                <button type="button"
                        class="pa-doc-item"
                        onclick="openDocPreviewModal('KTM Digital — {{ addslashes($peminjaman->user->nama ?? 'Peminjam') }}', '{{ $ktmUrl }}', 'image')"
                        style="text-align:left; cursor:pointer; width:100%; font-family:inherit; transition:0.15s;"
                        onmouseover="this.style.borderColor='#00288E'"
                        onmouseout="this.style.borderColor='var(--pa-border)'">
                  <div class="pa-doc-thumb" style="overflow:hidden; background:#E2E7FF;">
                    <img src="{{ $ktmUrl }}" alt="KTM Digital" style="width:100%; height:100%; object-fit:cover;">
                  </div>
                  <div style="flex:1; min-width:0;">
                    <div style="font-size:12px; font-weight:700; color:var(--pa-text-dark);">KTM Digital</div>
                    <span style="font-size:11px; color:var(--pa-primary); font-weight:600;">Klik untuk preview ›</span>
                  </div>
                </button>
              @else
                <div class="pa-doc-item" style="opacity:0.7;">
                  <div class="pa-doc-thumb" style="display:grid; place-items:center; background:#F1F5F9; color:#64748B; font-size:11px; font-weight:700;">KTM</div>
                  <div style="flex:1;">
                    <div style="font-size:12px; font-weight:700; color:var(--pa-text-dark);">KTM Digital</div>
                    <span style="font-size:11px; color:var(--pa-text-muted);">Belum diunggah</span>
                  </div>
                </div>
              @endif

              @if ($lampiranUrl)
                <button type="button"
                        class="pa-doc-item"
                        onclick="openDocPreviewModal('{{ addslashes($lampiranName) }}', '{{ $lampiranUrl }}', '{{ $lampiranType }}')"
                        style="text-align:left; cursor:pointer; width:100%; font-family:inherit; transition:0.15s;"
                        onmouseover="this.style.borderColor='#00288E'"
                        onmouseout="this.style.borderColor='var(--pa-border)'">
                  <div class="pa-doc-thumb" style="background:{{ $lampiranType === 'pdf' ? '#FFDAD6' : '#E2E7FF' }}; display:grid; place-items:center; color:{{ $lampiranType === 'pdf' ? '#BA1A1A' : '#00288E' }}; font-weight:700; font-size:11px;">
                    {{ strtoupper($lampiranType === 'pdf' ? 'PDF' : 'IMG') }}
                  </div>
                  <div style="flex:1; min-width:0;">
                    <div style="font-size:12px; font-weight:700; color:var(--pa-text-dark); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $lampiranName }}</div>
                    <div style="font-size:11px; color:var(--pa-primary); font-weight:600;">Klik untuk preview ›</div>
                  </div>
                </button>
              @else
                <div class="pa-doc-item" style="opacity:0.7;">
                  <div class="pa-doc-thumb" style="background:#F1F5F9; display:grid; place-items:center; color:#64748B; font-weight:700; font-size:11px;">FILE</div>
                  <div style="flex:1;">
                    <div style="font-size:12px; font-weight:700; color:var(--pa-text-dark);">Tidak Ada Lampiran</div>
                    <div style="font-size:11px; color:var(--pa-text-muted);">Tidak melampirkan surat</div>
                  </div>
                </div>
              @endif
            </div>
          </div>

          <!-- 2. SPESIFIKASI PERALATAN & BUNDLE KIT -->
          <div class="pa-card">
            <div class="pa-card-title">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--pa-primary)" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
              Spesifikasi Peralatan & Bundle Kit
            </div>
            
            @php
              $totalBiayaDetail = $peminjaman->effectiveTotalBiaya();
              $statusBayarDetail = $peminjaman->effectiveStatusPembayaran();
              $isLockedDetail = $peminjaman->isPengambilanLocked();
            @endphp
            <div class="pa-item-banner">
              @if ($peminjaman->alat?->foto_url)
                <img src="{{ $peminjaman->alat->foto_url }}" alt="{{ $peminjaman->alat->nama_alat ?? '' }}" class="pa-item-img">
              @else
                <div class="pa-item-img" style="display:grid; place-items:center; color:#64748B; font-size:11px; font-weight:600;">No Image</div>
              @endif
              <span class="pa-asset-code-badge">{{ $peminjaman->alat->kode_aset ?? 'AST-' . str_pad($peminjaman->alat_id ?? 1, 4, '0', STR_PAD_LEFT) }}</span>
              <div>
                <span class="pa-item-tag">{{ $peminjaman->alat->kategori->nama_kategori ?? $peminjaman->alat->kategori->nama ?? 'INVENTARIS' }}</span>
                <div style="font-size:15px; font-weight:700; color:var(--pa-text-dark); line-height:20px;">{{ $peminjaman->alat->nama_alat ?? 'Nama Alat' }}</div>
                <div style="font-size:12px; color:var(--pa-text-dark); font-weight:600; margin-top:6px;">● Kondisi: {{ $peminjaman->alat->kondisi ?? 'Baik' }}</div>
                <div style="font-size:11px; color:var(--pa-text-muted); margin-top:2px;">Jumlah dipinjam: {{ $peminjaman->jumlah ?? 1 }} Unit</div>
                <div style="margin-top:6px;">
                  @if ($totalBiayaDetail > 0)
                    <span style="display:inline-flex; align-items:center; gap:5px; padding:3px 9px; border-radius:999px; font-size:11px; font-weight:700; background:{{ $statusBayarDetail === 'lunas' ? '#D1FADF' : '#FEF3C7' }}; color:{{ $statusBayarDetail === 'lunas' ? '#027A48' : '#9D4300' }};">
                      Biaya Sewa: Rp {{ number_format($totalBiayaDetail, 0, ',', '.') }} ({{ $statusBayarDetail === 'lunas' ? 'Lunas' : 'Belum Bayar' }})
                    </span>
                  @else
                    <span style="display:inline-flex; align-items:center; padding:3px 9px; border-radius:999px; font-size:11px; font-weight:700; background:#E2E8F0; color:#334155;">
                      Biaya Sewa: Gratis (Rp 0)
                    </span>
                  @endif
                </div>
              </div>
            </div>

            <div style="font-size:11px; font-weight:700; color:var(--pa-text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">KEPERLUAN PEMINJAMAN</div>
            <div style="background:var(--pa-blue-box); border-radius:6px; padding:12px; font-size:13px; color:var(--pa-text-dark); font-weight:500;">
              "{{ $peminjaman->keperluan ?? '-' }}"
            </div>
          </div>

          <!-- 3. JADWAL & RIWAYAT STATUS -->
          <div class="pa-card">
            <div class="pa-card-title">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--pa-primary)" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              Jadwal & Riwayat Peminjaman
            </div>
            
            <div class="pa-schedule-grid">
              <div class="pa-schedule-box">
                <div class="pa-schedule-label">Jadwal Pengambilan</div>
                <div class="pa-schedule-date">{{ $peminjaman->tanggal_pinjam ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->translatedFormat('d M Y') : '-' }}</div>
                @if($peminjaman->tanggal_diambil)
                  <div style="font-size:11px; color:var(--pa-green-dark); font-weight:600; margin-top:2px;">
                    Diambil: {{ \Carbon\Carbon::parse($peminjaman->tanggal_diambil)->translatedFormat('d M Y, H:i') }}
                  </div>
                @else
                  <div style="font-size:11px; color:var(--pa-text-muted); margin-top:2px;">Belum diambil fisik</div>
                @endif
              </div>

              <div class="pa-schedule-box">
                <div class="pa-schedule-label">Batas Waktu Pengembalian</div>
                <div class="pa-schedule-date" style="color:var(--pa-orange-text);">{{ $peminjaman->tanggal_kembali ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->translatedFormat('d M Y') : '-' }}</div>
                @if($peminjaman->tanggal_dikembalikan)
                  <div style="font-size:11px; color:var(--pa-green-dark); font-weight:600; margin-top:2px;">
                    Kembali: {{ \Carbon\Carbon::parse($peminjaman->tanggal_dikembalikan)->translatedFormat('d M Y, H:i') }}
                  </div>
                @else
                  <div style="font-size:11px; color:var(--pa-text-muted); margin-top:2px;">Belum dikembalikan</div>
                @endif
              </div>

              <div class="pa-schedule-box">
                <div class="pa-schedule-label">Status Alur</div>
                <div style="font-size:14px; font-weight:700; color:var(--pa-primary); margin-top:2px;">
                  @if (in_array($status, ['menunggu', 'pending', 'menunggu_approval']))
                    Menunggu Approval
                  @elseif (in_array($status, ['menunggu_pengambilan', 'disetujui']))
                    Siap Diambil
                  @elseif (in_array($status, ['sudah_diambil', 'dipinjam']))
                    Sedang Digunakan
                  @elseif (in_array($status, ['menunggu_pengembalian', 'pengembalian']))
                    Menunggu Verifikasi Kembali
                  @elseif (in_array($status, ['sudah_dikembalikan', 'selesai']))
                    Telah Selesai
                  @else
                    {{ ucfirst($status) }}
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- KOLOM KANAN -->
        <div>
          <!-- KEPUTUSAN ADMIN -->
          <div class="pa-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
              <div class="pa-card-title" style="margin-bottom:0;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--pa-primary)" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                Keputusan & Aksi Admin
              </div>
              <span style="font-size:11px; font-weight:600; color:var(--pa-text-muted);">Aksi</span>
            </div>

            <div class="pa-admin-notes">
              <strong style="font-size:11px; color:var(--pa-text-dark); display:block; margin-bottom:2px;">Catatan Prosedur:</strong>
              Pastikan kelengkapan unit diperiksa bersama peminjam saat serah terima fisik di sekretariat UKM.
            </div>

            <div style="font-size:11px; font-weight:700; color:var(--pa-text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">PERSYARATAN SERAH TERIMA FISIK</div>
            <div class="pa-checklist-group">
              <label class="pa-checklist-item">
                <input type="checkbox" checked disabled>
                <span>Identitas KTM fisik asli wajib ditunjukkan/ditinggal di loker arsip UKM</span>
              </label>
              <label class="pa-checklist-item">
                <input type="checkbox" checked disabled>
                <span>Unit dites fungsi dan kondisi aksesoris bersama peminjam saat serah terima</span>
              </label>
            </div>

            <div class="pa-btn-group" style="margin-top:16px;">
              @if (in_array($status, ['menunggu', 'pending', 'menunggu_approval']))
                <button class="pa-btn pa-btn-green" type="button" onclick="openSetujuModal('{{ addslashes($namaPeminjam) }}', '{{ addslashes($peminjaman->alat->nama_alat ?? 'Alat') }}', '{{ route('peminjaman.setuju', $peminjaman->id) }}')">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                  Setujui Permohonan
                </button>
                <button class="pa-btn pa-btn-red" type="button" onclick="openTolakModal('{{ addslashes($namaPeminjam) }}', '{{ route('peminjaman.tolak', $peminjaman->id) }}')">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                  Tolak Permohonan
                </button>

              @elseif (in_array($status, ['menunggu_pengambilan', 'disetujui']))
                @if ($isLockedDetail)
                  <div style="background:#FFFBEB; border:1px solid #FDE68A; border-radius:8px; padding:10px 12px; font-size:12px; color:#92400E; line-height:17px; margin-bottom:4px;">
                    <strong style="display:flex; align-items:center; gap:5px; margin-bottom:3px;">🔒 Pengambilan Barang Terkunci</strong>
                    Konfirmasi pembayaran biaya sewa <strong>Rp {{ number_format($totalBiayaDetail, 0, ',', '.') }}</strong> terlebih dahulu agar tombol Konfirmasi Pengambilan aktif.
                  </div>

                  <button class="pa-btn" type="button" style="background:#D97706; color:#FFFFFF;" onclick="openKonfirmasiBiayaModal('{{ addslashes($namaPeminjam) }}', '{{ addslashes($peminjaman->user->nim ?? '-') }}', '{{ addslashes($peminjaman->alat->nama_alat ?? 'Alat') }}', {{ $peminjaman->jumlah ?? 1 }}, 'Rp {{ number_format($totalBiayaDetail, 0, ',', '.') }}', '{{ route('peminjaman.konfirmasi_biaya', $peminjaman->id) }}')">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    Konfirmasi Biaya Sewa (Rp {{ number_format($totalBiayaDetail, 0, ',', '.') }})
                  </button>

                  <button class="pa-btn" type="button" disabled title="Konfirmasi biaya sewa terlebih dahulu untuk mengaktifkan tombol ini" style="background:#E2E8F0; color:#64748B; cursor:not-allowed; opacity:0.85;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    Konfirmasi Pengambilan Barang (Terkunci)
                  </button>
                @else
                  @if ($totalBiayaDetail > 0)
                    <div style="background:#ECFDF5; border:1px solid #A7F3D0; border-radius:8px; padding:9px 12px; font-size:12px; font-weight:600; color:#065F46; margin-bottom:4px;">
                      ✓ Biaya sewa Rp {{ number_format($totalBiayaDetail, 0, ',', '.') }} telah dikonfirmasi lunas. Barang siap diserahkan.
                    </div>
                  @endif
                  <button class="pa-btn pa-btn-green" type="button" onclick="openPengambilanModal({{ $peminjaman->id }}, '{{ addslashes($namaPeminjam) }}', '{{ addslashes($peminjaman->user->nim ?? '-') }}', '{{ addslashes($peminjaman->alat->nama_alat ?? 'Alat') }}', {{ $peminjaman->jumlah ?? 1 }}, '{{ $peminjaman->tanggal_pinjam ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('Y-m-d') : date('Y-m-d') }}', '{{ route('peminjaman.konfirmasi_pengambilan', $peminjaman->id) }}')">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    Konfirmasi Pengambilan Barang
                  </button>
                @endif

              @elseif (in_array($status, ['sudah_diambil', 'dipinjam']))
                <button class="pa-btn pa-btn-green" type="button" onclick="openPengembalianModal({{ $peminjaman->id }}, '{{ addslashes($namaPeminjam) }}', '{{ addslashes($peminjaman->alat->nama_alat ?? 'Alat') }}', '{{ route('peminjaman.konfirmasi_pengembalian', $peminjaman->id) }}')">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                  Konfirmasi Pengembalian Barang
                </button>

              @elseif (in_array($status, ['menunggu_pengembalian', 'pengembalian']))
                @php
                  $buktiPath = 'pengembalian/bukti_' . $peminjaman->id . '.jpg';
                  $metaPath = 'pengembalian/meta_' . $peminjaman->id . '.json';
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

                @if ($buktiUrl)
                  <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px; padding:10px; margin-bottom:10px;">
                    <div style="font-size:11px; font-weight:700; color:var(--pa-text-dark); margin-bottom:6px;">Bukti Foto & Lokasi Pengembalian:</div>
                    <img src="{{ $buktiUrl }}" alt="Bukti Pengembalian" style="width:100%; max-height:180px; object-fit:cover; border-radius:6px; margin-bottom:6px;">
                    @if ($metaSummary)
                      <div style="font-size:11px; color:var(--pa-text-muted);">{{ $metaSummary }}</div>
                    @endif
                  </div>
                @endif

                <button class="pa-btn pa-btn-green" type="button" onclick="openPengembalianModal({{ $peminjaman->id }}, '{{ addslashes($namaPeminjam) }}', '{{ addslashes($peminjaman->alat->nama_alat ?? 'Alat') }}', '{{ route('peminjaman.konfirmasi_pengembalian', $peminjaman->id) }}', '{{ $buktiUrl }}', '{{ addslashes($metaSummary) }}')">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                  Terima Pengembalian Barang
                </button>
                <button class="pa-btn pa-btn-red" type="button" onclick="openTolakPengembalianModal('{{ addslashes($namaPeminjam) }}', '{{ addslashes($peminjaman->alat->nama_alat ?? 'Alat') }}', '{{ route('peminjaman.tolak_pengembalian', $peminjaman->id) }}')">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                  Tolak Bukti Pengembalian
                </button>

              @elseif (in_array($status, ['sudah_dikembalikan', 'selesai']))
                <div style="background:rgba(0, 86, 58, 0.12); color:var(--pa-green-dark); padding:10px; border-radius:6px; font-size:12px; font-weight:600; text-align:center;">
                  ✓ Peminjaman telah selesai dan fisik barang telah diterima kembali.
                </div>

              @else
                <div style="background:#FFDAD6; color:#BA1A1A; padding:10px; border-radius:6px; font-size:12px; font-weight:600; text-align:center;">
                  Permohonan peminjaman ini telah ditolak.
                </div>
              @endif

              @if(!empty($peminjaman->user->no_hp))
                <button class="pa-btn pa-btn-wa" type="button" onclick="window.open('https://wa.me/{{ preg_replace('/[^0-9]/', '', $peminjaman->user->no_hp) }}', '_blank')">
                  💬 Hubungi via WhatsApp
                </button>
              @endif
            </div>
          </div>

          <!-- RIWAYAT LOG TIKET WORKFLOW LENGKAP -->
          <div class="pa-card">
            <div class="pa-card-title">Riwayat Log Tiket</div>
            <div class="pa-log-list">
              <!-- Log 1: Diajukan -->
              <div class="pa-log-item">
                <span class="pa-log-dot"></span>
                <div style="display:flex; justify-content:space-between; font-weight:700; color:var(--pa-text-dark);">
                  <span>Peminjaman Diajukan</span>
                  <span style="color:var(--pa-text-muted); font-size:11px; font-weight:400;">{{ $peminjaman->created_at ? $peminjaman->created_at->format('d M • H:i') : '-' }}</span>
                </div>
                <div style="color:var(--pa-text-muted); margin-top:2px;">{{ $namaPeminjam }} mengajukan formulir peminjaman melalui sistem.</div>
              </div>

              <!-- Log 2: Disetujui -->
              @if ($peminjaman->tanggal_disetujui || in_array($status, ['menunggu_pengambilan', 'disetujui', 'sudah_diambil', 'dipinjam', 'menunggu_pengembalian', 'pengembalian', 'sudah_dikembalikan', 'selesai']))
                <div class="pa-log-item">
                  <span class="pa-log-dot" style="background:#009951;"></span>
                  <div style="display:flex; justify-content:space-between; font-weight:700; color:var(--pa-text-dark);">
                    <span>Pengajuan Disetujui</span>
                    <span style="color:var(--pa-text-muted); font-size:11px; font-weight:400;">{{ $peminjaman->tanggal_disetujui ? \Carbon\Carbon::parse($peminjaman->tanggal_disetujui)->format('d M • H:i') : '-' }}</span>
                  </div>
                  <div style="color:var(--pa-text-muted); margin-top:2px;">Admin UKM menyetujui pengajuan. Status berpindah ke Menunggu Pengambilan.</div>
                </div>
              @endif

              @if ($peminjaman->tanggal_bayar)
                <div class="pa-log-item">
                  <span class="pa-log-dot" style="background:#059669;"></span>
                  <div style="display:flex; justify-content:space-between; font-weight:700; color:var(--pa-text-dark);">
                    <span>Biaya Sewa Dikonfirmasi Lunas</span>
                    <span style="color:var(--pa-text-muted); font-size:11px; font-weight:400;">{{ \Carbon\Carbon::parse($peminjaman->tanggal_bayar)->format('d M • H:i') }}</span>
                  </div>
                  <div style="color:var(--pa-text-muted); margin-top:2px;">Pembayaran biaya sewa telah diverifikasi oleh Admin UKM.</div>
                </div>
              @endif

              <!-- Log 3: Diambil Fisik -->
              @if ($peminjaman->tanggal_diambil || in_array($status, ['sudah_diambil', 'dipinjam', 'menunggu_pengembalian', 'pengembalian', 'sudah_dikembalikan', 'selesai']))
                <div class="pa-log-item">
                  <span class="pa-log-dot" style="background:#00288E;"></span>
                  <div style="display:flex; justify-content:space-between; font-weight:700; color:var(--pa-text-dark);">
                    <span>Barang Telah Diambil</span>
                    <span style="color:var(--pa-text-muted); font-size:11px; font-weight:400;">{{ $peminjaman->tanggal_diambil ? \Carbon\Carbon::parse($peminjaman->tanggal_diambil)->format('d M • H:i') : '-' }}</span>
                  </div>
                  <div style="color:var(--pa-text-muted); margin-top:2px;">Admin mengonfirmasi serah terima fisik barang. Status: Sedang Dipinjam.</div>
                </div>
              @endif

              <!-- Log 4: Pengembalian -->
              @if ($peminjaman->tanggal_dikembalikan || in_array($status, ['sudah_dikembalikan', 'selesai']))
                <div class="pa-log-item">
                  <span class="pa-log-dot" style="background:#009951;"></span>
                  <div style="display:flex; justify-content:space-between; font-weight:700; color:var(--pa-text-dark);">
                    <span>Barang Telah Dikembalikan</span>
                    <span style="color:var(--pa-text-muted); font-size:11px; font-weight:400;">{{ $peminjaman->tanggal_dikembalikan ? \Carbon\Carbon::parse($peminjaman->tanggal_dikembalikan)->format('d M • H:i') : '-' }}</span>
                  </div>
                  <div style="color:var(--pa-text-muted); margin-top:2px;">Peminjaman dinyatakan selesai. Unit kembali ke inventaris aktif.</div>
                </div>
              @endif

              <!-- Log 5: Ditolak -->
              @if ($status === 'ditolak')
                <div class="pa-log-item">
                  <span class="pa-log-dot" style="background:#BA1A1A;"></span>
                  <div style="display:flex; justify-content:space-between; font-weight:700; color:var(--pa-text-dark);">
                    <span>Permohonan Ditolak</span>
                    <span style="color:var(--pa-text-muted); font-size:11px; font-weight:400;">{{ $peminjaman->updated_at ? $peminjaman->updated_at->format('d M • H:i') : '-' }}</span>
                  </div>
                  <div style="color:var(--pa-text-muted); margin-top:2px;">
                    Alasan: {{ $peminjaman->catatan_admin ?? 'Tidak memenuhi syarat peminjaman.' }}
                  </div>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- 1. MODAL POPUP LOGOUT -->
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
      <p class="pa-modal-desc" style="text-align:center;">Apakah Anda yakin ingin keluar dari sistem INVENTA?</p>
      <div class="pa-modal-actions">
        <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('logoutModal')">Batal</button>
        <form action="{{ route('logout') }}" method="POST" style="flex:1;">
          @csrf
          <button type="submit" class="pa-modal-btn pa-modal-confirm-red" style="width:100%;">Ya, Keluar</button>
        </form>
      </div>
    </div>
  </div>

  <!-- 2. MODAL POPUP SETUJUI PERMOHONAN -->
  <div class="pa-modal-overlay" id="setujuModal">
    <div class="pa-modal-box">
      <div class="pa-modal-icon green">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
      </div>
      <h3 class="pa-modal-title">Setujui Permohonan</h3>
      <p class="pa-modal-desc" style="text-align:center;">
        Konfirmasi persetujuan peminjaman <strong id="setujuNamaAlat"></strong> untuk mahasiswa <strong id="setujuNamaUser"></strong>. Data akan otomatis masuk ke tab <strong>Pengambilan Barang</strong>.
      </p>
      <div class="pa-modal-actions">
        <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('setujuModal')">Batal</button>
        <form id="formSetujuAction" method="POST" style="flex:1;">
          @csrf
          @method('PATCH')
          <button type="submit" class="pa-modal-btn pa-modal-confirm-green" style="width:100%;">Ya, Setujui</button>
        </form>
      </div>
    </div>
  </div>

  <!-- 3. MODAL POPUP TOLAK PERMOHONAN -->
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
        Apakah Anda yakin ingin menolak permohonan dari <strong id="tolakNamaUser"></strong>? Silakan berikan alasan penolakan:
      </p>
      <form id="formTolakAction" method="POST">
        @csrf
        @method('PATCH')
        <textarea name="alasan" class="pa-textarea-reason" placeholder="Contoh: Alat sedang dalam perawatan berkala..." style="width:100%; height:80px; border:1px solid var(--pa-border); border-radius:6px; padding:8px 12px; font-size:13px; font-family:inherit; resize:none;" required></textarea>
        <div class="pa-modal-actions" style="margin-top:16px;">
          <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('tolakModal')">Batal</button>
          <button type="submit" class="pa-modal-btn pa-modal-confirm-red">Ya, Tolak Permohonan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 3B. MODAL KONFIRMASI BIAYA SEWA -->
  <div class="pa-modal-overlay" id="konfirmasiBiayaModal">
    <div class="pa-modal-box" style="text-align:left;">
      <div class="pa-modal-icon" style="background:#FEF3C7; color:#D97706;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <rect x="2" y="5" width="20" height="14" rx="2"/>
          <line x1="2" y1="10" x2="22" y2="10"/>
        </svg>
      </div>
      <h3 class="pa-modal-title" style="text-align:center;">Konfirmasi Pembayaran Biaya Sewa</h3>
      <p class="pa-modal-desc" style="text-align:center;">
        Pastikan mahasiswa telah melunasi biaya sewa alat secara tunai atau QRIS di sekretariat UKM. Setelah dikonfirmasi, tombol <strong>Konfirmasi Pengambilan Barang</strong> akan aktif.
      </p>
      <div style="background:var(--pa-blue-box); border-radius:8px; padding:12px 14px; margin-bottom:16px; font-size:13px;">
        <div style="margin-bottom:6px;">
          <span style="color:var(--pa-text-muted);">Peminjam:</span>
          <strong id="biayaNamaUser">[Nama]</strong>
          (<span id="biayaNimUser" style="font-family:'JetBrains Mono'; font-weight:600;">[NIM]</span>)
        </div>
        <div style="margin-bottom:6px;">
          <span style="color:var(--pa-text-muted);">Barang:</span>
          <strong id="biayaNamaAlat">[Alat]</strong>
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
      <div class="pa-modal-icon" style="background:#E2E7FF; color:#00288E;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
          <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
          <line x1="12" y1="22.08" x2="12" y2="12"></line>
        </svg>
      </div>
      <h3 class="pa-modal-title">Konfirmasi Pengambilan Barang</h3>
      <p class="pa-modal-desc" style="text-align:center;">
        Pastikan mahasiswa telah menerima fisik barang secara lengkap sebelum mengonfirmasi serah terima.
      </p>

      <form id="formPengambilanAction" method="POST">
        @csrf
        @method('PATCH')

        <div style="background:var(--pa-blue-box); border-radius:8px; padding:12px 14px; margin-bottom:16px; font-size:13px;">
          <div style="margin-bottom:6px;">
            <span style="color:var(--pa-text-muted);">Peminjam:</span> 
            <strong id="pengambilanNamaUser">[Nama]</strong> 
            (<span id="pengambilanNimUser" style="font-family:'JetBrains Mono'; font-weight:600;">[NIM]</span>)
          </div>
          <div>
            <span style="color:var(--pa-text-muted);">Barang:</span> 
            <strong id="pengambilanNamaAlat">[Nama Alat]</strong> 
            • <span id="pengambilanJumlahAlat" style="font-weight:700; color:var(--pa-primary);">1</span> Unit
          </div>
        </div>

        <label style="font-size:12px; font-weight:600; color:var(--pa-text-dark); margin-bottom:4px; display:block;">Tanggal Pengambilan:</label>
        <input type="date" name="tanggal_diambil" id="pengambilanTanggal" style="width:100%; height:38px; border:1px solid var(--pa-border); border-radius:6px; padding:0 12px; font-size:13px; margin-bottom:12px;" required>

        <label style="font-size:12px; font-weight:600; color:var(--pa-text-dark); margin-bottom:4px; display:block;">Catatan Serah Terima (Opsional):</label>
        <textarea name="catatan_admin" style="width:100%; height:72px; border:1px solid var(--pa-border); border-radius:6px; padding:8px 12px; font-size:13px; font-family:inherit; resize:none; margin-bottom:16px;" placeholder="Contoh: Unit diserahkan dalam kondisi baik beserta aksesoris lengkap..."></textarea>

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
      <p class="pa-modal-desc" style="text-align:center;">
        Konfirmasi bahwa barang <strong id="pengembalianNamaAlat">[Alat]</strong> telah dikembalikan oleh <strong id="pengembalianNamaUser">[User]</strong> dalam kondisi baik.
      </p>

      <form id="formPengembalianAction" method="POST">
        @csrf
        @method('PATCH')

        <div id="pengembalianBuktiWrap" style="display:none; margin-bottom:14px;">
          <label style="font-size:12px; font-weight:600; color:var(--pa-text-dark); margin-bottom:6px; display:block;">Bukti Foto & Lokasi Pengembalian:</label>
          <img id="pengembalianBuktiImg" src="" alt="Bukti Pengembalian" style="width:100%; max-height:200px; object-fit:cover; border-radius:8px; border:1px solid #E2E8F0; margin-bottom:6px;">
          <div id="pengembalianMetaText" style="font-size:12px; color:var(--pa-text-muted); background:#F8FAFC; padding:8px 10px; border-radius:6px; border:1px solid #E2E8F0;"></div>
        </div>

        <label style="font-size:12px; font-weight:600; color:var(--pa-text-dark); margin-bottom:4px; display:block;">Nominal Denda (Rp, Opsional):</label>
        <input type="number" name="denda" min="0" step="500" style="width:100%; height:38px; border:1px solid var(--pa-border); border-radius:6px; padding:0 12px; font-size:13px; margin-bottom:12px;" placeholder="0 (isi jika ada denda sesuai aturan UKM)">

        <label style="font-size:12px; font-weight:600; color:var(--pa-text-dark); margin-bottom:4px; display:block;">Catatan Kondisi Barang (Opsional):</label>
        <textarea name="catatan_admin" style="width:100%; height:72px; border:1px solid var(--pa-border); border-radius:6px; padding:8px 12px; font-size:13px; font-family:inherit; resize:none; margin-bottom:16px;" placeholder="Contoh: Barang dikembalikan tepat waktu, bersih, fungsi normal..."></textarea>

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
        Tolak pengembalian <strong id="tolakPengembalianNamaAlat">[Alat]</strong> dari <strong id="tolakPengembalianNamaUser">[User]</strong> agar mahasiswa mengunggah ulang bukti yang valid.
      </p>

      <form id="formTolakPengembalianAction" method="POST">
        @csrf
        @method('PATCH')
        <label style="font-size:12px; font-weight:600; color:var(--pa-text-dark); margin-bottom:4px; display:block;">Alasan Penolakan (Wajib):</label>
        <textarea name="alasan" required style="width:100%; height:84px; border:1px solid var(--pa-border); border-radius:6px; padding:8px 12px; font-size:13px; font-family:inherit; resize:none; margin-bottom:16px;" placeholder="Contoh: Foto buram, barang belum lengkap, atau belum diserahkan ke sekretariat..."></textarea>

        <div class="pa-modal-actions">
          <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('tolakPengembalianModal')">Batal</button>
          <button type="submit" class="pa-modal-btn pa-modal-confirm-red">Tolak Pengembalian</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 7. MODAL PREVIEW DOKUMEN (KTM / SURAT LAMPIRAN) -->
  <div class="pa-modal-overlay" id="docPreviewModal" onclick="if(event.target === this) closeModal('docPreviewModal')">
    <div class="pa-modal-box" style="max-width: 680px; text-align: left;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; gap:12px;">
        <h3 class="pa-modal-title" id="docPreviewTitle" style="margin:0; font-size:16px;">Preview Dokumen</h3>
        <button type="button" onclick="closeModal('docPreviewModal')" style="background:transparent; border:none; font-size:22px; color:#444653; cursor:pointer; line-height:1;">&times;</button>
      </div>

      <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:12px; margin-bottom:16px; display:grid; place-items:center; min-height:260px; max-height:70vh; overflow:auto;">
        <img id="docPreviewImg" src="" alt="Preview Dokumen" style="display:none; max-width:100%; max-height:64vh; border-radius:6px; object-fit:contain;">
        <iframe id="docPreviewPdf" src="" style="display:none; width:100%; height:62vh; border:none; border-radius:6px;"></iframe>
      </div>

      <div class="pa-modal-actions">
        <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('docPreviewModal')">Tutup</button>
        <a id="docPreviewOpenTab" href="#" target="_blank" class="pa-modal-btn" style="background:var(--pa-primary); color:#FFFFFF;">Buka di Tab Baru</a>
      </div>
    </div>
  </div>

  <!-- JAVASCRIPT CONTROL -->
  <script>
    function openLogoutModal() {
      document.getElementById('logoutModal').classList.add('active');
    }

    function openSetujuModal(namaUser, namaAlat, actionUrl) {
      document.getElementById('setujuNamaUser').innerText = namaUser;
      document.getElementById('setujuNamaAlat').innerText = namaAlat;
      document.getElementById('formSetujuAction').action = actionUrl;
      document.getElementById('setujuModal').classList.add('active');
    }

    function openTolakModal(namaUser, actionUrl) {
      document.getElementById('tolakNamaUser').innerText = namaUser;
      document.getElementById('formTolakAction').action = actionUrl;
      document.getElementById('tolakModal').classList.add('active');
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
      if (modalId === 'docPreviewModal') {
        document.getElementById('docPreviewImg').src = '';
        document.getElementById('docPreviewPdf').src = '';
      }
    }

    function openDocPreviewModal(title, url, type) {
      const img = document.getElementById('docPreviewImg');
      const pdf = document.getElementById('docPreviewPdf');
      document.getElementById('docPreviewTitle').innerText = title;
      document.getElementById('docPreviewOpenTab').href = url;

      if (type === 'pdf') {
        img.style.display = 'none';
        img.src = '';
        pdf.src = url;
        pdf.style.display = 'block';
      } else {
        pdf.style.display = 'none';
        pdf.src = '';
        img.src = url;
        img.style.display = 'block';
      }

      document.getElementById('docPreviewModal').classList.add('active');
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closeModal('docPreviewModal');
      }
    });
  </script>
</body>
</html>