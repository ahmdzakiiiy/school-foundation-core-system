<?php

namespace App\Services;

use App\Models\UserModel;

/**
 * Authentication Service
 * Handles login, logout, password verification
 */
class AuthService extends BaseService
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function attempt(string $identifier, string $password): ?array
    {
        $this->clearErrors();
        
        // Validate input
        if (empty($identifier) || empty($password)) {
            $this->addError('credentials', 'Email/Username and password are required');
            return null;
        }
        
        // Find user by email or username
        $user = $this->findUserByIdentifier($identifier);
        
        if (!$user) {
            $this->addError('credentials', 'Invalid credentials');
            return null;
        }
        
        // Check if account is active
        if (!$user['is_active']) {
            $this->addError('credentials', 'Account is not active');
            return null;
        }
        
        // Verify password
        if (!password_verify($password, $user['password_hash'])) {
            $this->addError('credentials', 'Invalid credentials');
            return null;
        }
        
        // Update last login
        $this->userModel->updateLastLogin($user['id']);
        
        // Create session
        $this->createSession($user);
        
        return $user;
    }

    private function findUserByIdentifier(string $identifier): ?array
    {
        // Check if identifier is email
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            return $this->userModel->findByEmail($identifier);
        }
        
        return $this->userModel->findByUsername($identifier);
    }

    private function createSession(array $user): void
    {
        // Regenerate session ID for security
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role_name'];
        $_SESSION['school_id'] = $user['school_id'];
        $_SESSION['school_name'] = $user['school_name'];
        $_SESSION['last_activity'] = time();
        $_SESSION['session_lifetime'] = \App\Core\App::getInstance()->getConfig('session.lifetime', 1800);
    }

    public function logout(): void
    {
        $_SESSION = [];
        
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        
        session_destroy();
    }

    public function changePassword(int $userId, string $currentPassword, string $newPassword): bool
    {
        $this->clearErrors();
        
        $user = $this->userModel->getWithRole($userId);
        
        if (!$user) {
            $this->addError('user', 'User not found');
            return false;
        }
        
        // Verify current password
        if (!password_verify($currentPassword, $user['password_hash'])) {
            $this->addError('current_password', 'Current password is incorrect');
            return false;
        }
        
        // Validate new password
        if (!is_valid_password($newPassword)) {
            $this->addError('new_password', get_password_requirements());
            return false;
        }
        
        // Hash and update password
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->userModel->updatePassword($userId, $passwordHash);
        
        return true;
    }

    public function isAuthenticated(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public function getCurrentUser(): ?array
    {
        if (!$this->isAuthenticated()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role'],
            'school_id' => $_SESSION['school_id'],
            'school_name' => $_SESSION['school_name'],
        ];
    }
}
