<?php
// INLAPMS Configuration File

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'inlapms');

define('APP_URL', 'http://localhost/inlapms');
define('APP_NAME', 'INLAPMS');

// Session config
define('SESSION_LIFETIME', 900); // 15 minutes of inactivity (900 seconds)

// XSS Protection Helper
if (!function_exists('e')) {
    function e(?string $value): string {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

