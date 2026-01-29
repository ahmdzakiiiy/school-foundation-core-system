<?php
/**
 * Users Report Page
 * @var array $report Users report data
 */

$report = $report ?? [];
$isFoundationAdmin = ($user['role'] ?? '') === 'SUPER_ADMIN_YAYASAN';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="<?= url('/reports') ?>" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5 text-gray-600"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Laporan Pengguna</h1>
            <p class="text-gray-500">Daftar lengkap semua pengguna</p>
        </div>
    </div>
    
    <!-- Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                        <?php if ($isFoundationAdmin): ?>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sekolah</th>
                        <?php endif; ?>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Login Terakhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($report)): ?>
                    <tr>
                        <td colspan="<?= $isFoundationAdmin ? 7 : 6 ?>" class="px-6 py-8 text-center text-gray-500">
                            Tidak ada data pengguna
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($report as $user): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                    <span class="text-xs font-medium text-primary-600">
                                        <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                                    </span>
                                </div>
                                <span class="font-medium text-gray-800"><?= e($user['full_name']) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600"><?= e($user['username']) ?></td>
                        <td class="px-6 py-4 text-gray-600"><?= e($user['email']) ?></td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                <?= e($user['role_name']) ?>
                            </span>
                        </td>
                        <?php if ($isFoundationAdmin): ?>
                        <td class="px-6 py-4 text-gray-600"><?= e($user['school_name']) ?></td>
                        <?php endif; ?>
                        <td class="px-6 py-4">
                            <?php if ($user['is_active']): ?>
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">Aktif</span>
                            <?php else: ?>
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">
                            <?= $user['last_login'] ? date('d M Y H:i', strtotime($user['last_login'])) : '-' ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
