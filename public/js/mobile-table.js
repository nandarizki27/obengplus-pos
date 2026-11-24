/* Tabel jadi kartu di layar HP: beri data-label pada tiap sel dari header kolom. */
(function () {
  'use strict';
  function label(table) {
    if (table.classList.contains('no-stack')) return;
    var ths = table.querySelectorAll('thead th');
    if (ths.length < 4) return;
    table.classList.add('ob-stack');
    var names = Array.prototype.map.call(ths, function (th) { return th.textContent.trim(); });
    table.querySelectorAll('tbody tr').forEach(function (tr) {
      var tds = tr.children;
      if (tds.length === 1 && tds[0].colSpan > 1) { tr.classList.add('ob-stack-empty'); return; }
      Array.prototype.forEach.call(tds, function (td, i) {
        if (td.tagName === 'TD' && !td.hasAttribute('data-label')) td.setAttribute('data-label', names[i] || '');
      });
    });
  }
  function run() {
    document.querySelectorAll('table').forEach(function (t) {
      label(t);
      var tb = t.tBodies[0];
      if (tb && !t._obObs) {
        t._obObs = new MutationObserver(function () { label(t); });
        t._obObs.observe(tb, { childList: true });
      }
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
})();
