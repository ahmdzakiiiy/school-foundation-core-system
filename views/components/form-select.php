<?php
/**
 * Form Select Component
 * @param string $name Select name attribute
 * @param string $label Select label
 * @param array $options Array of options [{value, label}] or associative array
 * @param string $value Current selected value
 * @param bool $required Is required
 * @param string $placeholder Placeholder/empty option text
 * @param string $error Error message (optional)
 * @param int $colspan Grid column span (1 or 2)
 * 
 * Usage:
 * <?php component('form-select', [
 *     'name' => 'role_id',
 *     'label' => 'Role',
 *     'options' => $roles,
 *     'value' => $old['role_id'] ?? '',
 *     'required' => true,
 *     'placeholder' => 'Pilih Role'
 * ]); ?>
 */

$name = $name ?? 'select';
$label = $label ?? 'Label';
$options = $options ?? [];
$value = $value ?? '';
$required = $required ?? false;
$placeholder = $placeholder ?? 'Pilih...';
$error = $error ?? '';
$colspan = $colspan ?? 1;
$valueKey = $valueKey ?? 'id';
$labelKey = $labelKey ?? 'name';

$colspanClass = $colspan === 2 ? 'md:col-span-2' : '';
?>

<div class="<?= $colspanClass ?>">
    <label for="<?= $name ?>" class="block text-sm font-medium text-gray-700 mb-1">
        <?= e($label) ?><?= $required ? ' *' : '' ?>
    </label>
    <select id="<?= $name ?>"
            name="<?= $name ?>" 
            <?= $required ? 'required' : '' ?>
            class="w-full px-4 py-2 border <?= $error ? 'border-red-500' : 'border-gray-300' ?> rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white">
        <?php if ($placeholder): ?>
        <option value=""><?= e($placeholder) ?></option>
        <?php endif; ?>
        <?php foreach ($options as $key => $option): ?>
            <?php 
            // Support both array of objects and associative array
            if (is_array($option)) {
                $optValue = $option[$valueKey] ?? $key;
                $optLabel = $option[$labelKey] ?? $option['display_name'] ?? $option['name'] ?? $optValue;
            } else {
                $optValue = $key;
                $optLabel = $option;
            }
            ?>
            <option value="<?= e($optValue) ?>" <?= $value == $optValue ? 'selected' : '' ?>>
                <?= e($optLabel) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if ($error): ?>
    <p class="text-xs text-red-500 mt-1"><?= e($error) ?></p>
    <?php endif; ?>
</div>
