# ============================================================================
# SCRIPT DE PREPARACION PARA DEPLOY A PRODUCCION
# ============================================================================
#
# Este script prepara los archivos para tu estructura de produccion:
#
# Produccion:
#   public_html/           - Assets (js/, css/, version.json, sw.js, etc.)
#   public_html/produccion/ - Codigo Laravel (app/, routes/, config/, etc.)
#
# INSTRUCCIONES:
#   1. Ejecutar: npm run prod
#   2. Ejecutar: .\prepare-deploy.ps1
#   3. Subir carpeta 'deploy/' via FTP segun la guia
#
# ============================================================================

param(
    [switch]$SkipBuild,      # Saltar npm run prod
    [switch]$CleanDeploy,    # Limpiar carpeta deploy antes
    [switch]$Verbose         # Mostrar mas detalles
)

# === CONFIGURACION ===
$PROJECT_ROOT = "C:\laragon\www\devsocialhero"
$DEPLOY_DIR = "$PROJECT_ROOT\deploy"
$PUBLIC_HTML_DIR = "$DEPLOY_DIR\public_html"
$PRODUCCION_DIR = "$DEPLOY_DIR\public_html\produccion"

# Archivos/carpetas que van a public_html/ (assets publicos)
$PUBLIC_ASSETS = @(
    "public\js",
    "public\css",
    "public\images",
    "public\img",
    "public\fonts",
    "public\webfonts",
    "public\pwa",
    "public\font-awesome",
    "public\version.json",
    "public\sw.js",
    "public\manifest.json",
    "public\mix-manifest.json",
    "public\offline.html"
)

# Archivos/carpetas que van a public_html/produccion/ (codigo Laravel)
$LARAVEL_CODE = @(
    "app",
    "bootstrap",
    "config",
    "database",
    "lib",
    "resources",
    "routes",
    "storage",
    "artisan"
)

# === FUNCIONES ===

function Write-Title {
    param($Message)
    Write-Host ""
    Write-Host "============================================================" -ForegroundColor Cyan
    Write-Host " $Message" -ForegroundColor Cyan
    Write-Host "============================================================" -ForegroundColor Cyan
    Write-Host ""
}

function Write-Success {
    param($Message)
    Write-Host "  [OK] $Message" -ForegroundColor Green
}

function Write-ErrorMsg {
    param($Message)
    Write-Host "  [ERROR] $Message" -ForegroundColor Red
}

function Write-WarningMsg {
    param($Message)
    Write-Host "  [WARN] $Message" -ForegroundColor Yellow
}

function Write-Info {
    param($Message)
    Write-Host "  [INFO] $Message" -ForegroundColor Cyan
}

function Write-Step {
    param($Step, $Message)
    Write-Host ""
    Write-Host "  [$Step] $Message" -ForegroundColor Magenta
    Write-Host ("  " + ("-" * 50)) -ForegroundColor DarkGray
}

function Get-DirectorySize {
    param($Path)
    if (Test-Path $Path) {
        $size = (Get-ChildItem -Path $Path -Recurse -ErrorAction SilentlyContinue | 
                 Measure-Object -Property Length -Sum).Sum
        return [math]::Round($size / 1MB, 2)
    }
    return 0
}

function Copy-ItemSafe {
    param($Source, $Destination)
    
    if (Test-Path $Source) {
        $destDir = Split-Path -Parent $Destination
        if (-not (Test-Path $destDir)) {
            New-Item -ItemType Directory -Path $destDir -Force | Out-Null
        }
        
        if (Test-Path $Source -PathType Container) {
            Copy-Item -Path $Source -Destination $Destination -Recurse -Force
        } else {
            Copy-Item -Path $Source -Destination $Destination -Force
        }
        return $true
    }
    return $false
}

# === INICIO DEL SCRIPT ===

Write-Title "PREPARACION PARA DEPLOY A PRODUCCION"

# Verificar directorio del proyecto
Set-Location $PROJECT_ROOT
if (-not (Test-Path "artisan")) {
    Write-ErrorMsg "No se encuentra el proyecto Laravel en $PROJECT_ROOT"
    exit 1
}

Write-Info "Directorio del proyecto: $PROJECT_ROOT"

# === PASO 1: COMPILAR ASSETS ===
Write-Step "1/5" "Compilacion de Assets"

if (-not $SkipBuild) {
    Write-Info "Ejecutando npm run prod..."
    
    try {
        $buildOutput = npm run prod 2>&1
        
        if ($LASTEXITCODE -ne 0) {
            Write-ErrorMsg "Error en npm run prod"
            Write-Host $buildOutput -ForegroundColor Red
            exit 1
        }
        
        Write-Success "Assets compilados correctamente"
    } catch {
        Write-ErrorMsg "Error ejecutando npm run prod: $_"
        exit 1
    }
} else {
    Write-WarningMsg "Omitiendo compilacion (SkipBuild activo)"
    Write-Info "Asegurate de haber ejecutado 'npm run prod' antes"
}

