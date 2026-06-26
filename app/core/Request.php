<?php
// Core Request and Input Handler (including CSRF & XSS helpers)

namespace App\Core;

class Request {
    public static function getMethod(): string {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public static function isPost(): bool {
        return self::getMethod() === 'POST';
    }

    public static function isGet(): bool {
        return self::getMethod() === 'GET';
    }

    // Get and sanitize input from POST
    public static function post(string $key, $default = null) {
        if (!isset($_POST[$key])) {
            return $default;
        }
        
        $value = $_POST[$key];
        if (is_string($value)) {
            return trim($value);
        }
        return $value;
    }

    // Get and sanitize input from GET
    public static function get(string $key, $default = null) {
        if (!isset($_GET[$key])) {
            return $default;
        }
        
        $value = $_GET[$key];
        if (is_string($value)) {
            return trim($value);
        }
        return $value;
    }

    // Validate CSRF token for POST requests
    public static function validateCsrf(): bool {
        if (self::isPost()) {
            $token = self::post('csrf_token') ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
            return Session::verifyCsrfToken($token);
        }
        return true;
    }

    // Retrieve visitor's IP address (including proxy support)
    public static function ip(): string {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            // Split and take the first IP
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            return trim($ips[0]);
        }
        return $_SERVER['REMOTE_ADDR'] ?? '';
    }

    // Retrieve user agent
    public static function userAgent(): string {
        return $_SERVER['HTTP_USER_AGENT'] ?? '';
    }

    // Escape dynamic HTML output (XSS Protection)
    public static function escape(string $data): string {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}
