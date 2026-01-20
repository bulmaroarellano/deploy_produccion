# 🚀 Guía de Deploy FTP - Estructura Personalizada

## 📊 Tu Estructura de Producción

```
Servidor FTP:
/public_html/                        ← Document Root (navegador accede aquí)
├── css/                             ← Assets CSS compilados
│   ├── main.css
│   └── bootstrap-vue.css
├── js/                              ← Assets JS compilados
│   ├── main.js
│   ├── vendor.js
│   └── manifest.js
├── images/, img/, fonts/            ← Assets estáticos
├── pwa/                             ← Iconos PWA
├── version.json                     ⭐ CRÍTICO - Versión de la app
├── sw.js                            ⭐ CRÍTICO - Service Worker
├── manifest.json                    ⭐ CRÍTICO - PWA Manifest
├── mix-manifest.json                ← Laravel Mix manifest
├── index.php                        ← Entry point Laravel
├── .htaccess                        ← Reglas Apache
└── produccion/                      ← Código Laravel
    ├── app/                         ← Controladores, modelos
    ├── bootstrap/                   ← Bootstrap Laravel
    ├── config/                      ← Configuración
    ├── database/                    ← Migraciones, seeders
    ├── lib/                         ← Librerías custom
    ├── resources/                   ← Views, assets fuente
    ├── routes/                      ← Definición de rutas
    ├── storage/                     ← Logs, cache, sessions
    ├── vendor/                      ← Dependencias Composer
    └── .env                         ← Configuración ambiente
```

---

## 🎯 Workflow de Deploy

### Paso 1: Compilar en Local

```powershell
# En tu PC (c:\laragon\www\devsocialhero)
npm run prod
```

**Esto genera:**
- `public/js/main.js`, `vendor.js`, etc.
- `public/css/main.css`, etc.
- `public/version.json` (con nueva versión)
- Actualiza `public/sw.js`
- Actualiza `public/manifest.json`

---

### Paso 2: Preparar Archivos para Deploy

**Opción A: Usar el Script (Recomendado)**

```powershell
# Ejecuta el script de preparación
.\prepare-deploy.ps1

# Esto crea:
# deploy/
# ├── public_html/           ← Para subir a /public_html/
# │   ├── css/
# │   ├── js/
# │   ├── version.json
# │   ├── sw.js
# │   └── manifest.json
# └── public_html/produccion/ ← Para subir a /public_html/produccion/
#     ├── app/
#     ├── config/
#     └── ...
```

**Opción B: Mapeo Manual**

| Local | → | FTP Producción |
|-------|---|----------------|
| `public/js/*` | → | `/public_html/js/*` |
| `public/css/*` | → | `/public_html/css/*` |
| `public/version.json` | → | `/public_html/version.json` |
| `public/sw.js` | → | `/public_html/sw.js` |
| `public/manifest.json` | → | `/public_html/manifest.json` |
| `public/mix-manifest.json` | → | `/public_html/mix-manifest.json` |
| `public/pwa/*` | → | `/public_html/pwa/*` |
| `public/images/*` | → | `/public_html/images/*` |
| `app/*` | → | `/public_html/produccion/app/*` |
| `config/*` | → | `/public_html/produccion/config/*` |
| `routes/*` | → | `/public_html/produccion/routes/*` |
| `resources/views/*` | → | `/public_html/produccion/resources/views/*` |
| `database/*` | → | `/public_html/produccion/database/*` |

---

### Paso 3: Subir vía FTP

#### Usando FileZilla:

1. **Conectar:**
   ```
   Host: ftp.tu-servidor.com
   User: tu-usuario
   Pass: ********
   Port: 21
   ```

2. **Navegación:**
   ```
   Local (izquierda):    C:\laragon\www\devsocialhero\deploy\
   Remoto (derecha):     /public_html/
   ```

