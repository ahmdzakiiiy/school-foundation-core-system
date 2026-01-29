<?php

namespace App\Models;

use App\Core\Database;
use App\Middlewares\TenantMiddleware;

/**
 * Base Model
 * Data access only - Tenant-aware queries
 */
abstract class BaseModel
{
    protected string $table;
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected bool $hasTenant = true;

    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $params = [$id];
        
        if ($this->hasTenant && !TenantMiddleware::bypassesTenant()) {
            $schoolId = TenantMiddleware::getSchoolId();
            $sql .= " AND school_id = ?";
            $params[] = $schoolId;
        }
        
        $sql .= " LIMIT 1";
        
        return Database::fetchOne($sql, $params);
    }

    public function all(array $conditions = [], string $orderBy = ''): array
    {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];
        $where = [];
        
        // Apply tenant filter
        if ($this->hasTenant && !TenantMiddleware::bypassesTenant()) {
            $schoolId = TenantMiddleware::getSchoolId();
            $where[] = "school_id = ?";
            $params[] = $schoolId;
        }
        
        // Apply additional conditions
        foreach ($conditions as $column => $value) {
            $where[] = "{$column} = ?";
            $params[] = $value;
        }
        
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        return Database::fetchAll($sql, $params);
    }

    public function create(array $data): int
    {
        // Filter to only fillable fields
        $data = array_intersect_key($data, array_flip($this->fillable));
        
        // Add tenant context
        if ($this->hasTenant && !TenantMiddleware::bypassesTenant()) {
            $data['school_id'] = TenantMiddleware::getSchoolId();
        }
        
        return Database::insert($this->table, $data);
    }

    public function update(int $id, array $data): int
    {
        // Filter to only fillable fields
        $data = array_intersect_key($data, array_flip($this->fillable));
        
        $where = "{$this->primaryKey} = ?";
        $params = [$id];
        
        // Apply tenant filter
        if ($this->hasTenant && !TenantMiddleware::bypassesTenant()) {
            $schoolId = TenantMiddleware::getSchoolId();
            $where .= " AND school_id = ?";
            $params[] = $schoolId;
        }
        
        return Database::update($this->table, $data, $where, $params);
    }

    public function delete(int $id): int
    {
        $where = "{$this->primaryKey} = ?";
        $params = [$id];
        
        // Apply tenant filter
        if ($this->hasTenant && !TenantMiddleware::bypassesTenant()) {
            $schoolId = TenantMiddleware::getSchoolId();
            $where .= " AND school_id = ?";
            $params[] = $schoolId;
        }
        
        return Database::delete($this->table, $where, $params);
    }

    public function count(array $conditions = []): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        $params = [];
        $where = [];
        
        // Apply tenant filter
        if ($this->hasTenant && !TenantMiddleware::bypassesTenant()) {
            $schoolId = TenantMiddleware::getSchoolId();
            $where[] = "school_id = ?";
            $params[] = $schoolId;
        }
        
        // Apply additional conditions
        foreach ($conditions as $column => $value) {
            $where[] = "{$column} = ?";
            $params[] = $value;
        }
        
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        $result = Database::fetchOne($sql, $params);
        return (int)($result['count'] ?? 0);
    }

    public function where(string $column, $value, string $operator = '='): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} {$operator} ?";
        $params = [$value];
        
        if ($this->hasTenant && !TenantMiddleware::bypassesTenant()) {
            $schoolId = TenantMiddleware::getSchoolId();
            $sql .= " AND school_id = ?";
            $params[] = $schoolId;
        }
        
        return Database::fetchAll($sql, $params);
    }
}
