# 🔧 Sistema de Invalidación de Caché - SocialHero

## 📋 Resumen Ejecutivo

**Pregunta Original:** ¿Acceder a `/admin/app-update-version` es una manera segura de invalidar cachés del navegador?

**Respuesta Corta:** ❌ **NO es suficiente** por sí sola. Esta ruta solo actualiza `version.json` pero no reconstruye los assets ni actualiza el Service Worker.

---

## 🎯 Mecanismos de Invalidación de Caché

Tu sistema tiene **3 niveles** de invalidación de caché:

### 1️⃣ Webpack (Automático) ✅ **RECOMENDADO**
**Ubicación:** `webpack.mix.js` (líneas 170-238)

**¿Qué hace?**
- Ejecuta al correr `npm run watch` o `npm run prod`
- Actualiza automáticamente:
  - ✅ `version.json` con timestamp único
  - ✅ `sw.js` (CACHE_NAME)
  - ✅ `manifest.json`
- Usa Git hash o timestamp como versión

**Cuándo usar:**
- ✅ **SIEMPRE** que hagas cambios en JS, CSS o Vue
- ✅ Antes de hacer deploy a producción
- ✅ Durante desarrollo (con `npm run watch`)

**Comando:**
```bash
# Desarrollo (auto-recompila en cambios)
npm run watch

# Producción (optimizado y minificado)
npm run prod
```

---

### 2️⃣ Comando Artisan Manual ⚠️ **LIMITADO**
**Ubicación:** Ruta `/admin/update-app-version`

**¿Qué hace?**
- ✅ Actualiza solo `version.json`
- ❌ NO reconstruye assets JS/CSS
- ❌ NO actualiza `sw.js`
- ❌ NO actualiza `manifest.json`

**Cuándo usar:**
- ⚠️ Solo para pruebas de invalidación
- ⚠️ NO usar en producción como único método

**Acceso:**
```
GET https://tu-dominio.test/admin/update-app-version
```
- Requiere autenticación como admin
- Requiere rol `admin_global`

---

### 3️⃣ Version Checker (Cliente) 🔄 **AUTOMÁTICO**
**Ubicación:** `resources/assets/js/standalone/version-checker.js`

**¿Qué hace?**
- Chequea versión cada **3 minutos**
- Compara `version.json` con versión guardada en localStorage
- Si detecta cambio → fuerza recarga automática
- Limpia localStorage/sessionStorage (protege datos de PWA)
- Muestra notificación al usuario (si `UpdateNotifier` disponible)

**Configuración:**
```javascript
var DEBUG = false; // Cambiar a true para ver logs
var UPDATE_NOTIFIER_ENABLED = true; // Mostrar notificación al usuario
```

---

## 🛠️ Herramientas de Debug

### 📊 Panel de Debug de Caché (NUEVO)

Hemos creado un panel visual para diagnosticar problemas de caché:

**URL de acceso:**
```
https://tu-dominio.test/admin/cache-debug
```

**Requisitos:**
- Autenticación como administrador
- Rol `admin_global`

**Funcionalidades:**
- ✅ Ver versión actual vs. servidor
- ✅ Estado del Service Worker
- ✅ Items cacheados (cantidad)
- ✅ Limpiar caché del SW
- ✅ Limpiar LocalStorage/SessionStorage (protege datos PWA)
- ✅ Recarga forzada con cache-busting
- ✅ Log de actividades en tiempo real
- ✅ Ver claves de storage y tamaños

---

## 📝 Guía Paso a Paso: Invalidar Caché Correctamente

### ✅ Método Recomendado (Producción)

**Escenario:** Hiciste cambios en código JS/CSS/Vue

```bash
# 1. Asegurar que estás en producción o desarrollo
cd c:\laragon\www\devsocialhero

# 2. Compilar assets (esto actualiza version.json automáticamente)
npm run prod

# 3. Verificar que version.json se actualizó
cat public/version.json

# 4. Hacer deploy (Git push, FTP, etc.)
git add .
git commit -m "Cambios en frontend"
git push

# 5. Los usuarios verán el cambio automáticamente en 3 minutos máximo
```