3. **Subir public_html/:**
   - Seleccionar contenido de `deploy\public_html\` (no la carpeta, el contenido)
   - Arrastrar a `/public_html/` remoto
   - Confirmar sobrescritura

4. **Subir produccion/ (si cambió código):**
   - Seleccionar `deploy\public_html\produccion\*`
   - Arrastrar a `/public_html/produccion/`
   - ⚠️ **NO sobrescribir** `.env`, `storage/app/`, `storage/logs/`

---

### Paso 4: Limpiar Caché en Servidor

**Opción A: Script PHP (Si no tienes terminal)**

1. Subir `clear-cache.php` a `/public_html/produccion/`
2. Acceder: `https://tu-dominio.com/../clear-cache.php`
3. O mover temporalmente a `/public_html/clear-cache.php`
4. Acceder: `https://tu-dominio.com/clear-cache.php`
5. **IMPORTANTE:** Borrar el archivo después

**Opción B: Terminal SSH (Si tienes acceso)**

```bash
ssh usuario@servidor
cd /home/usuario/public_html/produccion
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

**Opción C: Panel de Control (cPanel)**

Si tu hosting tiene "Terminal" o "PHP Shell":
```bash
cd ~/public_html/produccion
php artisan cache:clear
```

---

### Paso 5: Verificar Deploy

#### Verificar versión:

```bash
curl https://tu-dominio.com/version.json
```

Debe mostrar la nueva versión:
```json
{
  "version": "2.1.1768934567"
}
```

#### En el navegador:

```javascript
// F12 → Consola
fetch('/version.json?_t='+Date.now())
    .then(r => r.json())
    .then(d => console.log('Versión:', d.version));
