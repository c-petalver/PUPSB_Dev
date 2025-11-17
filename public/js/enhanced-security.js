/**
 * Enhanced Security Frontend Script
 * StatsBulletin Device Detection System
 */

class StatsBulletinSecurity {
    constructor() {
        this.deviceFingerprint = this.generateDeviceFingerprint();
        this.sessionData = this.collectSessionData();
        this.init();
    }

    init() {
        // Send device fingerprint data with forms
        this.enhanceForms();
        
        // Monitor user behavior
        this.startBehaviorTracking();
        
        // Handle re-authentication for sensitive actions
        this.setupReAuthentication();
    }

    /**
     * Generate enhanced device fingerprint
     */
    generateDeviceFingerprint() {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        ctx.textBaseline = 'top';
        ctx.font = '14px Arial';
        ctx.fillText('StatsBulletin Security', 2, 2);
        
        return {
            userAgent: navigator.userAgent,
            language: navigator.language,
            languages: navigator.languages?.join(',') || '',
            platform: navigator.platform,
            cookieEnabled: navigator.cookieEnabled,
            doNotTrack: navigator.doNotTrack,
            screenResolution: `${screen.width}x${screen.height}`,
            colorDepth: screen.colorDepth,
            timezoneOffset: new Date().getTimezoneOffset(),
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,
            canvasFingerprint: canvas.toDataURL(),
            touchSupport: 'ontouchstart' in window || navigator.maxTouchPoints > 0,
            hardwareConcurrency: navigator.hardwareConcurrency || 0,
            deviceMemory: navigator.deviceMemory || 0,
        };
    }

    /**
     * Collect session behavioral data
     */
    collectSessionData() {
        return {
            sessionId: this.getSessionId(),
            loginTime: new Date().toISOString(),
            pagesVisited: 0,
            actionsPerformed: 0,
            typingPatterns: [],
            mousePatterns: [],
            scrollPatterns: [],
            idleTime: 0,
            activeTime: 0,
        };
    }