# Verificar que version.json existe
if (-not (Test-Path "public\version.json")) {
    Write-ErrorMsg "No se encuentra public\version.json"
    Write-ErrorMsg "Por favor ejecuta 'npm run prod' primero"
    exit 1
}

# Leer version
$versionContent = Get-Content "public\version.json" | ConvertFrom-Json
$version = $versionContent.version
Write-Success "Version a desplegar: $version"

# === PASO 2: PREPARAR CARPETA DEPLOY ===
Write-Step "2/5" "Preparando Carpeta Deploy"

if ($CleanDeploy -and (Test-Path $DEPLOY_DIR)) {
    Write-Info "Limpiando carpeta deploy anterior..."
    Remove-Item -Path $DEPLOY_DIR -Recurse -Force
    Write-Success "Carpeta deploy limpiada"
}

# Crear estructura de directorios
if (-not (Test-Path $PUBLIC_HTML_DIR)) {
    New-Item -ItemType Directory -Path $PUBLIC_HTML_DIR -Force | Out-Null
}
if (-not (Test-Path $PRODUCCION_DIR)) {
    New-Item -ItemType Directory -Path $PRODUCCION_DIR -Force | Out-Null
}

Write-Success "Estructura de directorios creada"

# === PASO 3: COPIAR ASSETS A public_html/ ===
Write-Step "3/5" "Copiando Assets a public_html/"

$assetsCount = 0
$assetsFailed = 0

foreach ($asset in $PUBLIC_ASSETS) {
    $sourcePath = Join-Path $PROJECT_ROOT $asset
    $relativePath = $asset -replace "^public\\", ""
    $destPath = Join-Path $PUBLIC_HTML_DIR $relativePath
    
    if (Test-Path $sourcePath) {
        if ($Verbose) {
            Write-Host "    Copiando: $asset -> public_html\$relativePath" -ForegroundColor DarkGray
        }
        
        if (Copy-ItemSafe -Source $sourcePath -Destination $destPath) {
            $assetsCount++
        }
    } else {
        if ($Verbose) {
            Write-WarningMsg "No encontrado: $asset"
        }
        $assetsFailed++
    }
}

Write-Success "Assets copiados: $assetsCount (omitidos: $assetsFailed)"

# === PASO 4: COPIAR CODIGO LARAVEL A produccion/ ===
Write-Step "4/5" "Copiando Codigo Laravel a produccion/"

$laravelCount = 0

foreach ($item in $LARAVEL_CODE) {
    $sourcePath = Join-Path $PROJECT_ROOT $item
    $destPath = Join-Path $PRODUCCION_DIR $item
    
    if (Test-Path $sourcePath) {
        if ($Verbose) {
            Write-Host "    Copiando: $item -> produccion\$item" -ForegroundColor DarkGray
        }
        
        if (Copy-ItemSafe -Source $sourcePath -Destination $destPath) {
            $laravelCount++
        }
    }
}

# Copiar composer.json y composer.lock si existen
if (Test-Path "composer.json") {
    Copy-Item "composer.json" -Destination $PRODUCCION_DIR -Force
    $laravelCount++
}
if (Test-Path "composer.lock") {
    Copy-Item "composer.lock" -Destination $PRODUCCION_DIR -Force
    $laravelCount++
}

Write-Success "Componentes Laravel copiados: $laravelCount"

# === PASO 5: GENERAR REPORTE ===
Write-Step "5/5" "Generando Reporte"

# Calcular tamanios
$publicHtmlSize = Get-DirectorySize -Path $PUBLIC_HTML_DIR
$produccionSize = Get-DirectorySize -Path $PRODUCCION_DIR
$totalSize = $publicHtmlSize + $produccionSize

# Contar archivos
$publicHtmlFiles = (Get-ChildItem -Path $PUBLIC_HTML_DIR -Recurse -File -ErrorAction SilentlyContinue).Count
$produccionFiles = (Get-ChildItem -Path $PRODUCCION_DIR -Recurse -File -ErrorAction SilentlyContinue).Count