```

#### Verificar assets:

```
✅ https://tu-dominio.com/js/main.js (debe cargar)
✅ https://tu-dominio.com/css/main.css (debe cargar)
✅ https://tu-dominio.com/sw.js (debe cargar)
```

---

## 📋 Mapeo Detallado de Archivos

### Assets (SIEMPRE subir a /public_html/)

| Archivo/Carpeta | Prioridad | Descripción |
|-----------------|-----------|-------------|
| `js/main.js` | ⭐⭐⭐ | App principal Vue |
| `js/vendor.js` | ⭐⭐⭐ | Librerías (Vue, Element UI, etc.) |
| `js/manifest.js` | ⭐⭐⭐ | Webpack manifest |
| `js/pwa-main.js` | ⭐⭐ | Bundle ligero para PWA |
| `js/version-checker.js` | ⭐⭐ | Verificador de versión |
| `js/uris/` | ⭐⭐ | Configuración de APIs |
| `js/components/` | ⭐⭐ | Componentes standalone |
| `css/main.css` | ⭐⭐⭐ | Estilos principales |
| `css/bootstrap-vue.css` | ⭐⭐⭐ | Estilos Bootstrap Vue |
| `css/vuetify-styles.css` | ⭐⭐ | Estilos Vuetify |
| `version.json` | ⭐⭐⭐ | **CRÍTICO** - Versión actual |
| `sw.js` | ⭐⭐⭐ | **CRÍTICO** - Service Worker |
| `manifest.json` | ⭐⭐⭐ | **CRÍTICO** - PWA manifest |
| `mix-manifest.json` | ⭐⭐ | Laravel Mix rutas |
| `pwa/` | ⭐⭐ | Iconos PWA |
| `images/`, `img/` | ⭐ | Solo si cambiaron |
| `fonts/`, `webfonts/` | ⭐ | Solo si cambiaron |

### Código Laravel (Subir a /public_html/produccion/ SI cambió)

| Carpeta | Cuándo Subir |
|---------|--------------|
| `app/` | Si cambiaste controladores, modelos, middleware |
| `config/` | Si cambiaste configuración |
| `routes/` | Si cambiaste rutas |
| `resources/views/` | Si cambiaste vistas Blade |
| `database/migrations/` | Si agregaste migraciones |
| `bootstrap/` | Casi nunca |
| `composer.json` | Si agregaste dependencias |

### NUNCA Sobrescribir

| Archivo | Razón |
|---------|-------|
| `.env` | Configuración única de producción |
| `storage/app/*` | Archivos subidos por usuarios |
| `storage/framework/sessions/*` | Sesiones activas |
| `storage/logs/*` | Logs importantes |
| `vendor/` | Solo si cambió composer.json |

---

## ⚡ Flujos de Deploy Rápido

### Solo cambios de Frontend (CSS/JS/Vue)

```powershell
# 1. Compilar
npm run prod

# 2. Subir solo assets
# FTP: public/js/* → /public_html/js/*
# FTP: public/css/* → /public_html/css/*
# FTP: public/version.json → /public_html/version.json
# FTP: public/sw.js → /public_html/sw.js
# FTP: public/manifest.json → /public_html/manifest.json

# 3. NO necesitas limpiar caché de Laravel
# Los usuarios actualizan en ~3 min automáticamente
```

### Cambios de Backend (PHP/Controllers/Routes)

```powershell
# 1. Compilar (por si cambiaron vistas)
npm run prod

# 2. Subir assets + código
# FTP: public/* → /public_html/* (assets)
# FTP: app/* → /public_html/produccion/app/*
# FTP: routes/* → /public_html/produccion/routes/*
# FTP: config/* → /public_html/produccion/config/*

# 3. Limpiar caché de Laravel (OBLIGATORIO)
# Via clear-cache.php o SSH
```

### Deploy Completo (Release Mayor)

```powershell
# 1. Usar script de preparación
.\prepare-deploy.ps1

# 2. Subir TODO vía FTP
# deploy/public_html/* → /public_html/*

# 3. Limpiar caché
# 4. Ejecutar migraciones si hay nuevas
# 5. Verificar todo
```

---

## 🚨 Troubleshooting

### Error: "Los cambios no se ven"

**Diagnóstico:**
```bash
curl https://tu-dominio.com/version.json
```

**Si muestra versión vieja:**
1. No subiste `version.json`
2. Caché no se limpió
3. FTP subió a ubicación incorrecta

**Solución:**
1. Verificar que `version.json` está en `/public_html/version.json`
2. Limpiar caché del servidor
3. Esperar 3 minutos (version-checker)

---

### Error: "404 en archivos JS/CSS"

**Causa:** Assets no están en `/public_html/`

**Verificar en navegador:**
```
https://tu-dominio.com/js/main.js
https://tu-dominio.com/css/main.css
```

**Si dan 404:**
1. Revisar que subiste a `/public_html/js/` no a `/public_html/produccion/public/js/`
2. Verificar que los archivos existen en el servidor

---

### Error: "500 Internal Server Error"

**Causa común:** Permisos de storage/

**Solución:**
```bash
# En SSH o desde cPanel File Manager
chmod -R 775 /public_html/produccion/storage
chmod -R 775 /public_html/produccion/bootstrap/cache
```

---

### Error: "Class not found" o "Route not found"

**Causa:** Caché no limpiado

**Solución:**
```bash
# Limpiar TODO el caché
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear
```

---

## 📱 Verificación del Sistema de Caché

### Después de cada deploy, verificar:

1. **Versión correcta:**
   ```
   https://tu-dominio.com/version.json
   ```

2. **Service Worker:**
   - F12 → Application → Service Workers
   - Debe mostrar la nueva versión

3. **PWA funcional:**
   - Probar en modo incógnito
   - Probar instalación

4. **Console sin errores:**
   - F12 → Console
   - No debe haber errores 404 o JS

---

## 🎯 Checklist de Deploy

### Antes de Subir:
- [ ] `npm run prod` ejecutado sin errores
- [ ] `version.json` tiene nueva versión
- [ ] Archivos de `public/` listos
- [ ] Código de backend listo (si cambió)

### Durante FTP:
- [ ] Assets subidos a `/public_html/`
- [ ] `version.json` subido ⭐
- [ ] `sw.js` subido ⭐
- [ ] `manifest.json` subido ⭐
- [ ] Código subido a `/public_html/produccion/` (si aplica)
- [ ] NO sobrescribir `.env`
- [ ] NO sobrescribir `storage/`

### Después de Subir:
- [ ] Caché de Laravel limpiado
- [ ] `version.json` verificado en navegador
- [ ] Sitio funciona correctamente
- [ ] Console sin errores
- [ ] `clear-cache.php` eliminado (si lo usaste)

---

## 📁 Archivos del Proyecto

| Archivo | Propósito |
|---------|-----------|
| `prepare-deploy.ps1` | Script de preparación para deploy |
| `clear-cache.php` | Limpiador de caché sin terminal |
| `deploy-ftp.ps1` | Script FTP automatizado (opcional) |
| `docs/DEPLOY_FTP_CUSTOM.md` | Esta guía |

---

**Fecha:** 2026-01-20  
**Estructura:** Personalizada (public_html + produccion)  
**Versión de Guía:** 1.0.0
