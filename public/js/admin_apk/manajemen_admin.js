/* Menu geser (sidebar) untuk layar < 1024px dan dialog interaktif SweetAlert2 */
(function () {
  'use strict';

  var body = document.body;
  var sidebar = document.getElementById('sidebar');
  var openBtn = document.querySelector('[data-nav-open]');
  var desktop = window.matchMedia('(min-width: 1024px)');

  if (openBtn && sidebar) {
    function setOpen(open, restoreFocus) {
      body.classList.toggle('nav-open', open);
      sidebar.classList.toggle('is-open', open);
      openBtn.setAttribute('aria-expanded', String(open));
      if (open) {
        var first = sidebar.querySelector('a, button, summary');
        if (first) first.focus();
      } else if (restoreFocus) {
        openBtn.focus();
      }
    }

    openBtn.addEventListener('click', function () { setOpen(true); });

    document.querySelectorAll('[data-nav-close]').forEach(function (el) {
      el.addEventListener('click', function () { setOpen(false, true); });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && sidebar.classList.contains('is-open')) setOpen(false, true);
    });

    // Tutup menu setelah memilih tautan (mode layar kecil)
    sidebar.addEventListener('click', function (e) {
      if (e.target.closest('a') && !desktop.matches) setOpen(false);
    });

    // Reset state ketika layar melebar ke mode desktop
    desktop.addEventListener('change', function (e) {
      if (e.matches) setOpen(false);
    });
  }

  // ----- Submenu (Master Data) -----
  document.querySelectorAll('[data-submenu-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var group = btn.closest('.nav__group');
      if (group) {
        var open = group.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', String(open));
      }
    });
  });

  /* ---------------- SweetAlert2 Aksi Tabel ---------------- */
  document.addEventListener('DOMContentLoaded', function () {
    // 1. Toggle Status Aktif / Nonaktif
    document.querySelectorAll('.status-toggle-input').forEach(function (checkbox) {
      checkbox.addEventListener('change', function (e) {
        var currentCheckbox = this;
        var adminId = currentCheckbox.dataset.adminId;
        var adminName = currentCheckbox.dataset.adminName;
        var willDeactivate = !currentCheckbox.checked;

        var title = willDeactivate ? 'Nonaktifkan Akun?' : 'Aktifkan Akun?';
        var text = willDeactivate
          ? 'Akun ' + adminName + ' tidak akan dapat login ke sistem.'
          : 'Akun ' + adminName + ' akan diaktifkan kembali.';
        var confirmButtonText = willDeactivate ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan';
        var confirmButtonColor = willDeactivate ? '#ba1a1a' : '#1e40af';

        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: title,
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: confirmButtonColor,
            cancelButtonColor: '#757684',
            confirmButtonText: confirmButtonText,
            cancelButtonText: 'Batal'
          }).then(function (result) {
            if (result.isConfirmed) {
              document.getElementById('status-form-' + adminId).submit();
            } else {
              // Bila Batal, kembalikan posisi switch semula
              currentCheckbox.checked = !currentCheckbox.checked;
            }
          });
        } else {
          if (confirm(text)) {
            document.getElementById('status-form-' + adminId).submit();
          } else {
            currentCheckbox.checked = !currentCheckbox.checked;
          }
        }
      });
    });

    // 2. Reset Password
    document.querySelectorAll('.btn-reset-password').forEach(function (button) {
      button.addEventListener('click', function () {
        var adminId = this.dataset.adminId;
        var adminName = this.dataset.adminName;

        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: 'Reset Kata Sandi?',
            text: 'Kata sandi baru akan dibuat dan dikirim langsung ke email ' + adminName + '.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1e40af',
            cancelButtonColor: '#757684',
            confirmButtonText: 'Ya, Reset Password',
            cancelButtonText: 'Batal'
          }).then(function (result) {
            if (result.isConfirmed) {
              document.getElementById('reset-form-' + adminId).submit();
            }
          });
        } else {
          if (confirm('Reset kata sandi untuk ' + adminName + '?')) {
            document.getElementById('reset-form-' + adminId).submit();
          }
        }
      });
    });

    // 3. Hapus Akun
    document.querySelectorAll('.btn-delete-admin').forEach(function (button) {
      button.addEventListener('click', function () {
        var adminId = this.dataset.adminId;
        var adminName = this.dataset.adminName;

        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: 'Hapus Akun Admin UKM?',
            text: 'Akun ' + adminName + ' akan disembunyikan dari sistem dan tidak bisa login.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ba1a1a',
            cancelButtonColor: '#757684',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
          }).then(function (result) {
            if (result.isConfirmed) {
              document.getElementById('delete-form-' + adminId).submit();
            }
          });
        } else {
          if (confirm('Hapus akun ' + adminName + '?')) {
            document.getElementById('delete-form-' + adminId).submit();
          }
        }
      });
    });
  });
})();
