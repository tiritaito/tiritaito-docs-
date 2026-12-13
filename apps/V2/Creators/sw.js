// Tiritaito for Creators — service worker (v2-12)
// Cambia VERSION en CADA versión nueva de la app: así los móviles ven el aviso «Actualizar».
const VERSION = 'v2-14';
const CACHE = 'tt-creators-' + VERSION;

self.addEventListener('install', () => {
  // No se llama a skipWaiting aquí: la versión nueva espera a que la persona pulse «Actualizar»
});

self.addEventListener('message', e => {
  if (e.data === 'SKIP_WAITING') self.skipWaiting();
});

self.addEventListener('activate', e => {
  e.waitUntil((async () => {
    const claves = await caches.keys();
    await Promise.all(claves.filter(k => k.startsWith('tt-creators-') && k !== CACHE).map(k => caches.delete(k)));
    await self.clients.claim();
  })());
});

// Red primero; si no hay conexión, la copia guardada. No toca la API (wp-json) ni peticiones que no sean GET.
self.addEventListener('fetch', e => {
  const req = e.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return;
  if (url.pathname.includes('/wp-json/')) return;
  e.respondWith((async () => {
    try {
      const res = await fetch(req);
      if (res && res.ok) {
        const copia = res.clone();
        caches.open(CACHE).then(c => c.put(req, copia)).catch(() => {});
      }
      return res;
    } catch (err) {
      const guardada = await caches.match(req);
      if (guardada) return guardada;
      throw err;
    }
  })());
});
