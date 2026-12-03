<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Edit Profil UKM - INVENTA</title>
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
    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--pa-bg);
      color: var(--pa-text-dark);
      display: flex;
      min-height: 100vh;
    }

    /* --- SIDEBAR (Presisi 256px) --- */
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
    .pa-content { padding: 24px; }

    /* PAGE TITLE */
    .pa-page-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 24px; font-weight: 700; color: #111C2D; margin-bottom: 24px;
    }

    /* FORM CONTAINER */
    .pa-form-card {
      background: #FFFFFF; border-radius: 12px; padding: 24px;
      box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.05); max-width: 896px;
    }

    .pa-form-grid {
      display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px;
    }

    .pa-form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
    .pa-form-label {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 12px; font-weight: 600; color: var(--pa-text-label);
      letter-spacing: 0.24px;
    }

    .pa-input, .pa-textarea {
      width: 100%; padding: 12px 16px; background: var(--pa-input-bg);
      border: none; border-radius: 8px; font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 14px; color: var(--pa-text-dark); outline: none; transition: 0.2s;
    }
    .pa-input::placeholder, .pa-textarea::placeholder { color: var(--pa-text-muted); }
    .pa-input:focus, .pa-textarea:focus { box-shadow: 0 0 0 2px var(--pa-primary); }

    /* DRAG & DROP FILE UPLOAD BOXES */
    .pa-upload-box {
      width: 100%; height: 168px; background: var(--pa-input-bg); border-radius: 8px;
      border: 1px dashed #D1D5DB; display: flex; flex-direction: column; align-items: center;
      justify-content: center; gap: 12px; cursor: pointer; text-align: center; position: relative; transition: 0.2s;
    }
    .pa-upload-box:hover { border-color: var(--pa-primary); background: #EAEDFF; }
    .pa-upload-icon {
      width: 40px; height: 40px; background: #FFFFFF; border-radius: 20px;
      border: 1px solid #D1D5DB; display: grid; place-items: center;
    }
    .pa-file-input { display: none; }

    /* FOOTER ACTION BUTTONS */
    .pa-form-actions {
      display: flex; align-items: center; gap: 16px; border-top: 1px solid var(--pa-input-bg); padding-top: 24px;
    }
    .pa-btn-cancel {
      width: 196px; height: 48px; background: var(--pa-btn-cancel-bg); color: var(--pa-text-label);
      border-radius: 12px; border: none; font-weight: 700; font-size: 14px;
      cursor: pointer; display: inline-flex; align-items: center; justify-content: center;
      text-decoration: none; transition: 0.2s;
    }
    .pa-btn-cancel:hover { background: #D0E0F7; }
    
    .pa-btn-submit {
      width: 100%; max-width: 616px; height: 48px; background: var(--pa-green-btn); color: #FFFFFF;
      border-radius: 12px; border: none; font-weight: 600; font-size: 14px;
      cursor: pointer; display: inline-flex; align-items: center; justify-content: center;
      box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1); transition: 0.2s;
    }
    .pa-btn-submit:hover { background: #007D42; }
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

        <a href="{{ route('manajemen_inventaris') }}" class="pa-nav-link">
          <svg width="16" height="13" viewBox="0 0 24 24" fill="none" stroke="#DDE1FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
          </svg>
          <div>Manajemen<br/>Inventaris</div>
        </a>

        <div style="height:1px; background:#1E40AF; margin: 8px 0;"></div>

        <a href="{{ route('profil_ukm') }}" class="pa-nav-link active">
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

    <!-- User Profile Footer Sidebar -->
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

  <!-- MAIN WRAPPER -->
  <div class="pa-wrapper">
    <!-- TOP HEADER -->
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

    <!-- CONTENT BODY -->
    <div class="pa-content">
      <h1 class="pa-page-title">Edit Profil</h1>

      <div class="pa-form-card">
        @if ($errors->any())
          <div style="background:#FEE4E2; color:#B42318; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:13px;">
            {{ $errors->first() }}
          </div>
        @endif

        <form action="{{ route('profil_ukm.update') }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="pa-form-grid">
            <!-- KOLOM KIRI -->
            <div>
              <!-- Nama UKM -->
              <div class="pa-form-group">
                <label class="pa-form-label">Nama UKM</label>
                <input type="text" name="nama_ukm" class="pa-input" value="{{ old('nama_ukm', $ukm->nama_ukm ?? '') }}" placeholder="Masukkan nama UKM" required>
              </div>

              <!-- Deskripsi -->
              <div class="pa-form-group">
                <label class="pa-form-label">Deskripsi</label>
                <textarea name="deskripsi" class="pa-textarea" rows="3" placeholder="Masukan deskripsi">{{ old('deskripsi', $ukm->deskripsi ?? '') }}</textarea>
              </div>

              <!-- Logo UKM -->
              <div class="pa-form-group">
                <label class="pa-form-label">Logo UKM</label>
                <div class="pa-upload-box" onclick="document.getElementById('fotoProfilInput').click()" style="overflow:hidden;">
                  @php
                    $existingLogo = (!empty($ukm->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($ukm->logo))
                        ? asset('storage/' . $ukm->logo)
                        : null;
                  @endphp
                  <img id="previewLogoImg" src="{{ $existingLogo ?? '' }}" alt="Preview Logo" style="{{ $existingLogo ? '' : 'display:none;' }} max-height:92px; max-width:92px; border-radius:10px; object-fit:cover; border:1px solid #DAE2FD;">
                  <div class="pa-upload-icon" id="iconLogoWrap" style="{{ $existingLogo ? 'display:none;' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#424752" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                  </div>
                  <div>
                    <div style="font-size:14px; font-weight:600; color:#424752;" id="textFotoProfil">{{ $existingLogo ? 'Klik untuk ganti logo UKM' : 'Unggah logo UKM baru' }}</div>
                    <div style="font-size:12px; color:#757684;">JPG / PNG (maks. 5 MB)</div>
                  </div>
                  <input type="file" id="fotoProfilInput" name="logo" class="pa-file-input" accept="image/png, image/jpeg, image/webp" onchange="previewImage(this, 'textFotoProfil', 'previewLogoImg', 'iconLogoWrap')">
                </div>
              </div>
            </div>

            <!-- KOLOM KANAN -->
            <div>
              <!-- Alamat / Lokasi -->
              <div class="pa-form-group">
                <label class="pa-form-label">Alamat / Lokasi Sekretariat</label>
                <input type="text" name="lokasi" class="pa-input" value="{{ old('lokasi', $ukm->lokasi ?? '') }}" placeholder="Masukkan alamat/lokasi" required>
              </div>

              <!-- Foto Profil Admin UKM -->
              <div class="pa-form-group">
                <label class="pa-form-label">Foto Profil Admin UKM</label>
                <div class="pa-upload-box" onclick="document.getElementById('fotoAdminInput').click()" style="height:126px; overflow:hidden;">
                  @php
                    $existingAdminFoto = auth()->user()?->foto_profil_url;
                  @endphp
                  <img id="previewAdminImg" src="{{ $existingAdminFoto ?? '' }}" alt="Foto Admin" style="{{ $existingAdminFoto ? '' : 'display:none;' }} width:56px; height:56px; border-radius:50%; object-fit:cover; border:2px solid #FFFFFF;">
                  <div class="pa-upload-icon" id="iconAdminWrap" style="{{ $existingAdminFoto ? 'display:none;' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#424752" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  </div>
                  <div>
                    <div style="font-size:13px; font-weight:600; color:#424752;" id="textFotoAdmin">{{ $existingAdminFoto ? 'Klik untuk ganti foto profil admin' : 'Unggah foto profil admin' }}</div>
                    <div style="font-size:11px; color:#757684;">JPG / PNG (maks. 5 MB)</div>
                  </div>
                  <input type="file" id="fotoAdminInput" name="foto_profil" class="pa-file-input" accept="image/png, image/jpeg, image/webp" onchange="previewImage(this, 'textFotoAdmin', 'previewAdminImg', 'iconAdminWrap')">
                </div>
              </div>

              <!-- Foto Sampul -->
              <div class="pa-form-group" style="margin-top: 12px;">
                <label class="pa-form-label">Foto Sampul Banner</label>
                <div class="pa-upload-box" onclick="document.getElementById('fotoSampulInput').click()" style="overflow:hidden;">
                  @php
                    $existingSampul = (!empty($ukm->foto_sampul) && \Illuminate\Support\Facades\Storage::disk('public')->exists($ukm->foto_sampul))
                        ? asset('storage/' . $ukm->foto_sampul)
                        : null;
                  @endphp
                  <img id="previewSampulImg" src="{{ $existingSampul ?? '' }}" alt="Preview Sampul" style="{{ $existingSampul ? '' : 'display:none;' }} max-height:84px; max-width:90%; border-radius:8px; object-fit:cover;">
                  <div class="pa-upload-icon" id="iconSampulWrap" style="{{ $existingSampul ? 'display:none;' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#424752" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                  </div>
                  <div>
                    <div style="font-size:14px; font-weight:600; color:#424752;" id="textFotoSampul">{{ $existingSampul ? 'Klik untuk ganti foto sampul' : 'Unggah foto sampul baru' }}</div>
                    <div style="font-size:12px; color:#757684;">JPG / PNG (maks. 5 MB)</div>
                  </div>
                  <input type="file" id="fotoSampulInput" name="foto_sampul" class="pa-file-input" accept="image/png, image/jpeg, image/webp" onchange="previewImage(this, 'textFotoSampul', 'previewSampulImg', 'iconSampulWrap')">
                </div>
              </div>
            </div>
          </div>

          <!-- FOOTER ACTIONS -->
          <div class="pa-form-actions">
            <a href="{{ route('profil_ukm') }}" class="pa-btn-cancel">Kembali</a>
            <button type="submit" class="pa-btn-submit">Simpan Perubahan</button>
          </div>
        </form>
      </div>

    </div>
  </div>

  <script>
    function previewImage(input, textId, imgId, iconId) {
      const textElement = document.getElementById(textId);
      const imgElement = document.getElementById(imgId);
      const iconElement = document.getElementById(iconId);
      if (input.files && input.files[0]) {
        textElement.textContent = input.files[0].name;
        const reader = new FileReader();
        reader.onload = function (e) {
          if (imgElement) {
            imgElement.src = e.target.result;
            imgElement.style.display = 'block';
          }
          if (iconElement) {
            iconElement.style.display = 'none';
          }
        };
        reader.readAsDataURL(input.files[0]);
      }
    }
  </script>

</body>
</html>