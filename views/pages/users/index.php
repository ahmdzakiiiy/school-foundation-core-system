<?php
/**
 * User Management Index Page
 * @var array $users User list
 * @var array $roles Available roles
 */

$users = $users ?? [];
$roles = $roles ?? [];
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Pengguna</h1>
            <p class="text-gray-500 mt-1">Kelola pengguna sistem</p>
        </div>
        <a href="<?= url('/users/create') ?>" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Pengguna
        </a>
    </div>
    
    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-4 border border-gray-200">
            <p class="text-2xl font-bold text-gray-800"><?= count($users) ?></p>
            <p class="text-sm text-gray-500">Total Pengguna</p>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-200">
            <p class="text-2xl font-bold text-green-600"><?= count(array_filter($users, fn($u) => $u['is_active'])) ?></p>
            <p class="text-sm text-gray-500">Aktif</p>
        </div>
    </div>
    
    <!-- Search & Filter -->
    <div class="bg-white rounded-xl p-4 border border-gray-200">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                    <input type="text" 
                           id="searchInput"
                           placeholder="Cari pengguna..."
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                </div>
            </div>
            <select id="roleFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                <option value="">Semua Role</option>
                <?php foreach ($roles as $role): ?>
                <option value="<?= e($role['name']) ?>"><?= e($role['display_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    
    <!-- Users Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengguna</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sekolah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            Belum ada pengguna
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($users as $user): ?>
                    <tr class="hover:bg-gray-50 user-row" data-role="<?= e($user['role_name'] ?? '') ?>">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-medium text-primary-600">
                                        <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                                    </span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800"><?= e($user['full_name']) ?></p>
                                    <p class="text-sm text-gray-500"><?= e($user['email']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                <?= e($user['role_name'] ?? '') ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600"><?= e($user['school_name'] ?? '') ?></td>
                        <td class="px-6 py-4">
                            <?php if ($user['is_active']): ?>
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">Aktif</span>
                            <?php else: ?>
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="<?= url("/users/{$user['id']}/edit") ?>" 
                                   class="p-2 text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors">
                                    <i data-lucide="edit" class="w-4 h-4"></i>
                                </a>
                                <button onclick="confirmDelete(<?= $user['id'] ?>, '<?= e($user['full_name']) ?>')"
                                        class="p-2 text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <div class="text-center">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="alert-triangle" class="w-6 h-6 text-red-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Hapus Pengguna?</h3>
            <p class="text-gray-500 mb-6">
                Anda yakin ingin menghapus pengguna <strong id="deleteUserName"></strong>?
            </p>
            <form id="deleteForm" method="POST">
                <?= csrf_field() ?>
                <div class="flex gap-3">
                    <button type="button" onclick="closeDeleteModal()" 
                            class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, name) {
    document.getElementById('deleteUserName').textContent = name;
    document.getElementById('deleteForm').action = '<?= url('/users/') ?>' + id + '/delete';
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Search filter
document.getElementById('searchInput').addEventListener('input', function() {
    const term = this.value.toLowerCase();
    document.querySelectorAll('.user-row').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});

// Role filter
document.getElementById('roleFilter').addEventListener('change', function() {
    const role = this.value;
    document.querySelectorAll('.user-row').forEach(row => {
        if (!role || row.dataset.role === role) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
