/* Ketuk di mana saja pada kolom tanggal untuk membuka kalender. */
(function () {
  'use strict';
  document.addEventListener('click', function (e) {
    var el = e.target;
    if (el && el.matches && el.matches('input[type="date"], input[type="month"], input[type="datetime-local"]') && !el.readOnly && !el.disabled && typeof el.showPicker === 'function') {
      try { el.showPicker(); } catch (x) {}
    }
  });
})();
