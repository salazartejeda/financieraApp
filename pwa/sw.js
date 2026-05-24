/* ============================================================
   PRINS Cobranza — Service Worker v4 PRODUCCIÓN
   Base URL: https://sapren.shop/appdemo/pwa/
   ============================================================ */
const CACHE_NAME = 'prins-prod-v1';

self.addEventListener('message', e => {
  if (e.data?.type === 'SKIP_WAITING') self.skipWaiting();
});

// ---- INSTALL: pre-cachear assets estáticos ----
self.addEventListener('install', e => {
  e.waitUntil(
    caches.open(CACHE_NAME).then(cache => {
      return cache.addAll([
        '/appdemo/pwa/',
        '/appdemo/pwa/index.html',
        '/appdemo/pwa/app.css',
        '/appdemo/pwa/app.js',
        '/appdemo/pwa/manifest.json',
        '/appdemo/pwa/icons/icon-512.png',
        '/appdemo/pwa/icons/icon-192.png'
      ]).then(() => {
        // Externos opcionales
        return cache.addAll([
          'https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,1,0&display=swap',
          'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js'
        ]).catch(() => {});
      });
    })
  );
  self.skipWaiting();
});

// ---- ACTIVATE: limpiar caches viejos ----
self.addEventListener('activate', e => {
  e.waitUntil(
    caches.keys().then(keys =>
      Promise.all(keys.filter(k => k !== CACHE_NAME).map(k => caches.delete(k)))
    )
  );
  self.clients.claim();
});

// ---- FETCH: estrategia por tipo de request ----
self.addEventListener('fetch', e => {
  const url = new URL(e.request.url);

  // API calls: Network-first, fallback a cache
  if (url.pathname.includes('/apimovil/')) {
    e.respondWith(networkFirstAPI(e.request));
    return;
  }

  // Archivos estáticos: Cache-first
  e.respondWith(cacheFirstStatic(e.request));
});

async function networkFirstAPI(request) {
  const cache = await caches.open(CACHE_NAME);
  try {
    const response = await fetch(request.clone());
    if (response.ok && request.method === 'GET') {
      cache.put(request, response.clone());
    }
    return response;
  } catch (err) {
    const cached = await cache.match(request);
    if (cached) return cached;
    return new Response(
      JSON.stringify({ estado: 0, offline: true, datos: 'Sin conexión' }),
      { headers: { 'Content-Type': 'application/json' } }
    );
  }
}

async function cacheFirstStatic(request) {
  const cached = await caches.match(request);
  if (cached) return cached;
  try {
    const response = await fetch(request);
    if (response.ok) {
      const cache = await caches.open(CACHE_NAME);
      cache.put(request, response.clone());
    }
    return response;
  } catch (err) {
    if (request.mode === 'navigate') {
      const fallback = await caches.match('/appdemo/pwa/index.html');
      if (fallback) return fallback;
    }
    return new Response('Sin conexión', { status: 503 });
  }
}
