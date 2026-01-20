# 🚀 Guía de Deploy para FTP

## Situación

**Subes archivos a producción vía FTP** (FileZilla, WinSCP, etc.)

**Esto significa:**
- ✅ **NO necesitas** Git en el servidor
- ✅ **NO te afecta** el problema del `.gitignore`
- ✅ Control total de qué archivos subes
- ⚠️ **Debes tener cuidado** de subir los archivos correctos

---

## 🎯 Workflow Completo para FTP

### Paso 1: Preparar Local

```bash
# 1. Hacer tus cambios en código
# Trabajar normalmente en resources/, app/, routes/, etc.

# 2. Compilar assets para producción
npm run prod

# 3. Verificar que completó sin errores
# Debe terminar con ✅ en consola

# 4. Verificar nueva versión
cat public/version.json
```

**CRÍTICO:** Siempre `npm run prod` ANTES de subir archivos.

---

### Paso 2: Subir Archivos vía FTP

#### Opción A: Manual (FileZilla, WinSCP)

**Archivos/carpetas a subir:**

```
📤 SIEMPRE SUBIR:

public/
├── css/
│   ├── main.css              ⭐ COMPILADO
│   ├── bootstrap-vue.css     ⭐ COMPILADO
│   └── vuetify-styles.css    ⭐ COMPILADO
├── js/
│   ├── main.js               ⭐ COMPILADO
│   ├── vendor.js             ⭐ COMPILADO
│   ├── manifest.js           ⭐ COMPILADO
│   ├── pwa-main.js           ⭐ COMPILADO
│   ├── version-checker.js    ⭐ COMPILADO
│   ├── uris/                 ⭐ TODO
│   └── components/           ⭐ TODO
├── version.json              ⭐⭐ MUY IMPORTANTE
├── sw.js                     ⭐⭐ MUY IMPORTANTE
├── manifest.json             ⭐⭐ MUY IMPORTANTE
├── mix-manifest.json         ⭐ IMPORTANTE
├── pwa/                      ⭐ SI CAMBIÓ
├── images/                   Si cambiaste imágenes
├── img/                      Si cambiaste imágenes
└── offline.html              Si cambió

app/                          Si hiciste cambios backend
config/                       Si cambiaste configuración
database/migrations/          Si agregaste migraciones
resources/views/              Si cambiaste vistas
routes/                       Si cambiaste rutas
```

**Archivos/carpetas a NO subir:**

```
❌ NUNCA SUBIR:

.env                          ← Cada ambiente tiene el suyo
node_modules/                 ← Muy pesado, no necesario
vendor/                       ← Solo si el servidor tiene Composer
.git/                         ← No necesario
tests/                        ← No necesario en producción
storage/framework/cache/*     ← NO sobrescribir
storage/framework/sessions/*  ← NO sobrescribir
storage/logs/*                ← NO sobrescribir (datos del servidor)
package.json                  ← No necesario
webpack.mix.js                ← No necesario
*.md                          ← Documentación no necesaria
```

---

#### Opción B: Script Automatizado (PowerShell)

He creado un script para ti: **`deploy-ftp.ps1`**

**Configuración:**

1. Abrir `deploy-ftp.ps1`
2. Editar líneas 15-20:

```powershell
$FTP_HOST = "ftp.tu-servidor.com"           # Tu servidor
$FTP_USER = "usuario"                        # Tu usuario
$FTP_PASS = "password"                       # Tu contraseña
$FTP_PATH = "/public_html/proyecto"         # Ruta en servidor
$LOCAL_PATH = "C:\laragon\www\devsocialhero" # Ya configurado
```

**Uso:**

```powershell
# 1. Compilar primero
npm run prod

# 2. Ejecutar script
.\deploy-ftp.ps1

# 3. Confirmar cuando pregunte
# ¿Continuar con el deploy? (s/n): s

# 4. Esperar a que termine
```

