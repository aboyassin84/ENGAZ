const CACHE_NAME = "notes-cache-v2";

const filesToCache = [
    '/',
    '/login',
    '/offline'
];

self.addEventListener("install", (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => {
                return cache.addAll(filesToCache).catch(err => {
                    console.log('Cache addAll error:', err);
                    return Promise.resolve();
                });
            })
    );
});

self.addEventListener("fetch", (event) => {
    event.respondWith(
        fetch(event.request)
            .catch(() => {
                return caches.match(event.request)
                    .then(response => {
                        if (response) return response;
                        return new Response(`
                            <!DOCTYPE html>
                            <html>
                            <head><title>غير متصل</title><meta charset="UTF-8"></head>
                            <body style="text-align:center;padding:50px;font-family:sans-serif">
                                <h1>📡 غير متصل بالإنترنت</h1>
                                <p>يرجى التحقق من اتصالك بالشبكة</p>
                                <button onclick="location.reload()">🔄 إعادة المحاولة</button>
                            </body>
                            </html>
                        `, { headers: { 'Content-Type': 'text/html' } });
                    });
            })
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cacheName) => {
                    if (cacheName !== CACHE_NAME) {
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});
