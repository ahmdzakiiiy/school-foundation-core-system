<?php

namespace App\Core;

/**
 * Router Class
 * Handles route registration and dispatching
 */
class Router
{
    private array $routes = [];
    private array $middlewares = [];

    public function get(string $path, $handler, array $middlewares = []): self
    {
        return $this->addRoute('GET', $path, $handler, $middlewares);
    }

    public function post(string $path, $handler, array $middlewares = []): self
    {
        return $this->addRoute('POST', $path, $handler, $middlewares);
    }

    public function put(string $path, $handler, array $middlewares = []): self
    {
        return $this->addRoute('PUT', $path, $handler, $middlewares);
    }

    public function delete(string $path, $handler, array $middlewares = []): self
    {
        return $this->addRoute('DELETE', $path, $handler, $middlewares);
    }

    private function addRoute(string $method, string $path, $handler, array $middlewares): self
    {
        $this->routes[$method][$path] = [
            'handler' => $handler,
            'middlewares' => $middlewares,
        ];
        return $this;
    }

    public function group(array $options, callable $callback): void
    {
        $prefix = $options['prefix'] ?? '';
        $middlewares = $options['middleware'] ?? [];
        
        $groupRouter = new self();
        $callback($groupRouter);
        
        foreach ($groupRouter->routes as $method => $routes) {
            foreach ($routes as $path => $route) {
                // Handle root path correctly
                if ($path === '/' || $path === '') {
                    $fullPath = rtrim($prefix, '/');
                } else {
                    $fullPath = rtrim($prefix, '/') . '/' . ltrim($path, '/');
                }
                
                // Ensure path starts with /
                if (empty($fullPath)) {
                    $fullPath = '/';
                }
                
                $this->routes[$method][$fullPath] = [
                    'handler' => $route['handler'],
                    'middlewares' => array_merge($middlewares, $route['middlewares']),
                ];
            }
        }
    }

    public function dispatch(string $uri, string $method): void
    {
        $uri = '/' . trim($uri, '/');
        
        if (!isset($this->routes[$method])) {
            $this->sendNotFound();
            return;
        }

        foreach ($this->routes[$method] as $path => $route) {
            $pattern = $this->convertToRegex($path);
            
            if (preg_match($pattern, $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->executeRoute($route, $params);
                return;
            }
        }

        $this->sendNotFound();
    }

    private function convertToRegex(string $path): string
    {
        $path = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $path . '$#';
    }

    private function executeRoute(array $route, array $params): void
    {
        // Execute middlewares
        foreach ($route['middlewares'] as $middleware) {
            $middlewareClass = "App\\Middlewares\\{$middleware}";
            if (class_exists($middlewareClass)) {
                $instance = new $middlewareClass();
                $result = $instance->handle();
                if ($result === false) {
                    return;
                }
            }
        }

        // Execute handler
        $handler = $route['handler'];
        
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
        } elseif (is_string($handler)) {
            [$controller, $method] = explode('@', $handler);
            $controllerClass = "App\\Controllers\\{$controller}";
            
            if (class_exists($controllerClass)) {
                $instance = new $controllerClass();
                call_user_func_array([$instance, $method], $params);
            }
        }
    }

    private function sendNotFound(): void
    {
        http_response_code(404);
        echo View::render('errors/404');
    }
}
