// Toggle dropdown Master Data di sidebar
(function () {
  var group = document.querySelector('.nav__group');
  if (!group) return;
  var parent = group.querySelector('.nav__link--parent');
  if (!parent) return;

  // Buka secara default (halaman ini berada di dalam Master Data)
  group.classList.add('is-open');

  parent.addEventListener('click', function (e) {
    e.preventDefault();
    group.classList.toggle('is-open');
  });
})();

// Mobile drawer navigasi
(function () {
  var toggle = document.getElementById('nav-toggle');
  if (toggle) {
    document.querySelectorAll('.sidebar a').forEach(function (a) {
      a.addEventListener('click', function () { toggle.checked = false; });
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') toggle.checked = false;
    });
  }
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
