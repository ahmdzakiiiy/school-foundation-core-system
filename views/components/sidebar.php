<?php
/**
 * Sidebar Component
 * @var array|null $user Current user data
 */

$currentRole = $user['role'] ?? '';
$isFoundationAdmin = $currentRole === 'SUPER_ADMIN_YAYASAN';
$currentPath = $_SERVER['REQUEST_URI'] ?? '/';

$menuItems = [
    [
        'label' => 'Dashboard',
        'icon' => 'layout-dashboard',
        'href' => $isFoundationAdmin ? '/dashboard/foundation' : '/dashboard',
        'roles' => ['SUPER_ADMIN_YAYASAN', 'ADMIN_SEKOLAH', 'KEPALA_SEKOLAH', 'GURU', 'TU'],
    ],
    [
        'label' => 'Manajemen Sekolah',
        'icon' => 'school',
        'href' => '/schools',
        'roles' => ['SUPER_ADMIN_YAYASAN'],
    ],
    [
        'label' => 'Manajemen Pengguna',
        'icon' => 'users',
        'href' => '/users',
        'roles' => ['SUPER_ADMIN_YAYASAN', 'ADMIN_SEKOLAH'],
    ],
    [
        'label' => 'Laporan',
        'icon' => 'file-text',
        'href' => '/reports',
        'roles' => ['SUPER_ADMIN_YAYASAN', 'ADMIN_SEKOLAH', 'KEPALA_SEKOLAH'],
    ],
];
?>

<aside id="sidebar" class="w-64 bg-white border-r border-gray-200 flex flex-col transition-all duration-300">
    <!-- Logo -->
    <div class="h-16 flex items-center justify-center border-b border-gray-200 px-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center">
                <i data-lucide="graduation-cap" class="w-6 h-6 text-white"></i>
            </div>
            <span class="sidebar-text font-semibold text-gray-800">Yayasan SDIT</span>
        </div>
    </div>
    
    <!-- School Selector (for Super Admin) -->
    <?php if ($isFoundationAdmin): ?>
    <div class="p-4 border-b border-gray-200">
        <label class="sidebar-text text-xs text-gray-500 mb-2 block">Sekolah Aktif</label>
        <select id="schoolSelector" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
            <option value="all">Semua Sekolah</option>
            <option value="1">SDIT Al-Hikmah 1</option>
            <option value="2">SDIT Al-Hikmah 2</option>
            <option value="3">SDIT Al-Hikmah 3</option>
            <option value="4">SDIT Al-Hikmah 4</option>
        </select>
    </div>
    <?php endif; ?>
    
    <!-- Navigation -->
    <nav class="flex-1 p-4 space-y-1">
        <?php foreach ($menuItems as $item): ?>
            <?php if (in_array($currentRole, $item['roles'])): ?>
                <?php 
                $isActive = strpos($currentPath, $item['href']) !== false;
                $activeClass = $isActive ? 'bg-primary-50 text-primary-600 border-l-4 border-primary-600' : 'text-gray-600 hover:bg-gray-50';
                ?>
                <a href="<?= url($item['href']) ?>" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors <?= $activeClass ?>">
                    <i data-lucide="<?= $item['icon'] ?>" class="sidebar-icon w-5 h-5"></i>
                    <span class="sidebar-text"><?= e($item['label']) ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
    
    <!-- User Info -->
    <div class="p-4 border-t border-gray-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                <i data-lucide="user" class="w-5 h-5 text-gray-600"></i>
            </div>
            <div class="sidebar-text flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate"><?= e($user['name'] ?? 'User') ?></p>
                <p class="text-xs text-gray-500 truncate"><?= e($user['school_name'] ?? '') ?></p>
            </div>
        </div>
    </div>
</aside>
