(function () {
    'use strict';

    var body = document.body;

    // ----- Sidebar (drawer di tablet/mobile) -----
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

    // Tutup drawer otomatis saat layar dibesarkan ke desktop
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

    // ----- SweetAlert2 Aksi Tabel Mahasiswa -----
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Toggle Status Aktif / Nonaktif
        document.querySelectorAll('.status-toggle-input').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                var currentCheckbox = this;
                var mhsId = currentCheckbox.dataset.mhsId;
                var mhsName = currentCheckbox.dataset.mhsName;
                var willDeactivate = !currentCheckbox.checked;

                var title = willDeactivate ? 'Nonaktifkan Akun?' : 'Aktifkan Akun?';
                var text = willDeactivate
                    ? 'Akun ' + mhsName + ' tidak akan dapat login ke sistem.'
                    : 'Akun ' + mhsName + ' akan diaktifkan kembali dan dapat login ke sistem.';
                var confirmButtonText = willDeactivate ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan';
                var confirmButtonColor = willDeactivate ? '#ba1a1a' : '#1e40af';
                var revertState = willDeactivate; // jika batal nonaktifkan -> kembalikan ke true; jika batal aktifkan -> kembalikan ke false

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
                            document.getElementById('status-form-' + mhsId).submit();
                        } else {
                            // Kembalikan posisi toggle switch ke kondisi semula
                            currentCheckbox.checked = revertState;
                        }
                    });
                } else {
                    if (confirm(text)) {
                        document.getElementById('status-form-' + mhsId).submit();
                    } else {
                        currentCheckbox.checked = revertState;
                    }
                }
            });
        });

        // 2. Reset Password
        document.querySelectorAll('.btn-reset-password').forEach(function (button) {
            button.addEventListener('click', function () {
                var mhsId = this.dataset.mhsId;
                var mhsName = this.dataset.mhsName;

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Reset Kata Sandi?',
                        text: 'Kata sandi baru akan dibuat dan dikirim langsung ke email ' + mhsName + '.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#1e40af',
                        cancelButtonColor: '#757684',
                        confirmButtonText: 'Ya, Reset Password',
                        cancelButtonText: 'Batal'
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            document.getElementById('reset-form-' + mhsId).submit();
                        }
                    });
                } else {
                    if (confirm('Reset kata sandi untuk ' + mhsName + '?')) {
                        document.getElementById('reset-form-' + mhsId).submit();
                    }
                }
            });
        });

        // 3. Hapus Akun (tampil = false)
        document.querySelectorAll('.btn-delete-mhs').forEach(function (button) {
            button.addEventListener('click', function () {
                var mhsId = this.dataset.mhsId;
                var mhsName = this.dataset.mhsName;

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hapus Akun Mahasiswa?',
                        text: 'Akun ' + mhsName + ' akan disembunyikan dari sistem dan tidak bisa login.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ba1a1a',
                        cancelButtonColor: '#757684',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal'
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            document.getElementById('delete-form-' + mhsId).submit();
                        }
                    });
                } else {
                    if (confirm('Hapus akun ' + mhsName + '?')) {
                        document.getElementById('delete-form-' + mhsId).submit();
                    }
                }
            });
        });
    });
})();
