const VERSION = 'baobab-pwa-v6';
const STATIC_CACHE = `${VERSION}-static`;
const IMAGE_CACHE = `${VERSION}-images`;
const PAGE_CACHE = `${VERSION}-pages`;
const MAX_IMAGES = 60;

const PRECACHE_URLS = [
    '/offline.html',
    '/manifest.webmanifest?v=baobab2',
    '/icon.svg?v=baobab2',
    '/icons/icon-192.png?v=baobab2',
    '/icons/icon-512.png?v=baobab2',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(
                keys
                    .filter((key) => ![STATIC_CACHE, IMAGE_CACHE, PAGE_CACHE].includes(key))
                    .map((key) => caches.delete(key)),
            ))
            .then(() => self.clients.claim()),
    );
});

async function trimCache(cacheName, maxEntries) {
    const cache = await caches.open(cacheName);
    const keys = await cache.keys();
    if (keys.length > maxEntries) {
        await Promise.all(keys.slice(0, keys.length - maxEntries).map((req) => cache.delete(req)));
    }
}

self.addEventListener('fetch', (event) => {
    const { request } = event;

    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    // Ne jamais mettre en cache les endpoints dynamiques ou les requêtes AJAX partielles.
    if (
        url.pathname.startsWith('/up')
        || url.pathname.startsWith('/langue')
        || request.headers.has('X-Partial')
        || request.headers.get('X-Requested-With') === 'XMLHttpRequest'
    ) {
        return;
    }

    // Pages /admin : toujours réseau direct (aucune donnée admin en cache), avec repli hors-ligne propre.
    if (url.pathname.startsWith('/admin')) {
        if (request.mode === 'navigate') {
            event.respondWith(
                fetch(request).catch(() => caches.match('/offline.html')),
            );
        }

        return;
    }

    // 1. Assets Vite immuables & icônes locales -> Cache-First (0 ms)
    if (
        url.origin === self.location.origin
        && (url.pathname.startsWith('/build/assets/') || url.pathname.startsWith('/icons/') || url.pathname === '/icon.svg')
    ) {
        event.respondWith(
            caches.match(request).then((cached) => {
                if (cached) {
                    return cached;
                }

                return fetch(request).then((response) => {
                    if (response.ok) {
                        const copy = response.clone();
                        caches.open(STATIC_CACHE).then((cache) => cache.put(request, copy));
                    }

                    return response;
                });
            }),
        );

        return;
    }

    // 2. Images (Unsplash, Pexels, uploads locaux /storage) -> Stale-While-Revalidate
    const isImage = request.destination === 'image'
        || url.pathname.startsWith('/storage/')
        || url.pathname.startsWith('/photo/')
        || url.hostname === 'commons.wikimedia.org'
        || url.hostname === 'upload.wikimedia.org'
        || url.hostname === 'thumb.wikimedia.org'
        || url.hostname === 'images.unsplash.com'
        || url.hostname === 'images.pexels.com';

    if (isImage) {
        event.respondWith(
            caches.open(IMAGE_CACHE).then(async (cache) => {
                const cached = await cache.match(request);
                const networkPromise = fetch(request)
                    .then((response) => {
                        if (response.ok || response.type === 'opaque') {
                            cache.put(request, response.clone()).then(() => trimCache(IMAGE_CACHE, MAX_IMAGES));
                        }

                        return response;
                    })
                    .catch(() => cached);

                return cached || networkPromise;
            }),
        );

        return;
    }

    // 3. Pages HTML publiques -> Network-First (toujours à jour) avec repli cache / hors-ligne
    if (request.mode === 'navigate' && url.origin === self.location.origin) {
        event.respondWith(
            fetch(request)
                .then((response) => {
                    // On met en cache les pages consultables (sauf /reserver qui porte un formulaire + flash).
                    if (response.ok && !url.pathname.startsWith('/reserver')) {
                        const copy = response.clone();
                        caches.open(PAGE_CACHE).then((cache) => cache.put(request, copy));
                    }

                    return response;
                })
                .catch(async () => {
                    const cached = await caches.match(request);

                    return cached || caches.match('/offline.html');
                }),
        );
    }
});
