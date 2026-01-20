# 🚀 Workflow de Deploy para Producción

## ✅ Tu Situación es NORMAL y CORRECTA

**Ejecutar `npm run prod` en local antes de subir a producción es el flujo estándar.**

Producción NO ejecuta `npm run prod` porque:
- 📦 No tiene Node.js instalado (común en shared hosting)
- ⚡ Más rápido (no compila en servidor)
- 🔒 Más seguro (no instala dependencias en prod)
- 💰 Ahorra recursos del servidor

---

## 🎯 Workflow Completo Paso a Paso

### 1️⃣ **Hacer Cambios en Código**

```bash
# Trabajas normalmente en:
# - resources/assets/js/
# - resources/assets/sass/
# - resources/assets/less/
# - resources/views/
```

Durante desarrollo, usa `npm run watch` para ver cambios inmediatamente.

---

### 2️⃣ **Compilar para Producción**

```bash
# Detener npm run watch si está corriendo
# Ctrl+C en el terminal

# Compilar assets optimizados
npm run prod
```

**¿Qué hace esto?**
- ✅ Minifica JS y CSS
- ✅ Optimiza imágenes
- ✅ Genera `version.json` con nueva versión
- ✅ Actualiza `sw.js` con nueva versión de caché
- ✅ Actualiza `manifest.json`
- ✅ Elimina código muerto (tree-shaking)
- ✅ Aplica PurgeCSS en producción

**Archivos generados/actualizados:**
```
public/
├── js/
│   ├── main.js           ← Minificado
│   ├── vendor.js         ← Minificado
│   ├── manifest.js       ← Actualizado
│   ├── pwa-main.js       ← Minificado
│   └── [otros archivos]
├── css/
│   ├── main.css          ← Minificado + PurgeCSS
│   └── [otros archivos]
├── version.json          ← Nueva versión (CRÍTICO)
├── sw.js                 ← Nueva versión de caché
├── manifest.json         ← Actualizado
└── mix-manifest.json     ← Actualizado (Laravel Mix)
```

---

### 3️⃣ **Verificar Compilación**

```bash
# Ver que version.json cambió
cat public/version.json

# Ver tamaño de archivos (deben ser pequeños)
ls -lh public/js/main.js
ls -lh public/css/main.css

# Verificar que no hay errores
# (npm run prod debe terminar sin errores)
```

**Ejemplo de version.json:**
```json
{
    "version": "2.1.1768934567",
    "timestamp": 1768934567,
    "build": "build-2026-01-20-11-29-27"
}
```

---

### 4️⃣ **⚠️ CRÍTICO: Actualizar .gitignore**

**PROBLEMA:** Tu `.gitignore` actual tiene:
```gitignore
/public/*    # Ignora TODO en public
```

Esto significa que los archivos compilados **NO se suben a Git**.

**SOLUCIÓN:** Ver archivo `docs/GITIGNORE_UPDATES.md` y aplicar los cambios.

**Resumen rápido:**
1. Abrir `.gitignore`
2. Después de línea 57 (`!/public/mix-manifest.json`), agregar excepciones para:
   - `!/public/js/`
   - `!/public/js/main.js`
   - `!/public/js/vendor.js`
   - `!/public/css/`
   - `!/public/css/main.css`
   - etc.

**Sin esto, tus cambios NUNCA llegarán a producción.**

---

### 5️⃣ **Agregar Archivos a Git**

```bash
# Ver estado actual
git status

# Deberías ver algo como:
# modified:   public/js/main.js
# modified:   public/css/main.css
# modified:   public/version.json
# modified:   public/sw.js

# Agregar TODOS los archivos públicos compilados
git add public/js/
git add public/css/
git add public/version.json
git add public/sw.js
git add public/manifest.json
git add public/mix-manifest.json

# O más simple (si .gitignore está bien configurado):
git add public/

# Agregar tus cambios en código fuente también
git add resources/
git add routes/
# etc.
```

