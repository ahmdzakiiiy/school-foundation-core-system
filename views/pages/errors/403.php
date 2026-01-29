<?php
/**
 * 403 Forbidden Error Page
 */
?>
<div class="min-h-screen flex items-center justify-center p-4 bg-gray-50">
    <div class="text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-red-100 rounded-full mb-6">
            <i data-lucide="shield-x" class="w-10 h-10 text-red-500"></i>
        </div>
        <h1 class="text-6xl font-bold text-gray-300 mb-2">403</h1>
        <h2 class="text-xl font-semibold text-gray-800 mb-2">Akses Ditolak</h2>
        <p class="text-gray-500 mb-6">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
        <a href="<?= url('/dashboard') ?>" 
           class="inline-flex items-center gap-2 px-6 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Dashboard
        </a>
    </div>
</div>
