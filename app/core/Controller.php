<?php
// Base Controller Class

namespace App\Core;

class Controller {
    // Render view file
    protected function view(string $view, array $data = []): void {
        // Extract variables to be available in view file
        extract($data);
        
        $viewFile = "../app/views/" . $view . ".php";
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View file " . $view . " does not exist.");
        }
    }

    // Redirect to a specific URL
    protected function redirect(string $path): void {
        header("Location: " . APP_URL . $path);
        exit();
    }

    // Output JSON response
    protected function json($data, int $statusCode = 200): void {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($statusCode);
        echo json_encode($data);
        exit();
    }
}
