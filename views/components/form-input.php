<?php
/**
 * Form Input Component
 * @param string $name Input name attribute
 * @param string $label Input label
 * @param string $type Input type (text, email, password, tel, number)
 * @param string $value Current value
 * @param bool $required Is required
 * @param string $placeholder Placeholder text
 * @param string $hint Hint text below input
 * @param string $icon Lucide icon (optional, shown on left)
 * @param string $error Error message (optional)
 * @param int $colspan Grid column span (1 or 2)
 * 
 * Usage:
 * <?php component('form-input', [
 *     'name' => 'email',
 *     'label' => 'Email',
 *     'type' => 'email',
 *     'value' => $old['email'] ?? '',
 *     'required' => true,
 *     'placeholder' => 'contoh@email.com'
 * ]); ?>
 */

$name = $name ?? 'input';
$label = $label ?? 'Label';
$type = $type ?? 'text';
$value = $value ?? '';
$required = $required ?? false;
$placeholder = $placeholder ?? '';
$hint = $hint ?? '';
$icon = $icon ?? null;
$error = $error ?? '';
$colspan = $colspan ?? 1;

$colspanClass = $colspan === 2 ? 'md:col-span-2' : '';
$inputPadding = $icon ? 'pl-10' : 'px-4';
?>

<div class="<?= $colspanClass ?>">
    <label for="<?= $name ?>" class="block text-sm font-medium text-gray-700 mb-1">
        <?= e($label) ?><?= $required ? ' *' : '' ?>
    </label>
    <div class="relative">
        <?php if ($icon): ?>
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <i data-lucide="<?= $icon ?>" class="w-5 h-5 text-gray-400"></i>
        </div>
        <?php endif; ?>
        <input type="<?= $type ?>" 
               id="<?= $name ?>"
               name="<?= $name ?>" 
               value="<?= e($value) ?>"
               <?= $required ? 'required' : '' ?>
               <?= $placeholder ? 'placeholder="' . e($placeholder) . '"' : '' ?>
               class="w-full <?= $inputPadding ?> py-2 border <?= $error ? 'border-red-500' : 'border-gray-300' ?> rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
    </div>
    <?php if ($hint): ?>
    <p class="text-xs text-gray-500 mt-1"><?= e($hint) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
    <p class="text-xs text-red-500 mt-1"><?= e($error) ?></p>
    <?php endif; ?>
</div>
