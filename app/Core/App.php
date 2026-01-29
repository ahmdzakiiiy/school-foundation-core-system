<?php

namespace App\Core;

/**
 * Main Application Class
 * Bootstraps the application and handles request lifecycle
 */
class App
{
    private array $config;
    private Router $router;
    private static ?App $instance = null;

    public function __construct(array $config)
    {
        $this->config = $config;
        self::$instance = $this;
        
        $this->initSession();
        $this->initRouter();
    }

    public static function getInstance(): ?App
    {
        return self::$instance;
    }

    public function getConfig(string $key = null, $default = null)
    {
        if ($key === null) {
            return $this->config;
        }
        
        $keys = explode('.', $key);
        $value = $this->config;
        
        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $default;
            }
            $value = $value[$k];
        }
        
        return $value;
    }

    private function initSession(): void
    {
        $sessionConfig = $this->config['session'] ?? [];
        
        ini_set('session.cookie_httponly', $sessionConfig['httponly'] ?? true);
        ini_set('session.cookie_samesite', $sessionConfig['samesite'] ?? 'Lax');
        ini_set('session.gc_maxlifetime', $sessionConfig['lifetime'] ?? 1800);
        
        session_name($sessionConfig['name'] ?? 'SDIT_SESSION');
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function initRouter(): void
    {
        $this->router = new Router();
        $this->loadRoutes();
    }

    private function loadRoutes(): void
    {
        $routesFile = BASE_PATH . '/routes/web.php';
        if (file_exists($routesFile)) {
            $router = $this->router;
            require $routesFile;
        }
    }

    public function run(): void
    {
        $uri = $this->getRequestUri();
        $method = $_SERVER['REQUEST_METHOD'];
        
        $this->router->dispatch($uri, $method);
    }

    private function getRequestUri(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $basePath = $this->config['base_path'] ?? '';
        
        // Remove base path from URI
        if (!empty($basePath) && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        
        // Remove /public from URI if present
        if (strpos($uri, '/public') === 0) {
            $uri = substr($uri, 7);
        }
        
        // Remove query string
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos);
        }
        
        return $uri ?: '/';
    }

    public function getRouter(): Router
    {
        return $this->router;
    }
}
