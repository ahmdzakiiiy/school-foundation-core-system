<?php
/**
 * Button Component
 * @param string $label Button text
 * @param string $type Button type (button, submit, link)
 * @param string $variant Style variant (primary, secondary, danger, ghost)
 * @param string $size Size (sm, md, lg)
 * @param string $icon Lucide icon (optional)
 * @param string $href URL for link type
 * @param bool $disabled Is disabled
 * @param string $class Additional CSS classes
 * @param string $onclick JavaScript onclick handler
 * 
 * Usage:
 * <?php component('button', ['label' => 'Simpan', 'type' => 'submit', 'variant' => 'primary']); ?>
 * <?php component('button', ['label' => 'Batal', 'href' => '/users', 'variant' => 'secondary']); ?>
 */

$label = $label ?? 'Button';
$type = $type ?? 'button';
$variant = $variant ?? 'primary';
$size = $size ?? 'md';
$icon = $icon ?? null;
$href = $href ?? '#';
$disabled = $disabled ?? false;
$class = $class ?? '';
$onclick = $onclick ?? '';

$variants = [
    'primary' => 'bg-primary-600 text-white hover:bg-primary-700 focus:ring-primary-500',
    'secondary' => 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 focus:ring-gray-500',
    'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500',
    'ghost' => 'text-gray-600 hover:bg-gray-100 focus:ring-gray-500',
    'success' => 'bg-green-600 text-white hover:bg-green-700 focus:ring-green-500',
];

$sizes = [
    'sm' => 'px-3 py-1.5 text-sm',
    'md' => 'px-4 py-2',
    'lg' => 'px-6 py-3 text-lg',
];

$variantClass = $variants[$variant] ?? $variants['primary'];
$sizeClass = $sizes[$size] ?? $sizes['md'];
$disabledClass = $disabled ? 'opacity-50 cursor-not-allowed' : '';

$baseClass = "inline-flex items-center justify-center gap-2 rounded-lg font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 {$variantClass} {$sizeClass} {$disabledClass} {$class}";

if ($type === 'link'): ?>
<a href="<?= url($href) ?>" class="<?= $baseClass ?>" <?= $onclick ? "onclick=\"{$onclick}\"" : '' ?>>
    <?php if ($icon): ?>
    <i data-lucide="<?= $icon ?>" class="w-4 h-4"></i>
    <?php endif; ?>
    <?= e($label) ?>
</a>
<?php else: ?>
<button type="<?= $type ?>" 
        class="<?= $baseClass ?>" 
        <?= $disabled ? 'disabled' : '' ?>
        <?= $onclick ? "onclick=\"{$onclick}\"" : '' ?>>
    <?php if ($icon): ?>
    <i data-lucide="<?= $icon ?>" class="w-4 h-4"></i>
    <?php endif; ?>
    <?= e($label) ?>
</button>
<?php endif; ?>