**Lo que sucede:**
1. Webpack genera nueva versión en `version.json`
2. Service Worker se actualiza con nuevo `CACHE_NAME`
3. Version checker detecta cambio
4. Usuario recibe notificación de actualización
5. Página se recarga automáticamente

---

### ⚡ Método Rápido (Debug/Testing)

**Escenario:** Solo necesitas probar invalidación sin recompilar

```bash
# Opción 1: Via web (requires admin login)
# Visita: https://tu-dominio.test/admin/update-app-version

# Opción 2: Via Artisan
php artisan app:update-version

# ⚠️ IMPORTANTE: Esto solo cambia version.json
# No actualiza los assets compilados
```

---

### 🔥 Método Nuclear (Limpieza Completa)

**Escenario:** El caché está completamente corrupto

**Opción 1: Panel Visual**
```
1. Ir a https://tu-dominio.test/admin/cache-debug
2. Click en "🔥 Limpiar TODO el Caché"
3. Confirmar
4. Recargar página
```

**Opción 2: Consola del Navegador**
```javascript
// Abrir DevTools (F12), pegar y ejecutar:

// Limpiar TODO
await caches.keys().then(names => Promise.all(names.map(name => caches.delete(name))));
localStorage.clear();
sessionStorage.clear();
location.reload(true);
```

**Opción 3: Navegador Manual**
```
Chrome/Edge:
1. F12 → Application → Storage
2. Clear site data
3. Ctrl+Shift+R (hard reload)

Firefox:
1. F12 → Storage
2. Right click → Delete All
3. Ctrl+Shift+R
```

---

## 🚨 Problemas Comunes y Soluciones

### Problema 1: "Los cambios no se ven en producción"

**Diagnóstico:**
```bash
# Verificar que version.json está actualizado
curl -H "Cache-Control: no-cache" https://tu-dominio.com/version.json

# Verificar última compilación
ls -lah public/js/main.js
```

**Solución:**
```bash
# Recompilar con producción
npm run prod

# Verificar que cambió
cat public/version.json
```

---

### Problema 2: "Service Worker no se actualiza"

**Diagnóstico:**
1. Abrir DevTools → Application → Service Workers
2. Ver si aparece "waiting to activate"

**Solución:**
```javascript
// En consola del navegador:
navigator.serviceWorker.getRegistration().then(reg => {
    if (reg.waiting) {
        reg.waiting.postMessage({ type: 'SKIP_WAITING' });
    }
});

// O forzar desde panel debug:
// Admin → cache-debug → "Limpiar Caché SW"
```

---

### Problema 3: "Version checker no detecta cambios"

**Diagnóstico:**
```javascript
// Ver versión guardada
console.log('Local:', localStorage.getItem('app_version'));

// Ver versión servidor
fetch('/version.json?_t=' + Date.now())
    .then(r => r.json())
    .then(d => console.log('Server:', d.version));
```

**Solución:**
```javascript
// Forzar actualización manual
localStorage.removeItem('app_version');
localStorage.removeItem('app_version_reload_guard');
location.reload(true);
```

---

### Problema 4: "Se pierden datos de tarjetas PWA"

**Prevención:**
El sistema **protege automáticamente** estas claves:
```javascript
const protectedKeys = [
    'pwa_gift_cards_v1',
    'pwa_saved_folio',
    'pwa_start_url',
    'pwa_gift_cards_recovery_code_v1',
    'pwa_gift_cards_recovery_email_v1',
    'pwa_is_installed',
    'pwa_last_seen_standalone_at',
    // ... más claves PWA
];
```

**Verificación:**
```javascript
// Ver tarjetas guardadas
const cards = JSON.parse(localStorage.getItem('pwa_gift_cards_v1') || '[]');
console.log('Tarjetas guardadas:', cards.length);
```

---

## 🔍 Comandos de Inspección Útiles

### En Navegador (DevTools Console):

