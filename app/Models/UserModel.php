<?php

namespace App\Models;

use App\Core\Database;

/**
 * User Model
 */
class UserModel extends BaseModel
{
    protected string $table = 'users';
    protected array $fillable = [
        'school_id',
        'role_id',
        'username',
        'email',
        'password_hash',
        'full_name',
        'phone',
        'avatar_path',
        'is_active',
    ];

    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT u.*, r.name as role_name, r.display_name as role_display_name, 
                       s.name as school_name, s.code as school_code
                FROM {$this->table} u
                JOIN roles r ON u.role_id = r.id
                JOIN schools s ON u.school_id = s.id
                WHERE u.email = ? AND u.is_active = 1
                LIMIT 1";
        
        return Database::fetchOne($sql, [$email]);
    }

    public function findByUsername(string $username): ?array
    {
        $sql = "SELECT u.*, r.name as role_name, r.display_name as role_display_name,
                       s.name as school_name, s.code as school_code
                FROM {$this->table} u
                JOIN roles r ON u.role_id = r.id
                JOIN schools s ON u.school_id = s.id
                WHERE u.username = ? AND u.is_active = 1
                LIMIT 1";
        
        return Database::fetchOne($sql, [$username]);
    }

    public function updateLastLogin(int $userId): void
    {
        Database::update($this->table, ['last_login' => date('Y-m-d H:i:s')], 'id = ?', [$userId]);
    }

    public function updatePassword(int $userId, string $passwordHash): void
    {
        Database::update($this->table, [
            'password_hash' => $passwordHash,
            'password_changed_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [$userId]);
    }

    public function getWithRole(int $id): ?array
    {
        $sql = "SELECT u.*, r.name as role_name, r.display_name as role_display_name,
                       s.name as school_name, s.code as school_code
                FROM {$this->table} u
                JOIN roles r ON u.role_id = r.id
                JOIN schools s ON u.school_id = s.id
                WHERE u.id = ?
                LIMIT 1";
        
        return Database::fetchOne($sql, [$id]);
    }
}
