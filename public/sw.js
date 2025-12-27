const CACHE_NAME = "warga-pwa-v2";

/* =============================
   FILE AMAN UNTUK DI-CACHE
============================= */
const STATIC_ASSETS = [
  "/offline",
  "/manifest.json",
];

/* =============================
   INSTALL
============================= */
self.addEventListener("install", (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then(async (cache) => {
      for (const asset of STATIC_ASSETS) {
        try {
          await cache.add(asset);
        } catch (e) {
          console.warn("Skip cache:", asset);
        }
      }
    })
  );
  self.skipWaiting();
});

/* =============================
   ACTIVATE
============================= */
self.addEventListener("activate", (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(
        keys.map((key) => {
          if (key !== CACHE_NAME) {
            return caches.delete(key);
          }
        })
      )
    )
  );
  self.clients.claim();
});

/* =============================
   FETCH STRATEGY
============================= */
self.addEventListener("fetch", (event) => {
  const req = event.request;
  const url = new URL(req.url);

  /* ⛔ JANGAN INTERCEPT */
  if (
    req.method !== "GET" ||
    url.pathname.startsWith("/member/login") ||
    url.pathname.startsWith("/login") ||
    url.pathname.startsWith("/logout") ||
    url.pathname.startsWith("/filament") ||
    url.pathname.startsWith("/api")
  ) {
    return;
  }

  /* NAVIGASI HALAMAN */
  if (req.mode === "navigate") {
    event.respondWith(
      fetch(req).catch(() => caches.match("/offline"))
    );
    return;
  }

  /* ASSET STATIS (CSS, JS, IMG) */
  event.respondWith(
    caches.match(req).then((cached) => {
      if (cached) return cached;

      return fetch(req).then((response) => {
        // cache hanya response valid
        if (
          response &&
          response.status === 200 &&
          response.type === "basic"
        ) {
          const cloned = response.clone();
          caches.open(CACHE_NAME).then((cache) => {
            cache.put(req, cloned);
          });
        }
        return response;
      });
    })
  );
});
