<?php
/**
 * Page Header Component
 * @param string $title Page title
 * @param string $subtitle Page subtitle (optional)
 * @param array $actions Action buttons (optional)
 * @param string $backUrl Back button URL (optional)
 * 
 * Usage:
 * <?php component('page-header', [
 *     'title' => 'Manajemen Pengguna',
 *     'subtitle' => 'Kelola pengguna sistem',
 *     'backUrl' => '/dashboard',
 *     'actions' => [
 *         ['label' => 'Tambah', 'href' => '/users/create', 'icon' => 'plus', 'primary' => true],
 *     ]
 * ]); ?>
 */

$title = $title ?? 'Page Title';
$subtitle = $subtitle ?? '';
$actions = $actions ?? [];
$backUrl = $backUrl ?? null;
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="flex items-center gap-4">
        <?php if ($backUrl): ?>
        <a href="<?= url($backUrl) ?>" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5 text-gray-600"></i>
        </a>
        <?php endif; ?>
        <div>
            <h1 class="text-2xl font-bold text-gray-800"><?= e($title) ?></h1>
            <?php if ($subtitle): ?>
            <p class="text-gray-500 mt-1"><?= e($subtitle) ?></p>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (!empty($actions)): ?>
    <div class="flex gap-2">
        <?php foreach ($actions as $action): ?>
        <a href="<?= url($action['href'] ?? '#') ?>" 
           class="inline-flex items-center gap-2 px-4 py-2 <?= ($action['primary'] ?? false) ? 'bg-primary-600 text-white hover:bg-primary-700' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' ?> rounded-lg transition-colors">
            <?php if (!empty($action['icon'])): ?>
            <i data-lucide="<?= $action['icon'] ?>" class="w-4 h-4"></i>
            <?php endif; ?>
            <?= e($action['label']) ?>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