```javascript
// 1. Ver todas las claves de localStorage
for (let i = 0; i < localStorage.length; i++) {
    const key = localStorage.key(i);
    console.log(key, ':', localStorage.getItem(key).substring(0, 100));
}

// 2. Ver cachés disponibles
caches.keys().then(names => console.log('Cachés:', names));

// 3. Ver items en un caché específico
caches.open('socialhero-v2.1.1768928730').then(cache => 
    cache.keys().then(keys => console.log('Items:', keys.length))
);

// 4. Estado del Service Worker
navigator.serviceWorker.getRegistration().then(reg => {
    console.log('SW State:', reg?.active?.state);
    console.log('Waiting:', reg?.waiting);
    console.log('Installing:', reg?.installing);
});

// 5. Forzar actualización de SW
navigator.serviceWorker.getRegistration().then(reg => {
    if (reg.waiting) {
        reg.waiting.postMessage({ type: 'SKIP_WAITING' });
        setTimeout(() => location.reload(), 1000);
    }
});
```

### En Terminal (Backend):

```bash
# Ver version.json actual
cat public/version.json

# Ver versión en sw.js
grep "CACHE_VERSION" public/sw.js

# Ver versión en manifest.json
cat public/manifest.json | grep version

# Actualizar versión manualmente
php artisan app:update-version

# Ver tamaño de assets
du -sh public/js/main.js
du -sh public/css/main.css

# Ver última modificación
ls -lah public/js/main.js

# Limpiar caché de Laravel
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## 📱 Testing en Diferentes Dispositivos

### Desktop (Chrome/Edge/Firefox)
```
1. Abrir DevTools (F12)
2. Application → Storage → Clear site data
3. Ctrl+Shift+R (hard reload)
4. Verificar versión en consola
```

### Mobile (Android Chrome)
```
1. chrome://inspect#devices (en desktop)
2. Conectar dispositivo via USB
3. Inspeccionar → Application → Clear storage
4. O usar panel debug: https://tu-dominio.com/admin/cache-debug
```

### iOS Safari
```
1. Settings → Safari → Advanced → Website Data
2. Buscar tu dominio
3. Swipe left → Delete
4. O usar private browsing para testing
```

### PWA Instalada
```
1. Desinstalar PWA
2. Limpiar datos del sitio
3. Reinstalar PWA
4. Verificar nueva versión
```

---

## ⚙️ Configuración Avanzada

### Cambiar frecuencia de chequeo de versión

**Archivo:** `resources/assets/js/standalone/version-checker.js`

```javascript
// Línea 346: Cambiar intervalo (3 minutos por defecto)
setInterval(periodicCheck, 3 * 60 * 1000);

// Para chequear cada 1 minuto:
setInterval(periodicCheck, 1 * 60 * 1000);

// Para chequear cada 5 minutos:
setInterval(periodicCheck, 5 * 60 * 1000);
```

Después de cambiar, recompilar:
```bash
npm run prod
```

---

### Habilitar logs de debug

**Archivo:** `resources/assets/js/standalone/version-checker.js`

```javascript
// Línea 12: Cambiar DEBUG a true
var DEBUG = true; // Mostrar logs en consola

// Después recompilar
npm run prod
```

Esto mostrará logs como:
```
[Version Check] Running initial version check...
[Version Check] Current version: 2.1.1768928730
[Version Check] Server version: 2.1.1768928730
```

---

### Deshabilitar notificación de actualización

**Archivo:** `resources/assets/js/standalone/version-checker.js`

```javascript
// Línea 13: Cambiar a false para NO mostrar notificación
var UPDATE_NOTIFIER_ENABLED = false;

