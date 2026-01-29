<?php

namespace App\Controllers;

use App\Services\ReportService;

/**
 * Report Controller
 * Basic reporting functionality
 */
class ReportController extends BaseController
{
    private ReportService $reportService;

    public function __construct()
    {
        $this->reportService = new ReportService();
    }

    public function index(): void
    {
        $summary = $this->reportService->getSummary();
        
        $this->view('reports/index', [
            'title' => 'Laporan',
            'summary' => $summary,
        ]);
    }

    public function users(): void
    {
        $usersReport = $this->reportService->getUsersReport();
        
        $this->view('reports/users', [
            'title' => 'Laporan Pengguna',
            'report' => $usersReport,
        ]);
    }

    public function activity(): void
    {
        $activityReport = $this->reportService->getActivityReport();
        
        $this->view('reports/activity', [
            'title' => 'Laporan Aktivitas',
            'report' => $activityReport,
        ]);
    }
}
