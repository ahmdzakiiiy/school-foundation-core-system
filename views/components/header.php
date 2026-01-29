<?php
/**
 * Header Component
 * @var array|null $user Current user data
 */

$userName = $user['name'] ?? 'User';
$userRole = $user['role'] ?? '';
$schoolName = $user['school_name'] ?? '';

// Get role display name
$roleLabels = [
    'SUPER_ADMIN_YAYASAN' => 'Super Admin Yayasan',
    'ADMIN_SEKOLAH' => 'Admin Sekolah',
    'KEPALA_SEKOLAH' => 'Kepala Sekolah',
    'GURU' => 'Guru',
    'TU' => 'Tata Usaha',
];
$roleLabel = $roleLabels[$userRole] ?? $userRole;
?>

<header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
    <!-- Left Side -->
    <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
            <i data-lucide="menu" class="w-5 h-5 text-gray-600"></i>
        </button>
        
        <!-- Breadcrumb / Page Title -->
        <div>
            <h1 class="text-lg font-semibold text-gray-800"><?= e($title ?? 'Dashboard') ?></h1>
            <?php if ($schoolName && $userRole !== 'SUPER_ADMIN_YAYASAN'): ?>
            <p class="text-xs text-gray-500"><?= e($schoolName) ?></p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Right Side -->
    <div class="flex items-center gap-4">
        <!-- Notifications -->
        <button class="p-2 hover:bg-gray-100 rounded-lg transition-colors relative">
            <i data-lucide="bell" class="w-5 h-5 text-gray-600"></i>
            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>
        
        <!-- User Dropdown -->
        <div class="relative" x-data="{ open: false }">
            <button onclick="toggleUserDropdown()" 
                    class="flex items-center gap-3 hover:bg-gray-50 rounded-lg px-3 py-2 transition-colors">
                <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                    <span class="text-sm font-medium text-primary-600">
                        <?= strtoupper(substr($userName, 0, 1)) ?>
                    </span>
                </div>
                <div class="hidden md:block text-left">
                    <p class="text-sm font-medium text-gray-800"><?= e($userName) ?></p>
                    <p class="text-xs text-gray-500"><?= e($roleLabel) ?></p>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400"></i>
            </button>
            
            <!-- Dropdown Menu -->
            <div id="userDropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-200 py-2 z-50">
                <div class="px-4 py-3 border-b border-gray-100">
                    <p class="text-sm font-medium text-gray-800"><?= e($userName) ?></p>
                    <p class="text-xs text-gray-500"><?= e($user['email'] ?? '') ?></p>
                </div>
                
                <a href="<?= url('/profile') ?>" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <i data-lucide="user" class="w-4 h-4"></i>
                    Profil Saya
                </a>
                
                <a href="<?= url('/settings') ?>" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <i data-lucide="settings" class="w-4 h-4"></i>
                    Pengaturan
                </a>
                
                <div class="border-t border-gray-100 mt-2 pt-2">
                    <a href="<?= url('/auth/logout') ?>" class="flex items-center gap-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        Keluar
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
function toggleUserDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('userDropdown');
    const button = event.target.closest('button');
    
    if (!button || !button.onclick?.toString().includes('toggleUserDropdown')) {
        if (!event.target.closest('#userDropdown')) {
            dropdown?.classList.add('hidden');
        }
    }
});
</script>
