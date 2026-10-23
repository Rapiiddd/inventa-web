(function () {
    var app = document.getElementById('ukmApp');
    if (!app) return;

    var sidebar  = document.getElementById('ukmSidebar');
    var toggle   = app.querySelector('[data-ukm-nav-toggle]');
    var backdrop = app.querySelector('[data-ukm-nav-close]');
    var desktop  = window.matchMedia('(min-width: 1024px)');

    function setOpen(open) {
        app.classList.toggle('is-nav-open', open);
        document.documentElement.classList.toggle('ukm-no-scroll', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        if (open) {
            requestAnimationFrame(function () {
                var first = sidebar.querySelector('a');
                if (first) first.focus();
            });
        }
    }

    toggle.addEventListener('click', function () {
        setOpen(!app.classList.contains('is-nav-open'));
    });
    backdrop.addEventListener('click', function () { setOpen(false); });
    sidebar.addEventListener('click', function (e) {
        if (!desktop.matches && e.target.closest('a')) setOpen(false);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && app.classList.contains('is-nav-open')) {
            setOpen(false);
            toggle.focus();
        }
    });

    function onChange() { if (desktop.matches) setOpen(false); }
    if (desktop.addEventListener) desktop.addEventListener('change', onChange);
    else desktop.addListener(onChange);
})();