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
})();
