<?php

namespace App\Controllers;

use App\Services\AuthService;

/**
 * Authentication Controller
 * Handles login, logout actions
 */
class AuthController extends BaseController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function showLogin(): void
    {
        // Redirect if already logged in
        if ($this->authService->isAuthenticated()) {
            $this->redirect('/dashboard');
            return;
        }
        
        $this->view('auth/login', [], 'auth');
    }

    public function login(): void
    {
        $username = $this->input('username', '');
        $password = $this->input('password', '');
        
        $user = $this->authService->attempt($username, $password);
        
        if (!$user) {
            $errors = $this->authService->getErrors();
            $this->view('auth/login', [
                'error' => $errors['credentials'] ?? 'Login failed',
                'old' => ['username' => $username],
            ], 'auth');
            return;
        }
        
        // Redirect based on role
        $this->redirectByRole($user['role_name']);
    }

    public function logout(): void
    {
        $this->authService->logout();
        $this->redirect('/auth/login', ['success' => 'You have been logged out']);
    }

    private function redirectByRole(string $role): void
    {
        switch ($role) {
            case 'SUPER_ADMIN_YAYASAN':
                $this->redirect('/dashboard/foundation');
                break;
            default:
                $this->redirect('/dashboard');
                break;
        }
    }
}
