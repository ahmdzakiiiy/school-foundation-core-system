<?php
/**
 * Reports Index Page
 * @var array $summary Report summary data
 */

$summary = $summary ?? [];
$usersByRole = $summary['users_by_role'] ?? [];
$usersBySchool = $summary['users_by_school'] ?? [];
$recentLogins = $summary['recent_logins'] ?? [];
$isFoundationAdmin = ($user['role'] ?? '') === 'SUPER_ADMIN_YAYASAN';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Laporan</h1>
            <p class="text-gray-500 mt-1">Ringkasan data sistem</p>
        </div>
        <div class="flex gap-2">
            <a href="<?= url('/reports/users') ?>" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                <i data-lucide="users" class="w-4 h-4 inline mr-2"></i>
                Laporan Pengguna
            </a>
            <a href="<?= url('/reports/activity') ?>" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                <i data-lucide="activity" class="w-4 h-4 inline mr-2"></i>
                Log Aktivitas
            </a>
        </div>
    </div>
    
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Users by Role -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Pengguna per Role</h3>
            <?php if (empty($usersByRole)): ?>
            <p class="text-gray-500 text-sm">Tidak ada data</p>
            <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($usersByRole as $role): ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="font-medium text-gray-700"><?= e($role['role']) ?></span>
                    <span class="px-3 py-1 bg-primary-100 text-primary-700 rounded-full text-sm font-semibold">
                        <?= number_format($role['total']) ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Users by School (Super Admin only) -->
        <?php if ($isFoundationAdmin && !empty($usersBySchool)): ?>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Pengguna per Sekolah</h3>
            <div class="space-y-3">
                <?php foreach ($usersBySchool as $school): ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="font-medium text-gray-700"><?= e($school['school']) ?></span>
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                        <?= number_format($school['total']) ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Recent Logins -->
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Login Terakhir</h3>
        <?php if (empty($recentLogins)): ?>
        <p class="text-gray-500 text-sm">Belum ada data login</p>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <?php if ($isFoundationAdmin): ?>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sekolah</th>
                        <?php endif; ?>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu Login</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($recentLogins as $login): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-800"><?= e($login['full_name']) ?></td>
                        <?php if ($isFoundationAdmin): ?>
                        <td class="px-4 py-3 text-gray-600"><?= e($login['school_name']) ?></td>
                        <?php endif; ?>
                        <td class="px-4 py-3 text-gray-500 text-sm">
                            <?= $login['last_login'] ? date('d M Y H:i', strtotime($login['last_login'])) : '-' ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
