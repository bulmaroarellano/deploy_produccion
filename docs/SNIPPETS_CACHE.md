# 📋 Snippets Útiles para Debug de Caché

## Copiar y Pegar en Consola del Navegador

### 🔍 Inspección Rápida

```javascript
// Ver estado completo del caché
(async function() {
    console.group('🔍 Estado del Caché');
    
    // Versión local vs servidor
    const localVersion = localStorage.getItem('app_version');
    const serverData = await fetch('/version.json?_t='+Date.now()).then(r=>r.json());
    console.log('Local:', localVersion);
    console.log('Server:', serverData.version);
    console.log('Match:', localVersion === serverData.version ? '✅' : '❌');
    
    // Service Worker
    if ('serviceWorker' in navigator) {
        const reg = await navigator.serviceWorker.getRegistration();
        console.log('SW Estado:', reg?.active?.state || 'No registrado');
    }
    
    // Cachés
    const caches = await window.caches.keys();
    console.log('Cachés:', caches.length);
    
    // Storage
    console.log('LocalStorage:', localStorage.length, 'items');
    console.log('SessionStorage:', sessionStorage.length, 'items');
    
    console.groupEnd();
})();
```

---

### 🧹 Limpiar TODO (Protege PWA)

```javascript
// Limpiar cache completo excepto datos de tarjetas PWA
(async function() {
    console.log('🧹 Limpiando caché...');
    
    // 1. Limpiar Cache API
    const cacheNames = await caches.keys();
    await Promise.all(cacheNames.map(name => caches.delete(name)));
    console.log('✅ Cache API limpiado');
    
    // 2. Limpiar LocalStorage (proteger PWA)
    const protected = [
        'pwa_gift_cards_v1',
        'pwa_saved_folio',
        'pwa_gift_cards_recovery_code_v1',
        'pwa_gift_cards_recovery_email_v1'
    ];
    const toRemove = [];
    for (let i = 0; i < localStorage.length; i++) {
        const key = localStorage.key(i);
        if (!protected.includes(key)) toRemove.push(key);
    }
    toRemove.forEach(key => localStorage.removeItem(key));
    console.log(`✅ LocalStorage limpiado (${toRemove.length} items)`);
    
    // 3. Limpiar SessionStorage
    sessionStorage.clear();
    console.log('✅ SessionStorage limpiado');
    
    console.log('✅ Completado. Recargar página manualmente.');
})();
```

---

### 🔄 Forzar Actualización

```javascript
// Verificar y forzar actualización si hay nueva versión
(async function() {
    const local = localStorage.getItem('app_version');
    const server = await fetch('/version.json?_t='+Date.now()).then(r=>r.json());
    
    console.log('Local:', local);
    console.log('Server:', server.version);
    
    if (local !== server.version) {
        console.warn('⚠️ Nueva versión disponible!');
        if (confirm(`Actualizar de ${local} a ${server.version}?`)) {
            localStorage.setItem('app_version', server.version);
            location.href = location.href.split('?')[0] + '?_cache=' + Date.now();
        }
    } else {
        console.log('✅ Versión actualizada');
    }
})();
```

---

### ⚙️ Service Worker - Skip Waiting

```javascript
// Activar Service Worker que está esperando
(async function() {
    const reg = await navigator.serviceWorker.getRegistration();
    if (reg?.waiting) {
        console.log('🔄 Activando nueva versión...');
        reg.waiting.postMessage({ type: 'SKIP_WAITING' });
        setTimeout(() => location.reload(), 1000);
    } else {
        console.log('⚠️ No hay SW esperando');
    }
})();
```

---

### 📊 Listar Cachés y Contenidos

```javascript
// Ver todos los cachés y sus contenidos
(async function() {
    const cacheNames = await caches.keys();
    console.group(`🗄️ Cachés (${cacheNames.length})`);
    
    for (const name of cacheNames) {
        const cache = await caches.open(name);
        const keys = await cache.keys();
        console.group(`📦 ${name} (${keys.length} items)`);
        keys.slice(0, 10).forEach(req => console.log(req.url));
        if (keys.length > 10) console.log(`... y ${keys.length - 10} más`);
        console.groupEnd();
    }
    
    console.groupEnd();
})();
```

---

### 💾 Ver LocalStorage Detallado

```javascript
// Ver todas las claves de localStorage con tamaños
(function() {
    console.group('💾 LocalStorage');
    const items = [];
    
    for (let i = 0; i < localStorage.length; i++) {
        const key = localStorage.key(i);
        const value = localStorage.getItem(key);
        const size = new Blob([value]).size;
        items.push({ key, size });
    }
    
    items.sort((a, b) => b.size - a.size);
    items.forEach(item => {
        const sizeKB = (item.size / 1024).toFixed(2);
        console.log(`${item.key}: ${sizeKB} KB`);
    });
    
    const total = items.reduce((sum, item) => sum + item.size, 0);
    console.log(`\nTotal: ${(total / 1024).toFixed(2)} KB`);
    console.groupEnd();
})();
```

---

### 👂 Escuchar Mensajes del Service Worker

```javascript
// Escuchar todos los mensajes del SW
(function() {
    console.log('👂 Escuchando mensajes del Service Worker...');
    console.log('Para detener, ejecuta: window.stopSWListener()');
    
    const handler = (event) => {
        console.group('📨 Mensaje del SW');
        console.log('Type:', event.data.type);
        console.log('Data:', event.data);
        console.log('Timestamp:', new Date().toLocaleTimeString());
        console.groupEnd();
    };
    
    navigator.serviceWorker.addEventListener('message', handler);
    
    window.stopSWListener = () => {
        navigator.serviceWorker.removeEventListener('message', handler);
        console.log('🛑 Dejado de escuchar');
    };
})();
```