---

### 6️⃣ **Commit con Mensaje Descriptivo**

```bash
# Obtener versión para el mensaje
VERSION=$(cat public/version.json | grep version | cut -d'"' -f4)

# Commit con versión
git commit -m "feat: [Descripción de cambios] - Build v$VERSION"

# Ejemplos:
git commit -m "feat: Nueva funcionalidad PWA - Build v2.1.1768934567"
git commit -m "fix: Corrección de caché - Build v2.1.1768934567"
git commit -m "style: Actualización de diseño - Build v2.1.1768934567"
```

---

### 7️⃣ **Push a Repositorio**

```bash
# Push a la rama principal
git push origin main

# O si usas otra rama:
git push origin tu-rama
```

---

### 8️⃣ **Deploy a Producción**

Depende de tu método de deploy:

#### **Opción A: Auto-deploy (GitHub Actions, GitLab CI, etc.)**
- Los archivos se despliegan automáticamente
- Esperar ~2-5 minutos

#### **Opción B: Deploy Manual (FTP, SSH, etc.)**
```bash
# Si usas rsync:
rsync -avz --exclude 'node_modules' \
  --exclude 'vendor' \
  --exclude '.env' \
  ./ usuario@servidor:/ruta/proyecto/

# Si usas FTP:
# Subir manualmente los archivos de public/js/ y public/css/
```

#### **Opción C: Git Pull en Servidor**
```bash
# SSH al servidor
ssh usuario@servidor

# Ir al directorio del proyecto
cd /ruta/proyecto

# Pull de cambios
git pull origin main

# ⚠️ NO ejecutar npm run prod aquí
# Los archivos ya vienen compilados
```

---

### 9️⃣ **Limpiar Caché en Servidor (Laravel)**

```bash
# En el servidor, ejecutar:
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Opcional pero recomendado:
php artisan optimize
```

---

### 🔟 **Verificar en Producción**

```bash
# Verificar que version.json se actualizó
curl https://tu-dominio.com/version.json

# Debería mostrar la nueva versión
```

**En navegador:**
1. Abrir DevTools (F12)
2. Consola:
```javascript
fetch('/version.json?_t='+Date.now())
    .then(r=>r.json())
    .then(console.log);
```

---

### 1️⃣1️⃣ **Esperar Actualización Automática**

Los usuarios verán la actualización automáticamente en **~3 minutos** gracias a:
- ✅ `version-checker.js` chequea cada 3 minutos
- ✅ Detecta nueva versión
- ✅ Fuerza recarga automática
- ✅ Service Worker se actualiza

**NO es necesario que los usuarios limpien caché manualmente.**

---

## 🎯 Resumen del Workflow

```
1. Hacer cambios en código
   ↓
2. npm run prod en LOCAL
   ↓
3. Verificar version.json
   ↓
4. git add public/
   ↓
5. git commit -m "..."
   ↓
6. git push
   ↓
7. Deploy a producción (Git pull o FTP)
   ↓
8. php artisan cache:clear en servidor
   ↓
9. ✅ Usuarios actualizan en ~3 min
```

---

## 🚨 Errores Comunes y Soluciones

### Error 1: "Los cambios no se ven en producción"

**Diagnóstico:**
```bash
# En servidor, verificar version.json
cat public/version.json
```

**Posibles causas:**
1. ❌ No ejecutaste `npm run prod` en local
2. ❌ No hiciste commit de `public/`
3. ❌ `.gitignore` está bloqueando los archivos
4. ❌ No hiciste push

**Solución:**
```bash
# En local:
npm run prod
git add public/
git commit -m "Build assets"
git push

# En servidor:
git pull
php artisan cache:clear
```

---

### Error 2: "Git dice que public/ está ignorado"

**Causa:** `.gitignore` tiene `/public/*` sin excepciones.

