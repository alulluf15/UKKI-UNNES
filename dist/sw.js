const CACHE_NAME = 'ukki-unnes-v1';
const SCOPE_URL = new URL(self.registration.scope);
const PRECACHE_FILES = [
    './',
    'offline.html',
    'manifest.webmanifest',
    'assets/css/style.css',
    'assets/js/main.js',
    'assets/img/logo.png',
    'assets/img/pojok-light.svg',
    'assets/img/pojok-dark.svg',
    'assets/img/pwa-192.png',
    'assets/img/pwa-512.png'
];

function isCacheable(response) {
    const cacheControl = response.headers.get('Cache-Control') || '';
    return response.ok
        && response.type === 'basic'
        && !/\b(private|no-store)\b/i.test(cacheControl);
}

function isPrivatePath(pathname) {
    const relativePath = pathname.slice(SCOPE_URL.pathname.length).replace(/^\/+/, '');
    return /^(admin|login|masuk|logout|keluar)(\/|$)/i.test(relativePath);
}

self.addEventListener('install', function(event) {
    event.waitUntil((async function() {
        const cache = await caches.open(CACHE_NAME);
        await cache.addAll(PRECACHE_FILES.map(function(path) {
            return new URL(path, SCOPE_URL);
        }));
        await self.skipWaiting();
    })());
});

self.addEventListener('activate', function(event) {
    event.waitUntil((async function() {
        const cacheNames = await caches.keys();
        await Promise.all(cacheNames
            .filter(function(name) {
                return name.startsWith('ukki-unnes-') && name !== CACHE_NAME;
            })
            .map(function(name) {
                return caches.delete(name);
            }));
        await self.clients.claim();
    })());
});

self.addEventListener('fetch', function(event) {
    const request = event.request;
    const requestUrl = new URL(request.url);

    if (request.method !== 'GET'
        || requestUrl.origin !== self.location.origin
        || !requestUrl.pathname.startsWith(SCOPE_URL.pathname)
        || requestUrl.search
        || isPrivatePath(requestUrl.pathname)) {
        return;
    }

    event.respondWith((async function() {
        const cache = await caches.open(CACHE_NAME);

        try {
            const response = await fetch(request);
            if (isCacheable(response)) {
                await cache.put(request, response.clone());
            }
            return response;
        } catch (error) {
            const cached = await cache.match(request);
            if (cached) return cached;

            if (request.mode === 'navigate') {
                return await cache.match(new URL('offline.html', SCOPE_URL))
                    || await cache.match(new URL('./', SCOPE_URL))
                    || Response.error();
            }

            return Response.error();
        }
    })());
});
