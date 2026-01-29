<?php
/**
 * School Management Index Page (Refactored with Components)
 * @var array $schools School list
 */

$schools = $schools ?? [];
?>

<div class="space-y-6">
    <?php component('page-header', [
        'title' => 'Manajemen Sekolah',
        'subtitle' => 'Kelola sekolah dalam yayasan',
        'actions' => [
            ['label' => 'Tambah Sekolah', 'href' => '/schools/create', 'icon' => 'plus', 'primary' => true]
        ]
    ]); ?>
    
    <?php if (empty($schools)): ?>
        <?php component('empty-state', [
            'icon' => 'school',
            'title' => 'Belum ada sekolah',
            'message' => 'Mulai dengan menambahkan sekolah pertama ke yayasan',
            'action' => ['label' => 'Tambah Sekolah', 'href' => '/schools/create', 'icon' => 'plus']
        ]); ?>
    <?php else: ?>
    
    <!-- Schools Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($schools as $school): ?>
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="school" class="w-6 h-6 text-primary-600"></i>
                </div>
                <?php component('badge', [
                    'label' => $school['is_active'] ? 'Aktif' : 'Nonaktif',
                    'color' => $school['is_active'] ? 'green' : 'gray'
                ]); ?>
            </div>
            
            <h3 class="font-semibold text-gray-800 mb-1"><?= e($school['name']) ?></h3>
            <p class="text-sm text-gray-500 mb-4"><?= e($school['code']) ?></p>
            
            <div class="flex items-center gap-2 text-sm text-gray-600 mb-4">
                <i data-lucide="users" class="w-4 h-4"></i>
                <span><?= $school['user_count'] ?? 0 ?> pengguna</span>
            </div>
            
            <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
                <a href="<?= url("/schools/{$school['id']}/edit") ?>" 
                   class="flex-1 text-center py-2 text-sm text-primary-600 hover:bg-primary-50 rounded-lg transition-colors">
                    Edit
                </a>
                <button onclick="confirmDelete(<?= $school['id'] ?>, '<?= e($school['name']) ?>')"
                        class="flex-1 text-center py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    Hapus
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php endif; ?>
</div>

<?php component('delete-modal', [
    'id' => 'deleteModal',
    'title' => 'Hapus Sekolah?',
    'nameId' => 'deleteSchoolName',
    'formId' => 'deleteForm',
    'message' => 'Anda yakin ingin menghapus sekolah <strong id="deleteSchoolName"></strong>?'
]); ?>

<script>
function confirmDelete(id, name) {
    document.getElementById('deleteSchoolName').textContent = name;
    document.getElementById('deleteForm').action = '<?= url('/schools/') ?>' + id + '/delete';
    document.getElementById('deleteModal').classList.remove('hidden');
}
</script>
