<?php
class CSRF {
    private static $tokenLength = 32;
    
    /**
     * Initialize session and create CSRF token if not exists
     */
    public static function init() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['csrf_token'])) {
            self::generateToken();
        }
    }
    
    /**
     * Generate new CSRF token
     */
    public static function generateToken() {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(self::$tokenLength));
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Get current CSRF token
     */
    public static function getToken() {
        self::init();
        return $_SESSION['csrf_token'] ?? null;
    }
    
    /**
     * Verify CSRF token from POST/GET
     */
    public static function verify($token = null) {
        self::init();
        
        if ($token === null) {
            $token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? null;
        }
        
        if ($token === null || !isset($_SESSION['csrf_token'])) {
            return false;
        }
        
        // Use hash_equals for timing-safe comparison
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Get HTML input field for CSRF token
     */
    public static function getInputField() {
        self::init();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(self::getToken(), ENT_QUOTES, 'UTF-8') . '">';
    }
}

// Initialize CSRF on page load
CSRF::init();
?>
