<?php

namespace App\Services;

use App\Models\UserModel;
use App\Models\SchoolModel;
use App\Core\Database;
use App\Middlewares\TenantMiddleware;

/**
 * Dashboard Service
 * Aggregates statistics for dashboards
 */
class DashboardService extends BaseService
{
    private UserModel $userModel;
    private SchoolModel $schoolModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->schoolModel = new SchoolModel();
    }

    public function getSchoolStats(): array
    {
        $schoolId = TenantMiddleware::getSchoolId();
        
        return [
            'total_users' => $this->userModel->count(),
            'active_users' => $this->userModel->count(['is_active' => 1]),
            'teachers' => $this->countByRole('GURU'),
            'staff' => $this->countByRole('TU'),
        ];
    }

    public function getFoundationStats(): array
    {
        return [
            'total_schools' => $this->schoolModel->count(['is_active' => 1]),
            'total_users' => $this->getTotalUsers(),
            'total_teachers' => $this->getTotalByRole('GURU'),
            'total_staff' => $this->getTotalByRole('TU'),
        ];
    }

    public function getAllSchoolsStats(): array
    {
        $schools = $this->schoolModel->all(['is_active' => 1]);
        $stats = [];
        
        foreach ($schools as $school) {
            $stats[] = [
                'id' => $school['id'],
                'name' => $school['name'],
                'code' => $school['code'],
                'users' => $this->getUserCountBySchool($school['id']),
            ];
        }
        
        return $stats;
    }

    public function getRecentActivity(int $limit = 5): array
    {
        $sql = "SELECT al.*, u.full_name as user_name, s.name as school_name
                FROM audit_logs al
                LEFT JOIN users u ON al.user_id = u.id
                LEFT JOIN schools s ON al.school_id = s.id";
        
        $params = [];
        
        if (!TenantMiddleware::bypassesTenant()) {
            $schoolId = TenantMiddleware::getSchoolId();
            $sql .= " WHERE al.school_id = ?";
            $params[] = $schoolId;
        }
        
        $sql .= " ORDER BY al.created_at DESC LIMIT ?";
        $params[] = $limit;
        
        return Database::fetchAll($sql, $params);
    }

    private function countByRole(string $roleName): int
    {
        $sql = "SELECT COUNT(*) as count FROM users u
                JOIN roles r ON u.role_id = r.id
                WHERE r.name = ?";
        $params = [$roleName];
        
        if (!TenantMiddleware::bypassesTenant()) {
            $schoolId = TenantMiddleware::getSchoolId();
            $sql .= " AND u.school_id = ?";
            $params[] = $schoolId;
        }
        
        $result = Database::fetchOne($sql, $params);
        return (int)($result['count'] ?? 0);
    }

    private function getTotalUsers(): int
    {
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM users WHERE is_active = 1");
        return (int)($result['count'] ?? 0);
    }

    private function getTotalByRole(string $roleName): int
    {
        $sql = "SELECT COUNT(*) as count FROM users u
                JOIN roles r ON u.role_id = r.id
                WHERE r.name = ? AND u.is_active = 1";
        $result = Database::fetchOne($sql, [$roleName]);
        return (int)($result['count'] ?? 0);
    }

    private function getUserCountBySchool(int $schoolId): int
    {
        $result = Database::fetchOne(
            "SELECT COUNT(*) as count FROM users WHERE school_id = ? AND is_active = 1",
            [$schoolId]
        );
        return (int)($result['count'] ?? 0);
    }
}
