# 🔧 Actualización de .gitignore para Producción

## Problema Detectado

El archivo `.gitignore` actual tiene:
```gitignore
/public/*      # Línea 38 - Ignora TODO en public
/docs          # Línea 131 - Ignora docs
```

Esto significa que los archivos compilados por `npm run prod` **NO se suben a Git** y por lo tanto **NO llegan a producción**.

---

## Solución: Agregar Excepciones

Agregar estas líneas **DESPUÉS de la línea 57** (después de `!/public/mix-manifest.json`):

```gitignore
# === Assets Compilados (Crítico para producción) === #
# Estos archivos son generados por 'npm run prod' en local
# y DEBEN subirse a Git para llegar a producción

# JavaScript compilado - Archivos principales
!/public/js/
!/public/js/main.js
!/public/js/vendor.js
!/public/js/manifest.js
!/public/js/pwa-main.js
!/public/js/version-checker.js
!/public/js/navbar-auth-listener.js
!/public/js/navbar-reactive-updater.js
!/public/js/accesoDirecto.js
!/public/js/modal-fix-force.js
!/public/js/micuenta.js
!/public/js/micuenta.forms.js
!/public/js/micuenta.likeproyecto.js
!/public/js/micuenta.voluntariado.js
!/public/js/menu-hover-expand.js
!/public/js/logout-helper.js
!/public/js/auth-sync.js

# JavaScript compilado - Subdirectorios
!/public/js/uris/
!/public/js/uris/**
!/public/js/components/
!/public/js/components/**

# CSS compilado
!/public/css/
!/public/css/main.css
!/public/css/bootstrap-vue.css
!/public/css/vuetify-styles.css
!/public/css/fonts/
!/public/css/fonts/**
```

---

## Para la documentación

**CAMBIAR la línea 131:**

```gitignore
# Antes (línea 131):
/docs

# Después:
/docs/*
!/docs/*.md
!/docs/*.js
```

Esto permitirá que la documentación de caché se suba.

---

## Aplicar los Cambios

### Opción 1: Manual (Recomendado)

1. Abrir `.gitignore`
2. Ir a línea 57
3. Agregar las nuevas líneas después de `!/public/mix-manifest.json`
4. Ir a línea 131
5. Cambiar `/docs` por `/docs/*` y agregar excepciones

### Opción 2: Usar este archivo

```bash
# Ver diferencias
cat docs/GITIGNORE_UPDATES.md

# Aplicar manualmente las secciones marcadas
```

---

## Verificar que Funcionó

Después de actualizar `.gitignore`:

```bash
# Ver estado de archivos compilados
git status public/js/main.js
git status public/css/main.css
git status public/version.json

# Si dice "untracked", hacer:
git add public/js/main.js
git add public/css/main.css  
git add public/version.json

# Si dice "Changes not staged", hacer:
git add -u public/

# Verificar docs
git status docs/
```

Deberías ver estos archivos listos para commit, no ignorados.

---

## Workflow Completo Después de Actualizar

```bash
# 1. Compilar assets
npm run prod

# 2. Ver qué cambió
git status

# 3. Agregar TODO lo compilado
git add public/js/
git add public/css/
git add public/version.json
git add public/sw.js
git add public/manifest.json

# 4. Commit
git commit -m "Build assets for production"

# 5. Push
git push origin main
```

---

## IMPORTANTE

**Antes** de esto, tu producción probablemente tenía archivos viejos que nunca se actualizaban.

**Después** de esto:
- ✅ Cada `npm run prod` + commit actualizará producción
- ✅ La invalidación de caché funcionará correctamente
- ✅ Los usuarios verán cambios automáticamente

---

**Fecha:** 2026-01-20  
**Prioridad:** CRÍTICA - Sin esto, npm run prod no tiene efecto en producción
