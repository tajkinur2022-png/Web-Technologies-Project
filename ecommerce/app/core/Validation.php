<?php
class Validation {
    private static $errors = [];
    
    /**
     * Validate email format
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Validate username (3-20 characters, alphanumeric and underscore)
     */
    public static function validateUsername($username) {
        return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username) === 1;
    }
    
    /**
     * Validate password (minimum 6 characters)
     */
    public static function validatePassword($password) {
        return strlen($password) >= 6;
    }
    
    /**
     * Validate phone number (10-15 digits)
     */
    public static function validatePhone($phone) {
        return preg_match('/^[0-9]{10,15}$/', $phone) === 1;
    }
    
    /**
     * Validate positive integer
     */
    public static function validatePositiveInteger($value) {
        return filter_var($value, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) !== false;
    }
    
    /**
     * Validate search keyword (prevent excessive queries)
     */
    public static function validateSearchKeyword($keyword) {
        return !empty($keyword) && strlen($keyword) <= 255;
    }
    
    /**
     * Validate payment method against allowed values
     */
    public static function validatePaymentMethod($method) {
        $allowed = ['COD', 'bKash', 'Nagad', 'Card'];
        return in_array($method, $allowed);
    }
    
    /**
     * Sanitize string input
     */
    public static function sanitizeString($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Add error message
     */
    public static function addError($message) {
        self::$errors[] = $message;
    }
    
    /**
     * Get all errors
     */
    public static function getErrors() {
        return self::$errors;
    }
    
    /**
     * Check if there are errors
     */
    public static function hasErrors() {
        return !empty(self::$errors);
    }
    
    /**
     * Clear errors
     */
    public static function clearErrors() {
        self::$errors = [];
    }
}
?>
