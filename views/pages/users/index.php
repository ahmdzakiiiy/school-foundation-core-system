<?php
/**
 * User Management Index Page (Refactored with Components)
 * @var array $users User list
 * @var array $roles Available roles
 */

$users = $users ?? [];
$roles = $roles ?? [];
?>

<div class="space-y-6">
    <?php component('page-header', [
        'title' => 'Manajemen Pengguna',
        'subtitle' => 'Kelola pengguna sistem',
        'actions' => [
            ['label' => 'Tambah Pengguna', 'href' => '/users/create', 'icon' => 'plus', 'primary' => true]
        ]
    ]); ?>
    
    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php component('stats-card', [
            'label' => 'Total Pengguna',
            'value' => count($users),
            'icon' => 'users',
            'color' => 'blue'
        ]); ?>
        <?php component('stats-card', [
            'label' => 'Aktif',
            'value' => count(array_filter($users, fn($u) => $u['is_active'])),
            'icon' => 'user-check',
            'color' => 'green'
        ]); ?>
    </div>
    
    <?php component('search-bar', [
        'placeholder' => 'Cari pengguna...',
        'id' => 'searchInput',
        'filters' => [
            ['id' => 'roleFilter', 'placeholder' => 'Semua Role', 'options' => $roles]
        ]
    ]); ?>
    
    <?php if (empty($users)): ?>
        <?php component('empty-state', [
            'icon' => 'users',
            'title' => 'Belum ada pengguna',
            'message' => 'Mulai dengan menambahkan pengguna pertama',
            'action' => ['label' => 'Tambah Pengguna', 'href' => '/users/create', 'icon' => 'plus']
        ]); ?>
    <?php else: ?>
    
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
                    <?php foreach ($users as $userRow): ?>
                    <tr class="hover:bg-gray-50 user-row" data-role="<?= e($userRow['role_name'] ?? '') ?>">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <?php component('avatar', ['name' => $userRow['full_name'], 'size' => 'md']); ?>
                                <div>
                                    <p class="font-medium text-gray-800"><?= e($userRow['full_name']) ?></p>
                                    <p class="text-sm text-gray-500"><?= e($userRow['email']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php component('badge', ['label' => $userRow['role_name'] ?? '', 'color' => 'blue']); ?>
                        </td>
                        <td class="px-6 py-4 text-gray-600"><?= e($userRow['school_name'] ?? '') ?></td>
                        <td class="px-6 py-4">
                            <?php component('badge', [
                                'label' => $userRow['is_active'] ? 'Aktif' : 'Nonaktif',
                                'color' => $userRow['is_active'] ? 'green' : 'red'
                            ]); ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="<?= url("/users/{$userRow['id']}/edit") ?>" 
                                   class="p-2 text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors">
                                    <i data-lucide="edit" class="w-4 h-4"></i>
                                </a>
                                <button onclick="confirmDelete(<?= $userRow['id'] ?>, '<?= e($userRow['full_name']) ?>')"
                                        class="p-2 text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <?php endif; ?>
</div>

<?php component('delete-modal', [
    'id' => 'deleteModal',
    'title' => 'Hapus Pengguna?',
    'nameId' => 'deleteUserName',
    'formId' => 'deleteForm',
    'message' => 'Anda yakin ingin menghapus pengguna <strong id="deleteUserName"></strong>?'
]); ?>

<script>
function confirmDelete(id, name) {
    document.getElementById('deleteUserName').textContent = name;
    document.getElementById('deleteForm').action = '<?= url('/users/') ?>' + id + '/delete';
    document.getElementById('deleteModal').classList.remove('hidden');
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
