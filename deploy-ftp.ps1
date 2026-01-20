# ========================================
# Deploy a Producción vía FTP
# ========================================
#
# INSTRUCCIONES DE USO:
# 1. Editar las variables de configuración (líneas 15-20)
# 2. Ejecutar: npm run prod (ANTES de correr este script)
# 3. Ejecutar: .\deploy-ftp.ps1
#
# ========================================

# === CONFIGURACIÓN ===
# ⚠️ EDITAR ESTAS VARIABLES

$FTP_HOST = "ftp.tu-servidor.com"           # Servidor FTP
$FTP_USER = "usuario"                        # Usuario FTP
$FTP_PASS = "password"                       # Contraseña FTP
$FTP_PATH = "/public_html/proyecto"         # Ruta en servidor
$LOCAL_PATH = "C:\laragon\www\devsocialhero" # Ruta local

# === CONFIGURACIÓN AVANZADA ===

# Archivos/carpetas que SIEMPRE se suben
$ALWAYS_UPLOAD = @(
    "public/version.json",
    "public/sw.js",
    "public/manifest.json",
    "public/mix-manifest.json",
    "public/js/main.js",
    "public/js/vendor.js",
    "public/js/manifest.js",
    "public/js/pwa-main.js",
    "public/css/main.css",
    "public/css/bootstrap-vue.css"
)

# Carpetas que se suben completamente
$UPLOAD_FOLDERS = @(
    "public/js/uris",
    "public/js/components",
    "public/pwa"
)

# Archivos/carpetas que NUNCA se suben
$EXCLUDE = @(
    "node_modules",
    "vendor",
    ".git",
    ".env",
    "storage/framework/cache",
    "storage/framework/sessions",
    "storage/logs",
    "tests"
)

# Colores para consola
function Write-Success {
    param($Message)
    Write-Host "✅ $Message" -ForegroundColor Green
}

function Write-Error {
    param($Message)
    Write-Host "❌ $Message" -ForegroundColor Red
}

function Write-Warning {
    param($Message)
    Write-Host "⚠️ $Message" -ForegroundColor Yellow
}

function Write-Info {
    param($Message)
    Write-Host "ℹ️ $Message" -ForegroundColor Cyan
}

# === INICIO DEL SCRIPT ===

Write-Host ""
Write-Host "🚀 Deploy a Producción vía FTP" -ForegroundColor Magenta
Write-Host "================================" -ForegroundColor Magenta
Write-Host ""

# Verificar que estamos en el directorio correcto
if (-not (Test-Path "$LOCAL_PATH\public\version.json")) {
    Write-Error "No se encuentra version.json en $LOCAL_PATH\public\"
    Write-Error "¿Ejecutaste 'npm run prod' primero?"
    exit 1
}

# Leer versión actual
$versionContent = Get-Content "$LOCAL_PATH\public\version.json" | ConvertFrom-Json
$version = $versionContent.version

Write-Info "Versión a desplegar: $version"
Write-Host ""

# Confirmar
$confirm = Read-Host "¿Continuar con el deploy? (s/n)"
if ($confirm -ne "s" -and $confirm -ne "S") {
    Write-Warning "Deploy cancelado"
    exit 0
}

Write-Host ""
Write-Info "Conectando a FTP: $FTP_HOST..."

# Crear objeto FTP
try {
    $ftpRequest = [System.Net.FtpWebRequest]::Create("ftp://$FTP_HOST$FTP_PATH/")
    $ftpRequest.Credentials = New-Object System.Net.NetworkCredential($FTP_USER, $FTP_PASS)
    $ftpRequest.Method = [System.Net.WebRequestMethods+Ftp]::ListDirectory
    
    $response = $ftpRequest.GetResponse()
    $response.Close()
    
    Write-Success "Conectado exitosamente"
} catch {
    Write-Error "No se pudo conectar al servidor FTP"
    Write-Error $_.Exception.Message
    exit 1
}

Write-Host ""
Write-Info "Subiendo archivos críticos..."

# Función para subir un archivo
function Upload-File {
    param(
        [string]$LocalFile,
        [string]$RemoteFile
    )
    
    try {
        $localFullPath = Join-Path $LOCAL_PATH $LocalFile
        
        if (-not (Test-Path $localFullPath)) {
            Write-Warning "Archivo no encontrado: $LocalFile"
            return $false
        }
        
        $uri = "ftp://$FTP_HOST$FTP_PATH/$RemoteFile"
        $ftpRequest = [System.Net.FtpWebRequest]::Create($uri)
        $ftpRequest.Credentials = New-Object System.Net.NetworkCredential($FTP_USER, $FTP_PASS)
        $ftpRequest.Method = [System.Net.WebRequestMethods+Ftp]::UploadFile
        
        $fileContent = [System.IO.File]::ReadAllBytes($localFullPath)
        $ftpRequest.ContentLength = $fileContent.Length
        
        $requestStream = $ftpRequest.GetRequestStream()
        $requestStream.Write($fileContent, 0, $fileContent.Length)
        $requestStream.Close()
        
        $response = $ftpRequest.GetResponse()
        $response.Close()
        
        return $true
    } catch {
        Write-Error "Error subiendo $LocalFile"
        Write-Error $_.Exception.Message
        return $false
    }
}

# Subir archivos críticos
$uploadedCount = 0
$failedCount = 0

foreach ($file in $ALWAYS_UPLOAD) {
    $remoteFile = $file -replace '\\', '/'
    Write-Host "  Subiendo: $file..." -NoNewline
    
    if (Upload-File -LocalFile $file -RemoteFile $remoteFile) {
        Write-Host " ✅" -ForegroundColor Green
        $uploadedCount++
    } else {
        Write-Host " ❌" -ForegroundColor Red
        $failedCount++
    }
}

Write-Host ""
Write-Info "Archivos subidos: $uploadedCount"
if ($failedCount -gt 0) {
    Write-Warning "Archivos fallidos: $failedCount"
}

Write-Host ""
Write-Success "Deploy completado!"
Write-Host ""
Write-Warning "⚠️ RECORDATORIO: Ejecutar en el servidor:"
Write-Host "  php artisan cache:clear"
Write-Host "  php artisan config:clear"
Write-Host "  php artisan route:clear"
Write-Host "  php artisan view:clear"
Write-Host ""
Write-Info "Los usuarios verán la actualización en ~3 minutos"
Write-Host ""

# Mostrar resumen
Write-Host "📊 RESUMEN DEL DEPLOY" -ForegroundColor Magenta
Write-Host "=====================" -ForegroundColor Magenta
Write-Host "Versión: $version"
Write-Host "Servidor: $FTP_HOST"
Write-Host "Archivos subidos: $uploadedCount"
Write-Host "Archivos fallidos: $failedCount"
Write-Host ""