    /**
     * Enhance forms with security data
     */
    enhanceForms() {
        // Add device fingerprint to login forms
        const loginForms = document.querySelectorAll('form[action*="login"], form[action*="2fa"]');
        
        loginForms.forEach(form => {
            // Add hidden fields for device fingerprinting
            Object.entries(this.deviceFingerprint).forEach(([key, value]) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = value;
                form.appendChild(input);
            });

            // Add session data
            Object.entries(this.sessionData).forEach(([key, value]) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = typeof value === 'object' ? JSON.stringify(value) : value;
                form.appendChild(input);
            });
        });
    }

    /**
     * Start behavioral tracking
     */
    startBehaviorTracking() {
        let startTime = Date.now();
        let idleTime = 0;
        let lastActivity = Date.now();
        
        // Track page visits
        this.sessionData.pagesVisited++;
        
        // Track typing patterns
        document.addEventListener('keydown', (e) => {
            const now = Date.now();
            this.sessionData.typingPatterns.push({
                key: e.key,
                timestamp: now,
                interval: now - (this.sessionData.typingPatterns.slice(-1)[0]?.timestamp || now)
            });
            
            // Keep only last 50 typing events
            if (this.sessionData.typingPatterns.length > 50) {
                this.sessionData.typingPatterns.shift();
            }
            
            lastActivity = now;
            this.sessionData.actionsPerformed++;
        });

        // Track mouse patterns
        document.addEventListener('mousemove', (e) => {
            const now = Date.now();
            this.sessionData.mousePatterns.push({
                x: e.clientX,
                y: e.clientY,
                timestamp: now
            });
            
            // Keep only last 100 mouse events
            if (this.sessionData.mousePatterns.length > 100) {
                this.sessionData.mousePatterns.shift();
            }
            
            lastActivity = now;
        });

        // Track scroll patterns
        window.addEventListener('scroll', () => {
            const now = Date.now();
            this.sessionData.scrollPatterns.push({
                scrollY: window.scrollY,
                timestamp: now
            });
            
            // Keep only last 50 scroll events
            if (this.sessionData.scrollPatterns.length > 50) {
                this.sessionData.scrollPatterns.shift();
            }
            
            lastActivity = now;
            this.sessionData.actionsPerformed++;
        });

        // Track idle time
        setInterval(() => {
            const now = Date.now();
            const timeSinceLastActivity = now - lastActivity;
            
            if (timeSinceLastActivity > 30000) { // 30 seconds idle
                idleTime += 1000; // Add 1 second to idle time
            } else {
                this.sessionData.activeTime += 1000; // Add 1 second to active time
            }
            
            this.sessionData.idleTime = idleTime;
        }, 1000);

        // Send behavioral data periodically
        setInterval(() => {
            this.sendBehavioralData();
        }, 60000); // Every minute
    }

    /**
     * Send behavioral data to server
     */
    sendBehavioralData() {
        const data = {
            ...this.sessionData,
            sessionDuration: Date.now() - new Date(this.sessionData.loginTime).getTime(),
        };

        fetch('/admin/security/behavioral-data', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            },
            body: JSON.stringify(data)
        }).catch(error => {
            console.debug('Behavioral data send failed:', error);
        });
    }

    /**
     * Setup re-authentication for sensitive actions
     */
    setupReAuthentication() {
        // Sensitive action buttons
        const sensitiveButtons = document.querySelectorAll(
            '[data-requires-reauth], .btn-danger, button[type="submit"][formaction*="delete"]'
        );

        sensitiveButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                this.requireReAuthentication(() => {
                    // Re-trigger the original action
                    button.click();
                });
            });
        });
    }

    /**
     * Require re-authentication
     */
    requireReAuthentication(callback) {
        // Check if recently authenticated (within 5 minutes)
        const reauthTime = sessionStorage.getItem('reauthenticated_at');
        const fiveMinutesAgo = Date.now() - (5 * 60 * 1000);
        
        if (reauthTime && parseInt(reauthTime) > fiveMinutesAgo) {
            callback();
            return;
        }

        // Show re-authentication modal
        const password = prompt('Please enter your password to confirm this action:');
        
        if (password) {
            fetch('/admin/security/re-authenticate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                },
                body: JSON.stringify({ password })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    sessionStorage.setItem('reauthenticated_at', Date.now().toString());
                    callback();
                } else {
                    alert('Invalid password. Action cancelled.');
                }
            })
            .catch(error => {
                alert('Re-authentication failed. Please try again.');
            });
        }
    }

    /**
     * Get or generate session ID
     */
    getSessionId() {
        let sessionId = sessionStorage.getItem('security_session_id');
        if (!sessionId) {
            sessionId = this.generateRandomId();
            sessionStorage.setItem('security_session_id', sessionId);
        }
        return sessionId;
    }

    /**
     * Generate random ID
     */
    generateRandomId() {
        return Math.random().toString(36).substring(2) + Date.now().toString(36);
    }

    /**
     * Security alert handler
     */
    static showSecurityAlert(title, message, severity = 'info') {
        // Create alert element
        const alert = document.createElement('div');
        alert.className = `alert alert-${severity} alert-dismissible fade show position-fixed`;
        alert.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 400px;';
        
        alert.innerHTML = `
            <strong>${title}</strong>
            <p class="mb-0 mt-1">${message}</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(alert);
        
        // Auto remove after 10 seconds
        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 10000);
    }

    /**
     * Initialize geolocation tracking (if permitted)
     */
    trackGeolocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const locationData = {
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                        accuracy: position.coords.accuracy,
                        timestamp: Date.now()
                    };
                    
                    // Send location data if user consents
                    fetch('/admin/security/location-data', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                        },
                        body: JSON.stringify(locationData)
                    }).catch(() => {
                        // Silently fail - location tracking is optional
                    });
                },
                () => {
                    // User denied location access - that's fine
                },
                {
                    enableHighAccuracy: false,
                    timeout: 10000,
                    maximumAge: 600000 // 10 minutes
                }
            );
        }
    }
}

// Initialize security system when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.StatsBulletinSecurity = new StatsBulletinSecurity();
});

// Export for module use
if (typeof module !== 'undefined' && module.exports) {
    module.exports = StatsBulletinSecurity;
}
