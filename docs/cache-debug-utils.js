/**
 * SocialHero Cache Debug Utilities
 * 
 * Para usar: Pegar este código en la consola del navegador (F12)
 * 
 * Comandos disponibles:
 * - SHCache.status() - Ver estado completo del caché
 * - SHCache.clearAll() - Limpiar todo (protege datos PWA)
 * - SHCache.version() - Ver versiones
 * - SHCache.sw() - Estado del Service Worker
 * - SHCache.storage() - Ver localStorage/sessionStorage
 * - SHCache.forcedReload() - Recarga forzada
 */

window.SHCache = {
    
    /**
     * Ver estado completo del sistema de caché
     */
    async status() {
        console.group('🔍 Estado del Sistema de Caché');
        
        // Versión
        const versionServer = await this.version(true);
        const versionLocal = localStorage.getItem('app_version');
        console.log('📦 Versión Servidor:', versionServer?.version);
        console.log('📦 Versión Local:', versionLocal);
        
        if (versionLocal !== versionServer?.version) {
            console.warn('⚠️ Versiones no coinciden!');
        } else {
            console.log('✅ Versiones sincronizadas');
        }
        
        // Service Worker
        await this.sw(true);
        
        // Storage
        console.log('\n💾 LocalStorage:', localStorage.length, 'items');
        console.log('📁 SessionStorage:', sessionStorage.length, 'items');
        
        // PWA Cards
        try {
            const cards = JSON.parse(localStorage.getItem('pwa_gift_cards_v1') || '[]');
            console.log('💳 Tarjetas PWA:', cards.length);
        } catch {
            console.log('💳 Tarjetas PWA: 0');
        }
        
        // Cache API
        if ('caches' in window) {
            const cacheNames = await caches.keys();
            console.log('🗄️ Cachés disponibles:', cacheNames.length);
            cacheNames.forEach(name => console.log('  -', name));
        }
        
        console.groupEnd();
    },
    
    /**
     * Ver información de versión
     */
    async version(silent = false) {
        try {
            const response = await fetch('/version.json?_t=' + Date.now(), {
                cache: 'no-store'
            });
            const data = await response.json();
            
            if (!silent) {
                console.group('📦 Información de Versión');
                console.log('Versión:', data.version);
                console.log('Timestamp:', new Date(data.timestamp * 1000).toLocaleString('es-MX'));
                console.log('Build:', data.build);
                console.log('Local:', localStorage.getItem('app_version'));
                console.groupEnd();
            }
            
            return data;
        } catch (error) {
            console.error('❌ Error al obtener versión:', error);
            return null;
        }
    },
    
    /**
     * Estado del Service Worker
     */
    async sw(silent = false) {
        if (!silent) console.group('⚙️ Service Worker');
        
        if (!('serviceWorker' in navigator)) {
            console.log('❌ Service Worker no soportado');
            if (!silent) console.groupEnd();
            return;
        }
        
        const registration = await navigator.serviceWorker.getRegistration();
        
        if (registration) {
            const state = registration.active ? registration.active.state : 'No activo';
            console.log('Estado:', state);
            console.log('Scope:', registration.scope);
            
            if (registration.waiting) {
                console.log('⚠️ Nueva versión esperando activación');
                console.log('Ejecuta: SHCache.skipWaiting() para activar');
            }
            
            if (registration.installing) {
                console.log('⏳ Service Worker instalándose...');
            }
            
            // Solicitar estado del caché
            if (registration.active) {
                registration.active.postMessage({ type: 'GET_CACHE_STATUS' });
                console.log('📊 Solicitud de estado de caché enviada');
            }
        } else {
            console.log('❌ Service Worker no registrado');
        }
        
        if (!silent) console.groupEnd();
    },
    
    /**
     * Forzar activación de Service Worker en espera
     */
    async skipWaiting() {
        const registration = await navigator.serviceWorker.getRegistration();
        if (registration?.waiting) {
            console.log('🔄 Activando nueva versión del Service Worker...');
            registration.waiting.postMessage({ type: 'SKIP_WAITING' });
            setTimeout(() => {
                console.log('✅ Recargando página...');
                location.reload();
            }, 1000);
        } else {
            console.log('⚠️ No hay Service Worker esperando');
        }
    },
    
    /**
     * Ver detalles de localStorage/sessionStorage
     */
    storage() {
        console.group('💾 LocalStorage');
        for (let i = 0; i < localStorage.length; i++) {
            const key = localStorage.key(i);
            const value = localStorage.getItem(key);
            const size = new Blob([value]).size;
            console.log(`${key} (${size} bytes)`);
        }
        console.groupEnd();
        
        console.group('📁 SessionStorage');
        for (let i = 0; i < sessionStorage.length; i++) {
            const key = sessionStorage.key(i);
            const value = sessionStorage.getItem(key);
            const size = new Blob([value]).size;
            console.log(`${key} (${size} bytes)`);
        }
        console.groupEnd();
    },
    
    /**
     * Limpiar todo el caché (protege datos PWA)
     */
    async clearAll() {
        if (!confirm('¿Eliminar TODO el caché? (Se protegerán datos de tarjetas PWA)')) {
            return;
        }
        
        console.group('🧹 Limpiando Caché');
        
        // Limpiar Cache API
        if ('caches' in window) {
            const names = await caches.keys();
            console.log(`Eliminando ${names.length} cachés...`);
            await Promise.all(names.map(name => caches.delete(name)));
            console.log('✅ Cache API limpiado');
        }
        
        // Limpiar LocalStorage (proteger PWA)
        const protectedKeys = [
            'pwa_gift_cards_v1',
            'pwa_saved_folio',
            'pwa_start_url',
            'pwa_gift_cards_recovery_code_v1',
            'pwa_gift_cards_recovery_email_v1',
            'pwa_is_installed',
            'pwa_last_seen_standalone_at',
            'pwa_app_session_v1',
            'pwa_last_auto_backup_at',
            'pwa_last_backup_cards_hash',
            'pwa_persistence_requested',
            'pwa_persistence_requested_timestamp',
            'pwa_last_sync_timestamp',
            'pwa_last_card_access'
        ];
        
        const keysToRemove = [];
        for (let i = 0; i < localStorage.length; i++) {
            const key = localStorage.key(i);
            if (!protectedKeys.includes(key)) {
                keysToRemove.push(key);
            }
        }
        
        keysToRemove.forEach(key => localStorage.removeItem(key));
        console.log(`✅ LocalStorage limpiado (${keysToRemove.length} items, ${protectedKeys.length} protegidos)`);
        
        // Limpiar SessionStorage
        sessionStorage.clear();
        console.log('✅ SessionStorage limpiado');
        
        console.groupEnd();
        
        if (confirm('Limpieza completada. ¿Recargar página?')) {
            location.reload(true);
        }
    },
    
    /**
     * Limpiar solo Cache API (Service Worker)
     */
    async clearSWCache() {
        console.log('🗑️ Limpiando caché del Service Worker...');
        
        if ('serviceWorker' in navigator) {
            const registration = await navigator.serviceWorker.getRegistration();
            if (registration?.active) {
                registration.active.postMessage({ type: 'CLEAR_CACHE' });
                console.log('✅ Solicitud de limpieza enviada');
                console.log('Esperando confirmación...');
            } else {
                console.log('❌ No hay Service Worker activo');
            }
        }
    },
    
    /**
     * Recarga forzada con cache busting
     */
    forceReload() {
        console.log('🔃 Ejecutando recarga forzada...');
        const url = location.href.split('?')[0] + '?_cache=' + Date.now();
        location.href = url;
    },
    
    /**
     * Ver cachés disponibles y sus contenidos
     */
    async listCaches() {
        if (!('caches' in window)) {
            console.log('❌ Cache API no soportado');
            return;
        }
        
        const cacheNames = await caches.keys();
        console.group(`🗄️ Cachés Disponibles (${cacheNames.length})`);
        
        for (const name of cacheNames) {
            const cache = await caches.open(name);
            const keys = await cache.keys();
            console.group(`📦 ${name} (${keys.length} items)`);
            keys.forEach(req => console.log('  -', req.url));
            console.groupEnd();
        }
        
        console.groupEnd();
    },
    
    /**
     * Escuchar mensajes del Service Worker
     */
    listenSW() {
        if (!('serviceWorker' in navigator)) {
            console.log('❌ Service Worker no soportado');
            return;
        }
        
        console.log('👂 Escuchando mensajes del Service Worker...');
        console.log('Ejecuta: window.SHCacheListener.stop() para detener');
        
        const handler = (event) => {
            console.group('📨 Mensaje del Service Worker');
            console.log('Type:', event.data.type);
            console.log('Data:', event.data);
            console.groupEnd();
        };
        
        navigator.serviceWorker.addEventListener('message', handler);
        
        window.SHCacheListener = {
            stop: () => {
                navigator.serviceWorker.removeEventListener('message', handler);
                console.log('🛑 Dejado de escuchar mensajes del SW');
            }
        };
    },
    
    /**
     * Verificar actualización disponible
     */
    async checkUpdate() {
        console.log('🔍 Verificando actualizaciones...');
        
        const serverVersion = await this.version(true);
        const localVersion = localStorage.getItem('app_version');
        
        if (!serverVersion) {
            console.log('❌ No se pudo obtener versión del servidor');
            return;
        }
        
        console.group('📊 Comparación de Versiones');
        console.log('Servidor:', serverVersion.version);
        console.log('Local:', localVersion);
        
        if (localVersion !== serverVersion.version) {
            console.warn('⚠️ Nueva versión disponible!');
            console.log('Actualización recomendada');
            
            if (confirm('Nueva versión disponible. ¿Actualizar ahora?')) {
                localStorage.setItem('app_version', serverVersion.version);
                this.forceReload();
            }
        } else {
            console.log('✅ Estás en la última versión');
        }
        
        console.groupEnd();
    },
    
    /**
     * Información de ayuda
     */
    help() {
        console.log(`
🔧 SocialHero Cache Debug Utilities

Comandos disponibles:

📊 Información:
  SHCache.status()       - Ver estado completo
  SHCache.version()      - Ver información de versión
  SHCache.sw()           - Estado del Service Worker
  SHCache.storage()      - Ver localStorage/sessionStorage
  SHCache.listCaches()   - Listar cachés y contenidos

🧹 Limpieza:
  SHCache.clearAll()     - Limpiar TODO (protege PWA)
  SHCache.clearSWCache() - Limpiar solo caché del SW

🔄 Actualización:
  SHCache.checkUpdate()  - Verificar actualizaciones
  SHCache.skipWaiting()  - Activar SW en espera
  SHCache.forceReload()  - Recarga forzada

🔍 Debug:
  SHCache.listenSW()     - Escuchar mensajes del SW
  SHCache.help()         - Mostrar esta ayuda

Ejemplo de uso:
  > SHCache.status()
  > SHCache.checkUpdate()
  > SHCache.clearAll()
        `);
    }
};

// Auto-mostrar ayuda
console.log('✅ SocialHero Cache Utilities cargado');
console.log('Ejecuta: SHCache.help() para ver comandos disponibles');
console.log('Ejecuta: SHCache.status() para ver estado actual');
