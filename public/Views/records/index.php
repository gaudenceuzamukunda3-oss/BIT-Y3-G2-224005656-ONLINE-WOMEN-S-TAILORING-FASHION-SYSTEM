<?php
$labels = array(
    'full_name' => 'Name',
    'phone' => 'Phone',
    'specialty' => 'Specialty',
    'bust_cm' => 'Bust (cm)',
    'waist_cm' => 'Waist (cm)',
    'hip_cm' => 'Hip (cm)',
    'garment_type' => 'Garment',
    'customer_name' => 'Customer',
    'tailor_name' => 'Tailor',
    'amount' => 'Amount',
    'due_date' => 'Due date',
    'status' => 'Status',
    'username' => 'Username',
    'email' => 'Email',
    'role' => 'Role',
    'created_at' => 'Created',
);
?>
<section class="page-heading">
    <div><p class="eyebrow">STUDIO DIRECTORY</p><h1><?= e($definition['label']) ?></h1><p class="muted">Keep your studio details current and easy to find.</p></div>
    <a class="button button-primary" href="index.php?route=<?= e($entity) ?>&amp;action=new">Add <?= e($definition['singular']) ?> <span aria-hidden="true">+</span></a>
</section>
<section class="panel directory-panel">
    <div class="directory-toolbar">
        <form class="search-form" method="get" action="index.php" role="search" data-live-search data-entity="<?= e($entity) ?>">
            <input type="hidden" name="route" value="<?= e($entity) ?>">
            <label class="sr-only" for="record-search">Search <?= e(strtolower($definition['label'])) ?></label>
            <span class="search-icon" aria-hidden="true">⌕</span>
            <input id="record-search" name="search" type="search" placeholder="Search <?= e(strtolower($definition['label'])) ?>..." value="<?= e($search) ?>" autocomplete="off">
            <span class="search-hint">Press / to search</span>
        </form>
        <span class="result-count" data-result-count><?= e(count($records)) ?> records</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><?php foreach ($definition['list_columns'] as $column): ?><th><?= e(isset($labels[$column]) ? $labels[$column] : $column) ?></th><?php endforeach; ?><th class="actions-heading">Actions</th></tr></thead>
            <tbody data-record-rows>
            <?php foreach ($records as $record): ?>
                <tr>
                    <?php foreach ($definition['list_columns'] as $column): ?>
                        <td class="<?= $column === 'username' || $column === 'garment_type' || $column === 'full_name' ? 'cell-strong' : '' ?>">
                            <?php if ($column === 'status'): ?>
                                <span class="status status-<?= e($record[$column]) ?>"><?= e(str_replace('_', ' ', $record[$column])) ?></span>
                            <?php elseif ($column === 'role'): ?>
                                <span class="role-pill"><?= e(ucfirst($record[$column])) ?></span>
                            <?php elseif ($column === 'amount'): ?>
                                <?= e(number_format((float) $record[$column], 2)) ?>
                            <?php elseif ($column === 'created_at'): ?>
                                <?= e(date('M j, Y', strtotime($record[$column]))) ?>
                            <?php elseif (in_array($column, array('bust_cm', 'waist_cm', 'hip_cm'), true)): ?>
                                <?= $record[$column] === null ? '—' : e(number_format((float) $record[$column], 1)) ?>
                            <?php else: ?>
                                <?= e($record[$column]) ?>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                    <td class="row-actions">
                        <a class="action-link" href="index.php?route=<?= e($entity) ?>&amp;action=edit&amp;id=<?= e($record['id']) ?>">Edit</a>
                        <form method="post" action="index.php?route=<?= e($entity) ?>&amp;action=delete" class="inline-form" data-confirm-delete>
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= e($record['id']) ?>">
                            <button class="action-link action-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="empty-state compact-empty" data-empty-state <?= $records ? 'hidden' : '' ?>>
        <span class="empty-icon" aria-hidden="true">✳</span><h3>No matching <?= e(strtolower($definition['label'])) ?></h3><p>Try another search, or add your first <?= e($definition['singular']) ?>.</p>
        <a class="text-link" href="index.php?route=<?= e($entity) ?>&amp;action=new">Add <?= e($definition['singular']) ?> →</a>
    </div>
</section>
<p class="async-note" aria-live="polite" data-search-status></p>
