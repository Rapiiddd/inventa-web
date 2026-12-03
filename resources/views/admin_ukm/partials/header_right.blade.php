@php
  $headerUser = auth()->user();
  $headerName = $authName ?? ($headerUser->nama ?? 'Admin UKM');
  $headerParts = explode(' ', trim($headerName));
  $headerInitials = $authInitials ?? strtoupper(substr($headerParts[0], 0, 1) . (isset($headerParts[1]) ? substr($headerParts[1], 0, 1) : ''));
  $headerUkm = $ukm ?? \App\Models\Ukm::where('admin_id', auth()->id())->first();
  $headerNotifList = \Illuminate\Support\Facades\DB::table('notifikasi')
      ->where('pengguna_id', auth()->id())
      ->orderByDesc('created_at')
      ->limit(10)
      ->get();
  $headerUnreadCount = \Illuminate\Support\Facades\DB::table('notifikasi')
      ->where('pengguna_id', auth()->id())
      ->where('dibaca', false)
      ->count();
@endphp

<div style="display:flex; align-items:center; gap:16px;">
  <div style="position:relative;">
    <button id="notifBellBtn" type="button" onclick="toggleNotifDropdown(event)" style="position:relative; width:36px; height:36px; border-radius:8px; background:#FFFFFF; border:1px solid var(--pa-border); display:grid; place-items:center; cursor:pointer; color:var(--pa-text-dark); transition:0.2s;">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
      </svg>
      @if ($headerUnreadCount > 0)
        <span id="notifBadge" style="position:absolute; top:-4px; right:-4px; background:#BA1A1A; color:#FFFFFF; font-size:10px; font-weight:700; min-width:16px; height:16px; border-radius:8px; display:grid; place-items:center; padding:0 4px;">{{ $headerUnreadCount }}</span>
      @endif
    </button>

    <div id="notifDropdownMenu" style="display:none; position:absolute; right:0; top:46px; width:340px; background:#FFFFFF; border:1px solid var(--pa-border); border-radius:8px; box-shadow:0 10px 25px rgba(0,0,0,0.12); z-index:1000; overflow:hidden;">
      <div style="padding:12px 16px; border-bottom:1px solid #F2F3FF; display:flex; justify-content:space-between; align-items:center; background:#FAF8FF;">
        <span style="font-size:13px; font-weight:700; color:var(--pa-text-dark);">Notifikasi</span>
        <span id="notifHeaderCount" style="font-size:11px; font-weight:600; color:var(--pa-primary);">{{ $headerUnreadCount }} belum dibaca</span>
      </div>
      <div style="max-height:360px; overflow-y:auto;">
        @forelse ($headerNotifList as $notif)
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
      <div style="font-size:13px; font-weight:600; color:var(--pa-text-dark);">{{ $headerName }}</div>
      <div style="font-size:12px; color:var(--pa-text-muted);">{{ $headerUkm->nama_ukm ?? 'Admin UKM' }}</div>
    </div>
    @php
      $headerAvatarUrl = $headerUser?->foto_profil_url
          ?? ((!empty($headerUkm?->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($headerUkm->logo))
              ? asset('storage/' . $headerUkm->logo)
              : null);
    @endphp
    @if ($headerAvatarUrl)
      <img src="{{ $headerAvatarUrl }}" alt="{{ $headerName }}" style="width:34px; height:34px; border-radius:10px; object-fit:cover; border:1px solid var(--pa-border);">
    @else
      <div style="width:32px; height:32px; background:var(--pa-primary); border-radius:12px; color:white; display:grid; place-items:center; font-weight:700; font-size:12px;">{{ $headerInitials }}</div>
    @endif
  </div>
</div>

<script>
  if (typeof window.toggleNotifDropdown !== 'function') {
    window.toggleNotifDropdown = function(e) {
      e.stopPropagation();
      const menu = document.getElementById('notifDropdownMenu');
      if (menu) {
        menu.style.display = (menu.style.display === 'none' || menu.style.display === '') ? 'block' : 'none';
      }
    };

    document.addEventListener('click', function(e) {
      const menu = document.getElementById('notifDropdownMenu');
      const btn = document.getElementById('notifBellBtn');
      if (menu && menu.style.display === 'block') {
        if (!menu.contains(e.target) && (!btn || !btn.contains(e.target))) {
          menu.style.display = 'none';
        }
      }
    });
  }

  if (typeof window.markNotifAsRead !== 'function') {
    window.markNotifAsRead = function(notifId, el, targetUrl = '') {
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
    };
  }
</script>
