<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Dashboard — Semua UKM • INVENTA</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  <!-- Hubungkan ke file CSS eksternal -->
  <link rel="stylesheet" href="{{ asset('css/admin_apk/dashboard_admin_apk.css') }}">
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
    <symbol id="i-userplus" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></symbol>
    <symbol id="i-download" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></symbol>
    <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
    <symbol id="i-building" viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></symbol>
    <symbol id="i-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
    <symbol id="i-trash" viewBox="0 0 24 24"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M10 11v6M14 11v6"/></symbol>
    <symbol id="i-pencil" viewBox="0 0 24 24"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></symbol>
    <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M7 7h10v10M7 17 17 7"/></symbol>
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
          <a href="{{ route('dashboard_admin_apk') }}" class="active"><svg class="i"><use href="#i-dash"/></svg>Dashboard</a>
          <a href="{{ route('manajemen_admin') }}"><svg class="i"><use href="#i-users"/></svg>Manajemen Admin UKM</a>
          <a href="{{ route('master_data') }}"><svg class="i"><use href="#i-db"/></svg>Master Data</a>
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
            <div class="eyebrow">Konsolidasi Sistem Terpadu</div>
            <h1>Dashboard — Semua UKM</h1>
            <p>Monitoring agregat peredaran inventaris, status approval, dan kesehatan operasional UKM se-universitas secara real-time.</p>
          </div>
          <div class="head-actions">
            <a href="#" class="btn btn-soft"><svg class="i"><use href="#i-download"/></svg>Unduh Laporan</a>
            <a href="#" class="btn btn-primary"><svg class="i"><use href="#i-userplus"/></svg>Tambah Data Baru</a>
          </div>
        </section>

        <section class="stats" aria-label="Ringkasan dashboard">
          <div class="stat">
            <div>
              <div class="label">Total UKM Terdaftar</div>
              <div class="num"><strong>28</strong><span>Lembaga</span></div>
              <div class="hint t-green"><svg class="i"><use href="#i-building"/></svg>+2 UKM semester ini</div>
            </div>
            <div class="ico" style="background:var(--surface-3);color:var(--primary)"><svg class="i"><use href="#i-building"/></svg></div>
          </div>

          <div class="stat">
            <div>
              <div class="label">Total Aset Terdaftar</div>
              <div class="num"><strong>1,420</strong><span>Unit</span></div>
              <div class="hint t-green"><svg class="i"><use href="#i-shield"/></svg>88% status ready</div>
            </div>
            <div class="ico" style="background:var(--surface-3);color:var(--primary)"><svg class="i"><use href="#i-box"/></svg></div>
          </div>

          <div class="stat">
            <div>
              <div class="label">Akun Admin Aktif</div>
              <div class="num"><strong>34</strong><span>Personel</span></div>
              <div class="hint t-green"><svg class="i"><use href="#i-users"/></svg>29 terverifikasi</div>
            </div>
            <div class="ico" style="background:rgba(111,251,190,.30);color:var(--green)"><svg class="i"><use href="#i-users"/></svg></div>
          </div>

          <div class="stat">
            <div>
              <div class="label">Menunggu Verifikasi</div>
              <div class="num"><strong>5</strong><span class="t-orange" style="font-weight:600">Perlu Tinjauan</span></div>
              <div class="hint t-orange"><svg class="i"><use href="#i-clock"/></svg>Menunggu persetujuan</div>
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
                      <th>Ringkasan Kategori</th>
                      <th>Unit Aktif</th>
                      <th>Persentase</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Peralatan Laboratorium</td>
                      <td>420</td>
                      <td>72%</td>
                      <td><span class="badge ok">Normal</span></td>
                    </tr>
                    <tr>
                      <td>Perlengkapan Audio Visual</td>
                      <td>310</td>
                      <td>64%</td>
                      <td><span class="badge ok">Normal</span></td>
                    </tr>
                    <tr>
                      <td>Olahraga & Lapangan</td>
                      <td>180</td>
                      <td>48%</td>
                      <td><span class="badge wait">Review</span></td>
                    </tr>
                    <tr>
                      <td>Dokumentasi & Media</td>
                      <td>210</td>
                      <td>58%</td>
                      <td><span class="badge ok">Normal</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="panels">
              <div class="card mini-card">
                <div class="top">
                  <span class="label">Approval Proses</span>
                  <span class="badge ok">86%</span>
                </div>
                <div class="big">1,240</div>
                <div class="small">Permintaan divalidasi</div>
                <div class="dotline"><i style="width:86%"></i></div>
              </div>
              <div class="card mini-card">
                <div class="top">
                  <span class="label">Inventaris Butuh Perawatan</span>
                  <span class="badge wait">12</span>
                </div>
                <div class="big">12</div>
                <div class="small">Unit masuk jadwal servis</div>
                <div class="dotline"><i style="width:32%"></i></div>
              </div>
            </div>
          </div>

          <aside class="col">
            <div class="card panel">
              <div class="panel-head">
                <div class="ico"><svg class="i"><use href="#i-shield"/></svg></div>
                <div><b>Prioritas Operasional</b><small>Update real-time</small></div>
              </div>
              <div class="note">
                <svg class="i"><use href="#i-shield"/></svg>
                <p>Tiga UKM memerlukan koordinasi pengajuan aset baru sebelum minggu depan.</p>
              </div>
              <div>
                <div class="quota-row"><span>Kuota Slot Terisi Kampus</span><b>34 / 48</b></div>
                <div class="bar"><i style="width:71%"></i></div>
              </div>
              <div class="criteria">
                <ul>
                  <li><svg class="i"><use href="#i-check"/></svg>Dokumen pengurus lengkap</li>
                  <li><svg class="i"><use href="#i-check"/></svg>Verifikasi admin selesai</li>
                  <li><svg class="i"><use href="#i-check"/></svg>Peminjaman konsolidasi aktif</li>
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