<?php
/**
 * Avatar Component
 * @param string $name User name for initials
 * @param string $image Image URL (optional)
 * @param string $size Size (sm, md, lg, xl)
 * @param string $color Background color (auto-generated from name if not specified)
 * 
 * Usage:
 * <?php component('avatar', ['name' => 'John Doe', 'size' => 'md']); ?>
 */

$name = $name ?? 'User';
$image = $image ?? null;
$size = $size ?? 'md';
$color = $color ?? null;

$sizes = [
    'sm' => 'w-8 h-8 text-xs',
    'md' => 'w-10 h-10 text-sm',
    'lg' => 'w-12 h-12 text-base',
    'xl' => 'w-16 h-16 text-lg',
];

$sizeClass = $sizes[$size] ?? $sizes['md'];

// Get initials
$words = explode(' ', trim($name));
$initials = '';
if (count($words) >= 2) {
    $initials = strtoupper(substr($words[0], 0, 1) . substr($words[count($words) - 1], 0, 1));
} else {
    $initials = strtoupper(substr($name, 0, 2));
}

// Generate consistent color from name
$colors = ['bg-blue-100 text-blue-600', 'bg-green-100 text-green-600', 'bg-purple-100 text-purple-600', 
           'bg-orange-100 text-orange-600', 'bg-red-100 text-red-600', 'bg-primary-100 text-primary-600'];
$colorIndex = abs(crc32($name)) % count($colors);
$colorClass = $color ?? $colors[$colorIndex];
?>

<?php if ($image): ?>
<img src="<?= e($image) ?>" alt="<?= e($name) ?>" 
     class="<?= $sizeClass ?> rounded-full object-cover">
<?php else: ?>
<div class="<?= $sizeClass ?> <?= $colorClass ?> rounded-full flex items-center justify-center font-medium">
    <?= $initials ?>
</div>
<?php endif; ?>
