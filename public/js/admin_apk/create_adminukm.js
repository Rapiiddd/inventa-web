(function () {
    'use strict';

    var DESKTOP = window.matchMedia('(min-width: 1024px)');

    /* ---------- Sidebar (mobile off-canvas) ---------- */
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebarOverlay');
    var toggleBtn = document.getElementById('sidebarToggle');

    function setSidebar(open) {
        sidebar.classList.toggle('is-open', open);
        overlay.hidden = !open;
        document.body.classList.toggle('no-scroll', open);
        toggleBtn.setAttribute('aria-expanded', String(open));
    }

    toggleBtn.addEventListener('click', function () {
        setSidebar(!sidebar.classList.contains('is-open'));
    });
    overlay.addEventListener('click', function () { setSidebar(false); });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setSidebar(false);
    });
    // Reset saat berpindah ke layar desktop
    DESKTOP.addEventListener('change', function (e) { if (e.matches) setSidebar(false); });

    /* ---------- Submenu Master Data ---------- */
    var masterGroup = document.getElementById('masterGroup');
    var masterToggle = document.getElementById('masterToggle');

    masterToggle.addEventListener('click', function () {
        var open = masterGroup.classList.toggle('is-open');
        masterToggle.setAttribute('aria-expanded', String(open));
    });

    /* ---------- Toggle visibilitas password ---------- */
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.togglePassword);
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

    function checkMatch() {
        var mismatch = confirmPass.value !== '' && pass.value !== confirmPass.value;
        errorEl.hidden = !mismatch;
        confirmPass.classList.toggle('is-invalid', mismatch);
        return !mismatch;
    }

    pass.addEventListener('input', checkMatch);
    confirmPass.addEventListener('input', checkMatch);

    form.addEventListener('submit', function (e) {
        if (!checkMatch() || !form.checkValidity()) {
            e.preventDefault();
            form.reportValidity();
        }
    });
})();