<?php
namespace App\Core;

final class Router
{
    public function __construct(private array $routes) {}

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
        $base = APP_BASE;
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        $path = '/' . trim($path, '/');
        if ($path === '/') {
            $path = '/';
        }

        foreach ($this->routes as $route => $handler) {
            [$routeMethod, $routePath] = explode(' ', $route, 2);
            if ($routeMethod !== $method) {
                continue;
            }
            $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $routePath);
            if (preg_match('#^' . $regex . '$#', $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->call($handler, $params);
                return;
            }
        }
        http_response_code(404);
        echo '404 - Page introuvable';
    }

    private function call(string $handler, array $params): void
    {
        [$controller, $action] = explode('@', $handler, 2);
        $class = 'App\\Controllers\\' . $controller;
        if (!class_exists($class) || !method_exists($class, $action)) {
            http_response_code(500);
            echo 'Route invalide';
            return;
        }
        (new $class())->$action(...array_values($params));
    }
}

