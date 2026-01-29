<?php

namespace App\Middlewares;

/**
 * CSRF Middleware
 * Token validation for state-changing requests
 */
class CsrfMiddleware
{
    private const TOKEN_NAME = 'csrf_token';
    private const TOKEN_LIFETIME = 3600; // 1 hour

    public function handle(): bool
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        
        // Only validate for state-changing requests
        if (!in_array($method, ['POST', 'PUT', 'DELETE', 'PATCH'])) {
            return true;
        }

        // Get token from request
        $requestToken = $this->getTokenFromRequest();
        
        // Validate token
        if (!$this->validateToken($requestToken)) {
            $this->sendForbidden('Invalid or expired CSRF token');
            return false;
        }

        return true;
    }

    private function getTokenFromRequest(): ?string
    {
        // Check POST body
        if (isset($_POST[self::TOKEN_NAME])) {
            return $_POST[self::TOKEN_NAME];
        }

        // Check headers (X-CSRF-TOKEN)
        $headers = getallheaders();
        if (isset($headers['X-CSRF-TOKEN'])) {
            return $headers['X-CSRF-TOKEN'];
        }
        if (isset($headers['X-Csrf-Token'])) {
            return $headers['X-Csrf-Token'];
        }

        return null;
    }

    private function validateToken(?string $token): bool
    {
        if (empty($token)) {
            return false;
        }

        if (!isset($_SESSION[self::TOKEN_NAME], $_SESSION['csrf_token_time'])) {
            return false;
        }

        // Check token expiration
        if ((time() - $_SESSION['csrf_token_time']) > self::TOKEN_LIFETIME) {
            return false;
        }

        // Constant-time comparison to prevent timing attacks
        return hash_equals($_SESSION[self::TOKEN_NAME], $token);
    }

    private function sendForbidden(string $message): void
    {
        http_response_code(403);
        
        if ($this->isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode(['error' => $message]);
        } else {
            echo \App\Core\View::render('errors/csrf', ['message' => $message], 'auth');
        }
        
        exit;
    }

    private function isAjaxRequest(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) 
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Generate new CSRF token
     */
    public static function generateToken(): string
    {
        $token = bin2hex(random_bytes(32));
        $_SESSION[self::TOKEN_NAME] = $token;
        $_SESSION['csrf_token_time'] = time();
        return $token;
    }

    /**
     * Get current CSRF token (generates if not exists)
     */
    public static function getToken(): string
    {
        if (!isset($_SESSION[self::TOKEN_NAME])) {
            return self::generateToken();
        }
        
        // Regenerate if expired
        if ((time() - ($_SESSION['csrf_token_time'] ?? 0)) > self::TOKEN_LIFETIME) {
            return self::generateToken();
        }
        
        return $_SESSION[self::TOKEN_NAME];
    }
}