**El script:**
- ✅ Verifica que `npm run prod` se haya ejecutado
- ✅ Muestra la versión a desplegar
- ✅ Pide confirmación
- ✅ Sube archivos críticos automáticamente
- ✅ Muestra resumen del deploy

---

### Paso 3: Limpiar Caché en Servidor

**IMPORTANTE:** Después de subir archivos, debes limpiar caché de Laravel.

#### Opción A: Panel de Control (cPanel, Plesk)

Si tu hosting tiene PHP terminal:

```bash
cd /ruta/a/tu/proyecto
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

#### Opción B: Script PHP

Si no tienes acceso a terminal, crear `clear-cache.php` en root:

```php
<?php
// clear-cache.php
// Subir este archivo y acceder via navegador

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<pre>";
echo "Limpiando cachés...\n\n";

// Cache
$kernel->call('cache:clear');
echo "✅ Cache cleared\n";

// Config
$kernel->call('config:clear');
echo "✅ Config cleared\n";

// Route
$kernel->call('route:clear');
echo "✅ Routes cleared\n";

// View
$kernel->call('view:clear');
echo "✅ Views cleared\n";

echo "\n✅ Cachés limpiados exitosamente!";
echo "</pre>";

// Opcional: borrar este archivo después de usarlo
// unlink(__FILE__);
?>
```

**Uso:**
1. Subir `clear-cache.php` vía FTP a la raíz
2. Visitar: `https://tu-dominio.com/clear-cache.php`
3. Debería mostrar: "✅ Cachés limpiados exitosamente!"
4. **IMPORTANTE:** Borrar el archivo después de usarlo (seguridad)

---

### Paso 4: Verificar Deploy

```bash
# Ver versión en producción
curl https://tu-dominio.com/version.json

# Debería mostrar la nueva versión
```

**En navegador:**
1. Abrir DevTools (F12)
2. Consola:
```javascript
fetch('/version.json?_t='+Date.now())
    .then(r=>r.json())
    .then(d => console.log('Versión:', d.version));
```

---

## 📋 Checklist de Deploy FTP

Antes de cada deploy:

- [ ] **Local - Preparación**
  - [ ] Código funciona correctamente en local
  - [ ] `npm run prod` completó sin errores
  - [ ] `version.json` tiene nueva versión
  - [ ] Verificar archivos compilados en `public/`

- [ ] **FTP - Subir Archivos**
  - [ ] Archivos de `public/js/` actualizados
  - [ ] Archivos de `public/css/` actualizados
  - [ ] `public/version.json` subido ⭐
  - [ ] `public/sw.js` subido ⭐
  - [ ] `public/manifest.json` subido ⭐
  - [ ] Código backend si cambió (`app/`, `routes/`, etc.)
  - [ ] Vistas si cambiaron (`resources/views/`)

- [ ] **Servidor - Post-Deploy**
  - [ ] Caché de Laravel limpiado
  - [ ] Verificar `version.json` en producción
  - [ ] Testing básico en navegador

- [ ] **Usuarios**
  - [ ] Esperar ~3 minutos
  - [ ] Verificar que usuarios reciben actualización
  - [ ] Monitorear errores si es deploy grande

---

## 🚨 Errores Comunes con FTP

### Error 1: "Los cambios no se ven"

**Posibles causas:**
1. ❌ Olvidaste ejecutar `npm run prod`
2. ❌ Subiste archivos viejos
3. ❌ No subiste `version.json`
4. ❌ No limpiaste caché de Laravel

**Solución:**
```bash
# En local:
npm run prod
cat public/version.json  # Anotar versión

# Subir vía FTP:
# - public/version.json
# - public/js/main.js
# - public/css/main.css
# - public/sw.js

# En servidor:
# Limpiar caché (ver Paso 3)

# Verificar:
curl https://tu-dominio.com/version.json
```

---

### Error 2: "Sobrescribí archivos importantes"

