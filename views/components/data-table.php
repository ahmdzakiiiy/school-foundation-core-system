<?php
/**
 * Data Table Component
 * @param array $columns Column definitions [{key, label, class}]
 * @param array $rows Data rows
 * @param string $emptyMessage Message when no data
 * @param callable $renderRow Custom row renderer function
 * 
 * Usage:
 * <?php component('data-table', [
 *     'columns' => [
 *         ['key' => 'name', 'label' => 'Nama'],
 *         ['key' => 'email', 'label' => 'Email'],
 *         ['key' => 'actions', 'label' => 'Aksi', 'class' => 'w-24']
 *     ],
 *     'rows' => $users,
 *     'emptyMessage' => 'Tidak ada data'
 * ]); ?>
 */

$columns = $columns ?? [];
$rows = $rows ?? [];
$emptyMessage = $emptyMessage ?? 'Tidak ada data';
$tableId = $tableId ?? 'dataTable';
?>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="<?= $tableId ?>" class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <?php foreach ($columns as $column): ?>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase <?= $column['class'] ?? '' ?>">
                        <?= e($column['label']) ?>
                    </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="<?= count($columns) ?>" class="px-6 py-8 text-center text-gray-500">
                        <?= e($emptyMessage) ?>
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                    <tr class="hover:bg-gray-50 data-row">
                        <?php foreach ($columns as $column): ?>
                        <td class="px-6 py-4 <?= $column['class'] ?? '' ?>">
                            <?php 
                            if (isset($column['render']) && is_callable($column['render'])) {
                                echo $column['render']($row);
                            } else {
                                echo e($row[$column['key']] ?? '');
                            }
                            ?>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
