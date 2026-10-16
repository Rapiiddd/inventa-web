<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Master Data Sistem • INVENTA</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
   <!-- Hubungkan ke file CSS eksternal -->
  <link rel="stylesheet" href="{{ asset('css/admin_apk/master_data.css') }}">
 
</head>
<body>
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></symbol>
    <symbol id="i-box" viewBox="0 0 24 24"><path d="M21 8 12 3 3 8v8l9 5 9-5Z"/><path d="m3 8 9 5 9-5M12 13v8"/></symbol>
    <symbol id="i-dash" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></symbol>
    <symbol id="i-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
    <symbol id="i-db" viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></symbol>
    <symbol id="i-log" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></symbol>
    <symbol id="i-bell" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a1.94 1.94 0 0 0 3.4 0"/></symbol>
    <symbol id="i-user" viewBox="0 0 24 24"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
    <symbol id="i-out" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></symbol>
    <symbol id="i-cap" viewBox="0 0 24 24"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></symbol>
    <symbol id="i-download" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
    <symbol id="i-boxes" viewBox="0 0 24 24"><path d="M3 7.5 12 3l9 4.5-9 4.5L3 7.5Z"/><path d="M3 12.5 12 17l9-4.5"/><path d="M3 17.5 12 22l9-4.5"/></symbol>
  </svg>

  <div class="app">
    <aside class="sidebar" aria-label="Navigasi utama">
      <div>
        <div class="brand">
          <div class="brand-logo"><svg class="i"><use href="#i-box"/></svg></div>
          <div><b>INVENTA</b><small>Admin Aplikasi</small></div>
        </div>
        <div class="nav-title">Menu Utama</div>
        <nav class="nav">
          <a href="{{ route('dashboard_admin_apk') }}"><svg class="i"><use href="#i-dash"/></svg>Dashboard</a>
          <a href="{{ route('manajemen_admin') }}"><svg class="i"><use href="#i-users"/></svg>Manajemen Admin UKM</a>
          <a href="{{ route('master_data') }}" class="active"><svg class="i"><use href="#i-db"/></svg>Master Data</a>
          <a href="{{ route('log_sistem') }}"><svg class="i"><use href="#i-log"/></svg>Log Sistem</a>
        </nav>
      </div>
      <div class="side-user">
        <div class="side-user-card">
          <div class="avatar">SA</div>
          <div class="meta"><b>Super Admin</b><span>Aktif</span></div>
          <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="out" aria-label="Keluar" title="Keluar">
              <svg class="i"><use href="#i-out"/></svg>
            </button>
          </form>
        </div>
      </div>
    </aside>

    <div class="main-col">
      <header class="topbar">
        <button class="icon-btn" aria-label="Buka menu" style="display:none"><svg class="i"><use href="#i-menu"/></svg></button>
        <div class="crumb"><b>INVENTA</b><span>/</span><span>Admin Portal</span></div>
        <div class="searchbox">
          <svg class="i"><use href="#i-search"/></svg>
          <input type="search" placeholder="Cari UKM, inventaris, log aktivitas..." aria-label="Pencarian global">
        </div>
        <div class="top-actions">
          <span class="chip"><svg class="i"><use href="#i-cap"/></svg>2026/2027 Gasal</span>
          <button class="icon-btn" aria-label="Notifikasi"><svg class="i"><use href="#i-bell"/></svg><span class="dot"></span></button>
          <div class="me" aria-label="Akun"><svg class="i"><use href="#i-user"/></svg></div>
        </div>
      </header>

      <main class="content">
        <section class="page-head">
          <div>
            <div class="eyebrow">Standardisasi Taksonomi & Master Repositori</div>
            <h1>Master Data Sistem</h1>
            <p>Konfigurasi standardisasi taksonomi inventaris, atribut peralatan, dan direktori UKM se-kampus.</p>
          </div>
          <div class="head-actions">
            <a href="#" class="btn btn-soft"><svg class="i"><use href="#i-download"/></svg>Ekspor Data</a>
            <a href="#" class="btn btn-primary"><svg class="i"><use href="#i-plus"/></svg>Tambah Kategori Baru</a>
          </div>
        </section>

        <section class="stats" aria-label="Ringkasan master data">
          <div class="stat">
            <div>
              <div class="label">Total Kategori Terdaftar</div>
              <div class="num"><strong>12</strong><span>Klasifikasi Utama</span></div>
              <div class="hint t-green"><svg class="i"><use href="#i-boxes"/></svg>100% selaras SNI kampus</div>
            </div>
            <div class="ico" style="background:var(--surface-3);color:var(--primary)"><svg class="i"><use href="#i-boxes"/></svg></div>
          </div>

          <div class="stat">
            <div>
              <div class="label">Total Unit Alat Terkategori</div>
              <div class="num"><strong>1,420</strong><span>Unit Aktif</span></div>
              <div class="hint t-green"><svg class="i"><use href="#i-shield"/></svg>+84 unit baru semester ini</div>
            </div>
            <div class="ico" style="background:var(--surface-3);color:var(--primary)"><svg class="i"><use href="#i-box"/></svg></div>
          </div>

          <div class="stat">
            <div>
              <div class="label">Dokumentasi & Lensa</div>
              <div class="num"><strong>418</strong><span>Transaksi Log</span></div>
              <div class="hint t-green"><svg class="i"><use href="#i-check"/></svg>Tingkat rotasi 82%</div>
            </div>
            <div class="ico" style="background:rgba(255,219,202,.7);color:var(--orange)"><svg class="i"><use href="#i-clock"/></svg></div>
          </div>
        </section>

        <section class="layout">
          <div class="col">
            <div class="card table-card">
              <div class="table-wrap">
                <table>
                  <thead>
                    <tr>
                      <th>Nama Kategori</th>
                      <th>Jumlah Unit</th>
                      <th>Tag Atribut</th>
                      <th>Standar</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Peralatan Laboratorium</td>
                      <td>420</td>
                      <td>Teknis, Sensor, Digital</td>
                      <td><span class="badge ok">Valid</span></td>
                    </tr>
                    <tr>
                      <td>Audio Visual</td>
                      <td>310</td>
                      <td>Audio, Display, Konversi</td>
                      <td><span class="badge ok">Valid</span></td>
                    </tr>
                    <tr>
                      <td>Olahraga & Rekreasi</td>
                      <td>180</td>
                      <td>Fisik, Safety, Lapangan</td>
                      <td><span class="badge wait">Review</span></td>
                    </tr>
                    <tr>
                      <td>Dokumentasi & Media</td>
                      <td>210</td>
                      <td>Foto, Video, Editing</td>
                      <td><span class="badge ok">Valid</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="list-grid">
              <div class="card mini">
                <div class="head">
                  <span class="label">Data Atribut</span>
                  <span class="badge ok">97%</span>
                </div>
                <div class="big">184</div>
                <div class="small">Kolom metadata aktif</div>
                <div class="bar"><i style="width:97%"></i></div>
              </div>
              <div class="card mini">
                <div class="head">
                  <span class="label">Direktori UKM</span>
                  <span class="badge ok">24</span>
                </div>
                <div class="big">24</div>
                <div class="small">Unit Kegiatan Mahasiswa</div>
                <div class="bar"><i style="width:80%"></i></div>
              </div>
            </div>
          </div>

          <aside class="col">
            <div class="card panel">
              <div class="panel-head">
                <div class="ico"><svg class="i"><use href="#i-shield"/></svg></div>
                <div><b>Standar Master Data</b><small>Relevansi & Integritas</small></div>
              </div>
              <div class="note">
                <svg class="i"><use href="#i-shield"/></svg>
                <p>Semua kategori baru perlu diverifikasi berkoordinasi dengan pihak data dan kepengurusan UKM.</p>
              </div>
              <div class="criteria">
                <ul>
                  <li><svg class="i"><use href="#i-check"/></svg>Nama kategori konsisten</li>
                  <li><svg class="i"><use href="#i-check"/></svg>Tag atribut sistem lengkap</li>
                  <li><svg class="i"><use href="#i-check"/></svg>Direktori unit tervalidasi</li>
                </ul>
              </div>
            </div>
          </aside>
        </section>
      </main>
    </div>
  </div>
</body>
</html>