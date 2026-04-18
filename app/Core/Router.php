<?php

namespace App\Core;

class Router {
    protected $routes = [];

    /**
     * Adds a route to the registry
     * @param string $url The URL path (e.g., 'login')
     * @param string $controller The Controller class name
     * @param string $action The method name inside the controller
     */
    public function add($url, $controller, $action) {
        $this->routes[$url] = [
            'controller' => $controller,
            'action' => $action
        ];
    }

    /**
     * Dispatches the request to the correct controller
     * @param string $url The requested URL
     */
    public function run($url) {
        // Remove trailing slashes and clean the URL
     
        $url = rtrim($url, '/');
        $url = ltrim($url, '/');
        
        if (array_key_exists($url, $this->routes)) {
            $controllerName = $this->routes[$url]['controller'];
            $action = $this->routes[$url]['action'];

            // Initialize the controller
            $controller = new $controllerName();
            
            // Execute the action (method)
            $controller->$action();
        } else {
            // Simple 404 handler
            http_response_code(404);
            echo "404 - Page Not Found";
        }
    }
}