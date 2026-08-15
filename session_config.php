<?php
// Session configuration for Docker localhost environment
if (!function_exists('configure_session_for_localhost')) {
    function configure_session_for_localhost() {
        // Detect Docker/localhost environment vs Production
        $isLocalhost = (
            strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || 
            strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false ||
            strpos($_SERVER['HTTP_HOST'], '::1') !== false ||
            $_SERVER['HTTP_HOST'] === 'localhost'
        );
        
        // Configure session path based on environment
        if ($isLocalhost) {
            // Docker/localhost environment
            ini_set('session.save_path', '/tmp');
        }
        // Production uses default cPanel session path (no change needed)
        
        // Common session settings for both environments
        ini_set('session.cookie_domain', '');
        ini_set('session.cookie_path', '/');
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 0); // HTTP for localhost, HTTPS for production
        ini_set('session.cookie_samesite', 'Lax');
        ini_set('session.use_cookies', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_lifetime', 0); // Session cookie
        
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}

// Auto-configure session
configure_session_for_localhost();
?>