/**
 * T-OPPS Session Management Module
 * Ensures session stability across browser refresh and handles multi-tab scenarios
 */

(function() {
    'use strict';

    const SessionManager = {
        // Session timeout configuration (in milliseconds)
        TIMEOUT: 120 * 60 * 1000, // 120 minutes as per SESSION_LIFETIME
        CHECK_INTERVAL: 60 * 1000, // Check every 60 seconds
        WARNING_TIME: 5 * 60 * 1000, // Warn 5 minutes before timeout
        
        // Storage keys
        KEYS: {
            SESSION_START: 'topps_session_start',
            LAST_ACTIVITY: 'topps_last_activity',
            TAB_ID: 'topps_tab_id',
            SESSION_ID: 'topps_session_id',
        },

        /**
         * Initialize session manager
         */
        init: function() {
            // Generate unique tab ID for this window/tab
            if (!this.getTabId()) {
                this.setTabId(this.generateTabId());
            }

            // Store session start time
            if (!sessionStorage.getItem(this.KEYS.SESSION_START)) {
                sessionStorage.setItem(this.KEYS.SESSION_START, Date.now());
            }

            // Update last activity
            this.updateLastActivity();

            // Set up activity listeners
            this.setupActivityListeners();

            // Start session timeout monitoring
            this.startTimeoutMonitoring();

            // Monitor for page refresh - maintain session
            this.handlePageRefresh();

            // Monitor for new tab detection
            this.detectNewTab();

            console.log('T-OPPS Session Manager initialized with tab ID:', this.getTabId());
        },

        /**
         * Generate unique ID for this tab
         */
        generateTabId: function() {
            return 'tab_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        },

        /**
         * Get current tab ID
         */
        getTabId: function() {
            return sessionStorage.getItem(this.KEYS.TAB_ID);
        },

        /**
         * Set tab ID
         */
        setTabId: function(tabId) {
            sessionStorage.setItem(this.KEYS.TAB_ID, tabId);
        },

        /**
         * Update last activity timestamp
         */
        updateLastActivity: function() {
            sessionStorage.setItem(this.KEYS.LAST_ACTIVITY, Date.now());
        },

        /**
         * Set up activity event listeners
         */
        setupActivityListeners: function() {
            const self = this;
            
            // Track user activity
            const activityEvents = [
                'mousedown',
                'mouseup',
                'keydown',
                'scroll',
                'touchstart',
                'click',
            ];

            activityEvents.forEach(function(eventName) {
                document.addEventListener(eventName, function() {
                    self.updateLastActivity();
                }, { passive: true });
            });

            // Update activity every 30 seconds if user is active
            setInterval(function() {
                const now = Date.now();
                const lastActivity = parseInt(sessionStorage.getItem(self.KEYS.LAST_ACTIVITY) || now);
                
                // If activity within last 30 seconds, consider user active
                if (now - lastActivity < 30000) {
                    self.updateLastActivity();
                }
            }, 30000);
        },

        /**
         * Start monitoring for session timeout
         */
        startTimeoutMonitoring: function() {
            const self = this;

            setInterval(function() {
                const sessionStart = parseInt(sessionStorage.getItem(self.KEYS.SESSION_START) || Date.now());
                const now = Date.now();
                const elapsed = now - sessionStart;
                const remaining = self.TIMEOUT - elapsed;

                // Session is about to expire
                if (remaining < self.WARNING_TIME && remaining > 0) {
                    self.showTimeoutWarning(remaining);
                }

                // Session expired
                if (elapsed > self.TIMEOUT) {
                    self.handleSessionExpired();
                }
            }, this.CHECK_INTERVAL);
        },

        /**
         * Handle page refresh - maintain session
         */
        handlePageRefresh: function() {
            // Browser refresh will not clear sessionStorage
            // Laravel session will persist in database
            // Session middleware will keep user logged in
            
            // Log refresh event
            window.addEventListener('beforeunload', function() {
                console.log('Page refresh detected - session will be maintained');
            });
        },

        /**
         * Detect if this is a new tab
         */
        detectNewTab: function() {
            const self = this;

            // Check if session was just created
            const sessionStart = sessionStorage.getItem(this.KEYS.SESSION_START);
            const now = Date.now();

            if (sessionStart && (now - parseInt(sessionStart)) < 2000) {
                // This is a brand new tab session
                console.log('New tab detected - fresh session created');
            }
        },

        /**
         * Show timeout warning to user
         */
        showTimeoutWarning: function(remainingMs) {
            const minutes = Math.floor(remainingMs / 60000);
            
            // Only show warning once
            if (!window._sessionWarningShown) {
                window._sessionWarningShown = true;
                
                // Create warning element
                if (!document.querySelector('.session-timeout-warning')) {
                    const warning = document.createElement('div');
                    warning.className = 'session-timeout-warning';
                    warning.innerHTML = `
                        <div class="alert alert-warning alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; max-width: 400px;">
                            <i class="fas fa-clock me-2"></i>
                            <strong>Session Expiring Soon</strong>
                            <p class="mb-0" style="font-size: 0.9rem;">Your session will expire in ${minutes} minute(s).</p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `;
                    document.body.appendChild(warning);

                    // Auto remove warning after 10 seconds
                    setTimeout(function() {
                        const warningEl = document.querySelector('.session-timeout-warning');
                        if (warningEl) {
                            warningEl.remove();
                            window._sessionWarningShown = false;
                        }
                    }, 10000);
                }
            }
        },

        /**
         * Handle session expired
         */
        handleSessionExpired: function() {
            // Clear session storage
            sessionStorage.clear();
            
            // Show expiration message
            alert('Your session has expired. Please login again.');
            
            // Redirect to login
            window.location.href = '/login';
        },

        /**
         * Extend current session
         */
        extendSession: function() {
            sessionStorage.setItem(this.KEYS.SESSION_START, Date.now());
            this.updateLastActivity();
            console.log('Session extended');
        },
    };

    // Initialize on page load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            SessionManager.init();
        });
    } else {
        SessionManager.init();
    }

    // Expose to global scope for manual extension
    window.SessionManager = SessionManager;
})();
