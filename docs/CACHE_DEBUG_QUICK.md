# 🚀 Quick Cache Debug Guide

## Acceso Rápido

### Panel Visual de Debug (NUEVO)
```
https://tu-dominio.test/admin/cache-debug
```
**Requiere:** Admin + rol `admin_global`

---

## 🎯 Invalidar Caché: Método Correcto

### ✅ Producción (Recomendado)
```bash
npm run prod
```
Esto automáticamente:
- Actualiza `version.json`
- Actualiza `sw.js` con nueva versión
- Actualiza `manifest.json`
- Los usuarios verán cambios en ~3 minutos

### ⚠️ Manual (Solo Testing)
```bash
# Opción 1: Web
https://tu-dominio.test/admin/update-app-version

# Opción 2: CLI
php artisan app:update-version
```
**Limitación:** Solo actualiza `version.json`, NO compila assets

---

## 🧹 Limpiar Caché Completamente

### Opción 1: Panel Visual
1. Ir a `https://tu-dominio.test/admin/cache-debug`
2. Click "🔥 Limpiar TODO el Caché"

### Opción 2: Consola Navegador
```javascript
// Pegar en DevTools (F12)
await caches.keys().then(names => Promise.all(names.map(n => caches.delete(n))));
localStorage.clear();
sessionStorage.clear();
location.reload(true);
```

### Opción 3: DevTools Manual
```
1. F12 → Application → Storage
2. Clear site data
3. Ctrl+Shift+R
```

---

## 🔍 Debug Rápido

### Ver versiones
```javascript
// Consola del navegador
console.log('Local:', localStorage.getItem('app_version'));
fetch('/version.json?_t='+Date.now()).then(r=>r.json()).then(console.log);
```

### Ver caché
```javascript
caches.keys().then(console.log);
```

### Estado Service Worker
```javascript
navigator.serviceWorker.getRegistration().then(r => 
    console.log('Estado:', r?.active?.state)
);
```

---

## 📱 Testing Devices

**Desktop:** Ctrl+Shift+R (hard reload)  
**Android:** Chrome DevTools → Remote debugging  
**iOS:** Settings → Safari → Clear Website Data  
**PWA:** Desinstalar → Limpiar datos → Reinstalar

---

## ⚡ Problemas Comunes

### "No se ven cambios"
```bash
npm run prod  # Recompilar
cat public/version.json  # Verificar
```

### "Service Worker stuck"
```javascript
navigator.serviceWorker.getRegistration().then(reg => {
    reg.waiting?.postMessage({ type: 'SKIP_WAITING' });
});
```

### "Versión no detecta cambios"
```javascript
localStorage.removeItem('app_version');
location.reload(true);
```

---

## 📚 Documentación Completa

Ver: `docs/CACHE_INVALIDATION_GUIDE.md`

---

## 🔐 Claves PWA Protegidas

El sistema **NUNCA** borra estas claves durante limpieza:
- `pwa_gift_cards_v1`
- `pwa_gift_cards_recovery_code_v1`
- `pwa_gift_cards_recovery_email_v1`
- `pwa_saved_folio`

---

**Última actualización:** 2026-01-20
