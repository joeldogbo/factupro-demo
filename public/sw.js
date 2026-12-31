const CACHE_NAME = 'factupro-demo-v1';

// Static assets to pre-cache (CDN)
const CDN_ASSETS = [
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
    'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
    'https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js',
];

// ─── INSTALL ─────────────────────────────────────────────────────────────────
self.addEventListener('install', event => {
    self.skipWaiting();
    event.waitUntil(
        caches.open(CACHE_NAME).then(cache =>
            Promise.allSettled(CDN_ASSETS.map(url => cache.add(url)))
        )
    );
});

// ─── ACTIVATE ────────────────────────────────────────────────────────────────
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys()
            .then(keys => Promise.all(
                keys.filter(k => k !== CACHE_NAME).map(k => caches.delete(k))
            ))
            .then(() => self.clients.claim())
    );
});

// ─── FETCH ───────────────────────────────────────────────────────────────────
self.addEventListener('fetch', event => {
    const { request } = event;
    const url = new URL(request.url);

    // Ignore non-GET requests (POST forms, CSRF, etc.)
    if (request.method !== 'GET') return;

    // Ignore Chrome extension requests
    if (url.protocol === 'chrome-extension:') return;

    // ── CDN assets: cache-first ──
    const isCDN = url.hostname.includes('cdn.jsdelivr.net') ||
                  url.hostname.includes('fonts.googleapis.com') ||
                  url.hostname.includes('fonts.gstatic.com');

    if (isCDN) {
        event.respondWith(
            caches.match(request).then(cached => {
                if (cached) return cached;
                return fetch(request).then(response => {
                    if (response.ok) {
                        caches.open(CACHE_NAME).then(c => c.put(request, response.clone()));
                    }
                    return response;
                });
            })
        );
        return;
    }

    // ── Local static assets (CSS/JS/images/fonts): stale-while-revalidate ──
    const isStaticAsset = request.destination === 'style' ||
                          request.destination === 'script' ||
                          request.destination === 'font'  ||
                          request.destination === 'image' ||
                          url.pathname.startsWith('/build/');

    if (isStaticAsset && url.origin === self.location.origin) {
        event.respondWith(
            caches.open(CACHE_NAME).then(cache =>
                cache.match(request).then(cached => {
                    const networkFetch = fetch(request).then(response => {
                        if (response.ok) cache.put(request, response.clone());
                        return response;
                    });
                    return cached || networkFetch;
                })
            )
        );
        return;
    }

    // ── Pages et tout le reste : réseau uniquement, rien n'est mis en cache ──
});
