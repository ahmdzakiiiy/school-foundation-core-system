<?php
/**
 * CSRF Error Page
 * @var string|null $message
 */
$message = $message ?? 'Token keamanan tidak valid atau telah kedaluwarsa.';
?>
<div class="min-h-screen flex items-center justify-center p-4 bg-gray-50">
    <div class="text-center max-w-md">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-yellow-100 rounded-full mb-6">
            <i data-lucide="shield-alert" class="w-10 h-10 text-yellow-600"></i>
        </div>
        <h2 class="text-xl font-semibold text-gray-800 mb-2">Sesi Tidak Valid</h2>
        <p class="text-gray-500 mb-6"><?= e($message) ?></p>
        <p class="text-sm text-gray-400 mb-6">Silakan muat ulang halaman dan coba lagi.</p>
        <a href="javascript:window.location.reload()" 
           class="inline-flex items-center gap-2 px-6 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-colors">
            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
            Muat Ulang Halaman
        </a>
    </div>
</div>
