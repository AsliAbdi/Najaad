<?php
// Authentication Protection Middleware

namespace App\Middleware;

use App\Core\Middleware;
use App\Core\Session;

class AuthMiddleware extends Middleware {
    
    /**
     * Verifies that the user is logged in, redirecting to login if not.
     */
    public function execute(): bool {
        // Ensure session is active
        Session::start();
        
        if (!Session::has('user_id')) {
            header("Location: " . APP_URL . "/login");
            exit();
        }

        return true;
    }
}
