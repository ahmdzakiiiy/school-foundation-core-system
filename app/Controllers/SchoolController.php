<?php

namespace App\Controllers;

use App\Services\SchoolService;
use App\Middlewares\RoleMiddleware;

/**
 * School Controller
 * School Management (SUPER_ADMIN_YAYASAN only)
 */
class SchoolController extends BaseController
{
    private SchoolService $schoolService;

    public function __construct()
    {
        $this->schoolService = new SchoolService();
        
        // Only Super Admin can manage schools
        if (!RoleMiddleware::hasRole('SUPER_ADMIN_YAYASAN')) {
            $this->redirect('/dashboard', ['error' => 'Akses tidak diizinkan']);
            exit;
        }
    }

    public function index(): void
    {
        $schools = $this->schoolService->getAll();
        
        $this->view('schools/index', [
            'title' => 'Manajemen Sekolah',
            'schools' => $schools,
        ]);
    }

    public function create(): void
    {
        $this->view('schools/create', [
            'title' => 'Tambah Sekolah',
        ]);
    }

    public function store(): void
    {
        $data = $this->only(['name', 'code', 'address', 'phone', 'email']);
        
        $schoolId = $this->schoolService->create($data);
        
        if (!$schoolId) {
            $this->view('schools/create', [
                'title' => 'Tambah Sekolah',
                'errors' => $this->schoolService->getErrors(),
                'old' => $data,
            ]);
            return;
        }
        
        $this->redirect('/schools', ['success' => 'Sekolah berhasil ditambahkan']);
    }

    public function show(string $id): void
    {
        $school = $this->schoolService->getById((int)$id);
        
        if (!$school) {
            $this->redirect('/schools', ['error' => 'Sekolah tidak ditemukan']);
            return;
        }
        
        $this->json($school);
    }

    public function edit(string $id): void
    {
        $school = $this->schoolService->getById((int)$id);
        
        if (!$school) {
            $this->redirect('/schools', ['error' => 'Sekolah tidak ditemukan']);
            return;
        }
        
        $this->view('schools/edit', [
            'title' => 'Edit Sekolah',
            'school' => $school,
        ]);
    }

    public function update(string $id): void
    {
        $data = $this->only(['name', 'code', 'address', 'phone', 'email', 'is_active']);
        
        $success = $this->schoolService->update((int)$id, $data);
        
        if (!$success) {
            $this->redirect("/schools/{$id}/edit", ['error' => 'Gagal mengupdate sekolah']);
            return;
        }
        
        $this->redirect('/schools', ['success' => 'Sekolah berhasil diupdate']);
    }

    public function destroy(string $id): void
    {
        $success = $this->schoolService->delete((int)$id);
        
        if (!$success) {
            $this->redirect('/schools', ['error' => $this->schoolService->getErrors()['school'] ?? 'Gagal menghapus sekolah']);
            return;
        }
        
        $this->redirect('/schools', ['success' => 'Sekolah berhasil dihapus']);
    }
}
