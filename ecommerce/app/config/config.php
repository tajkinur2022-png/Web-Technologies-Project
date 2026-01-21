<?php

if(empty($BASE_URL)) {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
    $base = $protocol . $host . $scriptPath . '/';
    define('BASE_URL', $base);
} else {
    define('BASE_URL', $BASE_URL);
}

define('APP_NAME', 'BestElectronics');
define('CURRENCY', '৳');

ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
