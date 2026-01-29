<?php
/**
 * Delete Modal Component
 * @param string $id Modal ID
 * @param string $title Modal title
 * @param string $nameId ID of element to show deleted item name
 * @param string $formId Form ID
 * @param string $message Confirmation message (use {name} placeholder)
 * 
 * Usage:
 * <?php component('delete-modal', [
 *     'id' => 'deleteModal',
 *     'title' => 'Hapus Pengguna?',
 *     'nameId' => 'deleteUserName',
 *     'formId' => 'deleteForm',
 *     'message' => 'Anda yakin ingin menghapus pengguna <strong id="deleteUserName"></strong>?'
 * ]); ?>
 * 
 * JavaScript:
 * function confirmDelete(id, name) {
 *     document.getElementById('deleteUserName').textContent = name;
 *     document.getElementById('deleteForm').action = '/users/' + id + '/delete';
 *     document.getElementById('deleteModal').classList.remove('hidden');
 * }
 */

$id = $id ?? 'deleteModal';
$title = $title ?? 'Hapus Data?';
$nameId = $nameId ?? 'deleteName';
$formId = $formId ?? 'deleteForm';
$message = $message ?? 'Anda yakin ingin menghapus <strong id="' . $nameId . '"></strong>?';
?>

<div id="<?= $id ?>" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <div class="text-center">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="alert-triangle" class="w-6 h-6 text-red-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2"><?= e($title) ?></h3>
            <p class="text-gray-500 mb-6">
                <?= $message ?>
            </p>
            <form id="<?= $formId ?>" method="POST">
                <?= csrf_field() ?>
                <div class="flex gap-3">
                    <button type="button" onclick="document.getElementById('<?= $id ?>').classList.add('hidden')" 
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
