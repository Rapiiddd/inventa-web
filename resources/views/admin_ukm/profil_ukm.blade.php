<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Profil UKM & Pengaturan - INVENTA</title>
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
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--pa-bg);
      color: var(--pa-text-dark);
      display: flex;
      min-height: 100vh;
    }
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

    .pa-header { position: fixed; left: 256px; top: 0; right: 0; height: 64px; background: rgba(255, 255, 255, 0.95); box-shadow: 0px 1px 8px rgba(0, 0, 0, 0.04); backdrop-filter: blur(12px); display: flex; align-items: center; justify-content: space-between; padding: 0 24px; z-index: 9; }
    .pa-search { width: 287px; padding: 6px 12px; background: #FFFFFF; box-shadow: 0px 1px 4px rgba(0, 0, 0, 0.04); border-radius: 4px; display: flex; align-items: center; gap: 8px; }
    .pa-search input { border: none; outline: none; width: 100%; font-size: 13px; color: var(--pa-text-muted); background: transparent; }
    .pa-wrapper { margin-left: 256px; padding-top: 64px; width: calc(100% - 256px); }
    .pa-content { padding: 24px 24px 48px 24px; }
    .pa-page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
    .pa-page-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 700; color: var(--pa-text-dark); line-height: 32px; }
    .pa-btn-green-main { background: var(--pa-green-btn); color: #FFFFFF; font-size: 13px; font-weight: 600; padding: 8px 20px; border-radius: 8px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05); text-decoration: none; transition: 0.2s; }
    .pa-btn-green-main:hover { background: #007D42; }
    .pa-profile-hero { background: #FFFFFF; border-radius: 8px; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05); overflow: hidden; margin-bottom: 24px; }
    .pa-cover-banner { height: 224px; width: 100%; position: relative; background-size: cover; background-position: center; }
    .pa-location-badge { position: absolute; right: 24px; bottom: 16px; background: rgba(0, 0, 0, 0.60); backdrop-filter: blur(6px); padding: 4px 8px; border-radius: 2px; color: #FFFFFF; font-family: 'JetBrains Mono', monospace; font-size: 12px; font-weight: 500; display: inline-flex; align-items: center; gap: 4px; }
    .pa-profile-details { padding: 12px 24px 24px 24px; display: flex; justify-content: space-between; align-items: flex-end; position: relative; }
    .pa-avatar-container { display: flex; align-items: center; gap: 20px; position: relative; top: -40px; margin-bottom: -32px; }
    .pa-ukm-logo-box { width: 112px; height: 112px; background: var(--pa-primary); border: 6px solid #FFFFFF; border-radius: 16px; box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1); display: flex; flex-direction: column; justify-content: center; align-items: center; position: relative; flex-shrink: 0; overflow: hidden; }
    .pa-ukm-logo-box img { width: 100%; height: 100%; object-fit: cover; }
    .pa-verified-icon { width: 24px; height: 24px; background: var(--pa-green-dark); border-radius: 50%; position: absolute; right: -4px; bottom: -4px; display: grid; place-items: center; box-shadow: 0px 1px 2px rgba(0,0,0,0.1); }
    .pa-ukm-name-group { margin-top: 36px; }
    .pa-ukm-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 20px; font-weight: 700; color: var(--pa-text-dark); line-height: 28px; }
    .pa-ukm-subloc { display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--pa-text-muted); font-weight: 500; margin-top: 4px; }
    .pa-grid-layout { display: grid; grid-template-columns: 1fr 310px; gap: 24px; }
    .pa-card-box { background: #FFFFFF; border-radius: 8px; padding: 24px; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05); }
    .pa-card-label { font-size: 13px; font-weight: 600; color: var(--pa-text-dark); margin-bottom: 12px; }
    .pa-desc-container { background: #F2F3FF; border-radius: 4px; padding: 12px; box-shadow: inset 0px 2px 4px rgba(0,0,0,0.03); font-size: 14px; color: var(--pa-text-dark); line-height: 20px; white-space: pre-line; }
    .pa-stat-box-right { background: #F2F3FF; border-radius: 8px; padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; }

    /* STYLING MODAL POPUP LOGOUT */
    .pa-modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(19, 27, 46, 0.5); backdrop-filter: blur(4px); display: none; place-items: center; z-index: 100; opacity: 0; transition: opacity 0.2s ease; }
    .pa-modal-overlay.active { display: grid; opacity: 1; }
    .pa-modal-box { background: #FFFFFF; border-radius: 12px; padding: 24px; width: 100%; max-width: 420px; box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.15); text-align: center; }
    .pa-modal-icon { width: 52px; height: 52px; border-radius: 50%; background: #FFDAD6; color: #BA1A1A; display: grid; place-items: center; margin: 0 auto 16px auto; }
    .pa-modal-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 18px; font-weight: 700; color: var(--pa-text-dark); margin-bottom: 8px; }
    .pa-modal-desc { font-size: 13px; color: var(--pa-text-muted); line-height: 20px; margin-bottom: 20px; }
    .pa-modal-actions { display: flex; gap: 12px; }
    .pa-modal-btn { flex: 1; height: 40px; border-radius: 8px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
    .pa-modal-cancel { background: var(--pa-blue-box); color: var(--pa-text-dark); }
    .pa-modal-confirm-red { background: var(--pa-red-btn); color: #FFFFFF; }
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
        <a href="{{ route('dashboard_admin_ukm') }}" class="pa-nav-link {{ request()->routeIs('dashboard_admin_ukm') ? 'active' : '' }}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#DDE1FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
          <div style="font-size:13px; font-weight:600; color:var(--pa-text-dark);">{{ $authName }}</div>
          <div style="font-size:12px; color:var(--pa-text-muted);">Admin UKM</div>
        </div>
        <div style="width:32px; height:32px; background:var(--pa-primary); border-radius:12px; color:white; display:grid; place-items:center; font-weight:700; font-size:12px;">{{ $authInitials }}</div>
      </div>
    </header>

    <div class="pa-content">
      <div class="pa-page-header">
        <h1 class="pa-page-title">Profil UKM</h1>
        <a href="{{ route('edit_profile') }}" class="pa-btn-green-main">
          <svg width="13.5" height="13.5" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          Edit Profil
        </a>
      </div>

      @php
        // Diubah statis menggunakan nama_ukm dari database atau fallback statis 'UKM Fotografi'
        $namaUkm = $ukm->nama_ukm ?? 'UKM Fotografi';
        $ukmParts = explode(' ', trim($namaUkm));
        $ukmInitials = strtoupper(substr($ukmParts[0], 0, 1) . (isset($ukmParts[1]) ? substr($ukmParts[1], 0, 1) : ''));
        $coverUrl = (!empty($ukm->foto_sampul) && Storage::disk('public')->exists($ukm->foto_sampul)) 
                    ? asset('storage/' . $ukm->foto_sampul) 
                    : 'https://placehold.co/976x224';
      @endphp

      <div class="pa-profile-hero">
        <div class="pa-cover-banner" style="background-image: linear-gradient(0deg, rgba(0, 0, 0, 0.75) 0%, rgba(0, 0, 0, 0.25) 50%, rgba(0, 0, 0, 0) 100%), url('{{ $coverUrl }}');">
          <div class="pa-location-badge">
            {{ $ukm->lokasi ?? 'Kampus Terpadu' }}
          </div>
        </div>
        <div class="pa-profile-details">
          <div class="pa-avatar-container">
            <div class="pa-ukm-logo-box">
              @if (!empty($ukm->logo) && Storage::disk('public')->exists($ukm->logo))
                <img src="{{ asset('storage/' . $ukm->logo) }}" alt="{{ $namaUkm }}">
              @else
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                <span style="color:#DDE1FF; font-family:'JetBrains Mono'; font-weight:700; font-size:10px; margin-top:2px;">{{ $ukmInitials }}</span>
              @endif
              <div class="pa-verified-icon">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
              </div>
            </div>
            <div class="pa-ukm-name-group">
              <h2 class="pa-ukm-title">{{ $namaUkm }}</h2>
              <div class="pa-ukm-subloc">
                <svg width="12" height="14" viewBox="0 0 24 24" fill="none" stroke="#00288E" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                {{ $ukm->lokasi ?? 'Lokasi Sekretariat' }}
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="pa-grid-layout">
        <div class="pa-card-box">
          <div class="pa-card-label">Deskripsi Singkat Profil Unit Kegiatan Mahasiswa</div>
          <div class="pa-desc-container">
            {{ $ukm->deskripsi ?? 'Belum ada deskripsi profil UKM yang ditambahkan.' }}
          </div>
        </div>
        <div class="pa-card-box">
          <div class="pa-stat-box-right">
            <div>
              <div style="font-size:12px; font-weight:500; color:var(--pa-text-muted);">Total Aset Aktif</div>
              <div style="font-size:11px; color:var(--pa-text-muted);">Tercatat di sistem</div>
            </div>
            <div style="font-family:'Plus Jakarta Sans'; font-size:28px; font-weight:700; color:var(--pa-primary);">
              {{ $totalAset ?? 0 }}
            </div>
          </div>
        </div>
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

  <script>
    function openLogoutModal() {
      document.getElementById('logoutModal').classList.add('active');
    }
    function closeLogoutModal() {
      document.getElementById('logoutModal').classList.remove('active');
    }
  </script>
</body>
</html>