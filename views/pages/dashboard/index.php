<?php
/**
 * School Dashboard Page
 * @var array $stats Statistics
 * @var array $recentActivity Recent activities
 */

$stats = $stats ?? [];
$recentActivity = $recentActivity ?? [];
?>

<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Pengguna</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= number_format($stats['total_users'] ?? 0) ?></p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-600 flex items-center">
                    <i data-lucide="trending-up" class="w-4 h-4 mr-1"></i>
                    <?= $stats['active_users'] ?? 0 ?> aktif
                </span>
            </div>
        </div>
        
        <!-- Teachers -->
        <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Guru</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= number_format($stats['teachers'] ?? 0) ?></p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="user-check" class="w-6 h-6 text-green-600"></i>
                </div>
            </div>
        </div>
        
        <!-- Staff -->
        <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Staff TU</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= number_format($stats['staff'] ?? 0) ?></p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="briefcase" class="w-6 h-6 text-purple-600"></i>
                </div>
            </div>
        </div>
        
        <!-- Placeholder -->
        <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Siswa</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">-</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="graduation-cap" class="w-6 h-6 text-orange-600"></i>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-400">Coming soon</div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Attendance Chart -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Trend Kehadiran</h3>
            <div style="height: 250px;">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>
        
        <!-- Distribution Chart -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Pengguna</h3>
            <div style="height: 250px;">
                <canvas id="distributionChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="bg-white rounded-xl p-6 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h3>
        
        <?php if (empty($recentActivity)): ?>
        <p class="text-gray-500 text-sm">Belum ada aktivitas</p>
        <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($recentActivity as $activity): ?>
            <div class="flex items-start gap-4 pb-4 border-b border-gray-100 last:border-0">
                <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i data-lucide="activity" class="w-5 h-5 text-gray-500"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-800">
                        <span class="font-medium"><?= e($activity['user_name'] ?? 'System') ?></span>
                        <?= e($activity['action']) ?>
                    </p>
                    <p class="text-xs text-gray-500 mt-1">
                        <?= date('d M Y H:i', strtotime($activity['created_at'])) ?>
                    </p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Attendance Chart
    new Chart(document.getElementById('attendanceChart'), {
        type: 'line',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
            datasets: [{
                label: 'Kehadiran',
                data: [85, 92, 78, 95, 88, 82],
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, max: 100 } }
        }
    });
    
    // Distribution Chart
    new Chart(document.getElementById('distributionChart'), {
        type: 'doughnut',
        data: {
            labels: ['Guru', 'Staff TU', 'Admin'],
            datasets: [{
                data: [<?= $stats['teachers'] ?? 0 ?>, <?= $stats['staff'] ?? 0 ?>, 2],
                backgroundColor: ['#10B981', '#8B5CF6', '#3B82F6']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
});
</script>
