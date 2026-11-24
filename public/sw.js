/* Service worker Obeng Plus: cache aset statis + halaman kasir untuk mode offline. */
const VERSION = 'obp-v1';
const PAGES = 'obp-pages-' + VERSION;
const STATIC = 'obp-static-' + VERSION;

self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', e => {
  e.waitUntil(
    caches.keys().then(keys => Promise.all(
      keys.filter(k => !k.endsWith(VERSION)).map(k => caches.delete(k))
    )).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', e => {
  const req = e.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);
  if (url.origin !== location.origin) return;

  // Aset statis: cache-first
  if (/\.(css|js|woff2?|svg|png|jpg|jpeg|webp|ico)$/.test(url.pathname) || url.pathname.startsWith('/build/') || url.pathname.startsWith('/vendor/')) {
    e.respondWith(
      caches.match(req).then(hit => hit || fetch(req).then(res => {
        if (res.ok) { const copy = res.clone(); caches.open(STATIC).then(c => c.put(req, copy)); }
        return res;
      }))
    );
    return;
  }

  // Halaman: network-first, jatuh ke cache saat offline (hanya halaman kasir/penjualan)
  if (req.mode === 'navigate') {
    e.respondWith(
      fetch(req).then(res => {
        if (res.ok && /\/(admin|kasir)\/sales\/create$|\/kasir\/dashboard$/.test(url.pathname)) {
          const copy = res.clone(); caches.open(PAGES).then(c => c.put(req, copy));
        }
        return res;
      }).catch(() => caches.match(req).then(hit => hit || new Response(
        '<meta name="viewport" content="width=device-width"><body style="font-family:sans-serif;padding:2rem"><h2>Sedang offline</h2><p>Halaman ini belum tersimpan. Buka halaman Kasir sekali saat online agar bisa dipakai offline.</p>',
        { headers: { 'Content-Type': 'text/html; charset=utf-8' } }
      )))
    );
  }
});
