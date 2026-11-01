<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    .pa-search { width: 287px; padding: 6px 12px; background: #FFFFFF; box-shadow: 0px 1px 4px rgba(0, 0, 0, 0.04); border-radius: 4px; display: flex; align-items: center; gap: 8px; }
    .pa-search input { border: none; outline: none; width: 100%; font-size: 13px; color: var(--pa-text-muted); background: transparent; }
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
  <!-- SIDEBAR (KONSISTEN) -->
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
        <div class="pa-avatar-sm">SA</div>
        <div style="flex:1;">
          <div style="color:white; font-size:13px; font-weight:600;">Admin UKM</div>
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
      <div class="pa-search">
        <svg width="13.5" height="13.5" viewBox="0 0 24 24" fill="none" stroke="#444653" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" placeholder="Cari nomor permohonan, aset...">
      </div>
      <div style="display:flex; align-items:center; gap:8px;">
        <div style="text-align:right;">
          <div style="font-size:13px; font-weight:600; color:var(--pa-text-dark);">Achmad<br/>Hanafi</div>
          <div style="font-size:12px; color:var(--pa-text-muted);">Admin UKM</div>
        </div>
        <div style="width:32px; height:32px; background:var(--pa-primary); border-radius:12px; color:white; display:grid; place-items:center; font-weight:700; font-size:12px;">AH</div>
      </div>
    </header>

    <div class="pa-content">
      <a href="{{ route('dashboard_admin_ukm') }}" class="pa-back-link">‹ Antrian Approval</a>
      <h1 class="pa-page-title">Detail Pengajuan Peminjaman</h1>
      <span class="pa-status-tag">● MENUNGGU APPROVAL</span>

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
            
            <div class="pa-user-card-top">
              <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&auto=format&fit=crop&q=80" alt="Rina Amelia" class="pa-user-avatar">
              <div style="flex:1;">
                <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                  <div>
                    <div class="pa-user-info-name">Rina Amelia</div>
                    <div class="pa-user-info-sub">Ilmu Komunikasi (S1) • Fakultas Ilmu Sosial & Ilmu Politik</div>
                  </div>
                  <span class="pa-nim-badge">NIM: 21041110038</span>
                </div>
                <div class="pa-user-contact">
                  <span>💬 +62 812-9843-2210</span>
                  <span>✉️ rina.amelia@student.ac.id</span>
                </div>
              </div>
            </div>

            <div class="pa-alert-box">
              <div style="width:24px; height:24px; background:var(--pa-green-dark); color:#FFF; border-radius:50%; display:grid; place-items:center; font-size:11px; flex-shrink:0;">✓</div>
              <div>
                <strong style="font-size:12px; color:var(--pa-green-dark);">Reputasi Inventaris Peminjam</strong>
                <p>3 kali peminjaman sebelumnya (100% tepat waktu, tanpa denda)</p>
              </div>
            </div>

            <!-- DOKUMEN VERIFIKASI KAMPUS -->
            <div style="font-size:11px; font-weight:700; color:var(--pa-text-muted); text-transform:uppercase; letter-spacing:0.5px; margin:16px 0 8px 0;">DOKUMEN VERIFIKASI KAMPUS</div>
            <div class="pa-doc-grid">
              <div class="pa-doc-item">
                <div class="pa-doc-thumb">
                  <img src="https://images.unsplash.com/photo-1544717305-2782549b5136?w=100&auto=format&fit=crop&q=80" alt="KTM Digital">
                </div>
                <div style="flex:1;">
                  <div style="font-size:12px; font-weight:700; color:var(--pa-text-dark);">KTM Digital <span style="color:#009951;">✓</span></div>
                  <a href="#" style="font-size:11px; color:var(--pa-primary); font-weight:600; text-decoration:none;">Buka Pratinjau Resolusi Penuh</a>
                </div>
              </div>

              <div class="pa-doc-item">
                <div class="pa-doc-thumb" style="background:#FFDAD6; display:grid; place-items:center; color:#BA1A1A; font-weight:700; font-size:11px;">PDF</div>
                <div style="flex:1;">
                  <div style="font-size:12px; font-weight:700; color:var(--pa-text-dark);">Surat_Izin_Dokumentasi.pdf</div>
                  <div style="font-size:11px; color:var(--pa-text-muted);">1.4 MB • Disetujui</div>
                </div>
                <button type="button" style="border:none; background:transparent; cursor:pointer; color:var(--pa-primary); font-size:14px;">👁</button>
                <button type="button" style="border:none; background:transparent; cursor:pointer; color:var(--pa-primary); font-size:14px;">📥</button>
              </div>
            </div>
          </div>

          <!-- 2. SPESIFIKASI PERALATAN & BUNDLE KIT -->
          <div class="pa-card">
            <div class="pa-card-title">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--pa-primary)" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
              Spesifikasi Peralatan & Bundle Kit
            </div>
            
            <div class="pa-item-banner">
              <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=200&auto=format&fit=crop&q=80" alt="Canon EOS 80D" class="pa-item-img">
              <span class="pa-asset-code-badge">DKM-CAM-001</span>
              <div>
                <span class="pa-item-tag">KAMERA UTAMA</span>
                <div style="font-size:15px; font-weight:700; color:var(--pa-text-dark); line-height:20px;">Kamera DSLR Canon EOS 80D Body Only + Kit EF-S 18–135mm IS USM</div>
                <div style="font-size:12px; color:var(--pa-text-dark); font-weight:600; margin-top:8px;">● Kondisi: 100% Layak Pakai & Berfungsi Optimal</div>
                <div style="font-size:11px; color:var(--pa-text-muted); margin-top:2px;">Terakhir dikalibrasi & sensor dibersihkan pada 12 September 2024 oleh Lab Fotografi.</div>
              </div>
            </div>

            <div style="font-size:11px; font-weight:700; color:var(--pa-text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">PAKET AKSESORIS WAJIB DISERAHKAN</div>
            <div class="pa-bundle-grid">
              <div class="pa-bundle-item">
                <div class="pa-check-icon">✓</div>
                <div>1x Body Kamera & Tutup Sensor Front Cap</div>
              </div>
              <div class="pa-bundle-item">
                <div class="pa-check-icon">✓</div>
                <div>1x Lensa 18-135mm + Lens Hood & Filter UV</div>
              </div>
              <div class="pa-bundle-item">
                <div class="pa-check-icon">✓</div>
                <div>2x Baterai LP-E6N Original + 1x Desktop Charger</div>
              </div>
              <div class="pa-bundle-item">
                <div class="pa-check-icon">✓</div>
                <div>1x SD Card SanDisk Extreme Pro 64GB 170MB/s</div>
              </div>
              <div class="pa-bundle-item" style="grid-column: span 2;">
                <div class="pa-check-icon">✓</div>
                <div>1x Tas Kamera Eiger Selempang Anti Air + Pouch Rain Cover</div>
              </div>
            </div>
          </div>

          <!-- 3. JADWAL & KEPERLUAN -->
          <div class="pa-card">
            <div class="pa-card-title">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--pa-primary)" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              Jadwal & Keperluan Peminjaman
            </div>
            
            <div class="pa-schedule-grid">
              <div class="pa-schedule-box">
                <div class="pa-schedule-label">Jadwal Pengambilan (Mulai)</div>
                <div class="pa-schedule-date">Jumat, 27 Sep 2024</div>
                <div style="font-size:11px; color:var(--pa-text-muted); margin-top:2px;">🕒 08:30 WIB</div>
              </div>
              <div class="pa-schedule-box">
                <div class="pa-schedule-label">Batas Waktu Pengembalian</div>
                <div class="pa-schedule-date" style="color:var(--pa-orange-text);">Minggu, 29 Sep 2024</div>
                <div style="font-size:11px; color:var(--pa-text-muted); margin-top:2px;">🕒 17:00 WIB</div>
              </div>
              <div class="pa-schedule-box">
                <div class="pa-schedule-label">Total Rentang Waktu</div>
                <div style="font-size:18px; font-weight:800; color:var(--pa-text-dark);">3 Hari</div>
                <div style="font-size:11px; color:#009951; font-weight:600; margin-top:2px;">Bebas Biaya Operasional</div>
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
                Keputusan Admin
              </div>
              <span style="font-size:11px; font-weight:600; color:var(--pa-text-muted);">Tahap Akhir</span>
            </div>

            <div class="pa-admin-notes">
              <strong style="font-size:11px; color:var(--pa-text-dark); display:block; margin-bottom:2px;">Catatan Khusus Petugas:</strong>
              Tambahkan catatan khusus pengembalian, pengecekan memori card atau sensor sebelum serah terima...
            </div>

            <div style="font-size:11px; font-weight:700; color:var(--pa-text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">PERSYARATAN SERAH TERIMA FISIK</div>
            <div class="pa-checklist-group">
              <label class="pa-checklist-item">
                <input type="checkbox" checked>
                <span>Identitas KTM fisik asli wajib ditinggal di loker arsip UKM</span>
              </label>
              <label class="pa-checklist-item">
                <input type="checkbox" checked>
                <span>Unit dites fungsi autofocus & sensor bersama peminjam saat serah terima</span>
              </label>
              <label class="pa-checklist-item">
                <input type="checkbox" checked>
                <span>Bersedia denda kompensasi keterlambatan Rp 25.000 / hari</span>
              </label>
            </div>

            <div class="pa-btn-group">
              <button class="pa-btn pa-btn-green" type="button" onclick="openSetujuModal('Rina Amelia', 'Kamera DSLR Canon EOS 80D')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Setujui Permohonan
              </button>
              <button class="pa-btn pa-btn-red" type="button" onclick="openTolakModal('Rina Amelia', 'Kamera DSLR Canon EOS 80D')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                Tolak Permohonan (Isi Alasan)
              </button>
              <button class="pa-btn pa-btn-wa" type="button" onclick="window.open('https://wa.me/6281298432210', '_blank')">
                💬 Kirim Pesan WhatsApp
              </button>
            </div>
          </div>

          <!-- RIWAYAT LOG TIKET -->
          <div class="pa-card">
            <div class="pa-card-title">Riwayat Log Tiket</div>
            <div class="pa-log-list">
              <div class="pa-log-item">
                <span class="pa-log-dot"></span>
                <div style="display:flex; justify-content:space-between; font-weight:700; color:var(--pa-text-dark);">
                  <span>Peminjaman Diajukan</span>
                  <span style="color:var(--pa-text-muted); font-size:11px; font-weight:400;">26 Sep • 11:40</span>
                </div>
                <div style="color:var(--pa-text-muted); margin-top:2px;">Rina Amelia submit formulir lengkap melalui Portal Peminjaman Mahasiswa.</div>
              </div>

              <div class="pa-log-item">
                <span class="pa-log-dot green"></span>
                <div style="display:flex; justify-content:space-between; font-weight:700; color:var(--pa-text-dark);">
                  <span>Validasi Sistem Otomatis</span>
                  <span style="color:var(--pa-text-muted); font-size:11px; font-weight:400;">26 Sep • 11:42</span>
                </div>
                <div style="color:var(--pa-text-muted); margin-top:2px;">Status SIAKAD Aktif dikonfirmasi & ketiadaan blacklist tercatat pada database.</div>
              </div>

              <div class="pa-log-item">
                <span class="pa-log-dot orange"></span>
                <div style="display:flex; justify-content:space-between; font-weight:700; color:var(--pa-text-dark);">
                  <span>Review Operator UKM</span>
                  <span style="color:var(--pa-orange-text); font-size:11px; font-weight:700;">26 Sep • 14:00</span>
                </div>
                <div style="color:var(--pa-text-muted); margin-top:2px;">Ditugaskan ke Achmad Hanafi (Admin UKM Fotografi) untuk validasi ketersediaan fisik barang.</div>
              </div>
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
        <form action="{{ url('/') }}" method="GET" style="flex:1;">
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
        Konfirmasi persetujuan peminjaman <strong id="setujuNamaAlat">Kamera DSLR Canon EOS 80D</strong> untuk mahasiswa <strong id="setujuNamaUser">Rina Amelia</strong>.
      </p>
      <div class="pa-modal-actions">
        <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('setujuModal')">Batal</button>
        <button type="button" class="pa-modal-btn pa-modal-confirm-green" onclick="closeModal('setujuModal'); alert('Permohonan berhasil disetujui!');">Ya, Setujui</button>
      </div>
    </div>
  </div>

  <!-- 3. MODAL POPUP TOLAK PERMOHONAN (ISAL ALASAN) -->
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
        Apakah Anda yakin ingin menolak permohonan dari <strong id="tolakNamaUser">Rina Amelia</strong>? Silakan berikan alasan penolakan:
      </p>
      <textarea class="pa-textarea-reason" placeholder="Contoh: Alat sedang dalam perawatan berkala / Jadwal bentrok dengan acara resmi UKM..."></textarea>
      <div class="pa-modal-actions" style="margin-top:16px;">
        <button type="button" class="pa-modal-btn pa-modal-cancel" onclick="closeModal('tolakModal')">Batal</button>
        <button type="button" class="pa-modal-btn pa-modal-confirm-red" onclick="closeModal('tolakModal'); alert('Permohonan ditolak beserta catatan alasan.');">Ya, Tolak Permohonan</button>
      </div>
    </div>
  </div>

  <!-- JAVASCRIPT CONTROL -->
  <script>
    function openLogoutModal() {
      document.getElementById('logoutModal').classList.add('active');
    }

    function openSetujuModal(namaUser, namaAlat) {
      document.getElementById('setujuNamaUser').innerText = namaUser;
      document.getElementById('setujuNamaAlat').innerText = namaAlat;
      document.getElementById('setujuModal').classList.add('active');
    }

    function openTolakModal(namaUser, namaAlat) {
      document.getElementById('tolakNamaUser').innerText = namaUser;
      document.getElementById('tolakModal').classList.add('active');
    }

    function closeModal(modalId) {
      document.getElementById(modalId).classList.remove('active');
    }
  </script>
</body>
</html>