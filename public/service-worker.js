const CACHE='sahabiz-foundation-v5';
const PRECACHE=[
  '/assets/app.css','/assets/setup.css','/assets/demo.css','/assets/operations.css','/assets/operations.js','/assets/pos.js',
  '/assets/menu/menu-chicken-bowl.jpg','/assets/menu/menu-toast.jpg','/assets/menu/menu-latte.jpg','/assets/menu/menu-lemon-tea.jpg',
  '/manifest.webmanifest'
];
self.addEventListener('install',event=>event.waitUntil(caches.open(CACHE).then(cache=>cache.addAll(PRECACHE)).then(()=>self.skipWaiting())));
self.addEventListener('activate',event=>event.waitUntil(caches.keys().then(keys=>Promise.all(keys.filter(key=>key.startsWith('sahabiz-foundation-')&&key!==CACHE).map(key=>caches.delete(key)))).then(()=>self.clients.claim())));
self.addEventListener('fetch',event=>{
  if(event.request.method!=='GET'||new URL(event.request.url).origin!==self.location.origin)return;
  if(event.request.mode==='navigate'||event.request.headers.get('accept')?.includes('text/html')){
    event.respondWith(fetch(event.request));
    return;
  }
  event.respondWith(caches.match(event.request).then(cached=>cached||fetch(event.request).then(response=>{
    if(response.ok){const copy=response.clone();caches.open(CACHE).then(cache=>cache.put(event.request,copy));}
    return response;
  }).catch(()=>caches.match('/'))));
});
