/* Tiritaito for Creators — service worker
   Subir SIEMPRE junto con la app. Cambiar VERSION en cada versión nueva de la app. */
const VERSION = 'v2-11';
const CACHE = 'tt-creators-' + VERSION;
const SHELL = ['./', 'manifest.json', 'icon-192.png', 'icon-512.png', 'apple-touch-icon.png'];

self.addEventListener('install', e => {
  // NO se hace skipWaiting aquí: la versión nueva espera a que la persona pulse «Actualizar»
  e.waitUntil(caches.open(CACHE).then(c => c.addAll(SHELL)));
});

self.addEventListener('activate', e => {
  e.waitUntil(
    caches.keys()
      .then(keys => Promise.all(keys.filter(k => k.startsWith('tt-creators-') && k !== CACHE).map(k => caches.delete(k))))
      .then(() => self.clients.claim())
  );
});

self.addEventListener('message', e => {
  if (e.data === 'SKIP_WAITING') self.skipWaiting();
});

self.addEventListener('fetch', e => {
  const req = e.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return;            // wp-json, YouTube, etc.: nunca se tocan
  if (url.pathname.endsWith('/sw.js')) return;                // el propio sw.js nunca desde caché
  // Red primero (siempre lo último); si no hay conexión, la copia guardada
  e.respondWith(
    fetch(req).then(res => {
      if (res.ok) { const copia = res.clone(); caches.open(CACHE).then(c => c.put(req, copia)); }
      return res;
    }).catch(() => caches.match(req).then(r => r || caches.match('./')))
  );
});
