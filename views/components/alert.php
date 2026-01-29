<?php
/**
 * Alert Component
 * @param string $type Alert type (success, error, warning, info)
 * @param string $message Alert message
 * @param array $errors Array of error messages (for validation errors)
 * @param bool $dismissible Show close button
 * 
 * Usage:
 * <?php component('alert', ['type' => 'error', 'message' => 'Login gagal']); ?>
 * <?php component('alert', ['type' => 'error', 'errors' => $errors]); ?>
 */

$type = $type ?? 'info';
$message = $message ?? '';
$errors = $errors ?? [];
$dismissible = $dismissible ?? true;

if (empty($message) && empty($errors)) return;

$styles = [
    'success' => ['bg' => 'bg-green-50', 'border' => 'border-green-200', 'text' => 'text-green-600', 'icon' => 'check-circle'],
    'error' => ['bg' => 'bg-red-50', 'border' => 'border-red-200', 'text' => 'text-red-600', 'icon' => 'x-circle'],
    'warning' => ['bg' => 'bg-yellow-50', 'border' => 'border-yellow-200', 'text' => 'text-yellow-600', 'icon' => 'alert-triangle'],
    'info' => ['bg' => 'bg-blue-50', 'border' => 'border-blue-200', 'text' => 'text-blue-600', 'icon' => 'info'],
];

$style = $styles[$type] ?? $styles['info'];
?>

<div class="p-4 <?= $style['bg'] ?> border <?= $style['border'] ?> rounded-lg mb-6" role="alert">
    <div class="flex items-start gap-3">
        <i data-lucide="<?= $style['icon'] ?>" class="w-5 h-5 <?= $style['text'] ?> flex-shrink-0 mt-0.5"></i>
        <div class="flex-1">
            <?php if ($message): ?>
            <p class="text-sm <?= $style['text'] ?>"><?= e($message) ?></p>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
            <ul class="list-disc list-inside text-sm <?= $style['text'] ?>">
                <?php foreach ($errors as $field => $error): ?>
                <li><?= e(is_array($error) ? $error[0] : $error) ?></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
        
        <?php if ($dismissible): ?>
        <button type="button" onclick="this.closest('[role=alert]').remove()" 
                class="<?= $style['text'] ?> hover:opacity-75">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
        <?php endif; ?>
    </div>
</div>
