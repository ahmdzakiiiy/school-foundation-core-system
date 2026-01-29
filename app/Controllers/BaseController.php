<?php

namespace App\Controllers;

use App\Core\View;

/**
 * Base Controller
 * Orchestration only - No business logic, No DB access
 */
abstract class BaseController
{
    protected array $data = [];

    protected function view(string $view, array $data = [], ?string $layout = 'main'): void
    {
        $data = array_merge($this->getDefaultViewData(), $data);
        echo View::render($view, $data, $layout);
    }

    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    protected function redirect(string $path, array $flash = []): void
    {
        foreach ($flash as $key => $value) {
            $_SESSION["flash_{$key}"] = $value;
        }
        
        $basePath = \App\Core\App::getInstance()->getConfig('base_path', '');
        header("Location: {$basePath}/public{$path}");
        exit;
    }

    protected function back(array $flash = []): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        
        foreach ($flash as $key => $value) {
            $_SESSION["flash_{$key}"] = $value;
        }
        
        header("Location: {$referer}");
        exit;
    }

    protected function getDefaultViewData(): array
    {
        return [
            'user' => $this->getCurrentUser(),
            'flash' => $this->getFlashMessages(),
            'csrf_token' => \App\Middlewares\CsrfMiddleware::getToken(),
        ];
    }

    protected function getCurrentUser(): ?array
    {
        if (!isset($_SESSION['user_id'])) {
            return null;
        }

        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'] ?? '',
            'email' => $_SESSION['user_email'] ?? '',
            'role' => $_SESSION['user_role'] ?? '',
            'school_id' => $_SESSION['school_id'] ?? null,
            'school_name' => $_SESSION['school_name'] ?? '',
        ];
    }

    protected function getFlashMessages(): array
    {
        $flash = [];
        $keys = ['success', 'error', 'warning', 'info'];
        
        foreach ($keys as $key) {
            $sessionKey = "flash_{$key}";
            if (isset($_SESSION[$sessionKey])) {
                $flash[$key] = $_SESSION[$sessionKey];
                unset($_SESSION[$sessionKey]);
            }
        }
        
        return $flash;
    }

    protected function input(string $key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function only(array $keys): array
    {
        $data = [];
        foreach ($keys as $key) {
            if (isset($_POST[$key])) {
                $data[$key] = $_POST[$key];
            } elseif (isset($_GET[$key])) {
                $data[$key] = $_GET[$key];
            }
        }
        return $data;
    }
}
