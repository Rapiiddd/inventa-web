(function () {
    'use strict';

    var DESKTOP = window.matchMedia('(min-width: 1024px)');

    /* ---------- Sidebar (mobile off-canvas) ---------- */
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebarOverlay');
    var toggleBtn = document.getElementById('sidebarToggle');

    if (sidebar && toggleBtn) {
        function setSidebar(open) {
            sidebar.classList.toggle('is-open', open);
            if (overlay) overlay.hidden = !open;
            document.body.classList.toggle('no-scroll', open);
            toggleBtn.setAttribute('aria-expanded', String(open));
        }

        toggleBtn.addEventListener('click', function () {
            setSidebar(!sidebar.classList.contains('is-open'));
        });
        if (overlay) {
            overlay.addEventListener('click', function () { setSidebar(false); });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setSidebar(false);
        });
        // Reset saat berpindah ke layar desktop
        DESKTOP.addEventListener('change', function (e) { if (e.matches) setSidebar(false); });
    }

    /* ---------- Submenu Master Data ---------- */
    var masterGroup = document.getElementById('masterGroup');
    var masterToggle = document.getElementById('masterToggle');

    if (masterGroup && masterToggle) {
        masterToggle.addEventListener('click', function () {
            var open = masterGroup.classList.toggle('is-open');
            masterToggle.setAttribute('aria-expanded', String(open));
        });
    }

    /* ---------- Toggle visibilitas password ---------- */
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.togglePassword);
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.classList.toggle('is-visible', show);
            btn.setAttribute('aria-label',
                (show ? 'Sembunyikan ' : 'Tampilkan ') + 'password');
        });
    });

    /* ---------- Validasi konfirmasi password ---------- */
    var form = document.getElementById('adminUkmForm');
    var pass = document.getElementById('password');
    var confirmPass = document.getElementById('password_confirmation');
    var errorEl = document.getElementById('passwordError');
    var btnSubmit = document.getElementById('btnSubmit');

    function checkMatch() {
        if (!confirmPass || !pass || !errorEl) return true;
        var mismatch = confirmPass.value !== '' && pass.value !== confirmPass.value;
        errorEl.hidden = !mismatch;
        confirmPass.classList.toggle('is-invalid', mismatch);
        return !mismatch;
    }

    if (pass) pass.addEventListener('input', checkMatch);
    if (confirmPass) confirmPass.addEventListener('input', checkMatch);

    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            if (!checkMatch() || !form.checkValidity()) {
                form.reportValidity();
                return;
            }

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Konfirmasi Simpan',
                    text: 'Apakah data akun mahasiswa sudah sesuai?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#009951',
                    cancelButtonColor: '#757684',
                    confirmButtonText: 'Ya, Simpan',
                    cancelButtonText: 'Batal'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        if (btnSubmit) {
                            btnSubmit.disabled = true;
                            btnSubmit.style.opacity = '0.7';
                            btnSubmit.style.cursor = 'not-allowed';
                        }
                        form.submit();
                    }
                });
            } else {
                if (confirm('Simpan data akun mahasiswa?')) {
                    if (btnSubmit) btnSubmit.disabled = true;
                    form.submit();
                }
            }
        });
    }
})();
