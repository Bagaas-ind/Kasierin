const CACHE_NAME = 'kasierin-shell-v3';
const POS_CACHE = 'kasierin-pos-offline-v1';
const POS_SHELL_KEY = new Request(new URL('/__kasierin_pos_offline_shell__', self.location.origin));
const APP_SHELL = ['/offline.html', '/manifest.webmanifest', '/icons/kasierin.svg'];

const clearCachedPosShell = async () => {
  const cache = await caches.open(POS_CACHE);
  await cache.delete(POS_SHELL_KEY);
};

self.addEventListener('install', event => {
  event.waitUntil(caches.open(CACHE_NAME).then(cache => cache.addAll(APP_SHELL)));
  self.skipWaiting();
});

self.addEventListener('activate', event => {
  event.waitUntil(caches.keys().then(keys => Promise.all(
    keys.filter(key => ![CACHE_NAME, POS_CACHE].includes(key)).map(key => caches.delete(key))
  )));
  self.clients.claim();
});

self.addEventListener('fetch', event => {
  const request = event.request;
  const url = new URL(request.url);

  if (request.method === 'POST' && url.origin === self.location.origin && ['/logout', '/login', '/pos-pin/lock'].includes(url.pathname)) {
    event.respondWith(fetch(request).then(async response => {
      if (response.ok || response.redirected) await clearCachedPosShell();
      return response;
    }));
    return;
  }

  if (request.method !== 'GET') return;

  if (request.mode === 'navigate' && url.origin === self.location.origin) {
    if (url.pathname === '/auth/google/callback') {
      event.respondWith(fetch(request).then(async response => {
        if (response.ok || response.redirected) await clearCachedPosShell();
        return response;
      }).catch(() => caches.match('/offline.html')));
      return;
    }

    if (url.pathname === '/pos') {
      event.respondWith(fetch(request).then(async response => {
        if (response.ok && !response.redirected) {
          const cache = await caches.open(POS_CACHE);
          await cache.put(POS_SHELL_KEY, response.clone());
        }
        return response;
      }).catch(async () => {
        const cache = await caches.open(POS_CACHE);
        const cached = await cache.match(POS_SHELL_KEY);
        if (!cached) return caches.match('/offline.html');
        const offlineUntil = Number(cached.headers.get('X-Kasierin-Offline-Until') || 0);
        if (!offlineUntil || Date.now() / 1000 > offlineUntil) {
          await cache.delete(POS_SHELL_KEY);
          return caches.match('/offline.html');
        }
        return cached;
      }));
      return;
    }

    event.respondWith(fetch(request).catch(() => caches.match('/offline.html')));
    return;
  }

  // Cache static assets (including CDN styles, scripts, icons and fonts) for the PWA shell.
  if (['style', 'script', 'font', 'image'].includes(request.destination)) {
    event.respondWith(caches.open(CACHE_NAME).then(async cache => {
      const cached = await cache.match(request);
      const network = fetch(request).then(response => {
        if (response.ok || response.type === 'opaque') cache.put(request, response.clone());
        return response;
      }).catch(() => cached);
      return cached || network;
    }));
    return;
  }

  if (url.origin === self.location.origin && APP_SHELL.includes(url.pathname)) {
    event.respondWith(caches.match(request).then(cached => cached || fetch(request)));
  }
});
