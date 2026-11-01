<h1><?= h($item->item_name) ?></h1>

<table class="item-details">
    <tr><th>Category</th><td><?= h($item->category) ?></td></tr>
    <tr><th>Status</th><td><?= h($item->status) ?></td></tr>
    <tr><th>Condition</th><td><?= h($item->condition) ?></td></tr>
    <tr><th>Description</th><td><?= h($item->description) ?></td></tr>
</table>

<?= $this->Html->link('Back to items', ['action' => 'view'], ['class' => 'button secondary']) ?>

<h2>Requests featuring this item</h2>

<?php if ($claims->isEmpty()): ?>
    <p>No pending requests for this item.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Caseworker</th>
            <th>Agency</th>
            <th>Suburb</th>
            <th>Priority</th>
            <th>Circumstances</th>
            <th>Transport</th>
            <th>Submitted</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($claims as $claim): ?>
        <?php $req = $claim->request; ?>
        <tr>
            <td><?= h($req->caseworker->first_name . ' ' . $req->caseworker->last_name) ?></td>
            <td><?= h($req->partner_agency->agency_name) ?></td>
            <td><?= h($req->client_household_suburb) ?></td>
            <td><?= h($req->priority) ?></td>
            <td><?= h($req->relevant_circumstances) ?></td>
            <td><?= h($req->transport_constraints) ?></td>
            <td><?= h($req->submitted_at) ?></td>
            <td>
                <?= $this->Form->postLink('Allocate', [
                    'controller' => 'Allocations',
                    'action' => 'allocate',
                    $claim->request_item_id,
                ], ['confirm' => 'Allocate this item to this request?']) ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
