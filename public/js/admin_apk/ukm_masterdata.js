// ----- Sidebar (drawer di tablet/mobile) -----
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

// SweetAlert2 konfirmasi toggle status UKM
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.status-toggle-input').forEach(function (checkbox) {
    checkbox.addEventListener('change', function (e) {
      var currentCheckbox = this;
      var ukmId = currentCheckbox.dataset.adminId;
      var ukmName = currentCheckbox.dataset.adminName;
      var willDeactivate = !currentCheckbox.checked;

      var title = willDeactivate ? 'Nonaktifkan UKM?' : 'Aktifkan UKM?';
      var text = willDeactivate
        ? 'Apakah Anda yakin ingin menonaktifkan ' + ukmName + '?'
        : 'Apakah Anda yakin ingin mengaktifkan kembali ' + ukmName + '?';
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
            document.getElementById('status-form-' + ukmId).submit();
          } else {
            // Bila Batal, kembalikan posisi switch semula
            currentCheckbox.checked = !currentCheckbox.checked;
          }
        });
      } else {
        if (confirm(text)) {
          document.getElementById('status-form-' + ukmId).submit();
        } else {
          currentCheckbox.checked = !currentCheckbox.checked;
        }
      }
    });
  });
});
