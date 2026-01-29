<?php

namespace App\Middlewares;

/**
 * Tenant Middleware
 * Enforces multi-tenant isolation - CRITICAL COMPONENT
 */
class TenantMiddleware
{
    public function handle(): bool
    {
        // User must be authenticated first
        if (!isset($_SESSION['user_id'])) {
            return true; // Let AuthMiddleware handle this
        }

        $userRole = $_SESSION['user_role'] ?? '';
        $userSchoolId = $_SESSION['school_id'] ?? null;

        // SUPER_ADMIN_YAYASAN bypasses tenant filter
        if ($userRole === 'SUPER_ADMIN_YAYASAN') {
            $_SESSION['tenant_bypass'] = true;
            return true;
        }

        // All other roles MUST have a school_id
        if (empty($userSchoolId)) {
            $this->sendForbidden('User not associated with any school');
            return false;
        }

        // Set tenant context for all queries
        $_SESSION['tenant_bypass'] = false;
        $_SESSION['current_school_id'] = $userSchoolId;

        // Check for attempted cross-tenant access via URL manipulation
        if ($this->detectCrossTenantAccess($userSchoolId)) {
            $this->logSecurityViolation($userSchoolId);
            $this->sendForbidden('Cross-tenant access denied');
            return false;
        }

        return true;
    }

    private function detectCrossTenantAccess(int $userSchoolId): bool
    {
        // Check if school_id in request params differs from user's school
        $requestSchoolId = $_GET['school_id'] ?? $_POST['school_id'] ?? null;
        
        if ($requestSchoolId !== null && (int)$requestSchoolId !== $userSchoolId) {
            return true;
        }

        return false;
    }

    private function logSecurityViolation(int $userSchoolId): void
    {
        $logData = [
            'type' => 'CROSS_TENANT_ACCESS_ATTEMPT',
            'user_id' => $_SESSION['user_id'] ?? null,
            'user_school_id' => $userSchoolId,
            'attempted_school_id' => $_GET['school_id'] ?? $_POST['school_id'] ?? null,
            'uri' => $_SERVER['REQUEST_URI'] ?? '',
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
            'timestamp' => date('Y-m-d H:i:s'),
        ];

        error_log('[SECURITY] ' . json_encode($logData));
    }

    private function sendForbidden(string $message): void
    {
        http_response_code(403);
        echo json_encode(['error' => $message]);
        exit;
    }

    /**
     * Get current tenant school_id for queries
     */
    public static function getSchoolId(): ?int
    {
        if ($_SESSION['tenant_bypass'] ?? false) {
            return null; // No filtering for super admin
        }
        return $_SESSION['current_school_id'] ?? null;
    }

    /**
     * Check if current user bypasses tenant filter
     */
    public static function bypassesTenant(): bool
    {
        return $_SESSION['tenant_bypass'] ?? false;
    }
}
