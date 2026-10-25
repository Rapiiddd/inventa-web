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

// Pencarian langsung pada tabel
(function () {
  var input = document.getElementById('search');
  var rows = document.querySelectorAll('#ukm-table tbody tr');
  var empty = document.getElementById('empty');
  input.addEventListener('input', function () {
    var q = input.value.trim().toLowerCase(), shown = 0;
    rows.forEach(function (r) {
      var hit = r.querySelector('.ukm__name').textContent.toLowerCase().indexOf(q) !== -1;
      r.hidden = !hit;
      if (hit) shown++;
    });
    empty.hidden = shown !== 0;
  });
  // Tutup drawer saat menu diklik / tombol Esc
  var toggle = document.getElementById('nav-toggle');
  document.querySelectorAll('.sidebar a').forEach(function (a) {
    a.addEventListener('click', function () { toggle.checked = false; });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') toggle.checked = false;
  });
})();