**Solución:**
1. Ver `docs/GITIGNORE_UPDATES.md`
2. Agregar excepciones para archivos compilados
3. Volver a hacer `git add public/`

---

### Error 3: "npm run prod falla"

**Diagnóstico:**
```bash
# Ver error completo
npm run prod 2>&1 | more
```

**Posibles causas:**
1. ❌ Falta alguna dependencia
2. ❌ Error en código Vue/JS
3. ❌ Memoria insuficiente

**Solución:**
```bash
# Reinstalar dependencias
rm -rf node_modules
npm install

# Intentar de nuevo
npm run prod

# Si falta memoria:
export NODE_OPTIONS="--max-old-space-size=4096"
npm run prod
```

---

### Error 4: "Service Worker no se actualiza en usuarios"

**Causa:** Nueva versión no llegó o caché muy agresivo.

**Solución:**
```bash
# 1. Verificar que version.json cambió en servidor
curl https://tu-dominio.com/version.json

# 2. Si está actualizado, esperar 3 minutos
# 3. O pedir a usuarios ir a:
https://tu-dominio.com/admin/cache-debug
# Y limpiar caché
```

---

## 📊 Checklist de Deploy

Antes de cada deploy, verificar:

- [ ] **Local:**
  - [ ] Código funciona correctamente
  - [ ] `npm run prod` completó sin errores
  - [ ] `version.json` tiene nueva versión
  - [ ] Archivos en `public/js/` y `public/css/` actualizados
  
- [ ] **Git:**
  - [ ] `.gitignore` permite archivos compilados
  - [ ] `git status` muestra archivos compilados
  - [ ] Commit incluye `public/`
  - [ ] Push exitoso
  
- [ ] **Producción:**
  - [ ] Deploy completado
  - [ ] `version.json` actualizado en servidor
  - [ ] Caché de Laravel limpiado
  - [ ] Verificación en navegador

- [ ] **Post-Deploy:**
  - [ ] Testing básico en producción
  - [ ] Verificar que usuarios reciben actualización
  - [ ] Monitorear errores en logs

---

## 🔧 Automatización (Opcional)

### Script de Deploy Automatizado

Crear `.scripts/deploy.sh`:

```bash
#!/bin/bash

echo "🚀 Iniciando deploy..."

# 1. Compilar
echo "📦 Compilando assets..."
npm run prod || exit 1

# 2. Obtener versión
VERSION=$(cat public/version.json | grep version | cut -d'"' -f4)
echo "📌 Versión: $VERSION"

# 3. Git
echo "📝 Commit y push..."
git add public/
git add resources/
git commit -m "feat: Deploy ${VERSION}" || exit 1
git push origin main || exit 1

echo "✅ Deploy completado!"
echo "⏰ Usuarios actualizarán en ~3 minutos"
```

**Uso:**
```bash
chmod +x .scripts/deploy.sh
./.scripts/deploy.sh
```

---

## 🎓 Best Practices

### ✅ HACER

1. **Siempre** `npm run prod` antes de commit
2. **Verificar** `version.json` cambió
3. **Incluir** archivos de `public/` en commit
4. **Probar** en local antes de deploy
5. **Limpiar** caché de Laravel después de deploy

### ❌ NO HACER

1. **NO** hacer `npm run prod` en producción
2. **NO** editar archivos de `public/js/` directamente
3. **NO** olvidar hacer commit de `public/`
4. **NO** hacer deploy sin verificar versión
5. **NO** hacer push sin probar localmente

---

## 📞 Soporte

Si tienes problemas:

1. **Revisar:** `docs/CACHE_INVALIDATION_GUIDE.md`
2. **Debug:** Ir a `/admin/cache-debug`
3. **Verificar:** Que `.gitignore` permita archivos compilados
4. **Logs:** Revisar `storage/logs/laravel.log`

---

**Fecha:** 2026-01-20  
**Versión:** 1.0.0
