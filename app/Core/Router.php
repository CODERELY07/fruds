<?php

namespace App\Core;

class Router {
    protected $routes = [];

    /**
     * Adds a route to the registry
     * @param string $method The HTTP method (GET, POST, PUT, DELETE, etc.)
     * @param string $url The URL path (e.g., 'login')
     * @param string $controller The Controller class name
     * @param string $action The method name inside the controller
     */
    public function add($method, $url, $controller, $action) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'url' => $url,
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
        
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = "#^" . $route['url'] . "$#";

            if (preg_match($pattern, $url, $matches)) {

                $controllerName = $route['controller'];
                $action = $route['action'];

                $controller = new $controllerName();

                array_shift($matches);

                call_user_func_array([$controller, $action], $matches);
                return;
            }
        }

        http_response_code(404);
        echo "404 - Page Not Found";

    }
}