**Síntomas:**
- Usuarios perdieron sesión
- Errores 500 en el sitio
- Pérdida de datos

**Causa:** Sobrescribiste archivos en `storage/`

**Prevención:**
```
❌ NUNCA sobrescribir:
- storage/app/*
- storage/framework/sessions/*
- storage/logs/*
- .env
```

**Solución:**
Si ya sobrescribiste, necesitas restaurar desde backup.

---

### Error 3: "Los assets no cargan (404)"

**Causa:** No subiste todos los archivos compilados

**Solución:**
```bash
# Verificar que existan en servidor:
https://tu-dominio.com/js/main.js
https://tu-dominio.com/css/main.css
https://tu-dominio.com/version.json

# Si no existen, subirlos vía FTP
```

---

### Error 4: "Warning: file_put_contents permission denied"

**Causa:** Laravel no puede escribir en `storage/` o `bootstrap/cache/`

**Solución:**

En el servidor, configurar permisos:

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# O si tienes problemas:
chmod -R 777 storage
chmod -R 777 bootstrap/cache
# (Solo temporal, no recomendado permanente)
```

---

## 🔧 Herramientas Recomendadas

### FileZilla (Gratis)

**Configuración:**
1. File → Site Manager
2. New Site
3. Protocol: FTP
4. Host: ftp.tu-servidor.com
5. User/Password: tus credenciales
6. Transfer Settings → Concurrent transfers: 3

**Filtros para excluir:**
```
View → Filename Filters → Edit

Exclude:
  node_modules
  vendor
  .git
  .env
  storage/framework/cache
  storage/framework/sessions
  storage/logs
  tests
```

---

### WinSCP (Gratis)

**Ventajas sobre FileZilla:**
- ✅ Sincronización automática
- ✅ Keep remote directory up to date
- ✅ Scripts automatizados

**Configuración de Sincronización:**
```
Commands → Keep Remote Directory up to date

Local: C:\laragon\www\devsocialhero\public
Remote: /public_html/proyecto/public

✅ Delete files
✅ Subdirectories
Filters: 
  Exclude: node_modules;vendor;.git;.env
```

---

## 🎯 Resumen Rápido

```
1. npm run prod
   ↓
2. Subir vía FTP:
   • public/js/
   • public/css/
   • public/version.json ⭐
   • public/sw.js ⭐
   • public/manifest.json ⭐
   ↓
3. Limpiar caché en servidor
   ↓
4. Verificar version.json
   ↓
5. ✅ Usuarios actualizan en ~3 min
```

---

## 📝 Notas Importantes

### Sobre .gitignore

Si usas FTP:
- El `.gitignore` **NO afecta** lo que llega a producción
- Solo afecta tu repositorio Git local
- Puedes dejarlo como está o arreglarlo (para el repo)

### Sobre Vendor

Si tu servidor **NO tiene** Composer:
- ✅ Debes subir `vendor/` completo
- ⚠️ Es pesado (~100-300 MB)
- Subir solo la primera vez o cuando agregues dependencias

Si tu servidor **SÍ tiene** Composer:
- ❌ No subas `vendor/`
- Ejecuta `composer install --no-dev` en el servidor

### Sobre Permisos

Después de subir archivos, verificar permisos:
```
storage/        → 775 o 777
bootstrap/cache → 775 o 777
```

---

## 📞 Necesitas Ayuda?

**Guías relacionadas:**
- `DEPLOY_WORKFLOW.md` - Workflow general
- `CACHE_INVALIDATION_GUIDE.md` - Sistema de caché
- `RESUMEN_CACHE.md` - Resumen ejecutivo

**Herramientas:**
- `deploy-ftp.ps1` - Script automatizado
- `/admin/cache-debug` - Panel de debug

---

**Fecha:** 2026-01-20  
**Versión:** 1.0.0  
**Deploy Method:** FTP
