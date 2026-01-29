<?php
/**
 * Stats Card Component
 * @param string $label Card label
 * @param string|int $value Card value
 * @param string $icon Lucide icon name
 * @param string $color Color theme (blue, green, purple, orange, red, primary)
 * @param string $footer Footer text (optional)
 * @param bool $gradient Use gradient background (optional)
 * 
 * Usage:
 * <?php component('stats-card', [
 *     'label' => 'Total Pengguna',
 *     'value' => 150,
 *     'icon' => 'users',
 *     'color' => 'blue',
 *     'footer' => '10 aktif'
 * ]); ?>
 */

$label = $label ?? 'Label';
$value = $value ?? 0;
$icon = $icon ?? 'activity';
$color = $color ?? 'blue';
$footer = $footer ?? '';
$gradient = $gradient ?? false;

$colors = [
    'blue' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-600', 'gradient' => 'from-blue-500 to-blue-700'],
    'green' => ['bg' => 'bg-green-100', 'text' => 'text-green-600', 'gradient' => 'from-green-500 to-green-700'],
    'purple' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-600', 'gradient' => 'from-purple-500 to-purple-700'],
    'orange' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-600', 'gradient' => 'from-orange-500 to-orange-700'],
    'red' => ['bg' => 'bg-red-100', 'text' => 'text-red-600', 'gradient' => 'from-red-500 to-red-700'],
    'primary' => ['bg' => 'bg-primary-100', 'text' => 'text-primary-600', 'gradient' => 'from-primary-500 to-primary-700'],
];

$colorSet = $colors[$color] ?? $colors['blue'];
?>

<?php if ($gradient): ?>
<div class="bg-gradient-to-br <?= $colorSet['gradient'] ?> rounded-xl p-6 text-white">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-white/80 text-sm"><?= e($label) ?></p>
            <p class="text-4xl font-bold mt-1"><?= is_numeric($value) ? number_format($value) : e($value) ?></p>
        </div>
        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
            <i data-lucide="<?= $icon ?>" class="w-6 h-6"></i>
        </div>
    </div>
    <?php if ($footer): ?>
    <div class="mt-4 text-sm text-white/70"><?= e($footer) ?></div>
    <?php endif; ?>
</div>
<?php else: ?>
<div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500"><?= e($label) ?></p>
            <p class="text-3xl font-bold text-gray-800 mt-1"><?= is_numeric($value) ? number_format($value) : e($value) ?></p>
        </div>
        <div class="w-12 h-12 <?= $colorSet['bg'] ?> rounded-xl flex items-center justify-center">
            <i data-lucide="<?= $icon ?>" class="w-6 h-6 <?= $colorSet['text'] ?>"></i>
        </div>
    </div>
    <?php if ($footer): ?>
    <div class="mt-4 flex items-center text-sm">
        <span class="text-green-600 flex items-center">
            <i data-lucide="trending-up" class="w-4 h-4 mr-1"></i>
            <?= e($footer) ?>
        </span>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>
