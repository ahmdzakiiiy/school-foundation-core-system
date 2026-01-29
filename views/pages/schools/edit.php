<?php
/**
 * Edit School Page
 * @var array $school School data
 * @var array|null $errors Validation errors
 */

$school = $school ?? [];
$errors = $errors ?? [];
?>

<div class="max-w-2xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="<?= url('/schools') ?>" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5 text-gray-600"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Sekolah</h1>
            <p class="text-gray-500"><?= e($school['name'] ?? '') ?></p>
        </div>
    </div>
    
    <!-- Form -->
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form action="<?= url('/schools/' . ($school['id'] ?? '')) ?>" method="POST" class="space-y-6">
            <?= csrf_field() ?>
            
            <?php if (!empty($errors)): ?>
            <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                <ul class="list-disc list-inside text-sm text-red-600">
                    <?php foreach ($errors as $field => $message): ?>
                    <li><?= e($message) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Sekolah *</label>
                <input type="text" name="name" value="<?= e($school['name'] ?? '') ?>" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
            </div>
            
            <!-- Code -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Sekolah *</label>
                <input type="text" name="code" value="<?= e($school['code'] ?? '') ?>" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
            </div>
            
            <!-- Address -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea name="address" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"><?= e($school['address'] ?? '') ?></textarea>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Phone -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                    <input type="tel" name="phone" value="<?= e($school['phone'] ?? '') ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                </div>
                
                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="<?= e($school['email'] ?? '') ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                </div>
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
            
            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="<?= url('/schools') ?>" 
                   class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
