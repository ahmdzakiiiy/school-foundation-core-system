<?php
/**
 * Create User Page (Refactored with Components)
 * @var array $roles Available roles
 * @var array $schools Available schools
 * @var array|null $errors Validation errors
 * @var array|null $old Old input values
 */

$roles = $roles ?? [];
$schools = $schools ?? [];
$errors = $errors ?? [];
$old = $old ?? [];
?>

<div class="max-w-2xl mx-auto">
    <?php component('page-header', [
        'title' => 'Tambah Pengguna',
        'subtitle' => 'Tambah pengguna baru ke sistem',
        'backUrl' => '/users'
    ]); ?>
    
    <?php if (!empty($errors)): ?>
        <?php component('alert', ['type' => 'error', 'errors' => $errors]); ?>
    <?php endif; ?>
    
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form action="<?= url('/users') ?>" method="POST" class="space-y-6">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php component('form-input', [
                    'name' => 'full_name',
                    'label' => 'Nama Lengkap',
                    'value' => $old['full_name'] ?? '',
                    'required' => true,
                    'colspan' => 2
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'username',
                    'label' => 'Username',
                    'value' => $old['username'] ?? '',
                    'required' => true
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'email',
                    'label' => 'Email',
                    'type' => 'email',
                    'value' => $old['email'] ?? '',
                    'required' => true
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'password',
                    'label' => 'Password',
                    'type' => 'password',
                    'required' => true,
                    'hint' => 'Min 8 karakter, 1 huruf besar, 1 angka'
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'phone',
                    'label' => 'No. Telepon',
                    'type' => 'tel',
                    'value' => $old['phone'] ?? ''
                ]); ?>
                
                <?php component('form-select', [
                    'name' => 'school_id',
                    'label' => 'Sekolah',
                    'options' => $schools,
                    'value' => $old['school_id'] ?? '',
                    'required' => true,
                    'placeholder' => 'Pilih Sekolah'
                ]); ?>
                
                <?php component('form-select', [
                    'name' => 'role_id',
                    'label' => 'Role',
                    'options' => $roles,
                    'value' => $old['role_id'] ?? '',
                    'required' => true,
                    'placeholder' => 'Pilih Role',
                    'labelKey' => 'display_name'
                ]); ?>
            </div>
            
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <?php component('button', [
                    'label' => 'Batal',
                    'type' => 'link',
                    'href' => '/users',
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
