<?php

namespace App\Services;

use App\Core\Database;
use App\Middlewares\TenantMiddleware;

/**
 * Report Service
 * Generates various reports
 */
class ReportService extends BaseService
{
    public function getSummary(): array
    {
        $schoolId = TenantMiddleware::getSchoolId();
        $bypassTenant = TenantMiddleware::bypassesTenant();
        
        $whereClause = $bypassTenant ? '' : 'WHERE u.school_id = ?';
        $params = $bypassTenant ? [] : [$schoolId];
        
        // Total users per role
        $sql = "SELECT r.display_name as role, COUNT(u.id) as total 
                FROM users u 
                JOIN roles r ON u.role_id = r.id 
                {$whereClause}
                GROUP BY r.id, r.display_name
                ORDER BY r.level DESC";
        
        $usersByRole = Database::fetchAll($sql, $params);
        
        // Users by school (for super admin)
        $usersBySchool = [];
        if ($bypassTenant) {
            $sql = "SELECT s.name as school, COUNT(u.id) as total 
                    FROM schools s 
                    LEFT JOIN users u ON s.id = u.school_id 
                    WHERE s.is_active = 1
                    GROUP BY s.id, s.name";
            $usersBySchool = Database::fetchAll($sql);
        }
        
        // Recent logins
        $sql = "SELECT u.full_name, u.last_login, s.name as school_name 
                FROM users u 
                JOIN schools s ON u.school_id = s.id
                WHERE u.last_login IS NOT NULL ";
        if (!$bypassTenant) {
            $sql .= "AND u.school_id = ? ";
        }
        $sql .= "ORDER BY u.last_login DESC LIMIT 10";
        
        $recentLogins = Database::fetchAll($sql, $bypassTenant ? [] : [$schoolId]);
        
        return [
            'users_by_role' => $usersByRole,
            'users_by_school' => $usersBySchool,
            'recent_logins' => $recentLogins,
        ];
    }

    public function getUsersReport(): array
    {
        $schoolId = TenantMiddleware::getSchoolId();
        $bypassTenant = TenantMiddleware::bypassesTenant();
        
        $sql = "SELECT u.*, r.display_name as role_name, s.name as school_name 
                FROM users u 
                JOIN roles r ON u.role_id = r.id 
                JOIN schools s ON u.school_id = s.id ";
        
        if (!$bypassTenant) {
            $sql .= "WHERE u.school_id = ? ";
        }
        
        $sql .= "ORDER BY s.name, r.level DESC, u.full_name";
        
        return Database::fetchAll($sql, $bypassTenant ? [] : [$schoolId]);
    }

    public function getActivityReport(): array
    {
        $schoolId = TenantMiddleware::getSchoolId();
        $bypassTenant = TenantMiddleware::bypassesTenant();
        
        $sql = "SELECT al.*, u.full_name as user_name, s.name as school_name 
                FROM audit_logs al 
                LEFT JOIN users u ON al.user_id = u.id 
                LEFT JOIN schools s ON al.school_id = s.id ";
        
        if (!$bypassTenant) {
            $sql .= "WHERE al.school_id = ? ";
        }
        
        $sql .= "ORDER BY al.created_at DESC LIMIT 100";
        
        return Database::fetchAll($sql, $bypassTenant ? [] : [$schoolId]);
    }
}
