<?php
// Core Session Management Engine

namespace App\Core;

class Session {
    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) {
            // Secure Session Cookie settings
            ini_set('session.cookie_httponly', '1');
            ini_set('session.use_only_cookies', '1');
            
            // Secure cookie only if HTTPS is used
            $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
            ini_set('session.cookie_secure', $secure ? '1' : '0');
            
            // Set cookie path and samesite attribute
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'domain' => '',
                'secure' => $secure,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            session_start();
        }

        // Handle Session Inactivity Timeout
        if (self::has('user_id')) {
            $lastActivity = self::get('last_activity', time());
            $timePassed = time() - $lastActivity;
            
            if ($timePassed > SESSION_LIFETIME) {
                self::destroy();
                // Redirect to login page on timeout
                header("Location: " . APP_URL . "/login?timeout=1");
                exit();
            }
            
            // Update last activity timestamp
            self::set('last_activity', time());
        }
    }

    public static function set(string $key, $value): void {
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }

    public static function has(string $key): bool {
        return isset($_SESSION[$key]);
    }

    public static function remove(string $key): void {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    public static function regenerate(): void {
        session_regenerate_id(true);
    }

    public static function destroy(): void {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(), 
                    '', 
                    time() - 42000,
                    $params["path"], 
                    $params["domain"],
                    $params["secure"], 
                    $params["httponly"]
                );
            }
            session_destroy();
        }
    }

    // CSRF Token Generation
    public static function csrfToken(): string {
        if (!self::has('csrf_token')) {
            $token = bin2hex(random_bytes(32));
            self::set('csrf_token', $token);
        }
        return self::get('csrf_token');
    }

    // CSRF Token Verification
    public static function verifyCsrfToken(?string $token): bool {
        $storedToken = self::get('csrf_token');
        if (!$storedToken || !$token) {
            return false;
        }
        return hash_equals($storedToken, $token);
    }
}
