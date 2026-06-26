<?php
// Front Controller Entry Point

// 1. Load Configurations and global helpers
require_once __DIR__ . '/../app/config/config.php';

// 2. Custom PSR-4 Namespace Autoloader (No Composer needed)
spl_autoload_register(function ($class) {
    // Example: App\Core\Database -> app/core/Database.php
    $parts = explode('\\', $class);
    
    if ($parts[0] === 'App') {
        // Root directory mapping
        $parts[0] = 'app';
        
        // Convert internal namespaces directories to lowercase (core, controllers, models, middleware)
        for ($i = 1; $i < count($parts) - 1; $i++) {
            $parts[$i] = strtolower($parts[$i]);
        }
        
        // Assemble absolute path
        $path = __DIR__ . '/../' . implode('/', $parts) . '.php';
        
        if (file_exists($path)) {
            require_once $path;
        }
    }
});

// 3. Initialize secure session management
App\Core\Session::start();

// 4. Initialize Router
new App\Core\App();
