/* Obeng Plus: PWA, mode offline kasir, scan barcode & printer thermal Bluetooth.
   Aman dijalankan di browser biasa: fitur native otomatis nonaktif. */
(function () {
  'use strict';
  var cap = window.Capacitor;
  var isNative = !!(cap && cap.isNativePlatform && cap.isNativePlatform());
  var P = isNative ? cap.Plugins : {};

  // ---------- PWA ----------
  (function pwa() {
    var l = document.createElement('link');
    l.rel = 'manifest'; l.href = '/manifest.webmanifest';
    document.head.appendChild(l);
    if ('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === 'localhost')) {
      navigator.serviceWorker.register('/sw.js').catch(function () {});
    }
  })();

  function toast(msg) {
    var d = document.createElement('div');
    d.textContent = msg;
    d.style.cssText = 'position:fixed;left:50%;bottom:24px;transform:translateX(-50%);background:#1f2328;color:#fff;padding:.6rem 1rem;border-radius:8px;z-index:99999;font-size:14px;max-width:90%';
    document.body.appendChild(d);
    setTimeout(function () { d.remove(); }, 3500);
  }

  // ---------- Antrean transaksi offline ----------
  var QKEY = 'obp.offlineSales';
  function getQ() { try { return JSON.parse(localStorage.getItem(QKEY) || '[]'); } catch (e) { return []; } }
  function setQ(q) { try { localStorage.setItem(QKEY, JSON.stringify(q)); } catch (e) {} }

  function badge() {
    var n = getQ().length, el = document.getElementById('obpQueueBadge');
    if (!n) { if (el) el.remove(); return; }
    if (!el) {
      el = document.createElement('button');
      el.id = 'obpQueueBadge';
      el.style.cssText = 'position:fixed;right:16px;bottom:16px;z-index:99998;background:#b8893a;color:#fff;border:0;border-radius:999px;padding:.55rem 1rem;font-weight:600';
      el.onclick = syncQueue;
      document.body.appendChild(el);
    }
    el.textContent = n + ' transaksi belum terkirim — ketuk untuk kirim';
  }

  var syncing = false;
  function syncQueue() {
    if (syncing || !navigator.onLine) return;
    var q = getQ(); if (!q.length) return;
    syncing = true;
    var chain = Promise.resolve();
    q.forEach(function (item) {
      chain = chain.then(function () {
        return fetch(item.action.replace(/\/sales.*$/, '/sales/create'), { credentials: 'same-origin' })
          .then(function (r) { return r.text(); })
          .then(function (html) {
            var m = html.match(/name="csrf-token" content="([^"]+)"/);
            if (!m) throw new Error('sesi habis');
            var body = new URLSearchParams(item.data); body.set('_token', m[1]);
            return fetch(item.action, { method: 'POST', body: body, credentials: 'same-origin', redirect: 'manual' });
          })
          .then(function (r) {
            if (r.ok || r.type === 'opaqueredirect' || (r.status >= 300 && r.status < 400)) {
              setQ(getQ().filter(function (x) { return x.id !== item.id; }));
            }
          });
      });
    });
    chain.then(function () { toast('Transaksi offline terkirim.'); })
         .catch(function () { toast('Gagal mengirim. Pastikan masih login & online.'); })
         .then(function () { syncing = false; badge(); });
  }
  window.addEventListener('online', syncQueue);

  document.addEventListener('DOMContentLoaded', function () {
    badge();
    if (navigator.onLine) syncQueue();

    var form = document.getElementById('saleForm');
    if (form) {
      // fase capture: sebelum handler halaman, hanya bila offline
      form.addEventListener('submit', function (ev) {
        if (navigator.onLine) return;
        ev.preventDefault(); ev.stopImmediatePropagation();
        if (!form.querySelector('[name^="product_id"]')) { alert('Keranjang masih kosong.'); return; }
        var data = {}; new FormData(form).forEach(function (v, k) { if (k === '_token') return; data[k] = k === 'paid_amount' ? String(v).replace(/\D/g, '') : v; });
        var q = getQ(); q.push({ id: Date.now(), action: form.action, data: data }); setQ(q);
        toast('Offline: transaksi disimpan di HP dan dikirim otomatis saat online.');
        setTimeout(function () { location.reload(); }, 800);
      }, true);
    }


    // Tautan ganti server (hanya di aplikasi Android, halaman login)
    if (isNative && /\/login\/?$/.test(location.pathname)) {
      var a = document.createElement('a');
      a.href = 'https://localhost/index.html#ubah'; a.textContent = 'Ganti alamat server';
      a.style.cssText = 'display:block;text-align:center;margin:16px;font-size:13px;color:#b8893a';
      document.body.appendChild(a);
    }

    // ---------- Scan barcode (kamera) ----------
    var search = document.getElementById('searchProduct');
    if (isNative && search && P.BarcodeScanner) {
      var b = document.createElement('button');
      b.type = 'button'; b.className = 'btn btn-dark mb-3 w-100';
      b.innerHTML = '<i class="bi bi-upc-scan"></i> Scan Barcode';
      search.parentNode.insertBefore(b, search);
      b.addEventListener('click', function () {
        P.BarcodeScanner.requestPermissions().then(function () {
          return P.BarcodeScanner.scan();
        }).then(function (res) {
          var code = res.barcodes && res.barcodes[0] && res.barcodes[0].rawValue;
          if (!code) return;
          var row = Array.prototype.find.call(document.querySelectorAll('.product-row'), function (r) { return r.dataset.sku === code.toLowerCase(); });
          if (!row) { toast('Produk dengan kode ' + code + ' tidak ditemukan.'); return; }
          row.querySelector('.add-product').click();
          toast('Ditambahkan: ' + row.querySelector('strong').textContent);
        }).catch(function (e) { if (e && !/cancel/i.test(String(e.message || e))) toast('Scan gagal: ' + (e.message || e)); });
      });
    }

    // ---------- Printer thermal Bluetooth ----------
    var printBtn = document.querySelector('button[onclick*="window.print"]');
    if (isNative && printBtn && P.BluetoothLe) {
      var pb = document.createElement('button');
      pb.type = 'button'; pb.className = 'btn btn-dark ms-1';
      pb.innerHTML = '<i class="bi bi-bluetooth"></i> Cetak Bluetooth';
      printBtn.parentNode.insertBefore(pb, printBtn.nextSibling);
      pb.addEventListener('click', function () { printBluetooth(pb); });
    }
  });

  // ---------- ESC/POS ----------
  var W = 32; // lebar karakter kertas 58mm
  function line(l, r) { r = r || ''; var sp = Math.max(1, W - l.length - r.length); return (l + ' '.repeat(sp) + r).slice(0, Math.max(W, l.length + r.length + 1)) + '\n'; }
  function buildReceipt() {
    var t = function (s) { return (s || '').replace(/\s+/g, ' ').trim(); };
    var out = '\x1b\x40\x1b\x61\x01\x1b\x45\x01OBENGPLUS\n\x1b\x45\x00Struk Penjualan\n\x1b\x61\x00' + '-'.repeat(W) + '\n';
    var inv = document.querySelector('.card-header strong');
    if (inv) out += t(inv.textContent) + '\n';
    document.querySelectorAll('.card-body .row.mb-3 p').forEach(function (p) { out += t(p.textContent) + '\n'; });
    out += '-'.repeat(W) + '\n';
    document.querySelectorAll('.card-body table tbody tr').forEach(function (tr) {
      var c = tr.querySelectorAll('td'); if (c.length < 5) return;
      out += t(c[1].textContent) + '\n';
      out += line('  ' + t(c[3].textContent) + ' x ' + t(c[2].textContent), t(c[4].textContent));
    });
    out += '-'.repeat(W) + '\n';
    document.querySelectorAll('.card-body .text-end h5').forEach(function (h) {
      var m = t(h.textContent).split(/:\s*/); out += line(m[0], m[1]);
    });
    return out + '\x1b\x61\x01\nTerima kasih\n\n\n\n';
  }
  function bytes(s) { return new Uint8Array(Array.prototype.map.call(s, function (c) { return c.charCodeAt(0) & 0xff; })); }

  // Service/characteristic umum printer thermal BLE
  var CANDIDATES = [
    ['000018f0-0000-1000-8000-00805f9b34fb', '00002af1-0000-1000-8000-00805f9b34fb'],
    ['e7810a71-73ae-499d-8c15-faa9aef0c3f2', 'bef8d6c9-9c21-4c9e-b632-bd58c1009f9f'],
    ['49535343-fe7d-4ae5-8fa9-9fafd205e455', '49535343-8841-43f4-a8d4-ecbe34729bb3']
  ];
  function printBluetooth(btn) {
    var BLE = P.BluetoothLe, saved = null;
    try { saved = JSON.parse(localStorage.getItem('obp.printer') || 'null'); } catch (e) {}
    btn.disabled = true;
    var dev, pair;
    BLE.initialize().then(function () {
      return saved ? { deviceId: saved.deviceId } : BLE.requestDevice({ optionalServices: CANDIDATES.map(function (c) { return c[0]; }) });
    }).then(function (d) {
      dev = d; return BLE.connect({ deviceId: dev.deviceId });
    }).then(function () { return BLE.getServices({ deviceId: dev.deviceId }); })
    .then(function (res) {
      var svcs = (res.services || []).map(function (s) { return s.uuid.toLowerCase(); });
      pair = CANDIDATES.filter(function (c) { return svcs.indexOf(c[0]) > -1; })[0];
      if (!pair) throw new Error('Printer tidak didukung (bukan BLE ESC/POS umum).');
      try { localStorage.setItem('obp.printer', JSON.stringify({ deviceId: dev.deviceId })); } catch (e) {}
      var data = bytes(buildReceipt()), chain = Promise.resolve();
      for (var i = 0; i < data.length; i += 100) {
        (function (chunk) {
          chain = chain.then(function () {
            return BLE.writeWithoutResponse({ deviceId: dev.deviceId, service: pair[0], characteristic: pair[1],
              value: Array.prototype.map.call(chunk, function (b) { return ('0' + b.toString(16)).slice(-2); }).join('') });
          });
        })(data.slice(i, i + 100));
      }
      return chain;
    }).then(function () { toast('Struk dikirim ke printer.'); return BLE.disconnect({ deviceId: dev.deviceId }); })
      .catch(function (e) {
        try { localStorage.removeItem('obp.printer'); } catch (x) {}
        toast('Gagal mencetak: ' + (e && e.message ? e.message : e));
      }).then(function () { btn.disabled = false; });
  }
})();
