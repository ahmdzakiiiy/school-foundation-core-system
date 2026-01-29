<?php

namespace App\Controllers;

use App\Services\DashboardService;
use App\Middlewares\RoleMiddleware;

/**
 * Dashboard Controller
 * Foundation and School dashboards
 */
class DashboardController extends BaseController
{
    private DashboardService $dashboardService;

    public function __construct()
    {
        $this->dashboardService = new DashboardService();
    }

    public function index(): void
    {
        $stats = $this->dashboardService->getSchoolStats();
        $recentActivity = $this->dashboardService->getRecentActivity();
        
        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'stats' => $stats,
            'recentActivity' => $recentActivity,
        ]);
    }

    public function foundation(): void
    {
        // Only SUPER_ADMIN_YAYASAN can access this
        if (!RoleMiddleware::hasRole('SUPER_ADMIN_YAYASAN')) {
            $this->redirect('/dashboard', ['error' => 'Akses tidak diizinkan']);
            return;
        }
        
        $stats = $this->dashboardService->getFoundationStats();
        $schoolsStats = $this->dashboardService->getAllSchoolsStats();
        $recentActivity = $this->dashboardService->getRecentActivity(10);
        
        $this->view('dashboard/foundation', [
            'title' => 'Dashboard Yayasan',
            'stats' => $stats,
            'schoolsStats' => $schoolsStats,
            'recentActivity' => $recentActivity,
        ]);
    }
}
