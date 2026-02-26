/**
 * CSRF Token Manager
 * Handles automatic CSRF token refresh to prevent 419 errors
 */

class CSRFTokenManager {
    constructor() {
        this.csrfToken = this.getCurrentToken();
        this.refreshInterval = null;
        this.refreshIntervalTime = 30 * 60 * 1000; // 30 minutes
        this.init();
    }

    init() {
        // Start automatic token refresh
        this.startTokenRefresh();
        
        // Setup AJAX defaults
        this.setupAjaxDefaults();
        
        // Handle page visibility changes
        this.handleVisibilityChange();
    }

    getCurrentToken() {
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        return metaTag ? metaTag.getAttribute('content') : '';
    }

    setupAjaxDefaults() {
        // Set up jQuery AJAX defaults
        if (typeof $ !== 'undefined') {
            $.ajaxSetup({
                beforeSend: (xhr, settings) => {
                    if (this.isCSRFTokenRequired(settings.type, settings.url)) {
                        xhr.setRequestHeader('X-CSRF-TOKEN', this.csrfToken);
                    }
                },
                error: (xhr) => {
                    if (xhr.status === 419) {
                        this.handleTokenExpired();
                    }
                }
            });
        }

        // Set up fetch defaults: add CSRF only; do not force Content-Type so FormData (e.g. live-chat form) works
        const originalFetch = window.fetch;
        window.fetch = (url, options = {}) => {
            if (this.isCSRFTokenRequired(options.method || 'GET', url)) {
                const existing = options.headers || {};
                const headers = existing instanceof Headers ? new Headers(existing) : { ...existing };
                if (headers instanceof Headers) {
                    headers.set('X-CSRF-TOKEN', this.csrfToken);
                    if (!headers.has('Content-Type') && options.body instanceof FormData) {
                        // Leave unset so browser sets multipart/form-data with boundary
                    } else if (!headers.has('Content-Type')) {
                        headers.set('Content-Type', 'application/json');
                    }
                } else {
                    headers['X-CSRF-TOKEN'] = this.csrfToken;
                    if (!headers['Content-Type'] && options.body instanceof FormData) {
                        delete headers['Content-Type'];
                    } else if (!headers['Content-Type']) {
                        headers['Content-Type'] = 'application/json';
                    }
                }
                options.headers = headers;
            }
            return originalFetch(url, options);
        };
    }

    isCSRFTokenRequired(method, url) {
        const methods = ['POST', 'PUT', 'PATCH', 'DELETE'];
        const excludedUrls = ['/refresh-csrf', '/check-auth'];
        
        return methods.includes(method.toUpperCase()) && 
               !excludedUrls.some(excluded => url.includes(excluded));
    }

    async refreshToken() {
        try {
            const response = await fetch('/refresh-csrf', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });

            if (response.ok) {
                const data = await response.json();
                this.csrfToken = data.csrf_token;
                
                // Update meta tag
                const metaTag = document.querySelector('meta[name="csrf-token"]');
                if (metaTag) {
                    metaTag.setAttribute('content', this.csrfToken);
                }
                
                // Update all forms
                this.updateFormTokens();
                
                console.log('CSRF token refreshed successfully');
                return true;
            }
        } catch (error) {
            console.error('Failed to refresh CSRF token:', error);
        }
        return false;
    }

    updateFormTokens() {
        // Update all hidden CSRF token inputs
        const tokenInputs = document.querySelectorAll('input[name="_token"]');
        tokenInputs.forEach(input => {
            input.value = this.csrfToken;
        });

        // Update jQuery AJAX setup
        if (typeof $ !== 'undefined') {
            $.ajaxSetup({
                beforeSend: (xhr, settings) => {
                    if (this.isCSRFTokenRequired(settings.type, settings.url)) {
                        xhr.setRequestHeader('X-CSRF-TOKEN', this.csrfToken);
                    }
                }
            });
        }
    }

    startTokenRefresh() {
        // Clear existing interval
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
        }

        // Set new interval
        this.refreshInterval = setInterval(() => {
            this.refreshToken();
        }, this.refreshIntervalTime);
    }

    stopTokenRefresh() {
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
            this.refreshInterval = null;
        }
    }

    handleTokenExpired() {
        // Show user-friendly message
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Session Expired',
                text: 'Your session has expired. Please refresh the page and try again.',
                icon: 'warning',
                confirmButtonText: 'Refresh Page',
                allowOutsideClick: false
            }).then(() => {
                window.location.reload();
            });
        } else {
            alert('Your session has expired. Please refresh the page and try again.');
            window.location.reload();
        }
    }

    handleVisibilityChange() {
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                // Page became visible, refresh token if needed
                this.refreshToken();
            }
        });
    }

    // Public method to manually refresh token
    async forceRefresh() {
        return await this.refreshToken();
    }

    // Get current token
    getToken() {
        return this.csrfToken;
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.csrfTokenManager = new CSRFTokenManager();
});

// Clean up on page unload
window.addEventListener('beforeunload', () => {
    if (window.csrfTokenManager) {
        window.csrfTokenManager.stopTokenRefresh();
    }
});
