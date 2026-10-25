/* Menu geser (sidebar) untuk layar < 1024px */
(function () {
  var body = document.body;
  var sidebar = document.getElementById('sidebar');
  var openBtn = document.querySelector('[data-nav-open]');
  var desktop = window.matchMedia('(min-width: 1024px)');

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
})();