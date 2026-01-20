# 🚀 Deploy Producción - SocialHero

Herramientas y documentación para el sistema de deploy y cache de la aplicación SocialHero.

## 📋 Contenido

### 🛠️ Scripts

| Archivo | Descripción |
|---------|-------------|
| `prepare-deploy.ps1` | Script principal que prepara archivos para deploy FTP |
| `deploy-ftp.ps1` | Script de deploy automatizado vía FTP |
| `clear-cache.php` | Script PHP para limpiar caché sin terminal |

### 📄 Documentación

| Archivo | Descripción |
|---------|-------------|
| `docs/RESUMEN_CACHE.md` | Resumen ejecutivo del sistema de caché |
| `docs/CACHE_INVALIDATION_GUIDE.md` | Guía técnica completa |
| `docs/DEPLOY_FTP_CUSTOM.md` | Guía de deploy para estructura personalizada |
| `docs/DEPLOY_FTP.md` | Guía general de deploy FTP |
| `docs/DEPLOY_WORKFLOW.md` | Workflow completo de deploy |
| `docs/CACHE_DEBUG_QUICK.md` | Referencia rápida de comandos |
| `docs/SNIPPETS_CACHE.md` | Snippets listos para copiar y pegar |
| `docs/cache-debug-utils.js` | Utilidades JS para consola del navegador |
| `docs/GITIGNORE_UPDATES.md` | Guía para actualizar .gitignore |

### 🖥️ Vistas

| Archivo | Descripción |
|---------|-------------|
| `views/cache-debug.blade.php` | Panel visual de debug de caché |

---

## 🚀 Uso Rápido

### Preparar Deploy

```powershell
# 1. Ir a tu proyecto
cd C:\laragon\www\devsocialhero

# 2. Compilar assets
npm run prod

# 3. Preparar archivos para FTP
.\prepare-deploy.ps1 -SkipBuild

# 4. Subir carpeta deploy/ vía FTP
```

### El Flag `-SkipBuild`:

| Flag | Comportamiento |
|------|----------------|
| Sin flag | Ejecuta `npm run prod` automáticamente antes de copiar |
| `-SkipBuild` | NO ejecuta `npm run prod`, asume que ya lo hiciste |

**Útil cuando:**
- Ya tienes `npm run watch` corriendo
- Ya ejecutaste `npm run prod` manualmente
- Solo quieres reorganizar archivos sin recompilar

### Estructura de Producción

```
public_html/                  ← Assets (CSS, JS, version.json)
└── produccion/               ← Código Laravel (app/, routes/, etc.)
```

### Archivos Críticos

Siempre subir estos archivos a `/public_html/`:
- `version.json` ⭐ (Versión de la app)
- `sw.js` ⭐ (Service Worker)
- `manifest.json` ⭐ (PWA Manifest)
- `js/main.js`
- `css/main.css`

---

## 📊 Sistema de Caché

### Cómo Funciona

1. **Webpack** (`npm run prod`) actualiza `version.json` automáticamente
2. **Version Checker** en el cliente verifica cada 3 minutos
3. **Service Worker** gestiona caché y actualizaciones offline

### Invalidar Caché

```bash
# Método recomendado
npm run prod
# + Subir archivos vía FTP
# + Limpiar caché en servidor
```

### Debug de Caché

```javascript
// En consola del navegador
fetch('/version.json?_t='+Date.now())
    .then(r => r.json())
    .then(d => console.log('Versión:', d.version));
```

---

## 🔧 Instalación en Proyecto

### 1. Copiar Scripts

```bash
# Copiar a la raíz del proyecto
cp prepare-deploy.ps1 /ruta/a/tu/proyecto/
cp clear-cache.php /ruta/a/tu/proyecto/
```

### 2. Copiar Vista de Debug

```bash
# Crear directorio si no existe
mkdir -p resources/views/debug/

# Copiar vista
cp views/cache-debug.blade.php resources/views/debug/
```

### 3. Agregar Ruta

En `routes/web.php`:

```php
// Ruta para el panel de debug de caché
Route::get('admin/cache-debug', function () {
    $admin = Auth::guard('admins')->user();
    if (! $admin || ! $admin->hasRole(['admin_global'])) {
        abort(403, 'No autorizado');
    }
    return view('debug.cache-debug');
})->name('admin.cache-debug');
```

### 4. Configurar Script

Editar `prepare-deploy.ps1`:

```powershell
# Línea 25: Cambiar ruta del proyecto
$PROJECT_ROOT = "C:\ruta\a\tu\proyecto"
```

---

## 📝 Checklist de Deploy

- [ ] `npm run prod` ejecutado
- [ ] `version.json` con nueva versión
- [ ] Archivos copiados a `/public_html/`
- [ ] Código Laravel en `/public_html/produccion/` (si cambió)
- [ ] Caché limpiado en servidor
- [ ] `version.json` verificado en producción

---

## 🔒 Seguridad

- Panel de debug requiere rol `admin_global`
- `clear-cache.php` debe borrarse después de usar
- Nunca sobrescribir `.env` de producción
- Proteger `storage/` de sobrescritura

---

## 📞 Soporte

Para más información, consultar la documentación en `docs/`.

---

**Fecha de creación:** 2026-01-20  
**Proyecto:** SocialHero  
**Versión:** 1.0.0
