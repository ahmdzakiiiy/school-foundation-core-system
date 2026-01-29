<?php
/**
 * Search Bar Component
 * @param string $placeholder Search placeholder
 * @param string $id Input ID for JavaScript
 * @param array $filters Additional filter selects [{id, placeholder, options}]
 * 
 * Usage:
 * <?php component('search-bar', [
 *     'placeholder' => 'Cari pengguna...',
 *     'id' => 'searchInput',
 *     'filters' => [
 *         ['id' => 'roleFilter', 'placeholder' => 'Semua Role', 'options' => $roles]
 *     ]
 * ]); ?>
 */

$placeholder = $placeholder ?? 'Cari...';
$id = $id ?? 'searchInput';
$filters = $filters ?? [];
?>

<div class="bg-white rounded-xl p-4 border border-gray-200 mb-6">
    <div class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                <input type="text" 
                       id="<?= $id ?>"
                       placeholder="<?= e($placeholder) ?>"
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            </div>
        </div>
        
        <?php foreach ($filters as $filter): ?>
        <select id="<?= $filter['id'] ?? 'filter' ?>" 
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white">
            <option value=""><?= e($filter['placeholder'] ?? 'Semua') ?></option>
            <?php foreach ($filter['options'] ?? [] as $option): ?>
                <?php 
                $optValue = is_array($option) ? ($option['id'] ?? $option['value'] ?? '') : $option;
                $optLabel = is_array($option) ? ($option['name'] ?? $option['display_name'] ?? $option['label'] ?? $optValue) : $option;
                ?>
                <option value="<?= e($optValue) ?>"><?= e($optLabel) ?></option>
            <?php endforeach; ?>
        </select>
        <?php endforeach; ?>
    </div>
</div>
