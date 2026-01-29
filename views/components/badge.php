<?php
/**
 * Badge/Status Component
 * @param string $label Badge text
 * @param string $color Color theme (green, red, blue, yellow, gray, purple)
 * @param string $size Size (sm, md)
 * 
 * Usage:
 * <?php component('badge', ['label' => 'Aktif', 'color' => 'green']); ?>
 */

$label = $label ?? 'Badge';
$color = $color ?? 'gray';
$size = $size ?? 'sm';

$colors = [
    'green' => 'bg-green-100 text-green-700',
    'red' => 'bg-red-100 text-red-700',
    'blue' => 'bg-blue-100 text-blue-700',
    'yellow' => 'bg-yellow-100 text-yellow-700',
    'gray' => 'bg-gray-100 text-gray-700',
    'purple' => 'bg-purple-100 text-purple-700',
    'orange' => 'bg-orange-100 text-orange-700',
    'primary' => 'bg-primary-100 text-primary-700',
];

$sizes = [
    'sm' => 'px-2 py-0.5 text-xs',
    'md' => 'px-3 py-1 text-sm',
];

$colorClass = $colors[$color] ?? $colors['gray'];
$sizeClass = $sizes[$size] ?? $sizes['sm'];
?>

<span class="<?= $sizeClass ?> font-medium rounded-full <?= $colorClass ?>">
    <?= e($label) ?>
</span>
