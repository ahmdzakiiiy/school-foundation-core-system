<?php

namespace App\Services;

use App\Models\UserModel;
use App\Models\SchoolModel;
use App\Core\Database;

/**
 * User Service
 * User management business logic
 */
class UserService extends BaseService
{
    private UserModel $userModel;
    private SchoolModel $schoolModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->schoolModel = new SchoolModel();
    }

    public function getAll(): array
    {
        return Database::fetchAll(
            "SELECT u.*, r.display_name as role_name, s.name as school_name 
             FROM users u
             JOIN roles r ON u.role_id = r.id
             JOIN schools s ON u.school_id = s.id
             ORDER BY u.created_at DESC"
        );
    }

    public function getById(int $id): ?array
    {
        return $this->userModel->getWithRole($id);
    }

    public function create(array $data): ?int
    {
        $this->clearErrors();
        
        // Validate
        if (!$this->validate($data, [
            'username' => 'required|min:3|max:50',
            'email' => 'required|email',
            'password' => 'required|min:8',
            'full_name' => 'required|min:2|max:100',
            'role_id' => 'required|numeric',
            'school_id' => 'required|numeric',
        ])) {
            return null;
        }
        
        // Check password strength
        if (!is_valid_password($data['password'])) {
            $this->addError('password', get_password_requirements());
            return null;
        }
        
        // Check unique username
        if ($this->userModel->findByUsername($data['username'])) {
            $this->addError('username', 'Username sudah digunakan');
            return null;
        }
        
        // Check unique email
        if ($this->userModel->findByEmail($data['email'])) {
            $this->addError('email', 'Email sudah digunakan');
            return null;
        }
        
        // Hash password
        $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        unset($data['password']);
        
        return $this->userModel->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $this->clearErrors();
        
        $user = $this->userModel->find($id);
        if (!$user) {
            $this->addError('user', 'Pengguna tidak ditemukan');
            return false;
        }
        
        // Validate
        if (!$this->validate($data, [
            'username' => 'required|min:3|max:50',
            'email' => 'required|email',
            'full_name' => 'required|min:2|max:100',
        ])) {
            return false;
        }
        
        // If password is provided, hash it
        if (!empty($data['password'])) {
            if (!is_valid_password($data['password'])) {
                $this->addError('password', get_password_requirements());
                return false;
            }
            $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        unset($data['password']);
        
        return $this->userModel->update($id, $data) > 0;
    }

    public function delete(int $id): bool
    {
        return $this->userModel->delete($id) > 0;
    }

    public function getRoles(): array
    {
        return Database::fetchAll("SELECT * FROM roles ORDER BY level DESC");
    }

    public function getSchools(): array
    {
        return $this->schoolModel->getActive();
    }
}
