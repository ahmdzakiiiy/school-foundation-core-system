<?php
/**
 * Activity Report Page
 * @var array $report Activity log data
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
            <h1 class="text-2xl font-bold text-gray-800">Log Aktivitas</h1>
            <p class="text-gray-500">Riwayat aktivitas sistem</p>
        </div>
    </div>
    
    <!-- Activity List -->
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <?php if (empty($report)): ?>
        <div class="text-center py-8">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="activity" class="w-8 h-8 text-gray-400"></i>
            </div>
            <p class="text-gray-500">Belum ada aktivitas tercatat</p>
        </div>
        <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($report as $activity): ?>
            <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg">
                <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i data-lucide="activity" class="w-5 h-5 text-primary-600"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-4">
                        <p class="font-medium text-gray-800"><?= e($activity['user_name'] ?? 'System') ?></p>
                        <span class="text-xs text-gray-500">
                            <?= date('d M Y H:i', strtotime($activity['created_at'])) ?>
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">
                        <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded text-xs font-medium">
                            <?= e($activity['action']) ?>
                        </span>
                        <?php if ($activity['entity_type']): ?>
                        pada <?= e($activity['entity_type']) ?>
                        <?php endif; ?>
                    </p>
                    <?php if ($isFoundationAdmin && $activity['school_name']): ?>
                    <p class="text-xs text-gray-400 mt-1"><?= e($activity['school_name']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
