<?php
// Core Front Controller Router and Dispatcher

namespace App\Core;

class App {
    protected array $routes = [];

    public function __construct() {
        $this->registerRoutes();
        $this->dispatch();
    }

    /**
     * Registers valid application routes and middleware requirements.
     */
    private function registerRoutes(): void {
        // Format: 'path' => [ControllerClass, Method, [Middlewares]]
        $this->routes = [
            '/' => ['App\\Controllers\\AuthController', 'login', []],
            '/login' => ['App\\Controllers\\AuthController', 'login', []],
            '/register' => ['App\\Controllers\\AuthController', 'register', []],
            '/logout' => ['App\\Controllers\\AuthController', 'logout', []],
            '/dashboard' => ['App\\Controllers\\DashboardController', 'index', ['auth']],
            '/admin/approve' => ['App\\Controllers\\DashboardController', 'approve', ['auth', 'super_admin']],
            '/admin/reject' => ['App\\Controllers\\DashboardController', 'reject', ['auth', 'super_admin']],
        ];
    }

    /**
     * Dispatches request to the appropriate controller action.
     */
    private function dispatch(): void {
        $url = $this->parseUrl();

        if (array_key_exists($url, $this->routes)) {
            $route = $this->routes[$url];
            $controllerName = $route[0];
            $actionName = $route[1];
            $middlewares = $route[2];

            // CSRF protection verification on POST requests
            if (Request::isPost() && !Request::validateCsrf()) {
                http_response_code(403);
                // Return 403 Forbidden
                echo "<h1>403 Forbidden - Invalid CSRF Token</h1>";
                return;
            }

            // Execute middlewares
            foreach ($middlewares as $middlewareKey) {
                if ($middlewareKey === 'auth') {
                    $authMw = new \App\Middleware\AuthMiddleware();
                    if (!$authMw->execute()) {
                        return; // Stopped execution/redirected by middleware
                    }
                } elseif ($middlewareKey === 'super_admin') {
                    if (Session::get('role_name') !== 'super_admin') {
                        http_response_code(403);
                        echo "<h1>403 Forbidden - Super Admin access required</h1>";
                        return;
                    }
                }
            }

            // Resolve and invoke controller
            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                if (method_exists($controller, $actionName)) {
                    $controller->$actionName();
                    return;
                }
            }
        }

        // Return 404
        http_response_code(404);
        echo "<h1>404 Not Found</h1>";
    }

    /**
     * Parses the URI, removing subdirectories and query parameters.
     */
    private function parseUrl(): string {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        // Strip index.php if present to support servers without URL rewriting
        $path = str_replace('/index.php', '', $path);

        // Strip project base subdirectory (e.g. /inlapms/) if present
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $baseFolder = str_replace('\\', '/', dirname($scriptName));
        
        if ($baseFolder !== '/' && !empty($baseFolder)) {
            if (strpos($path, $baseFolder) === 0) {
                $path = substr($path, strlen($baseFolder));
            }
        }

        return '/' . trim($path, '/');
    }
}
