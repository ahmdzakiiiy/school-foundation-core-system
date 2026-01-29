<?php
/**
 * Edit School Page (Refactored with Components)
 * @var array $school School data
 * @var array|null $errors Validation errors
 */

$school = $school ?? [];
$errors = $errors ?? [];
?>

<div class="max-w-2xl mx-auto">
    <?php component('page-header', [
        'title' => 'Edit Sekolah',
        'subtitle' => $school['name'] ?? '',
        'backUrl' => '/schools'
    ]); ?>
    
    <?php if (!empty($errors)): ?>
        <?php component('alert', ['type' => 'error', 'errors' => $errors]); ?>
    <?php endif; ?>
    
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form action="<?= url('/schools/' . ($school['id'] ?? '')) ?>" method="POST" class="space-y-6">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php component('form-input', [
                    'name' => 'name',
                    'label' => 'Nama Sekolah',
                    'value' => $school['name'] ?? '',
                    'required' => true,
                    'colspan' => 2
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'code',
                    'label' => 'Kode Sekolah',
                    'value' => $school['code'] ?? '',
                    'required' => true
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'phone',
                    'label' => 'Telepon',
                    'type' => 'tel',
                    'value' => $school['phone'] ?? ''
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'email',
                    'label' => 'Email',
                    'type' => 'email',
                    'value' => $school['email'] ?? '',
                    'colspan' => 2
                ]); ?>
                
                <?php component('form-textarea', [
                    'name' => 'address',
                    'label' => 'Alamat',
                    'value' => $school['address'] ?? '',
                    'rows' => 3
                ]); ?>
            </div>
            
            <!-- Status -->
            <div>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" 
                           <?= ($school['is_active'] ?? 1) ? 'checked' : '' ?>
                           class="w-4 h-4 text-primary-600 rounded border-gray-300 focus:ring-primary-500">
                    <span class="text-sm font-medium text-gray-700">Sekolah Aktif</span>
                </label>
            </div>
            
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <?php component('button', [
                    'label' => 'Batal',
                    'type' => 'link',
                    'href' => '/schools',
                    'variant' => 'secondary'
                ]); ?>
                <?php component('button', [
                    'label' => 'Simpan Perubahan',
                    'type' => 'submit',
                    'variant' => 'primary'
                ]); ?>
            </div>
        </form>
    </div>
</div>
