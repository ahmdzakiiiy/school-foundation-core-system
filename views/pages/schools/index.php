<?php
/**
 * School Management Index Page
 * @var array $schools School list
 */

$schools = $schools ?? [];
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Sekolah</h1>
            <p class="text-gray-500 mt-1">Kelola sekolah dalam yayasan</p>
        </div>
        <a href="<?= url('/schools/create') ?>" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Sekolah
        </a>
    </div>
    
    <!-- Schools Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($schools as $school): ?>
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="school" class="w-6 h-6 text-primary-600"></i>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full <?= $school['is_active'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' ?>">
                    <?= $school['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                </span>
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
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <div class="text-center">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="alert-triangle" class="w-6 h-6 text-red-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Hapus Sekolah?</h3>
            <p class="text-gray-500 mb-6">
                Anda yakin ingin menghapus sekolah <strong id="deleteSchoolName"></strong>?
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
    document.getElementById('deleteSchoolName').textContent = name;
    document.getElementById('deleteForm').action = '<?= url('/schools/') ?>' + id + '/delete';
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>
