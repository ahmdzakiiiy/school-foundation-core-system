<?php
/**
 * Edit User Page (Refactored with Components)
 * @var array $editUser User data to edit
 * @var array $roles Available roles
 * @var array $schools Available schools
 * @var array|null $errors Validation errors
 */

$editUser = $editUser ?? [];
$roles = $roles ?? [];
$schools = $schools ?? [];
$errors = $errors ?? [];
?>

<div class="max-w-2xl mx-auto">
    <?php component('page-header', [
        'title' => 'Edit Pengguna',
        'subtitle' => $editUser['full_name'] ?? '',
        'backUrl' => '/users'
    ]); ?>
    
    <?php if (!empty($errors)): ?>
        <?php component('alert', ['type' => 'error', 'errors' => $errors]); ?>
    <?php endif; ?>
    
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form action="<?= url('/users/' . ($editUser['id'] ?? '')) ?>" method="POST" class="space-y-6">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php component('form-input', [
                    'name' => 'full_name',
                    'label' => 'Nama Lengkap',
                    'value' => $editUser['full_name'] ?? '',
                    'required' => true,
                    'colspan' => 2
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'username',
                    'label' => 'Username',
                    'value' => $editUser['username'] ?? '',
                    'required' => true
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'email',
                    'label' => 'Email',
                    'type' => 'email',
                    'value' => $editUser['email'] ?? '',
                    'required' => true
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'password',
                    'label' => 'Password Baru',
                    'type' => 'password',
                    'hint' => 'Kosongkan jika tidak ingin mengubah password'
                ]); ?>
                
                <?php component('form-input', [
                    'name' => 'phone',
                    'label' => 'No. Telepon',
                    'type' => 'tel',
                    'value' => $editUser['phone'] ?? ''
                ]); ?>
                
                <?php component('form-select', [
                    'name' => 'role_id',
                    'label' => 'Role',
                    'options' => $roles,
                    'value' => $editUser['role_id'] ?? '',
                    'required' => true,
                    'placeholder' => '',
                    'labelKey' => 'display_name'
                ]); ?>
                
                <?php component('form-select', [
                    'name' => 'is_active',
                    'label' => 'Status',
                    'options' => ['1' => 'Aktif', '0' => 'Nonaktif'],
                    'value' => $editUser['is_active'] ?? '1',
                    'placeholder' => ''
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
                    'label' => 'Simpan Perubahan',
                    'type' => 'submit',
                    'variant' => 'primary'
                ]); ?>
            </div>
        </form>
    </div>
</div>
