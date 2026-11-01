<h1>Allocations <?= h($item->item_name) ?></h1>
<p>Status: <?= h($item->status) ?></p>

<?= $this->Html->link('View pending requests', [
    'controller' => 'RequestItems',
    'action' => 'view',
    $item->item_id,
], ['class' => 'button']) ?>

<?php if ($allocations->isEmpty()): ?>
    <p>This item has not been allocated.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Request</th>
            <th>Caseworker</th>
            <th>Agency</th>
            <th>Suburb</th>
            <th>Allocated</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($allocations as $allocation): ?>
        <?php $req = $allocation->request_item->request; ?>
        <tr>
            <td><?= h($req->request_reference ?? $req->request_id) ?></td>
            <td><?= h($req->caseworker->first_name . ' ' . $req->caseworker->last_name) ?></td>
            <td><?= h($req->partner_agency->agency_name) ?></td>
            <td><?= h($req->client_household_suburb) ?></td>
            <td><?= h($allocation->created) ?></td>
            <td><?= h($allocation->status) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