---

### 🔍 Verificar PWA Cards

```javascript
// Ver tarjetas guardadas en PWA
(function() {
    try {
        const cards = JSON.parse(localStorage.getItem('pwa_gift_cards_v1') || '[]');
        console.group(`💳 Tarjetas PWA (${cards.length})`);
        cards.forEach(card => {
            console.log(`Folio: ${card.folio}`);
            console.log(`Saldo: $${card.saldo}`);
            console.log('---');
        });
        console.groupEnd();
    } catch (error) {
        console.error('❌ Error al leer tarjetas:', error);
    }
})();
```

---

### 🎯 Test de Performance de Caché

```javascript
// Medir tiempo de carga con/sin caché
(async function() {
    console.group('⚡ Test de Performance');
    
    // Test 1: Con caché
    const start1 = performance.now();
    await fetch('/version.json');
    const cached = performance.now() - start1;
    console.log('Con caché:', cached.toFixed(2), 'ms');
    
    // Test 2: Sin caché
    const start2 = performance.now();
    await fetch('/version.json?_t=' + Date.now(), { cache: 'no-store' });
    const nocache = performance.now() - start2;
    console.log('Sin caché:', nocache.toFixed(2), 'ms');
    
    const improvement = ((nocache - cached) / nocache * 100).toFixed(1);
    console.log(`Mejora: ${improvement}%`);
    
    console.groupEnd();
})();
```

---

### 🗑️ Limpiar Solo Service Worker Cache

```javascript
// Limpiar solo el caché del Service Worker
(async function() {
    console.log('🗑️ Limpiando caché del SW...');
    
    const reg = await navigator.serviceWorker.getRegistration();
    if (reg?.active) {
        reg.active.postMessage({ type: 'CLEAR_CACHE' });
        console.log('✅ Solicitud enviada');
        
        // Escuchar confirmación
        const handler = (event) => {
            if (event.data.type === 'CACHE_CLEARED') {
                console.log('✅ Caché limpiado');
                navigator.serviceWorker.removeEventListener('message', handler);
            }
        };
        navigator.serviceWorker.addEventListener('message', handler);
    } else {
        console.log('❌ No hay SW activo');
    }
})();
```

---

### 📈 Monitor de Cambios de Versión

```javascript
// Monitorear cambios de versión cada 10 segundos
(function() {
    let currentVersion = localStorage.getItem('app_version');
    console.log('📈 Monitoreando versión cada 10s...');
    console.log('Versión actual:', currentVersion);
    console.log('Para detener: window.stopVersionMonitor()');
    
    const interval = setInterval(async () => {
        const server = await fetch('/version.json?_t='+Date.now())
            .then(r=>r.json())
            .catch(()=>null);
        
        if (server && server.version !== currentVersion) {
            console.warn('⚠️ Nueva versión detectada!');
            console.log('Anterior:', currentVersion);
            console.log('Nueva:', server.version);
            if (confirm('Nueva versión disponible. ¿Actualizar?')) {
                localStorage.setItem('app_version', server.version);
                location.reload(true);
            }
            currentVersion = server.version;
        }
    }, 10000);
    
    window.stopVersionMonitor = () => {
        clearInterval(interval);
        console.log('🛑 Monitor detenido');
    };
})();
```

---

## 🔧 Snippets para Backend (Terminal)

### Ver estado de archivos

```bash
# Ver version.json
cat public/version.json

# Ver versión en Service Worker
grep "CACHE_VERSION" public/sw.js | head -1

# Ver última compilación
ls -lah public/js/main.js
ls -lah public/css/main.css

# Ver tamaño de assets
du -sh public/js/
du -sh public/css/

# Compilar assets
npm run prod

# Actualizar solo version.json (no recomendado)
php artisan app:update-version

# Limpiar caché de Laravel
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

---

### Verificar build

```bash
# Verificar que todo compiló correctamente
npm run prod 2>&1 | grep -i error

# Ver archivos generados recientemente
find public/js -type f -mmin -5 -ls
find public/css -type f -mmin -5 -ls

# Comparar versiones
echo "version.json:"; cat public/version.json | grep version
echo "sw.js:"; grep "CACHE_VERSION" public/sw.js
echo "manifest.json:"; cat public/manifest.json | grep version
```

---

## 📱 Bookmarklets

### Copiar y guardar como bookmark

```javascript
// Limpiar Caché Rápido
javascript:(async()=>{await caches.keys().then(n=>Promise.all(n.map(x=>caches.delete(x))));localStorage.clear();sessionStorage.clear();alert('Caché limpiado');location.reload(true);})();

// Ver Versión
javascript:(async()=>{const l=localStorage.getItem('app_version');const s=await fetch('/version.json?_t='+Date.now()).then(r=>r.json());alert(`Local: ${l}\nServer: ${s.version}\nMatch: ${l===s.version?'✅':'❌'}`);})();

// Forzar Actualización
javascript:(async()=>{const s=await fetch('/version.json?_t='+Date.now()).then(r=>r.json());localStorage.setItem('app_version',s.version);location.href=location.href.split('?')[0]+'?_cache='+Date.now();})();
```

---

## 🎯 Uso Rápido

**Para copiar un snippet:**
1. Seleccionar todo el código del snippet
2. Copiar (Ctrl+C)
3. Abrir DevTools en navegador (F12)
4. Pegar en Consola
5. Enter para ejecutar

**Para bookmarklets:**
1. Copiar el código completo
2. Crear nuevo bookmark
3. Pegar en URL
4. Click en bookmark cuando necesites

---

**Última actualización:** 2026-01-20
