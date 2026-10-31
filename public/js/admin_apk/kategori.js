/* Dialog interaktif SweetAlert2 dan search debounce untuk Kategori Alat */
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // 1. Search submit dengan Enter / debounce input
    var searchInput = document.getElementById('searchKategori');
    var searchForm = document.getElementById('searchForm');
    var debounceTimer = null;

    if (searchInput && searchForm) {
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                searchForm.submit();
            }, 600);
        });

        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(debounceTimer);
                searchForm.submit();
            }
        });
    }

    // 2. Toggle Status Aktif / Nonaktif Kategori
    document.querySelectorAll('.kategori-toggle-input').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            var currentCheckbox = this;
            var kategoriId = currentCheckbox.dataset.kategoriId;
            var kategoriName = currentCheckbox.dataset.kategoriName;
            var unitCount = parseInt(currentCheckbox.dataset.unitCount || '0', 10);
            var willDeactivate = !currentCheckbox.checked;

            var title = willDeactivate ? 'Nonaktifkan Kategori?' : 'Aktifkan Kategori?';
            var text = willDeactivate
                ? (unitCount > 0
                    ? 'Kategori "' + kategoriName + '" akan dinonaktifkan. ' + unitCount + ' alat akan menjadi tanpa kategori.'
                    : 'Kategori "' + kategoriName + '" akan dinonaktifkan.')
                : 'Kategori "' + kategoriName + '" akan diaktifkan kembali.';

            var confirmButtonText = willDeactivate ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan';
            var confirmButtonColor = willDeactivate ? '#ba1a1a' : '#009951';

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
                        var form = document.getElementById('status-form-' + kategoriId);
                        if (form) form.submit();
                    } else {
                        // Batal -> kembalikan posisi switch semula
                        currentCheckbox.checked = !currentCheckbox.checked;
                    }
                });
            } else {
                if (confirm(text)) {
                    var form = document.getElementById('status-form-' + kategoriId);
                    if (form) form.submit();
                } else {
                    currentCheckbox.checked = !currentCheckbox.checked;
                }
            }
        });
    });
});

