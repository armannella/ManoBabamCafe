const V = 'mb-v1';
const STATIC = `${V}-static`, IMG = `${V}-img`, PAGES = `${V}-pages`;
const PRECACHE = ['/offline.html', '/css/menu.css', '/css/menu-plus.css', '/js/order.js', '/js/pwa.js'];

self.addEventListener('install', e => {
  e.waitUntil(caches.open(STATIC).then(c => Promise.allSettled(PRECACHE.map(u => c.add(u)))).then(() => self.skipWaiting()));
});

self.addEventListener('activate', e => {
  e.waitUntil(caches.keys().then(ks => Promise.all(ks.filter(k => !k.startsWith(V)).map(k => caches.delete(k)))).then(() => self.clients.claim()));
});

async function trim(name, max) {
  const c = await caches.open(name), ks = await c.keys();
  if (ks.length > max) { await c.delete(ks[0]); trim(name, max); }
}

async function swr(req, cacheName, max) {
  const cache = await caches.open(cacheName);
  const hit = await cache.match(req);
  const net = fetch(req).then(r => { if (r.ok || r.type === 'opaque') { cache.put(req, r.clone()); if (max) trim(cacheName, max); } return r; }).catch(() => hit);
  return hit || net;
}

self.addEventListener('fetch', e => {
  const req = e.request, url = new URL(req.url);
  if (req.method !== 'GET') return;
  if (url.origin === location.origin && url.pathname.startsWith('/admin')) return; // پنل ادمین هرگز کش نشود

  if (req.mode === 'navigate') {
    e.respondWith(
      fetch(req).then(r => { const copy = r.clone(); caches.open(PAGES).then(c => c.put(req, copy)); trim(PAGES, 30); return r; })
        .catch(async () => (await caches.match(req)) || caches.match('/offline.html'))
    );
    return;
  }
  if (url.origin === location.origin && url.pathname.startsWith('/storage/')) return e.respondWith(swr(req, IMG, 80));
  if (url.origin === location.origin && /^\/(css|js|icons)\//.test(url.pathname)) return e.respondWith(swr(req, STATIC));
  if (url.hostname === 'cdn.jsdelivr.net') return e.respondWith(swr(req, STATIC));
});
