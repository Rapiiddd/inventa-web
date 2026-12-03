<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Detail Barang Inventaris - INVENTA</title>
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
      --pa-text-label: #424752;
      --pa-text-muted: #6B7280;
      --pa-border: #DAE2FD;
      --pa-input-bg: #F0F3FF;
      --pa-green-btn: #009951;
      --pa-btn-cancel-bg: #E3EDFB;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Inter', sans-serif; background-color: var(--pa-bg); color: var(--pa-text-dark); display: flex; min-height: 100vh; }
    .pa-aside { width: 256px; min-width: 256px; max-width: 256px; background: var(--pa-sidebar-bg); box-shadow: 0px 1px 8px rgba(0, 0, 0, 0.08); display: flex; flex-direction: column; justify-content: space-between; position: fixed; left: 0; top: 0; bottom: 0; z-index: 10; }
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
    .pa-header { position: fixed; left: 256px; top: 0; right: 0; height: 64px; background: rgba(255, 255, 255, 0.95); box-shadow: 0px 1px 8px rgba(0, 0, 0, 0.04); backdrop-filter: blur(12px); display: flex; align-items: center; justify-content: space-between; padding: 0 24px; z-index: 9; }
    .pa-search { width: 300px; padding: 7px 12px; background: #F8FAFC; border: 1.5px solid #94A3B8; border-radius: 8px; display: flex; align-items: center; gap: 8px; transition: border-color 0.2s, box-shadow 0.2s, background 0.2s; }
    .pa-search:focus-within { background: #FFFFFF; border-color: #1E40AF; box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14); }
    .pa-search input { border: none; outline: none; width: 100%; font-size: 13px; color: var(--pa-text-dark); background: transparent; }
    .pa-search input::placeholder { color: #64748B; }
    .pa-wrapper { margin-left: 256px; padding-top: 64px; width: calc(100% - 256px); }
    .pa-content { padding: 24px; }
    .pa-back-link { display: inline-flex; align-items: center; gap: 6px; color: var(--pa-text-muted); font-size: 13px; font-weight: 500; text-decoration: none; margin-bottom: 8px; }
    .pa-back-link:hover { color: var(--pa-primary); }
    .pa-page-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 700; color: #111C2D; margin-bottom: 24px; }
    .pa-detail-card { background: #FFFFFF; border-radius: 12px; padding: 24px; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05); max-width: 960px; }
    .pa-detail-grid { display: grid; grid-template-columns: 1fr 280px; gap: 24px; }
    .pa-field { margin-bottom: 16px; }
    .pa-field-label { font-size: 12px; font-weight: 600; color: var(--pa-text-muted); margin-bottom: 4px; }
    .pa-field-val { font-size: 15px; font-weight: 600; color: var(--pa-text-dark); }
    .pa-desc-box { background: var(--pa-input-bg); border-radius: 8px; padding: 14px 16px; font-size: 14px; color: var(--pa-text-dark); line-height: 1.5; }
    .pa-qr-box { background: var(--pa-input-bg); border-radius: 12px; padding: 20px; text-align: center; border: 1px solid var(--pa-border); }
    .pa-badge { display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }
    .pa-badge-ok { background: #D1FADF; color: #027A48; }
    .pa-badge-off { background: #FEE4E2; color: #B42318; }
    .pa-actions { display: flex; gap: 12px; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--pa-input-bg); }
    .pa-btn { padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; border: none; }
    .pa-btn-cancel { background: var(--pa-btn-cancel-bg); color: var(--pa-text-label); }
    .pa-btn-primary { background: var(--pa-primary); color: #FFFFFF; }
    .pa-btn-green { background: var(--pa-green-btn); color: #FFFFFF; }
  </style>
</head>
<body>
  @php
    $authName = auth()->user()->nama ?? 'Admin UKM';
    $nameParts = explode(' ', trim($authName));
    $authInitials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
    $kodeAset = $alat->kode_aset ?? 'AST-' . str_pad($alat->id, 4, '0', STR_PAD_LEFT);
  @endphp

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
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#DDE1FF" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
          <div>Antrian<br/>Approval</div>
        </a>
        <a href="{{ route('manajemen_inventaris') }}" class="pa-nav-link active">
          <svg width="16" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
          <div>Manajemen<br/>Inventaris</div>
        </a>
        <div style="height:1px; background:#1E40AF; margin: 8px 0;"></div>
        <a href="{{ route('profil_ukm') }}" class="pa-nav-link">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#DDE1FF" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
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
            <span style="width:6px; height:6px; background:#6FFBBE; border-radius:12px;"></span> Aktif
          </div>
        </div>
      </div>
    </div>
  </aside>

  <div class="pa-wrapper">
    <header class="pa-header">
      <form method="GET" action="{{ route('manajemen_inventaris') }}" class="pa-search">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="2">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" name="search" placeholder="Cari nama alat, kode aset...">
      </form>
      @include('admin_ukm.partials.header_right')
    </header>

    <div class="pa-content">
      <a href="{{ route('manajemen_inventaris') }}" class="pa-back-link">‹ Manajemen Inventaris</a>
      <h1 class="pa-page-title">Detail Barang Inventaris</h1>

      <div class="pa-detail-card">
        <div class="pa-detail-grid">
          <div>
            <div class="pa-field">
              <div class="pa-field-label">Kode Aset</div>
              <div class="pa-field-val" style="font-family:'JetBrains Mono', monospace; color:var(--pa-primary);">{{ $kodeAset }}</div>
            </div>
            <div class="pa-field">
              <div class="pa-field-label">Nama Barang</div>
              <div class="pa-field-val" style="font-size:18px;">{{ $alat->nama_alat }}</div>
            </div>
            <div class="pa-field">
              <div class="pa-field-label">Kategori</div>
              <div class="pa-field-val">{{ $alat->kategori->nama ?? 'Umum' }}</div>
            </div>
            <div class="pa-field">
              <div class="pa-field-label">UKM Pemilik</div>
              <div class="pa-field-val">{{ $alat->ukm->nama_ukm ?? '-' }}</div>
            </div>
            <div class="pa-field">
              <div class="pa-field-label">Biaya Sewa / Pinjam</div>
              <div class="pa-field-val" style="color:{{ ($alat->biaya_pinjam ?? 0) > 0 ? '#005A3C' : 'var(--pa-text-dark)' }};">
                @if (($alat->biaya_pinjam ?? 0) > 0)
                  Rp {{ number_format($alat->biaya_pinjam, 0, ',', '.') }}
                @else
                  Gratis (Rp 0)
                @endif
              </div>
            </div>
            <div class="pa-field">
              <div class="pa-field-label">Status Ketersediaan</div>
              @if ($alat->aktif)
                <span class="pa-badge pa-badge-ok">Tersedia</span>
              @else
                <span class="pa-badge pa-badge-off">Tidak Tersedia</span>
              @endif
            </div>
            <div class="pa-field">
              <div class="pa-field-label">Deskripsi</div>
              <div class="pa-desc-box">{{ $alat->deskripsi ?: 'Belum ada deskripsi untuk barang ini.' }}</div>
            </div>
          </div>

          <div style="display:flex; flex-direction:column; gap:16px;">
            <div class="pa-qr-box">
              <div style="font-size:12px; font-weight:700; color:var(--pa-text-label); margin-bottom:10px;">FOTO BARANG</div>
              @if ($alat->foto_url)
                <img src="{{ $alat->foto_url }}" alt="{{ $alat->nama_alat }}" style="width:100%; max-height:200px; object-fit:contain; border-radius:8px; background:#FFFFFF; border:1px solid var(--pa-border); padding:6px;">
              @else
                <div style="height:140px; background:#FFFFFF; border-radius:8px; border:1px dashed #CBD5E1; display:grid; place-items:center; color:var(--pa-text-muted); font-size:12px;">
                  Belum ada foto barang
                </div>
              @endif
            </div>

            <div class="pa-qr-box">
              <div style="font-size:12px; font-weight:700; color:var(--pa-text-label); margin-bottom:12px;">QR CODE ASET</div>
              <div style="background:#FFFFFF; padding:12px; border-radius:8px; display:inline-block;">
                {!! QrCode::size(160)->color(19, 27, 46)->generate($kodeAset) !!}
              </div>
              <div style="margin-top:10px; font-family:'JetBrains Mono', monospace; font-size:12px; font-weight:600; color:var(--pa-primary);">{{ $kodeAset }}</div>
            </div>
          </div>
        </div>

        <div class="pa-actions">
          <a href="{{ route('manajemen_inventaris') }}" class="pa-btn pa-btn-cancel">Kembali</a>
          <a href="{{ route('alat.edit', $alat->id) }}" class="pa-btn pa-btn-primary">Edit Barang</a>
          <a href="{{ route('alat.cetak_qr', $alat->id) }}" class="pa-btn pa-btn-green">Cetak QR Code</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
