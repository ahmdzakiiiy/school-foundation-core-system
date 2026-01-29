<?php
/**
 * Empty State Component
 * @param string $icon Lucide icon name
 * @param string $title Message title
 * @param string $message Description message
 * @param array $action Action button (optional) {label, href, icon}
 * 
 * Usage:
 * <?php component('empty-state', [
 *     'icon' => 'users',
 *     'title' => 'Belum ada pengguna',
 *     'message' => 'Mulai dengan menambahkan pengguna pertama',
 *     'action' => ['label' => 'Tambah Pengguna', 'href' => '/users/create', 'icon' => 'plus']
 * ]); ?>
 */

$icon = $icon ?? 'inbox';
$title = $title ?? 'Tidak ada data';
$message = $message ?? '';
$action = $action ?? null;
?>

<div class="text-center py-12">
    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <i data-lucide="<?= $icon ?>" class="w-8 h-8 text-gray-400"></i>
    </div>
    <h3 class="text-lg font-medium text-gray-800 mb-2"><?= e($title) ?></h3>
    <?php if ($message): ?>
    <p class="text-gray-500 mb-6 max-w-sm mx-auto"><?= e($message) ?></p>
    <?php endif; ?>
    
    <?php if ($action): ?>
    <a href="<?= url($action['href'] ?? '#') ?>" 
       class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
        <?php if (!empty($action['icon'])): ?>
        <i data-lucide="<?= $action['icon'] ?>" class="w-4 h-4"></i>
        <?php endif; ?>
        <?= e($action['label'] ?? 'Action') ?>
    </a>
    <?php endif; ?>
</div>
