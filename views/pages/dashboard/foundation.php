<?php
/**
 * Foundation Dashboard Page (Super Admin)
 * @var array $stats Foundation-wide statistics
 * @var array $schoolsStats Per-school statistics
 * @var array $recentActivity Recent activities
 */

$stats = $stats ?? [];
$schoolsStats = $schoolsStats ?? [];
$recentActivity = $recentActivity ?? [];
?>

<div class="space-y-6">
    <!-- Foundation Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Schools -->
        <div class="bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-100 text-sm">Total Sekolah</p>
                    <p class="text-4xl font-bold mt-1"><?= $stats['total_schools'] ?? 0 ?></p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i data-lucide="school" class="w-6 h-6"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Users -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Pengguna</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= number_format($stats['total_users'] ?? 0) ?></p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Teachers -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Guru</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= number_format($stats['total_teachers'] ?? 0) ?></p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="user-check" class="w-6 h-6 text-green-600"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Staff -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Staff</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= number_format($stats['total_staff'] ?? 0) ?></p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="briefcase" class="w-6 h-6 text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Schools Overview -->
    <div class="bg-white rounded-xl p-6 border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">Ringkasan Sekolah</h3>
            <a href="<?= url('/schools') ?>" class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                Lihat Semua →
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach ($schoolsStats as $school): ?>
            <div class="p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                        <i data-lucide="building" class="w-5 h-5 text-primary-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800"><?= e($school['name']) ?></p>
                        <p class="text-xs text-gray-500"><?= e($school['code']) ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <i data-lucide="users" class="w-4 h-4"></i>
                    <span><?= $school['users'] ?> pengguna</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Charts and Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Users per School Chart -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Pengguna per Sekolah</h3>
            <div style="height: 250px;">
                <canvas id="schoolUsersChart"></canvas>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h3>
            
            <?php if (empty($recentActivity)): ?>
            <p class="text-gray-500 text-sm">Belum ada aktivitas</p>
            <?php else: ?>
            <div class="space-y-4 max-h-64 overflow-y-auto">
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
                            <?= e($activity['school_name'] ?? '') ?> • 
                            <?= date('d M Y H:i', strtotime($activity['created_at'])) ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Schools Users Chart
    new Chart(document.getElementById('schoolUsersChart'), {
        type: 'bar',
        data: {
            labels: [<?= implode(',', array_map(fn($s) => "'" . e($s['code']) . "'", $schoolsStats)) ?>],
            datasets: [{
                label: 'Pengguna',
                data: [<?= implode(',', array_map(fn($s) => $s['users'], $schoolsStats)) ?>],
                backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#8B5CF6']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>
