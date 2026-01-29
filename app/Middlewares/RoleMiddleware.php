<?php

namespace App\Middlewares;

/**
 * Role Middleware
 * Enforces Role-Based Access Control per route
 */
class RoleMiddleware
{
    private array $allowedRoles = [];

    public function __construct(array $roles = [])
    {
        $this->allowedRoles = $roles;
    }

    public function handle(): bool
    {
        // User must be authenticated first
        if (!isset($_SESSION['user_id'])) {
            return true; // Let AuthMiddleware handle this
        }

        $userRole = $_SESSION['user_role'] ?? '';

        // If no roles specified, allow all authenticated users
        if (empty($this->allowedRoles)) {
            return true;
        }

        // Check if user's role is in allowed roles
        if (!in_array($userRole, $this->allowedRoles, true)) {
            $this->sendForbidden();
            return false;
        }

        return true;
    }

    private function sendForbidden(): void
    {
        http_response_code(403);
        echo \App\Core\View::render('errors/403', [], 'auth');
        exit;
    }

    /**
     * Check if current user has specific role
     */
    public static function hasRole(string $role): bool
    {
        return ($_SESSION['user_role'] ?? '') === $role;
    }

    /**
     * Check if current user has any of the specified roles
     */
    public static function hasAnyRole(array $roles): bool
    {
        $userRole = $_SESSION['user_role'] ?? '';
        return in_array($userRole, $roles, true);
    }

    /**
     * Get current user's role
     */
    public static function getCurrentRole(): string
    {
        return $_SESSION['user_role'] ?? '';
    }

    /**
     * Role hierarchy check - higher roles can access lower role routes
     */
    public static function canAccess(string $requiredRole): bool
    {
        $roleHierarchy = [
            'SUPER_ADMIN_YAYASAN' => 5,
            'ADMIN_SEKOLAH' => 4,
            'KEPALA_SEKOLAH' => 3,
            'GURU' => 2,
            'TU' => 1,
        ];

        $userRole = $_SESSION['user_role'] ?? '';
        $userLevel = $roleHierarchy[$userRole] ?? 0;
        $requiredLevel = $roleHierarchy[$requiredRole] ?? 0;

        return $userLevel >= $requiredLevel;
    }
}