// Con esto, la recarga será automática sin notificación
```

---

## 🎓 Best Practices

### ✅ HACER

1. **Siempre compilar antes de deploy**
   ```bash
   npm run prod
   git add public/
   git commit -m "Build assets"
   git push
   ```

2. **Verificar version.json después de compilar**
   ```bash
   cat public/version.json
   ```

3. **Testing en navegador incógnito**
   - No tiene caché previo
   - Ideal para verificar cambios

4. **Usar versionado semántico en tags Git**
   ```bash
   git tag -a v2.1.0 -m "Release 2.1.0"
   git push --tags
   ```

5. **Monitorear logs de Service Worker**
   ```javascript
   // En consola
   navigator.serviceWorker.addEventListener('message', e => {
       console.log('SW Message:', e.data);
   });
   ```

### ❌ NO HACER

1. **NO usar solo `/admin/update-app-version`**
   - No actualiza assets compilados
   - Solo útil para testing

2. **NO limpiar localStorage sin proteger datos PWA**
   ```javascript
   // ❌ MAL
   localStorage.clear(); // Borra tarjetas de usuarios
   
   // ✅ BIEN
   // Usar el panel debug que protege claves PWA
   ```

3. **NO hacer cambios en `sw.js` directamente**
   - Webpack lo sobrescribe
   - Hacer cambios en versión source si es necesario

4. **NO confiar en caché de navegador para contenido dinámico**
   - Usar Network First para APIs
   - Verificar estrategias en `sw.js`

5. **NO olvidar limpiar caché de Laravel también**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```

---

## 🔐 Seguridad

### Protección de Rutas Admin

Ambas rutas requieren:
```php
// Autenticación como admin
Auth::guard('admins')->check()

// Rol específico
$admin->hasRole(['admin_global'])
```

### Datos Protegidos

Durante limpieza de caché, **NUNCA** se eliminan:
- `pwa_gift_cards_v1` (tarjetas guardadas)
- `pwa_gift_cards_recovery_code_v1` (código de recuperación)
- `pwa_gift_cards_recovery_email_v1` (email de recuperación)
- Y otras claves críticas de PWA

---

## 📊 Monitoreo y Analytics

### Métricas a vigilar:

```javascript
// En Google Analytics o similar
gtag('event', 'cache_cleared', {
    'event_category': 'performance',
    'event_label': 'manual_clear',
    'value': Date.now()
});

gtag('event', 'version_updated', {
    'event_category': 'deployment',
    'old_version': oldVersion,
    'new_version': newVersion
});
```

### Logs del servidor

En Laravel, puedes loggear eventos de actualización:

```php
// En el comando app:update-version
Log::info('Version updated', [
    'old' => $oldVersion,
    'new' => $newVersion,
    'user' => Auth::user()->email ?? 'system',
    'timestamp' => now()
]);
```

---

## 📞 Soporte y Troubleshooting

### Si nada funciona:

1. **Verificar que Webpack compiló correctamente**
   ```bash
   npm run prod
   # Debe terminar sin errores
   ```

2. **Verificar permisos de archivos**
   ```bash
   ls -l public/version.json
   ls -l public/sw.js
   ```

3. **Verificar que los archivos existen**
   ```bash
   test -f public/version.json && echo "✓" || echo "✗"
   test -f public/sw.js && echo "✓" || echo "✗"
   ```

4. **Revisar logs de Laravel**
   ```bash
   tail -f storage/logs/laravel.log
   ```

5. **Revisar consola del navegador**
   - Buscar errores de JS
   - Verificar que `version-checker.js` cargó

---

## 🎯 Checklist de Deployment

Antes de hacer deploy a producción:

- [ ] Ejecutar `npm run prod`
- [ ] Verificar que `version.json` se actualizó
- [ ] Verificar que `sw.js` tiene nueva versión
- [ ] Testing en navegador limpio (incógnito)
- [ ] Testing en móvil
- [ ] Testing en PWA instalada
- [ ] Commit y push de todos los cambios
- [ ] Limpiar caché de Laravel en servidor
- [ ] Verificar en producción después de 5 minutos

---

## 📚 Referencias

- **Version Checker:** `resources/assets/js/standalone/version-checker.js`
- **Service Worker:** `public/sw.js`
- **Webpack Config:** `webpack.mix.js`
- **Panel Debug:** `/admin/cache-debug`
- **Update Route:** `/admin/update-app-version`

---

**Última actualización:** 2026-01-20  
**Versión del documento:** 1.0.0
