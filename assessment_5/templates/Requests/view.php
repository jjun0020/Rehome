<?php
/**
 * Caseworker: details of one request and the items it contains.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Request $request
 */
?>

<h1>Request <?= h($request->request_reference ?? $request->request_id) ?></h1>
<?= $this->Html->link('Download PDF', [
    'action' => 'generatepdf',
    $request->request_id,
], ['class' => 'button', 'target' => '_blank']) ?>
<table class="vertical-table">
    <tr>
        <th>Status</th>
        <td><?= h($request->status) ?></td>
    </tr>
    <tr>
        <th>Priority</th>
        <td><?= h($request->priority) ?></td>
    </tr>
    <tr>
        <th>Partner agency</th>
        <td><?= h($request->partner_agency->agency_name ?? '—') ?></td>
    </tr>
    <tr>
        <th>Household suburb</th>
        <td><?= h($request->client_household_suburb) ?></td>
    </tr>
    <tr>
        <th>Submitted</th>
        <td>
            <?= $request->submitted_at
                ? h($request->submitted_at->format('d M Y, g:ia'))
                : '—' ?>
        </td>
    </tr>
</table>

<h2>Items in this request</h2>

<?php if (empty($request->request_items)): ?>

    <p>This request has no items yet.</p>

<?php else: ?>

<table class="rh-table">
    <thead>
        <tr>
            <th>Item</th>
            <th>Category</th>
            <th>Condition</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($request->request_items as $ri): ?>
        <tr>
            <?php // build a readable label from the inventory item ?>
            <td>
                <?= $ri->item
                    ? h(trim(($ri->item->brand ?? '') . ' ' . ($ri->item->model ?? '') . ' — ' . $ri->item->item_type, ' —'))
                    : 'Item removed' ?>
            </td>

            <td><?= h($ri->item->category ?? '—') ?></td>

            <td><?= h($ri->item->condition ?? '—') ?></td>

            <?php // the request item's own status, not the inventory item's ?>
            <td>
                <span class="rh-status rh-status-<?= h(strtolower(str_replace(' ', '-', $ri->status))) ?>">
                    <?= h($ri->status) ?>
                </span>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php endif; ?>

<?= $this->Html->link('Back to my requests', ['action' => 'index'], ['class' => 'button']) ?>
