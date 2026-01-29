<?php
/**
 * Form Textarea Component
 * @param string $name Textarea name attribute
 * @param string $label Textarea label
 * @param string $value Current value
 * @param int $rows Number of rows
 * @param bool $required Is required
 * @param string $placeholder Placeholder text
 * @param string $error Error message (optional)
 * @param int $colspan Grid column span (1 or 2)
 * 
 * Usage:
 * <?php component('form-textarea', [
 *     'name' => 'address',
 *     'label' => 'Alamat',
 *     'value' => $old['address'] ?? '',
 *     'rows' => 3
 * ]); ?>
 */

$name = $name ?? 'textarea';
$label = $label ?? 'Label';
$value = $value ?? '';
$rows = $rows ?? 3;
$required = $required ?? false;
$placeholder = $placeholder ?? '';
$error = $error ?? '';
$colspan = $colspan ?? 2;

$colspanClass = $colspan === 2 ? 'md:col-span-2' : '';
?>

<div class="<?= $colspanClass ?>">
    <label for="<?= $name ?>" class="block text-sm font-medium text-gray-700 mb-1">
        <?= e($label) ?><?= $required ? ' *' : '' ?>
    </label>
    <textarea id="<?= $name ?>"
              name="<?= $name ?>" 
              rows="<?= $rows ?>"
              <?= $required ? 'required' : '' ?>
              <?= $placeholder ? 'placeholder="' . e($placeholder) . '"' : '' ?>
              class="w-full px-4 py-2 border <?= $error ? 'border-red-500' : 'border-gray-300' ?> rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none"><?= e($value) ?></textarea>
    <?php if ($error): ?>
    <p class="text-xs text-red-500 mt-1"><?= e($error) ?></p>
    <?php endif; ?>
</div>
