/* Nota Rahayu Gemilang Sejahtera: dibuat sebagai PDF (jsPDF) meniru nota kertas toko, ukuran A5. */
(function () {
  'use strict';
  var ROWS = 16, M = 8, W = 148, H_FULL = 210, SIGN_H = 21;
  var X = { qty: M, name: 20, price: 84, amt: 110, end: W - M };

  function money(n) { return Math.round(Number(n) || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
  function loadLogo(url) {
    return new Promise(function (res) {
      if (!url) return res(null);
      fetch(url, { cache: 'no-cache' }).then(function (r) { if (!r.ok) throw 0; return r.blob(); }).then(function (b) {
        var fr = new FileReader();
        fr.onload = function () {
          var img = new Image();
          img.onload = function () { res({ data: fr.result, w: img.width, h: img.height, type: /png/i.test(b.type) ? 'PNG' : 'JPEG' }); };
          img.onerror = function () { res(null); };
          img.src = fr.result;
        };
        fr.readAsDataURL(b);
      }).catch(function () { res(null); });
    });
  }
  function fit(doc, text, maxW) {
    if (doc.getTextWidth(text) <= maxW) return text;
    while (text.length > 1 && doc.getTextWidth(text + '…') > maxW) text = text.slice(0, -1);
    return text + '…';
  }

  function page(doc, cfg, d, logo, items, last, pageNo, pages, sign) {
    var H = sign ? H_FULL : H_FULL - SIGN_H;
    var gray = 90, ink = 20;
    doc.setTextColor(ink); doc.setDrawColor(ink);

    // watermark logo
    if (logo && doc.GState) {
      var ww = 80, hh = ww * logo.h / logo.w;
      doc.saveGraphicsState(); doc.setGState(new doc.GState({ opacity: 0.08 }));
      doc.addImage(logo.data, logo.type, (W - ww) / 2, 62 + (90 - hh) / 2, ww, hh);
      doc.restoreGraphicsState();
    }

    // kop
    var tx = M;
    if (logo) { var lh = 16, lw = lh * logo.w / logo.h; doc.addImage(logo.data, logo.type, M, 7, lw, lh); tx = M + lw + 3; }
    doc.setFont('helvetica', 'bolditalic'); var fs = 17; doc.setFontSize(fs);
    while (doc.getTextWidth(cfg.name) > 92 - (tx - M) && fs > 9) { fs -= 0.5; doc.setFontSize(fs); }
    doc.text(cfg.name, tx, 15);
    doc.setFont('helvetica', 'bold'); doc.setFontSize(6.3);
    doc.text(cfg.address, tx, 20, { maxWidth: 92 - (tx - M) });
    doc.setFont('helvetica', 'normal'); doc.setFontSize(7.2);
    doc.text(['Telp/WA ' + cfg.phone, cfg.email ? 'Email ' + cfg.email : '', cfg.instagram ? 'IG ' + cfg.instagram : ''].filter(Boolean).join('    '), M, 27);

    // nomor nota
    // nomor invoice (mis. INV-20261201104129-KTD7), font mengecil otomatis agar muat
    var nw = 70;
    doc.setLineWidth(0.6); doc.roundedRect(M, 30, nw, 8, 4, 4);
    doc.setFont('helvetica', 'bold'); var nf = 11; doc.setFontSize(nf);
    while (doc.getTextWidth(d.no) > nw - 8 && nf > 6) { nf -= 0.5; doc.setFontSize(nf); }
    doc.text(d.no, M + nw / 2, 35.4, { align: 'center' });

    // kanan: tanggal / kepada / hp
    doc.setFontSize(7.5); doc.setLineWidth(0.25);
    var lx = 104, vx = 117;
    [['Tanggal', d.date, 14], ['Kepada', d.customer, 21], ['', '', 28], ['HP', d.phone, 35]].forEach(function (r) {
      if (r[0]) { doc.setFont('helvetica', 'bold'); doc.text(r[0] + ' :', lx - (r[0] === 'HP' ? 0 : 0), r[2] - 0.8); }
      doc.setDrawColor(gray); doc.line(vx + 4, r[2], W - M + 2, r[2]); doc.setDrawColor(ink);
      doc.setFont('helvetica', 'normal'); if (r[1]) doc.text(fit(doc, r[1], W - M - vx - 2), vx + 5, r[2] - 0.8);
    });

    // tabel
    var top = 43, hdr = 8, rh = 6.4, bottom = top + hdr + ROWS * rh;
    doc.setLineWidth(0.5); doc.rect(M, top, W - 2 * M, hdr + ROWS * rh);
    doc.setLineWidth(0.4);
    [X.name, X.price, X.amt].forEach(function (x) { doc.line(x, top, x, bottom); });
    doc.line(M, top + hdr, W - M, top + hdr);
    doc.setFont('helvetica', 'bold'); doc.setFontSize(10);
    doc.text('QTY', (X.qty + X.name) / 2, top + 5.6, { align: 'center' });
    doc.text('NAMA BARANG', (X.name + X.price) / 2, top + 5.6, { align: 'center' });
    doc.text('HARGA', (X.price + X.amt) / 2, top + 5.6, { align: 'center' });
    doc.text('JUMLAH', (X.amt + X.end) / 2, top + 5.6, { align: 'center' });

    doc.setLineWidth(0.2); doc.setFontSize(8);
    for (var i = 0; i < ROWS; i++) {
      var y = top + hdr + i * rh;
      if (i > 0) doc.line(M, y, W - M, y);
      var it = items[i]; if (!it) continue;
      doc.setFont('helvetica', 'normal');
      doc.text(String(it.q), (X.qty + X.name) / 2, y + 4.4, { align: 'center' });
      doc.text(fit(doc, it.n, X.price - X.name - 3), X.name + 1.5, y + 4.4);
      doc.text(money(it.p), X.amt - 1.5, y + 4.4, { align: 'right' });
      doc.text(money(it.s), X.end - 1.5, y + 4.4, { align: 'right' });
    }

    // diskon & total
    var bh = 6.2;
    doc.setLineWidth(0.5);
    doc.rect(X.amt, bottom, X.end - X.amt, bh); doc.rect(X.amt, bottom + bh, X.end - X.amt, bh);
    doc.setFont('helvetica', 'bold'); doc.setFontSize(9.5);
    doc.text('DISCOUNT', X.amt - 2, bottom + 4.5, { align: 'right' });
    doc.text('TOTAL RP.', X.amt - 2, bottom + bh + 4.5, { align: 'right' });
    if (last) {
      doc.setFontSize(8.5);
      if (d.discount > 0) doc.text(money(d.discount), X.end - 1.5, bottom + 4.4, { align: 'right' });
      doc.setFontSize(9.5); doc.text(money(d.total), X.end - 1.5, bottom + bh + 4.5, { align: 'right' });
    } else {
      doc.setFont('helvetica', 'italic'); doc.setFontSize(7);
      doc.text('bersambung (' + pageNo + '/' + pages + ')', X.end - 1.5, bottom + bh + 4.4, { align: 'right' });
    }

    // peringatan
    doc.setFillColor(35, 35, 35); doc.roundedRect(M, bottom + 1.5, 76, 9, 2.5, 2.5, 'F');
    doc.setTextColor(255); doc.setFont('helvetica', 'bold'); doc.setFontSize(5.6);
    doc.text(doc.splitTextToSize(cfg.notice, 68), M + 38, bottom + 5.4, { align: 'center', lineHeightFactor: 1.25 });
    doc.setTextColor(ink);

    // tanda tangan (hanya untuk cetak kertas)
    if (sign) {
    var sy = bottom + bh * 2 + 6;
    doc.setFont('helvetica', 'bold'); doc.setFontSize(8.5);
    doc.text('Tanda Terima,', M, sy); doc.text('Hormat Kami,', 62, sy);
    doc.setFont('helvetica', 'normal'); doc.setFontSize(8);
    doc.text('(', M, sy + 15); doc.text(')', M + 38, sy + 15); doc.line(M + 3, sy + 15, M + 36, sy + 15);
    doc.text('(', 62, sy + 15); doc.text(')', 62 + 38, sy + 15); doc.line(62 + 3, sy + 15, 62 + 36, sy + 15);
    }

    // rekening & footer
    var by = H - 17, bw = (W - 2 * M - 12) / 2;
    doc.setLineWidth(0.3); doc.setFont('helvetica', 'bold'); doc.setFontSize(6.6);
    cfg.banks.slice(0, 2).forEach(function (b, k) {
      var x = M + 6 + k * bw; doc.rect(x, by, bw, 5.5);
      doc.text(b, x + bw / 2, by + 3.7, { align: 'center', maxWidth: bw - 2 });
    });
    doc.setFillColor(55, 55, 55); doc.rect(M + 6, by + 5.5, bw * 2, 6.5, 'F');
    doc.setTextColor(255); doc.setFont('helvetica', 'bolditalic'); doc.setFontSize(11);
    doc.text(cfg.footer, W / 2, by + 10.2, { align: 'center' });
    doc.setTextColor(ink);
  }

  function build(cfg, d, sign) {
    return loadLogo(cfg.logo).then(function (logo) {
      var J = window.jspdf.jsPDF;
      var H = sign ? H_FULL : H_FULL - SIGN_H;
      var doc = new J({ unit: 'mm', format: [W, H], orientation: 'portrait' });
      var pages = Math.max(1, Math.ceil(d.items.length / ROWS));
      for (var p = 0; p < pages; p++) {
        if (p > 0) doc.addPage([W, H]);
        page(doc, cfg, d, logo, d.items.slice(p * ROWS, (p + 1) * ROWS), p === pages - 1, p + 1, pages, sign);
      }
      return doc;
    });
  }

  function phoneWa(raw) {
    var n = String(raw || '').replace(/\D/g, '');
    if (!n) return '';
    if (n.indexOf('0') === 0) n = '62' + n.slice(1);
    else if (n.indexOf('8') === 0) n = '62' + n;
    return n;
  }
  function toast(msg) {
    var t = document.createElement('div'); t.textContent = msg;
    t.style.cssText = 'position:fixed;left:50%;bottom:24px;transform:translateX(-50%);background:#1f2328;color:#fff;padding:.6rem 1rem;border-radius:8px;z-index:99999;font-size:14px;max-width:90%;text-align:center';
    document.body.appendChild(t); setTimeout(function () { t.remove(); }, 4500);
  }

  function init() {
    var holder = document.getElementById('notaData'); if (!holder) return;
    var cfg = JSON.parse(holder.dataset.config), d = JSON.parse(holder.dataset.sale);
    var fname = 'Nota-' + d.no + '.pdf';
    function busy(btn, on) { if (btn) { btn.disabled = on; btn.classList.toggle('disabled', on); } }

    document.querySelectorAll('[data-nota]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var act = btn.dataset.nota, w = null;
        if (act === 'print') w = window.open('', '_blank');
        busy(btn, true);
        build(cfg, d, act === 'print').then(function (doc) {
          if (act === 'download') { doc.save(fname); return; }
          if (act === 'print') {
            var url = doc.output('bloburl');
            if (w) w.location.href = url; else window.location.href = url;
            return;
          }
          // WhatsApp
          var blob = doc.output('blob'), file = new File([blob], fname, { type: 'application/pdf' });
          var text = 'Terima kasih telah berbelanja di ' + cfg.name + '. Berikut nota ' + d.no + ' (total Rp ' + money(d.total) + ').';
          if (navigator.canShare && navigator.canShare({ files: [file] })) {
            return navigator.share({ files: [file], text: text, title: fname }).catch(function (e) { if (e && e.name !== 'AbortError') throw e; });
          }
          doc.save(fname);
          var to = phoneWa(d.phone);
          window.open('https://wa.me/' + to + '?text=' + encodeURIComponent(text), '_blank');
          toast('PDF terunduh. Lampirkan file ' + fname + ' di chat WhatsApp yang terbuka.');
        }).catch(function (e) { toast('Gagal membuat nota: ' + (e && e.message ? e.message : e)); })
          .then(function () { busy(btn, false); });
      });
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
