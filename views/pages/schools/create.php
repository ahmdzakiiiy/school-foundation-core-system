<?php
/**
 * Create School Page (Refactored with Components)
 * @var array|null $errors Validation errors
 * @var array|null $old Old input values
 */

$errors = $errors ?? [];
$old = $old ?? [];
?>

<div class="max-w-2xl mx-auto">
    <?php component('page-header', [
        'title' => 'Tambah Sekolah',
        'subtitle' => 'Tambah sekolah baru ke yayasan',
        'backUrl' => '/schools'
    ]); ?>
    
    <?php if (!empty($errors)): ?>
        <?php component('alert', ['type' => 'error', 'errors' => $errors]); ?>
    <?php endif; ?>
    
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form action="<?= url('/schools') ?>" method="POST" class="space-y-6">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php component('form-input', [
                    'name' => 'name',
                    'label' => 'Nama Sekolah',
                    'value' => $old['name'] ?? '',
                    'required' => true,
                    'placeholder' => 'Contoh: SDIT Al-Hikmah 5',
                    'colspan' => 2
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'code',
                    'label' => 'Kode Sekolah',
                    'value' => $old['code'] ?? '',
                    'required' => true,
                    'placeholder' => 'Contoh: SDIT-05',
                    'hint' => 'Kode unik untuk identifikasi sekolah'
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'phone',
                    'label' => 'Telepon',
                    'type' => 'tel',
                    'value' => $old['phone'] ?? ''
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'email',
                    'label' => 'Email',
                    'type' => 'email',
                    'value' => $old['email'] ?? '',
                    'colspan' => 2
                ]); ?>
                
                <?php component('form-textarea', [
                    'name' => 'address',
                    'label' => 'Alamat',
                    'value' => $old['address'] ?? '',
                    'rows' => 3
                ]); ?>
            </div>
            
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <?php component('button', [
                    'label' => 'Batal',
                    'type' => 'link',
                    'href' => '/schools',
                    'variant' => 'secondary'
                ]); ?>
                <?php component('button', [
                    'label' => 'Simpan',
                    'type' => 'submit',
                    'variant' => 'primary'
                ]); ?>
            </div>
        </form>
    </div>
</div>
