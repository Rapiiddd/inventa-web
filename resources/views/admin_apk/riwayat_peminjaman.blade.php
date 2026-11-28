<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Riwayat Peminjaman | INVENTA</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/admin_apk/riwayat_peminjaman.css') }}">
</head>
<body>

  @include('admin_apk/partials.icons')

  {{-- ===================== TOPBAR (hanya tampil di tablet/mobile) ===================== --}}
  <header class="topbar">
    <button type="button" class="topbar__toggle" data-sidebar-toggle aria-label="Buka menu" aria-controls="sidebar">
      <svg class="icon icon--lg" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    </button>
    <span class="topbar__brand">INVENTA</span>
  </header>

  <div class="backdrop" data-sidebar-toggle></div>

  <!-- ===================== SIDEBAR ===================== -->
  <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
    <div class="sidebar__top">
      <a href="#" class="brand">
        <span class="brand__logo"><svg class="icon icon--lg"><use href="#i-logo"/></svg></span>
        <span class="brand__text">
          <strong>INVENTA</strong>
          <small>Admin Aplikasi</small>
        </span>
      </a>

      <p class="sidebar__label">Menu Utama</p>

      <nav class="nav">
        <div class="nav__group is-open">
          <button type="button" class="nav__link nav__link--parent" data-submenu-toggle aria-expanded="true">
            <svg class="icon"><use href="#i-database"/></svg>
            <span>Master Data</span>
            <svg class="icon nav__chevron"><use href="#i-chevron-nav"/></svg>
          </button>
          <ul class="nav__sub">
            <li><a href="{{ route('manajemen_admin') }}" class="nav__link"><svg class="icon"><use href="#i-admin-ukm"/></svg><span>Admin UKM</span></a></li>
            <li><a href="{{ route('manajemen_user') }}" class="nav__link"><svg class="icon"><use href="#i-users"/></svg><span>User Mahasiswa</span></a></li>
            <li><a href="{{ route('ukm.index') }}" class="nav__link"><svg class="icon"><use href="#i-ukm"/></svg><span>UKM</span></a></li>
            <li><a href="{{ route('kategori') }}" class="nav__link"><svg class="icon"><use href="#i-kategori"/></svg><span>Kategori</span></a></li>
          </ul>
        </div>

        <a href="{{ route('riwayat_peminjaman') }}" class="nav__link is-active" aria-current="page">
          <svg class="icon"><use href="#i-history"/></svg>
          <span>Riwayat Peminjaman</span>
        </a>

        <a href="{{ route('pengaturan_admin_apk') }}" class="nav__link">
          <svg class="icon"><use href="#i-settings"/></svg>
          <span>Pengaturan</span>
        </a>
      </nav>
    </div>

    <div class="sidebar__bottom">
      <div class="profile">
        @php
          $authUser = auth()->user();
          $authName = $authUser->nama ?? 'Admin';
          $nameParts = explode(' ', trim($authName));
          $authInitials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
        @endphp
        @if($authUser && $authUser->foto_profil && \Illuminate\Support\Facades\Storage::disk('public')->exists($authUser->foto_profil))
          <div class="avatar" style="width:36px;height:36px;border-radius:8px;overflow:hidden;padding:0;flex:none;display:grid;place-items:center;">
            <img src="{{ asset('storage/' . $authUser->foto_profil) }}" alt="{{ $authName }}" style="width:100%;height:100%;object-fit:cover;border-radius:8px;display:block;">
          </div>
        @else
          <span class="avatar avatar--initials">{{ $authInitials }}</span>
        @endif
        <div class="profile__info">
          <strong>{{ $authName }}</strong>
          <span class="profile__status"><i class="dot dot--online"></i>Aktif</span>
        </div>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="profile__logout" aria-label="Keluar">
            <svg class="icon"><use href="#i-logout"/></svg>
          </button>
        </form>
      </div>
    </div>
  </aside>

  <!-- ===================== KONTEN ===================== -->
  <div class="layout">

    <main class="main">

      <!-- Header + statistik -->
      <section class="card card--header">
        <div class="card__glow"></div>
        <div class="page-head">
          <h1 class="page-title">Riwayat Peminjaman</h1>
          <p class="page-sub">Pantau seluruh aktivitas peminjaman alat dari semua UKM.</p>
        </div>

        <div class="stats">
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Total Peminjaman</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#00288E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></div>
            <div class="stat__value">{{ number_format($stats->total, 0, ',', '.') }}</div>
          </div>
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Disetujui</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#00563A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m8 12 3 3 5-6"/></svg></div>
            <div class="stat__value">{{ number_format($stats->disetujui, 0, ',', '.') }}</div>
          </div>
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Pending</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9D4300" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0zM12 9v4M12 17h.01"/></svg></div>
            <div class="stat__value">{{ number_format($stats->pending, 0, ',', '.') }}</div>
          </div>
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Belum Kembali</span><span class="stat__alert">!</span></div>
            <div class="stat__value">{{ number_format($stats->belum_kembali, 0, ',', '.') }}</div>
          </div>
        </div>
      </section>

      <!-- Pencarian & filter -->
      <section class="card card--filters">
        <form method="GET" action="{{ route('riwayat_peminjaman') }}" class="filter-form" id="filterForm">
          @if($grup)<input type="hidden" name="status" value="{{ $grup }}">@endif

          <div class="toolbar">
            <label class="search">
              <span class="search__icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#444653" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></span>
              <input type="search" name="search" value="{{ $search }}" class="search__input" placeholder="Cari peminjam, NIM, alat, UKM, atau ID Peminjaman..." aria-label="Cari riwayat peminjaman">
            </label>

            <div class="date-range">
              <label class="date-field"><span>Dari</span><input type="date" name="dari" value="{{ $dari }}" max="{{ $sampai ?: '' }}"></label>
              <span class="date-range__sep">–</span>
              <label class="date-field"><span>Sampai</span><input type="date" name="sampai" value="{{ $sampai }}" min="{{ $dari ?: '' }}"></label>
            </div>

            <button type="submit" class="btn-apply">Terapkan</button>
            @if($search !== '' || $dari || $sampai || $grup)
              <a href="{{ route('riwayat_peminjaman') }}" class="btn-reset">Reset</a>
            @endif
          </div>
        </form>

        <div class="chips">
          <span class="chips__label">Filter Status:</span>
          @php $baseQuery = array_filter(['search' => $search, 'dari' => $dari, 'sampai' => $sampai]); @endphp
          <a href="{{ route('riwayat_peminjaman', $baseQuery) }}" class="chip {{ !$grup ? 'chip--active' : '' }}">Semua ({{ number_format($stats->total, 0, ',', '.') }})</a>
          @foreach($labelGrup as $key => $label)
            <a href="{{ route('riwayat_peminjaman', $baseQuery + ['status' => $key]) }}" class="chip {{ $grup === $key ? 'chip--active' : '' }}">{{ $label }} ({{ number_format($jumlahGrup[$key], 0, ',', '.') }})</a>
          @endforeach
        </div>
      </section>

      <!-- Tabel -->
      <section class="card card--table">
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Status</th>
                <th>Peminjam</th>
                <th class="col-desc">Deskripsi Aktivitas &amp; Alat</th>
                <th>ID Peminjaman</th>
                <th class="text-right">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($riwayat as $p)
                @php
                  $status  = strtolower((string) $p->status);
                  $peminjam = $p->pengguna;
                  $alat    = $p->alat;
                  $namaAlat = $alat->nama_alat ?? 'Alat dihapus';
                  $namaUkm = $alat?->ukm?->nama_ukm;
                  $kategori = $alat?->kategori?->nama;
                  $kodeId  = '#PMJ-' . str_pad($p->id, 5, '0', STR_PAD_LEFT);
                  $alasan  = $p->alasan_penolakan ?? $p->alasan ?? $p->catatan_admin ?? null;

                  $tglBuat   = $p->created_at?->copy()->locale('id');
                  $tglPinjam = $p->tanggal_pinjam ? \Illuminate\Support\Carbon::parse($p->tanggal_pinjam)->locale('id') : null;
                  $tglKembali = $p->tanggal_kembali ? \Illuminate\Support\Carbon::parse($p->tanggal_kembali)->locale('id') : null;
                  $durasi = ($tglPinjam && $tglKembali) ? max(1, $tglPinjam->copy()->startOfDay()->diffInDays($tglKembali->copy()->startOfDay())) : null;

                  $map = [
                    'pending'      => ['Pengajuan',    'blue',   '#00288E', 'Mengajukan permohonan peminjaman'],
                    'disetujui'    => ['Disetujui',    'green',  '#00563A', 'Peminjaman disetujui untuk'],
                    'menunggu_pengambilan' => ['Menunggu Diambil', 'green', '#00563A', 'Peminjaman disetujui, menunggu pengambilan'],
                    'menunggu'     => ['Pengajuan',    'blue',   '#00288E', 'Mengajukan permohonan peminjaman'],
                    'menunggu_approval' => ['Pengajuan', 'blue',  '#00288E', 'Mengajukan permohonan peminjaman'],
                    'sudah_diambil' => ['Dipinjam',    'green',  '#00563A', 'Sedang dipinjam:'],
                    'menunggu_pengembalian' => ['Pengembalian', 'indigo', '#00288E', 'Mengajukan pengembalian'],
                    'sudah_dikembalikan' => ['Dikembalikan', 'teal', '#006874', 'Telah dikembalikan:'],
                    'dipinjam'     => ['Dipinjam',     'green',  '#00563A', 'Sedang dipinjam:'],
                    'pengembalian' => ['Pengembalian', 'indigo', '#00288E', 'Mengajukan pengembalian'],
                    'dikembalikan' => ['Dikembalikan', 'teal',   '#006874', 'Telah dikembalikan:'],
                    'selesai'      => ['Selesai',      'teal',   '#006874', 'Peminjaman selesai:'],
                    'terlambat'    => ['Terlambat',    'amber',  '#9D4300', 'Terlambat mengembalikan'],
                    'ditolak'      => ['Penolakan',    'red',    '#BA1A1A', 'Pengajuan ditolak untuk'],
                  ];
                  [$lblStatus, $warna, $dot, $verba] = $map[$status] ?? [ucfirst($status ?: 'Tidak diketahui'), 'indigo', '#00288E', 'Aktivitas peminjaman'];
                @endphp
                <tr>
                  <td class="c-waktu" data-label="Waktu">
                    <span class="mono">{{ $tglBuat?->translatedFormat('d M Y') ?? '-' }}</span>
                    <span class="mono mono--sub">{{ $tglBuat?->format('H:i') ?? '' }} WIB</span>
                  </td>
                  <td class="c-kategori" data-label="Status">
                    <span class="badge badge--{{ $warna }}"><svg width="6" height="6" viewBox="0 0 6 6" aria-hidden="true"><rect width="6" height="6" rx="3" fill="{{ $dot }}"/></svg>{{ $lblStatus }}</span>
                  </td>
                  <td class="c-user" data-label="Peminjam">
                    <div class="user__name">{{ $peminjam->nama ?? 'Pengguna dihapus' }}</div>
                    <div class="user__role">{{ $peminjam?->nim ? 'Mahasiswa (NIM: ' . $peminjam->nim . ')' : 'Pengguna' }}</div>
                  </td>
                  <td class="c-desc" data-label="Deskripsi">
                    <p class="desc">{{ $verba }} <span class="hl">{{ $namaAlat }}</span>@if($namaUkm) dari <strong>{{ $namaUkm }}</strong>@endif</p>
                    <div class="meta">
                      @if($tglPinjam)
                        <span class="meta__item">Pinjam: {{ $tglPinjam->translatedFormat('d M Y') }}</span>
                      @endif
                      @if($tglKembali)
                        <span class="meta__dot">&bull;</span>
                        <span class="meta__item">Kembali: {{ $tglKembali->translatedFormat('d M Y') }}@if($durasi) ({{ $durasi }} hari)@endif</span>
                      @endif
                      @if($kategori)
                        <span class="meta__dot">&bull;</span>
                        <span class="meta__item">Kategori: {{ $kategori }}</span>
                      @endif
                    </div>
                    @if($status === 'ditolak' && $alasan)
                      <div class="alert-reason"><span>Alasan Penolakan: {{ $alasan }}</span></div>
                    @endif
                  </td>
                  <td class="c-id" data-label="ID">
                    <span class="tag mono">{{ $kodeId }}</span>
                  </td>
                  <td class="c-aksi">
                    <button type="button" class="btn-detail js-detail"
                      data-id="{{ $kodeId }}"
                      data-status="{{ $lblStatus }}"
                      data-warna="{{ $warna }}"
                      data-peminjam="{{ $peminjam->nama ?? '-' }}"
                      data-nim="{{ $peminjam->nim ?? '-' }}"
                      data-alat="{{ $namaAlat }}"
                      data-kode="{{ $alat->kode_aset ?? '-' }}"
                      data-ukm="{{ $namaUkm ?? '-' }}"
                      data-kategori="{{ $kategori ?? '-' }}"
                      data-diajukan="{{ $tglBuat?->translatedFormat('d F Y, H:i') ?? '-' }}"
                      data-pinjam="{{ $tglPinjam?->translatedFormat('d F Y, H:i') ?? '-' }}"
                      data-kembali="{{ $tglKembali?->translatedFormat('d F Y, H:i') ?? 'Belum dikembalikan' }}"
                      data-alasan="{{ $status === 'ditolak' ? ($alasan ?? '-') : '' }}">
                      Detail &rsaquo;
                    </button>
                  </td>
                </tr>
              @empty
                <tr class="row-empty">
                  <td colspan="6">
                    <div class="empty">
                      <div class="empty__title">Belum ada riwayat peminjaman</div>
                      <div class="empty__text">Tidak ada data yang cocok dengan pencarian atau filter yang dipilih.</div>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Footer & paginasi -->
        <div class="table-footer">
          <p class="table-footer__info">Menampilkan {{ $riwayat->firstItem() ?? 0 }} - {{ $riwayat->lastItem() ?? 0 }} dari {{ number_format($riwayat->total(), 0, ',', '.') }} peminjaman</p>
          @if($riwayat->hasPages())
            <nav class="pagination" aria-label="Paginasi">
              @if($riwayat->onFirstPage())
                <button type="button" class="page-btn page-btn--icon" disabled aria-label="Sebelumnya">&lsaquo;</button>
              @else
                <a class="page-btn page-btn--icon" href="{{ $riwayat->previousPageUrl() }}" aria-label="Sebelumnya">&lsaquo;</a>
              @endif

              @foreach($riwayat->linkCollection()->slice(1, -1) as $link)
                @if($link['url'] === null)
                  <span class="page-dots">…</span>
                @elseif($link['active'])
                  <span class="page-btn page-btn--active" aria-current="page">{{ $link['label'] }}</span>
                @else
                  <a class="page-btn" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                @endif
              @endforeach

              @if($riwayat->hasMorePages())
                <a class="page-btn page-btn--icon" href="{{ $riwayat->nextPageUrl() }}" aria-label="Berikutnya">&rsaquo;</a>
              @else
                <button type="button" class="page-btn page-btn--icon" disabled aria-label="Berikutnya">&rsaquo;</button>
              @endif
            </nav>
          @endif
        </div>
      </section>

    </main>
  </div>

  <!-- Modal detail -->
  <dialog class="modal" id="detailModal" aria-labelledby="modalTitle">
    <div class="modal__head">
      <div>
        <h2 class="modal__title" id="modalTitle">Detail Peminjaman</h2>
        <span class="tag mono" id="mId"></span>
      </div>
      <button type="button" class="modal__close" id="modalClose" aria-label="Tutup">&times;</button>
    </div>
    <div class="modal__body">
      <div class="modal__status"><span class="badge" id="mStatus"></span></div>
      <dl class="detail">
        <div><dt>Peminjam</dt><dd id="mPeminjam"></dd></div>
        <div><dt>NIM</dt><dd id="mNim"></dd></div>
        <div><dt>Alat</dt><dd id="mAlat"></dd></div>
        <div><dt>Kode Aset</dt><dd id="mKode"></dd></div>
        <div><dt>UKM</dt><dd id="mUkm"></dd></div>
        <div><dt>Kategori</dt><dd id="mKategori"></dd></div>
        <div><dt>Diajukan</dt><dd id="mDiajukan"></dd></div>
        <div><dt>Tanggal Pinjam</dt><dd id="mPinjam"></dd></div>
        <div class="detail__wide"><dt>Tanggal Kembali</dt><dd id="mKembali"></dd></div>
      </dl>
      <div class="alert-reason" id="mAlasanWrap" hidden><span>Alasan Penolakan: <span id="mAlasan"></span></span></div>
    </div>
  </dialog>

  <script>
    (function () {
      'use strict';

      var body = document.body;

      function setSidebar(open) {
        body.classList.toggle('sidebar-open', open);
        document.querySelectorAll('.topbar__toggle').forEach(function (btn) {
          btn.setAttribute('aria-expanded', String(open));
        });
      }

      document.querySelectorAll('[data-sidebar-toggle]').forEach(function (el) {
        el.addEventListener('click', function () {
          setSidebar(!body.classList.contains('sidebar-open'));
        });
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setSidebar(false);
      });

      window.matchMedia('(min-width: 1024px)').addEventListener('change', function (e) {
        if (e.matches) setSidebar(false);
      });

      // ----- Submenu (Master Data) -----
      document.querySelectorAll('[data-submenu-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var group = btn.closest('.nav__group');
          var open = group.classList.toggle('is-open');
          btn.setAttribute('aria-expanded', String(open));
        });
      });
    })();

    // Modal detail peminjaman
    (function () {
      var modal = document.getElementById('detailModal');
      var set = function (id, v) { document.getElementById(id).textContent = v; };

      document.querySelectorAll('.js-detail').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var d = btn.dataset;
          set('mId', d.id); set('mPeminjam', d.peminjam); set('mNim', d.nim);
          set('mAlat', d.alat); set('mKode', d.kode); set('mUkm', d.ukm);
          set('mKategori', d.kategori); set('mDiajukan', d.diajukan);
          set('mPinjam', d.pinjam); set('mKembali', d.kembali);
          var s = document.getElementById('mStatus');
          s.textContent = d.status; s.className = 'badge badge--' + d.warna;
          var wrap = document.getElementById('mAlasanWrap');
          wrap.hidden = !d.alasan; set('mAlasan', d.alasan);
          modal.showModal();
        });
      });
      document.getElementById('modalClose').addEventListener('click', function () { modal.close(); });
      modal.addEventListener('click', function (e) { if (e.target === modal) modal.close(); });
    })();
  </script>
</body>
</html>
