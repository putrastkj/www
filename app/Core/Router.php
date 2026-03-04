<?php

namespace App\Core;

class Router
{
    protected $routes = [];

    public function add($method, $path, $controllerAction)
    {
        $path = preg_replace('/\{([a-z]+)\}/', '(?P<\1>[a-z0-9-]+)', $path);
        $this->routes[] = [
            'method' => $method,
            'path' => '#^' . $path . '$#',
            'controller' => explode('@', $controllerAction)[0],
            'action' => explode('@', $controllerAction)[1]
        ];
    }

    public function dispatch($method, $uri)
    {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = trim($uri, '/');

        // Handle base path if necessary (e.g., /hafalanku/)
        // For simplicity, let's assume the root is the public folder or handled by .htaccess

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['path'], $uri, $matches)) {
                $controllerName = "\\App\\Controllers\\" . $route['controller'];
                $action = $route['action'];

                if (class_exists($controllerName)) {
                    $controller = new $controllerName();
                    if (method_exists($controller, $action)) {
                        $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                        return call_user_func_array([$controller, $action], $params);
                    }
                }
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }
}
