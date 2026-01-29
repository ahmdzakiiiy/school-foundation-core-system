<?php

namespace App\Services;

use App\Models\SchoolModel;
use App\Core\Database;

/**
 * School Service
 * School management business logic
 */
class SchoolService extends BaseService
{
    private SchoolModel $schoolModel;

    public function __construct()
    {
        $this->schoolModel = new SchoolModel();
    }

    public function getAll(): array
    {
        $schools = $this->schoolModel->all([], 'name ASC');
        
        // Add user count for each school
        foreach ($schools as &$school) {
            $result = Database::fetchOne(
                "SELECT COUNT(*) as count FROM users WHERE school_id = ?",
                [$school['id']]
            );
            $school['user_count'] = (int)($result['count'] ?? 0);
        }
        
        return $schools;
    }

    public function getById(int $id): ?array
    {
        return $this->schoolModel->find($id);
    }

    public function create(array $data): ?int
    {
        $this->clearErrors();
        
        // Validate
        if (!$this->validate($data, [
            'name' => 'required|min:3|max:100',
            'code' => 'required|min:2|max:20',
        ])) {
            return null;
        }
        
        // Check unique code
        if ($this->schoolModel->findByCode($data['code'])) {
            $this->addError('code', 'Kode sekolah sudah digunakan');
            return null;
        }
        
        return $this->schoolModel->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $this->clearErrors();
        
        $school = $this->schoolModel->find($id);
        if (!$school) {
            $this->addError('school', 'Sekolah tidak ditemukan');
            return false;
        }
        
        // Validate
        if (!$this->validate($data, [
            'name' => 'required|min:3|max:100',
            'code' => 'required|min:2|max:20',
        ])) {
            return false;
        }
        
        // Check unique code (exclude current school)
        $existingSchool = $this->schoolModel->findByCode($data['code']);
        if ($existingSchool && $existingSchool['id'] != $id) {
            $this->addError('code', 'Kode sekolah sudah digunakan');
            return false;
        }
        
        return $this->schoolModel->update($id, $data) > 0;
    }

    public function delete(int $id): bool
    {
        // Check if school has users
        $result = Database::fetchOne(
            "SELECT COUNT(*) as count FROM users WHERE school_id = ?",
            [$id]
        );
        
        if (($result['count'] ?? 0) > 0) {
            $this->addError('school', 'Tidak dapat menghapus sekolah yang masih memiliki pengguna');
            return false;
        }
        
        return $this->schoolModel->delete($id) > 0;
    }
}
