<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialHero - Debug de Caché</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .header h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 2rem;
        }
        .header p {
            color: #666;
            font-size: 0.95rem;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .card h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .icon {
            width: 24px;
            height: 24px;
            display: inline-block;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            color: #666;
            font-weight: 500;
        }
        .info-value {
            color: #333;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-ok {
            background: #d4edda;
            color: #155724;
        }
        .status-warning {
            background: #fff3cd;
            color: #856404;
        }
        .status-error {
            background: #f8d7da;
            color: #721c24;
        }
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 15px;
        }
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .btn-danger {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(245, 87, 108, 0.4);
        }
        .btn-success {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
        }
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(67, 233, 123, 0.4);
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        .log-container {
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 20px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            max-height: 400px;
            overflow-y: auto;
            margin-top: 15px;
        }
        .log-entry {
            margin-bottom: 8px;
            padding: 6px;
            border-left: 3px solid #667eea;
            padding-left: 10px;
        }
        .log-success {
            border-left-color: #43e97b;
            color: #43e97b;
        }
        .log-error {
            border-left-color: #f5576c;
            color: #f5576c;
        }
        .log-warning {
            border-left-color: #ffa502;
            color: #ffa502;
        }
        .spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 3px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .btn.loading .spinner {
            display: inline-block;
        }
        .btn.loading .btn-text {
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔧 Panel de Debug de Caché</h1>
            <p>Herramientas para diagnosticar y limpiar el sistema de caché de SocialHero</p>
        </div>

        <div class="grid">
            <!-- Información de Versión -->
            <div class="card">
                <h2>
                    <span class="icon">📦</span>
                    Información de Versión
                </h2>
                <div class="info-row">
                    <span class="info-label">Versión Actual:</span>
                    <span class="info-value" id="current-version">Cargando...</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Timestamp:</span>
                    <span class="info-value" id="version-timestamp">Cargando...</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Build:</span>
                    <span class="info-value" id="version-build">Cargando...</span>
                </div>
                <div class="info-row">
                    <span class="info-label">LocalStorage:</span>
                    <span class="info-value" id="ls-version">Cargando...</span>
                </div>
                <div class="btn-group">
                    <button class="btn btn-primary" onclick="checkVersion()">
                        <span class="spinner"></span>
                        <span class="btn-text">🔄 Verificar Versión</span>
                    </button>
                </div>
            </div>

            <!-- Service Worker -->
            <div class="card">
                <h2>
                    <span class="icon">⚙️</span>
                    Service Worker
                </h2>
                <div class="info-row">
                    <span class="info-label">Estado:</span>
                    <span class="info-value" id="sw-status">
                        <span class="status-badge status-warning">Verificando...</span>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Caché Nombre:</span>
                    <span class="info-value" id="sw-cache-name">N/A</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Items Cacheados:</span>
                    <span class="info-value" id="sw-cache-count">0</span>
                </div>
                <div class="btn-group">
                    <button class="btn btn-primary" onclick="getSWStatus()">
                        <span class="spinner"></span>
                        <span class="btn-text">📊 Estado de SW</span>
                    </button>
                    <button class="btn btn-danger" onclick="clearSWCache()">
                        <span class="spinner"></span>
                        <span class="btn-text">🗑️ Limpiar Caché SW</span>
                    </button>
                </div>
            </div>

            <!-- Acciones de Caché -->
            <div class="card">
                <h2>
                    <span class="icon">🧹</span>
                    Acciones de Limpieza
                </h2>
                <div class="btn-group">
                    <button class="btn btn-danger" onclick="clearAllCaches()">
                        <span class="spinner"></span>
                        <span class="btn-text">🔥 Limpiar TODO el Caché</span>
                    </button>
                    <button class="btn btn-secondary" onclick="clearLocalStorage()">
                        <span class="spinner"></span>
                        <span class="btn-text">💾 Limpiar LocalStorage</span>
                    </button>
                    <button class="btn btn-secondary" onclick="clearSessionStorage()">
                        <span class="spinner"></span>
                        <span class="btn-text">📁 Limpiar SessionStorage</span>
                    </button>
                    <button class="btn btn-success" onclick="forceReload()">
                        <span class="spinner"></span>
                        <span class="btn-text">🔃 Recarga Forzada</span>
                    </button>
                </div>
            </div>

            <!-- Storage Info -->
            <div class="card">
                <h2>
                    <span class="icon">💿</span>
                    Información de Storage
                </h2>
                <div class="info-row">
                    <span class="info-label">LocalStorage Items:</span>
                    <span class="info-value" id="ls-count">0</span>
                </div>
                <div class="info-row">
                    <span class="info-label">SessionStorage Items:</span>
                    <span class="info-value" id="ss-count">0</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tarjetas PWA:</span>
                    <span class="info-value" id="pwa-cards">0</span>
                </div>
                <div class="btn-group">
                    <button class="btn btn-primary" onclick="showStorageDetails()">
                        <span class="spinner"></span>
                        <span class="btn-text">🔍 Ver Detalles</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Log de Actividades -->
        <div class="card">
            <h2>
                <span class="icon">📝</span>
                Log de Actividades
            </h2>
            <div class="log-container" id="log-container">
                <div class="log-entry">Sistema iniciado. Esperando acciones...</div>
            </div>
        </div>
    </div>

    <script>
        // Utilidades de log
        function log(message, type = 'info') {
            const logContainer = document.getElementById('log-container');
            const timestamp = new Date().toLocaleTimeString('es-MX', { hour12: false });
            const entry = document.createElement('div');
            entry.className = `log-entry log-${type}`;
            entry.textContent = `[${timestamp}] ${message}`;
            logContainer.appendChild(entry);
            logContainer.scrollTop = logContainer.scrollHeight;
        }

        // Cargar información inicial
        async function loadInitialData() {
            await checkVersion();
            await getSWStatus();
            updateStorageInfo();
        }

        // Verificar versión
        async function checkVersion() {
            const btn = event?.currentTarget;
            if (btn) {
                btn.classList.add('loading');
                btn.disabled = true;
            }

            try {
                log('Verificando versión del servidor...', 'info');
                const response = await fetch('/version.json?_t=' + Date.now(), {
                    cache: 'no-store'
                });
                const data = await response.json();
                
                document.getElementById('current-version').textContent = data.version || 'N/A';
                document.getElementById('version-timestamp').textContent = data.timestamp ? new Date(data.timestamp * 1000).toLocaleString('es-MX') : 'N/A';
                document.getElementById('version-build').textContent = data.build || 'N/A';
                
                const lsVersion = localStorage.getItem('app_version');
                document.getElementById('ls-version').textContent = lsVersion || 'No guardada';
                
                if (lsVersion && lsVersion !== data.version) {
                    log(`⚠️ Versión desactualizada! Servidor: ${data.version}, Local: ${lsVersion}`, 'warning');
                } else {
                    log(`✅ Versión actualizada: ${data.version}`, 'success');
                }
            } catch (error) {
                log(`❌ Error al verificar versión: ${error.message}`, 'error');
            } finally {
                if (btn) {
                    btn.classList.remove('loading');
                    btn.disabled = false;
                }
            }
        }

        // Obtener estado del Service Worker
        async function getSWStatus() {
            const btn = event?.currentTarget;
            if (btn) {
                btn.classList.add('loading');
                btn.disabled = true;
            }

            try {
                log('Verificando Service Worker...', 'info');
                
                if (!('serviceWorker' in navigator)) {
                    document.getElementById('sw-status').innerHTML = '<span class="status-badge status-error">No soportado</span>';
                    log('❌ Service Worker no soportado en este navegador', 'error');
                    return;
                }

                const registration = await navigator.serviceWorker.getRegistration();
                
                if (registration) {
                    const state = registration.active ? registration.active.state : 'No activo';
                    document.getElementById('sw-status').innerHTML = `<span class="status-badge status-ok">${state}</span>`;
                    log(`✅ Service Worker encontrado: ${state}`, 'success');
                    
                    // Solicitar estado del caché
                    if (registration.active) {
                        registration.active.postMessage({ type: 'GET_CACHE_STATUS' });
                        
                        navigator.serviceWorker.addEventListener('message', function handler(event) {
                            if (event.data.type === 'CACHE_STATUS') {
                                document.getElementById('sw-cache-name').textContent = event.data.cacheName || 'N/A';
                                document.getElementById('sw-cache-count').textContent = event.data.count || 0;
                                log(`📦 Caché: ${event.data.count} items en ${event.data.cacheName}`, 'info');
                                navigator.serviceWorker.removeEventListener('message', handler);
                            }
                        });
                    }
                } else {
                    document.getElementById('sw-status').innerHTML = '<span class="status-badge status-warning">No registrado</span>';
                    log('⚠️ Service Worker no está registrado', 'warning');
                }
            } catch (error) {
                log(`❌ Error al verificar SW: ${error.message}`, 'error');
            } finally {
                if (btn) {
                    btn.classList.remove('loading');
                    btn.disabled = false;
                }
            }
        }

        // Limpiar caché del Service Worker
        async function clearSWCache() {
            const btn = event.currentTarget;
            btn.classList.add('loading');
            btn.disabled = true;

            try {
                log('Limpiando caché del Service Worker...', 'info');
                
                if ('serviceWorker' in navigator) {
                    const registration = await navigator.serviceWorker.getRegistration();
                    if (registration && registration.active) {
                        registration.active.postMessage({ type: 'CLEAR_CACHE' });
                        
                        navigator.serviceWorker.addEventListener('message', function handler(event) {
                            if (event.data.type === 'CACHE_CLEARED') {
                                log('✅ Caché del SW limpiado exitosamente', 'success');
                                getSWStatus();
                                navigator.serviceWorker.removeEventListener('message', handler);
                            }
                        });
                    } else {
                        log('⚠️ No hay Service Worker activo para limpiar', 'warning');
                    }
                }
            } catch (error) {
                log(`❌ Error al limpiar caché SW: ${error.message}`, 'error');
            } finally {
                btn.classList.remove('loading');
                btn.disabled = false;
            }
        }

        // Limpiar todos los cachés
        async function clearAllCaches() {
            if (!confirm('¿Estás seguro de eliminar TODO el caché? Esta acción no se puede deshacer.')) {
                return;
            }

            const btn = event.currentTarget;
            btn.classList.add('loading');
            btn.disabled = true;

            try {
                log('🔥 Limpiando TODOS los cachés...', 'warning');
                
                // Limpiar Cache API
                if ('caches' in window) {
                    const names = await caches.keys();
                    log(`Eliminando ${names.length} cachés...`, 'info');
                    await Promise.all(names.map(name => caches.delete(name)));
                    log('✅ Cache API limpiado', 'success');
                }
                
                // Limpiar LocalStorage (proteger datos de PWA)
                const protectedKeys = [
                    'pwa_gift_cards_v1',
                    'pwa_saved_folio',
                    'pwa_gift_cards_recovery_code_v1',
                    'pwa_gift_cards_recovery_email_v1'
                ];
                
                const keysToRemove = [];
                for (let i = 0; i < localStorage.length; i++) {
                    const key = localStorage.key(i);
                    if (!protectedKeys.includes(key)) {
                        keysToRemove.push(key);
                    }
                }
                keysToRemove.forEach(key => localStorage.removeItem(key));
                log(`✅ LocalStorage limpiado (${keysToRemove.length} items, ${protectedKeys.length} protegidos)`, 'success');
                
                // Limpiar SessionStorage
                sessionStorage.clear();
                log('✅ SessionStorage limpiado', 'success');
                
                updateStorageInfo();
                log('✅ Limpieza completa finalizada', 'success');
                
                setTimeout(() => {
                    if (confirm('Limpieza completada. ¿Recargar la página?')) {
                        window.location.reload(true);
                    }
                }, 1000);
            } catch (error) {
                log(`❌ Error al limpiar cachés: ${error.message}`, 'error');
            } finally {
                btn.classList.remove('loading');
                btn.disabled = false;
            }
        }

        // Limpiar LocalStorage
        function clearLocalStorage() {
            if (!confirm('¿Eliminar LocalStorage? (Se protegerán datos de tarjetas PWA)')) return;
            
            const btn = event.currentTarget;
            btn.classList.add('loading');
            btn.disabled = true;

            try {
                const protectedKeys = [
                    'pwa_gift_cards_v1',
                    'pwa_saved_folio',
                    'pwa_gift_cards_recovery_code_v1',
                    'pwa_gift_cards_recovery_email_v1'
                ];
                
                const keysToRemove = [];
                for (let i = 0; i < localStorage.length; i++) {
                    const key = localStorage.key(i);
                    if (!protectedKeys.includes(key)) {
                        keysToRemove.push(key);
                    }
                }
                keysToRemove.forEach(key => localStorage.removeItem(key));
                log(`✅ LocalStorage limpiado (${keysToRemove.length} items eliminados)`, 'success');
                updateStorageInfo();
            } catch (error) {
                log(`❌ Error: ${error.message}`, 'error');
            } finally {
                btn.classList.remove('loading');
                btn.disabled = false;
            }
        }

        // Limpiar SessionStorage
        function clearSessionStorage() {
            const btn = event.currentTarget;
            btn.classList.add('loading');
            btn.disabled = true;

            try {
                sessionStorage.clear();
                log('✅ SessionStorage limpiado', 'success');
                updateStorageInfo();
            } catch (error) {
                log(`❌ Error: ${error.message}`, 'error');
            } finally {
                btn.classList.remove('loading');
                btn.disabled = false;
            }
        }

        // Recarga forzada
        function forceReload() {
            const btn = event.currentTarget;
            btn.classList.add('loading');
            btn.disabled = true;

            log('🔃 Ejecutando recarga forzada...', 'info');
            setTimeout(() => {
                window.location.href = window.location.href.split('?')[0] + '?_cache=' + Date.now();
            }, 500);
        }

        // Actualizar información de storage
        function updateStorageInfo() {
            document.getElementById('ls-count').textContent = localStorage.length;
            document.getElementById('ss-count').textContent = sessionStorage.length;
            
            try {
                const pwaCards = localStorage.getItem('pwa_gift_cards_v1');
                const cards = pwaCards ? JSON.parse(pwaCards) : [];
                document.getElementById('pwa-cards').textContent = Array.isArray(cards) ? cards.length : 0;
            } catch {
                document.getElementById('pwa-cards').textContent = '0';
            }
        }

        // Mostrar detalles de storage
        function showStorageDetails() {
            const btn = event.currentTarget;
            btn.classList.add('loading');
            btn.disabled = true;

            try {
                log('📋 === LocalStorage Keys ===', 'info');
                for (let i = 0; i < localStorage.length; i++) {
                    const key = localStorage.key(i);
                    const value = localStorage.getItem(key);
                    const size = new Blob([value]).size;
                    log(`  - ${key} (${size} bytes)`, 'info');
                }
                
                log('📋 === SessionStorage Keys ===', 'info');
                for (let i = 0; i < sessionStorage.length; i++) {
                    const key = sessionStorage.key(i);
                    const value = sessionStorage.getItem(key);
                    const size = new Blob([value]).size;
                    log(`  - ${key} (${size} bytes)`, 'info');
                }
            } catch (error) {
                log(`❌ Error: ${error.message}`, 'error');
            } finally {
                btn.classList.remove('loading');
                btn.disabled = false;
            }
        }

        // Iniciar cuando cargue la página
        window.addEventListener('load', loadInitialData);
    </script>
</body>
</html>
