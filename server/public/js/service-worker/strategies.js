function cacheFirst(request) {
    return caches.match(request).then(function(cached) {
        if (cached) return cached;

        return fetch(request).then(function(response) {
            if (response && response.status === 200) {
                var responseClone = response.clone();
                caches.open(STATIC_CACHE).then(function(cache) {
                    cache.put(request, responseClone);
                });
            }
            return response;
        }).catch(function() {
            // Static asset unavailable offline - return nothing
            return new Response('', { status: 408, statusText: 'Offline' });
        });
    });
}

/**
 * Network-first strategy: try network, fall back to cache.
 */
function networkFirst(request) {
    return fetchWithTimeout(request, 5000).then(function(response) {
        if (response && response.status === 200) {
            var responseClone = response.clone();
            caches.open(DYNAMIC_CACHE).then(function(cache) {
                cache.put(request, responseClone);
            });
        }
        return response;
    }).catch(function() {
        return caches.match(request);
    });
}

/**
 * Network-first with offline page fallback (for HTML navigation).
 */
function networkFirstWithFallback(request) {
    return fetchWithTimeout(request, 8000).then(function(response) {
        if (response && response.status === 200) {
            var responseClone = response.clone();
            caches.open(DYNAMIC_CACHE).then(function(cache) {
                cache.put(request, responseClone);
            });
        }
        return response;
    }).catch(function() {
        return caches.match(request).then(function(cached) {
            if (cached) return cached;
            // Show offline fallback page
            return caches.match(BASE_PATH + 'offline');
        });
    });
}

/**
 * Fetch with a timeout to avoid hanging on slow connections.
 */
function fetchWithTimeout(request, timeout) {
    return new Promise(function(resolve, reject) {
        var timer = setTimeout(function() {
            reject(new Error('Request timeout'));
        }, timeout);

        fetch(request).then(function(response) {
            clearTimeout(timer);
            resolve(response);
        }).catch(function(error) {
            clearTimeout(timer);
            reject(error);
        });
    });
}

/**
 * Check if a URL matches static asset patterns.
 */
function isStaticAsset(url) {
    return STATIC_PATTERNS.some(function(pattern) {
        return pattern.test(url);
    });
}

/**
 * Check if a URL matches API request patterns.
 */
function isApiRequest(url) {
    return API_PATTERNS.some(function(pattern) {
        return pattern.test(url);
    });
}