Write-Host ""
Write-Host "  ========================================================" -ForegroundColor Green
Write-Host "            DEPLOY PREPARADO EXITOSAMENTE                 " -ForegroundColor Green
Write-Host "  ========================================================" -ForegroundColor Green
Write-Host ""
Write-Host "  Version: $version" -ForegroundColor White
Write-Host ""
Write-Host "  Estructura generada en: $DEPLOY_DIR" -ForegroundColor White
Write-Host ""
Write-Host "  ---------------------------------------------------------" -ForegroundColor DarkGray
Write-Host "  public_html/        -> $publicHtmlFiles archivos ($publicHtmlSize MB)" -ForegroundColor Yellow
Write-Host "     css/" -ForegroundColor DarkGray
Write-Host "     js/" -ForegroundColor DarkGray
Write-Host "     version.json [CRITICO]" -ForegroundColor DarkGray
Write-Host "     sw.js [CRITICO]" -ForegroundColor DarkGray
Write-Host "     manifest.json [CRITICO]" -ForegroundColor DarkGray
Write-Host ""
Write-Host "  public_html/produccion/ -> $produccionFiles archivos ($produccionSize MB)" -ForegroundColor Yellow
Write-Host "     app/" -ForegroundColor DarkGray
Write-Host "     config/" -ForegroundColor DarkGray
Write-Host "     routes/" -ForegroundColor DarkGray
Write-Host "     resources/" -ForegroundColor DarkGray
Write-Host "     storage/" -ForegroundColor DarkGray
Write-Host "  ---------------------------------------------------------" -ForegroundColor DarkGray
Write-Host ""
Write-Host "  Tamano total: $totalSize MB" -ForegroundColor White
Write-Host ""

# Crear archivo de instrucciones
$instructionsPath = "$DEPLOY_DIR\INSTRUCCIONES_FTP.txt"
$instructions = @"
============================================================
INSTRUCCIONES DE DEPLOY VIA FTP
============================================================

Version: $version
Fecha: $(Get-Date -Format "yyyy-MM-dd HH:mm:ss")

PASO 1: Conectar a FTP
-----------------------
Host: ftp.tu-servidor.com
Usuario: tu-usuario
Puerto: 21

PASO 2: Subir Assets (OBLIGATORIO)
----------------------------------
Origen:  deploy\public_html\*
Destino: /public_html/

Incluye:
  - css/              -> Estilos compilados
  - js/               -> JavaScript compilado
  - version.json      [CRITICO] para cache
  - sw.js             [CRITICO] para PWA
  - manifest.json     [CRITICO] para PWA

PASO 3: Subir Codigo Laravel (SI cambio)
----------------------------------------
Origen:  deploy\public_html\produccion\*
Destino: /public_html/produccion/

Incluye:
  - app/              -> Controladores, modelos
  - config/           -> Configuracion
  - routes/           -> Rutas
  - resources/views/  -> Vistas
  - etc.

NO SOBRESCRIBIR:
  - /public_html/produccion/.env
  - /public_html/produccion/storage/app/
  - /public_html/produccion/storage/framework/sessions/
  - /public_html/produccion/storage/logs/

PASO 4: Limpiar Cache (DESPUES de subir)
----------------------------------------
Acceder a: https://tu-dominio.com/clear-cache.php
O ejecutar en terminal del servidor:
  cd /home/usuario/public_html/produccion
  php artisan cache:clear
  php artisan config:clear
  php artisan route:clear
  php artisan view:clear

PASO 5: Verificar Deploy
------------------------
1. Verificar version:
   https://tu-dominio.com/version.json
   
   Debe mostrar: "$version"

2. Probar el sitio:
   https://tu-dominio.com/

3. Revisar consola del navegador (F12)
   No debe haber errores 404 o de JavaScript

============================================================
"@

$instructions | Out-File -FilePath $instructionsPath -Encoding UTF8

Write-Success "Instrucciones generadas: $instructionsPath"

Write-Host ""
Write-Host "  PROXIMOS PASOS:" -ForegroundColor Magenta
Write-Host "  1. Abre FileZilla o tu cliente FTP" -ForegroundColor White
Write-Host "  2. Sube contenido de 'deploy\public_html\' a '/public_html/'" -ForegroundColor White
Write-Host "  3. Sube 'deploy\public_html\produccion\' a '/public_html/produccion/'" -ForegroundColor White
Write-Host "  4. Limpia cache en el servidor" -ForegroundColor White
Write-Host "  5. Verifica https://tu-dominio.com/version.json" -ForegroundColor White
Write-Host ""
Write-Host "  Ver instrucciones detalladas: $instructionsPath" -ForegroundColor Cyan
Write-Host ""

# Abrir carpeta deploy
Write-Host "  Abrir carpeta deploy? (s/n): " -NoNewline -ForegroundColor Yellow
$openFolder = Read-Host
if ($openFolder -eq "s" -or $openFolder -eq "S") {
    explorer.exe $DEPLOY_DIR
}

Write-Host ""
Write-Host "  [OK] Script completado exitosamente!" -ForegroundColor Green
Write-Host ""
