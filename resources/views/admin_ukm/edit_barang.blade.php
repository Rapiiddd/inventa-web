<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Edit Barang Inventaris - INVENTA</title>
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
    .pa-form-card { background: #FFFFFF; border-radius: 12px; padding: 24px; box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05); max-width: 959px; }
    .pa-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px; }
    .pa-form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
    .pa-form-label { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; font-weight: 600; color: var(--pa-text-label); letter-spacing: 0.24px; }
    .pa-input, .pa-select, .pa-textarea { width: 100%; padding: 12px 16px; background: var(--pa-input-bg); border: none; border-radius: 8px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; color: var(--pa-text-dark); outline: none; transition: 0.2s; }
    .pa-input:focus, .pa-select:focus, .pa-textarea:focus { box-shadow: 0 0 0 2px var(--pa-primary); }
    .pa-select { cursor: pointer; appearance: none; background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23757684' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 16px center; background-size: 16px; }
    .pa-form-actions { display: flex; align-items: center; gap: 16px; border-top: 1px solid var(--pa-input-bg); padding-top: 24px; }
    .pa-btn-cancel { width: 196px; height: 48px; background: var(--pa-btn-cancel-bg); color: var(--pa-text-label); border-radius: 12px; border: none; font-weight: 700; font-size: 14px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s; }
    .pa-btn-cancel:hover { background: #D0E0F7; }
    .pa-btn-submit { width: 100%; max-width: 616px; height: 48px; background: var(--pa-green-btn); color: #FFFFFF; border-radius: 12px; border: none; font-weight: 600; font-size: 14px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1); transition: 0.2s; }
    .pa-btn-submit:hover { background: #007D42; }
  </style>
</head>
<body>
  @php
    $authName = auth()->user()->nama ?? 'Admin UKM';
    $nameParts = explode(' ', trim($authName));
    $authInitials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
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
      <h1 class="pa-page-title">Edit Barang Inventaris</h1>

      <div class="pa-form-card">
        @if ($errors->any())
          <div style="background:#FEE4E2; color:#B42318; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:13px;">
            {{ $errors->first() }}
          </div>
        @endif

        <form action="{{ route('alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="pa-form-grid">
            <div>
              <div class="pa-form-group">
                <label class="pa-form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="pa-input" value="{{ old('nama_barang', $alat->nama_alat) }}" placeholder="Masukkan nama barang" required>
              </div>
              <div class="pa-form-group">
                <label class="pa-form-label">Deskripsi</label>
                <textarea name="deskripsi" class="pa-textarea" rows="4" placeholder="Masukan deskripsi">{{ old('deskripsi', $alat->deskripsi) }}</textarea>
              </div>
              <div class="pa-form-group">
                <label class="pa-form-label">Foto Barang</label>
                @php
                  $existingFotoUrl = $alat->foto_url;
                @endphp
                <div onclick="document.getElementById('fotoEditInput').click()" style="width:100%; min-height:168px; background:var(--pa-input-bg); border-radius:8px; border:1px dashed #D1D5DB; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:10px; cursor:pointer; text-align:center; padding:14px; transition:0.2s;">
                  <img id="previewEditFoto" src="{{ $existingFotoUrl ?? '' }}" alt="{{ $alat->nama_alat }}" style="{{ $existingFotoUrl ? '' : 'display:none;' }} max-height:110px; max-width:90%; border-radius:8px; object-fit:contain; background:#FFFFFF; border:1px solid #DAE2FD;">
                  <div id="editUploadIcon" style="{{ $existingFotoUrl ? 'display:none;' : '' }} width:40px; height:40px; background:#FFFFFF; border-radius:20px; border:1px solid #D1D5DB; display:{{ $existingFotoUrl ? 'none' : 'grid' }}; place-items:center;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#424752" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                  </div>
                  <div>
                    <div style="font-size:13px; font-weight:600; color:#424752;" id="editUploadText">{{ $existingFotoUrl ? 'Klik untuk mengganti foto barang' : 'Unggah foto barang' }}</div>
                    <div style="font-size:11.5px; color:#757684;">JPG / PNG / WEBP (maks. 5 MB)</div>
                  </div>
                  <input type="file" id="fotoEditInput" name="foto" style="display:none;" accept="image/png, image/jpeg, image/webp" onchange="previewEditFile(this)">
                </div>
                @if ($existingFotoUrl)
                  <label style="display:inline-flex; align-items:center; gap:6px; font-size:12px; color:#BA1A1A; font-weight:600; margin-top:6px; cursor:pointer;">
                    <input type="checkbox" name="hapus_foto" value="1">
                    Hapus foto barang saat ini
                  </label>
                @endif
              </div>
            </div>
            <div>
              <div class="pa-form-group">
                <label class="pa-form-label">Kategori</label>
                <select name="kategori_id" class="pa-select" required>
                  <option value="" disabled>Pilih Kategori</option>
                  @foreach($kategoris ?? [] as $kat)
                    <option value="{{ $kat->id }}" {{ old('kategori_id', $alat->kategori_id) == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                  @endforeach
                </select>
              </div>
              <div class="pa-form-group">
                <label class="pa-form-label">Status Ketersediaan</label>
                <select name="aktif" class="pa-select">
                  <option value="1" {{ old('aktif', $alat->aktif ? '1' : '0') == '1' ? 'selected' : '' }}>Tersedia</option>
                  <option value="0" {{ old('aktif', $alat->aktif ? '1' : '0') == '0' ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
              </div>
              <div class="pa-form-group">
                <label class="pa-form-label">Biaya Sewa / Pinjam (opsional, isi 0 jika gratis)</label>
                <input type="number" name="biaya_pinjam" class="pa-input" value="{{ old('biaya_pinjam', (int) ($alat->biaya_pinjam ?? 0)) }}" placeholder="0" min="0">
              </div>
            </div>
          </div>
          <div class="pa-form-actions">
            <a href="{{ route('manajemen_inventaris') }}" class="pa-btn-cancel">Kembali</a>
            <button type="submit" class="pa-btn-submit">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <script>
    function previewEditFile(input) {
      const textEl = document.getElementById('editUploadText');
      const imgEl = document.getElementById('previewEditFoto');
      const iconEl = document.getElementById('editUploadIcon');
      if (input.files && input.files[0]) {
        textEl.textContent = input.files[0].name;
        const reader = new FileReader();
        reader.onload = function (e) {
          imgEl.src = e.target.result;
          imgEl.style.display = 'block';
          if (iconEl) iconEl.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
      }
    }
  </script>
</body>
</html>
