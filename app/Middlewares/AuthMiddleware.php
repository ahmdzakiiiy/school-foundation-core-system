<?php

namespace App\Middlewares;

/**
 * Authentication Middleware
 * Validates session and handles idle timeout
 */
class AuthMiddleware
{
    private const LOGIN_ROUTE = '/auth/login';

    public function handle(): bool
    {
        // Skip auth check for public routes
        $publicRoutes = ['/', '/auth/login', '/auth/logout'];
        $currentUri = $_SERVER['REQUEST_URI'] ?? '/';
        
        foreach ($publicRoutes as $route) {
            if (strpos($currentUri, $route) !== false) {
                return true;
            }
        }

        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            $this->redirectToLogin();
            return false;
        }

        // Check session idle timeout
        if ($this->isSessionExpired()) {
            $this->destroySession();
            $this->redirectToLogin('Session expired. Please login again.');
            return false;
        }

        // Regenerate session ID periodically for security
        $this->regenerateSessionIfNeeded();

        // Update last activity time
        $_SESSION['last_activity'] = time();

        return true;
    }

    private function isSessionExpired(): bool
    {
        if (!isset($_SESSION['last_activity'])) {
            return false;
        }

        $lifetime = $_SESSION['session_lifetime'] ?? 1800; // 30 minutes default
        return (time() - $_SESSION['last_activity']) > $lifetime;
    }

    private function regenerateSessionIfNeeded(): void
    {
        $regenerateInterval = 300; // 5 minutes

        if (!isset($_SESSION['last_regeneration'])) {
            $_SESSION['last_regeneration'] = time();
            return;
        }

        if ((time() - $_SESSION['last_regeneration']) > $regenerateInterval) {
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
    }

    private function destroySession(): void
    {
        $_SESSION = [];
        
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        
        session_destroy();
    }

    private function redirectToLogin(string $message = ''): void
    {
        if ($message) {
            $_SESSION['flash_error'] = $message;
        }
        
        $basePath = \App\Core\App::getInstance()->getConfig('base_path', '');
        header("Location: {$basePath}/public/auth/login");
        exit;
    }
}
