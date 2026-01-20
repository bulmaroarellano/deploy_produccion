<?php
/**
 * Clear Cache Script for Production
 * 
 * Este script limpia todos los cachés de Laravel sin necesidad de terminal.
 * 
 * INSTRUCCIONES DE USO:
 * 1. Subir este archivo vía FTP a la raíz del proyecto
 * 2. Acceder via navegador: https://tu-dominio.com/clear-cache.php
 * 3. IMPORTANTE: Borrar este archivo después de usarlo (seguridad)
 * 
 * SEGURIDAD:
 * - Solo funciona si APP_DEBUG está en true
 * - O si defines la constante ALLOW_CACHE_CLEAR
 * - Considera protegerlo con contraseña
 * 
 * @author Sistema de Deploy
 * @version 1.0.0
 * @date 2026-01-20
 */

// === CONFIGURACIÓN DE SEGURIDAD ===

// Descomentar una de estas opciones:

// Opción 1: Solo permitir si APP_DEBUG = true
$requireDebug = true;

// Opción 2: Usar contraseña simple
// $PASSWORD = 'tu-password-seguro-aqui';
// if (!isset($_GET['password']) || $_GET['password'] !== $PASSWORD) {
//     die('Acceso denegado. Uso: clear-cache.php?password=tu-password');
// }

// Opción 3: Solo permitir desde IP específica
// $ALLOWED_IPS = ['192.168.1.100', '203.0.113.50'];
// if (!in_array($_SERVER['REMOTE_ADDR'], $ALLOWED_IPS)) {
//     die('Acceso denegado desde IP: ' . $_SERVER['REMOTE_ADDR']);
// }

// === INICIO DEL SCRIPT ===

// Headers para evitar caché del navegador
header('Cache-Control: no-cache, must-revalidate');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header('Content-Type: text/html; charset=UTF-8');

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clear Cache - SocialHero</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 16px;
            padding: 40px;
            max-width: 600px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #667eea;
            margin: 0 0 20px 0;
            font-size: 2rem;
        }
        .status {
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            font-weight: 600;
        }
        .success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            border-left: 4px solid #ffc107;
        }
        .info {
            background: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid #17a2b8;
        }
        pre {
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 20px;
            border-radius: 8px;
            overflow-x: auto;
            font-size: 0.9rem;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 20px;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .btn-danger {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .timestamp {
            color: #666;
            font-size: 0.85rem;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧹 Clear Cache</h1>
        
<?php

try {
    // Verificar que existe Laravel
    if (!file_exists(__DIR__.'/vendor/autoload.php')) {
        throw new Exception('No se encuentra Laravel. ¿Está este archivo en la raíz del proyecto?');
    }
    
    require __DIR__.'/vendor/autoload.php';
    $app = require_once __DIR__.'/bootstrap/app.php';
    
    // Verificar seguridad
    if ($requireDebug) {
        $env = $app->make(Illuminate\Contracts\Config\Repository::class);
        if (!$env->get('app.debug')) {
            throw new Exception('APP_DEBUG debe estar en true para usar este script.');
        }
    }
    
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    
    echo '<div class="info">Iniciando limpieza de cachés...</div>';
    echo '<pre>';
    
    $results = [];
    
    // Cache application
    echo "\n🗑️  Limpiando application cache...\n";
    ob_start();
    $kernel->call('cache:clear');
    $output = ob_get_clean();
    echo $output;
    $results[] = ['name' => 'Application Cache', 'status' => 'success'];
    
    // Config cache
    echo "\n🗑️  Limpiando config cache...\n";
    ob_start();
    $kernel->call('config:clear');
    $output = ob_get_clean();
    echo $output;
    $results[] = ['name' => 'Config Cache', 'status' => 'success'];
    
    // Route cache
    echo "\n🗑️  Limpiando route cache...\n";
    ob_start();
    $kernel->call('route:clear');
    $output = ob_get_clean();
    echo $output;
    $results[] = ['name' => 'Route Cache', 'status' => 'success'];
    
    // View cache
    echo "\n🗑️  Limpiando view cache...\n";
    ob_start();
    $kernel->call('view:clear');
    $output = ob_get_clean();
    echo $output;
    $results[] = ['name' => 'View Cache', 'status' => 'success'];
    
    // Optimizar autoloader (opcional)
    echo "\n⚡ Optimizando autoloader...\n";
    ob_start();
    $kernel->call('optimize:clear');
    $output = ob_get_clean();
    echo $output;
    $results[] = ['name' => 'Optimize', 'status' => 'success'];
    
    echo "\n✅ Proceso completado exitosamente!\n";
    echo '</pre>';
    
    echo '<div class="success">✅ Todos los cachés han sido limpiados correctamente</div>';
    
    // Mostrar resumen
    echo '<div class="info">';
    echo '<strong>Resumen:</strong><br>';
    foreach ($results as $result) {
        echo "• {$result['name']}: ✅ Limpiado<br>";
    }
    echo '</div>';
    
    // Leer version.json si existe
    if (file_exists(__DIR__.'/public/version.json')) {
        $version = json_decode(file_get_contents(__DIR__.'/public/version.json'), true);
        echo '<div class="info">';
        echo '<strong>Versión de la aplicación:</strong> ' . ($version['version'] ?? 'N/A') . '<br>';
        echo '<strong>Build:</strong> ' . ($version['build'] ?? 'N/A');
        echo '</div>';
    }
    
    echo '<div class="warning">';
    echo '<strong>⚠️ IMPORTANTE:</strong><br>';
    echo '• Los usuarios verán los cambios en ~3 minutos<br>';
    echo '• Considera borrar este archivo por seguridad<br>';
    echo '• Verifica que version.json se haya actualizado';
    echo '</div>';
    
} catch (Exception $e) {
    echo '</pre>';
    echo '<div class="error">';
    echo '<strong>❌ Error:</strong><br>';
    echo htmlspecialchars($e->getMessage());
    echo '</div>';
    
    echo '<div class="warning">';
    echo '<strong>Posibles soluciones:</strong><br>';
    echo '• Verificar que este archivo esté en la raíz del proyecto<br>';
    echo '• Verificar permisos de storage/ (775 o 777)<br>';
    echo '• Verificar permisos de bootstrap/cache/ (775 o 777)<br>';
    echo '• Verificar que vendor/ existe (composer install)<br>';
    echo '• Si APP_DEBUG=false, habilitarlo temporalmente';
    echo '</div>';
}

?>
        
        <div class="timestamp">
            Ejecutado: <?php echo date('Y-m-d H:i:s'); ?>
        </div>
        
        <form method="POST" action="" style="display: inline;">
            <input type="hidden" name="delete_self" value="1">
            <button type="submit" class="btn btn-danger" 
                    onclick="return confirm('¿Seguro que quieres borrar este archivo?')">
                🗑️ Borrar este archivo
            </button>
        </form>
        
        <a href="/" class="btn">← Volver al sitio</a>
    </div>
</body>
</html>

<?php
// Auto-eliminar el archivo si se solicita
if (isset($_POST['delete_self'])) {
    if (unlink(__FILE__)) {
        echo '<script>alert("Archivo eliminado exitosamente"); window.location.href="/";</script>';
    } else {
        echo '<script>alert("No se pudo eliminar el archivo. Hacerlo manualmente vía FTP.");</script>';
    }
    exit;
}
?>
