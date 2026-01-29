<?php
/**
 * Card Component
 * @param string $title Card title (optional)
 * @param string $subtitle Card subtitle (optional)
 * @param string $class Additional CSS classes
 * @param string $headerAction HTML for header action (optional)
 * @param string $padding Padding size (sm, md, lg)
 * 
 * Usage:
 * <?php component('card', ['title' => 'Ringkasan'], function() { ?>
 *     <p>Card content here</p>
 * <?php }); ?>
 */

$title = $title ?? '';
$subtitle = $subtitle ?? '';
$class = $class ?? '';
$headerAction = $headerAction ?? '';
$padding = $padding ?? 'md';

$paddingClass = [
    'sm' => 'p-4',
    'md' => 'p-6',
    'lg' => 'p-8',
][$padding] ?? 'p-6';
?>

<div class="bg-white rounded-xl border border-gray-200 <?= $class ?>">
    <?php if ($title): ?>
    <div class="<?= $paddingClass ?> border-b border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-800"><?= e($title) ?></h3>
                <?php if ($subtitle): ?>
                <p class="text-sm text-gray-500 mt-1"><?= e($subtitle) ?></p>
                <?php endif; ?>
            </div>
            <?php if ($headerAction): ?>
            <div><?= $headerAction ?></div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="<?= $paddingClass ?>">
        <?php if (isset($slot) && is_callable($slot)): ?>
            <?php $slot(); ?>
        <?php endif; ?>
    </div>
</div>
