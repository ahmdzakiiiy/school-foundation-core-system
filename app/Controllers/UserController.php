<?php

namespace App\Controllers;

use App\Services\UserService;

/**
 * User Controller
 * User Management CRUD
 */
class UserController extends BaseController
{
    private UserService $userService;

    public function __construct()
    {
        $this->userService = new UserService();
    }

    public function index(): void
    {
        $users = $this->userService->getAll();
        $roles = $this->userService->getRoles();
        
        $this->view('users/index', [
            'title' => 'Manajemen Pengguna',
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    public function create(): void
    {
        $roles = $this->userService->getRoles();
        $schools = $this->userService->getSchools();
        
        $this->view('users/create', [
            'title' => 'Tambah Pengguna',
            'roles' => $roles,
            'schools' => $schools,
        ]);
    }

    public function store(): void
    {
        $data = $this->only(['username', 'email', 'password', 'full_name', 'phone', 'role_id', 'school_id']);
        
        $userId = $this->userService->create($data);
        
        if (!$userId) {
            $this->view('users/create', [
                'title' => 'Tambah Pengguna',
                'errors' => $this->userService->getErrors(),
                'old' => $data,
                'roles' => $this->userService->getRoles(),
                'schools' => $this->userService->getSchools(),
            ]);
            return;
        }
        
        $this->redirect('/users', ['success' => 'Pengguna berhasil ditambahkan']);
    }

    public function show(string $id): void
    {
        $user = $this->userService->getById((int)$id);
        
        if (!$user) {
            $this->redirect('/users', ['error' => 'Pengguna tidak ditemukan']);
            return;
        }
        
        $this->json($user);
    }

    public function edit(string $id): void
    {
        $user = $this->userService->getById((int)$id);
        
        if (!$user) {
            $this->redirect('/users', ['error' => 'Pengguna tidak ditemukan']);
            return;
        }
        
        $this->view('users/edit', [
            'title' => 'Edit Pengguna',
            'user' => $user,
            'roles' => $this->userService->getRoles(),
            'schools' => $this->userService->getSchools(),
        ]);
    }

    public function update(string $id): void
    {
        $data = $this->only(['username', 'email', 'password', 'full_name', 'phone', 'role_id', 'is_active']);
        
        $success = $this->userService->update((int)$id, $data);
        
        if (!$success) {
            $this->redirect("/users/{$id}/edit", ['error' => 'Gagal mengupdate pengguna']);
            return;
        }
        
        $this->redirect('/users', ['success' => 'Pengguna berhasil diupdate']);
    }

    public function destroy(string $id): void
    {
        $success = $this->userService->delete((int)$id);
        
        if (!$success) {
            $this->redirect('/users', ['error' => 'Gagal menghapus pengguna']);
            return;
        }
        
        $this->redirect('/users', ['success' => 'Pengguna berhasil dihapus']);
    }
}
