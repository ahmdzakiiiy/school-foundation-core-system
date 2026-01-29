<?php
/**
 * Security Helper Functions
 */

use App\Middlewares\CsrfMiddleware;

/**
 * Escape HTML output to prevent XSS
 */
function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Alias for escape
 */
function e(string $value): string
{
    return escape($value);
}

/**
 * Get CSRF token
 */
function csrf_token(): string
{
    return CsrfMiddleware::getToken();
}

/**
 * Generate CSRF hidden input field
 */
function csrf_field(): string
{
    $token = csrf_token();
    return '<input type="hidden" name="csrf_token" value="' . e($token) . '">';
}

/**
 * Generate URL with base path
 */
function url(string $path = ''): string
{
    return \App\Core\View::url($path);
}

/**
 * Generate asset URL
 */
function asset(string $path): string
{
    return \App\Core\View::asset($path);
}

/**
 * Check if current route matches
 */
function is_route(string $route): bool
{
    $currentUri = $_SERVER['REQUEST_URI'] ?? '/';
    return strpos($currentUri, $route) !== false;
}

/**
 * Generate random secure token
 */
function generate_token(int $length = 32): string
{
    return bin2hex(random_bytes($length));
}

/**
 * Sanitize string for safe database storage
 */
function sanitize(string $value): string
{
    return trim(strip_tags($value));
}

/**
 * Render a reusable component
 * @param string $name Component name (without .php extension)
 * @param array $data Data to pass to component
 * @param callable|null $slot Slot content callback (optional)
 * 
 * Usage:
 * component('stats-card', ['label' => 'Total', 'value' => 100, 'icon' => 'users', 'color' => 'blue']);
 * component('card', ['title' => 'Title'], function() { echo 'Content'; });
 */
function component(string $name, array $data = [], ?callable $slot = null): void
{
    $file = BASE_PATH . '/views/components/' . $name . '.php';
    
    if (!file_exists($file)) {
        echo "<!-- Component not found: {$name} -->";
        return;
    }
    
    // Add slot to data if provided
    if ($slot !== null) {
        $data['slot'] = $slot;
    }
    
    // Extract data to local variables
    extract($data);
    
    // Include component
    include $file;
}

/**
 * Start a component capture block
 * Usage: ob_start(); component_start();
 */
function component_start(): void
{
    ob_start();
}

/**
 * End a component capture block and return content
 * Usage: $content = component_end();
 */
function component_end(): string
{
    return ob_get_clean();
}
