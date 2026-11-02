<h1>My requests</h1>

<?php if ($requests->isEmpty()): ?>
    <p>You haven't submitted any requests yet.</p>
<?php else: ?>

<table class="rh-table">
    <thead>
        <tr>
            <th>Reference</th>
            <th>Priority</th>
            <th>Household suburb</th>
            <th>Items</th>
            <th>Submitted</th>
            <th>Status</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($requests as $request): ?>
        <tr>
            <td><?= h($request->request_reference ?? $request->request_id) ?></td>

            <td><?= h($request->priority) ?></td>

            <td><?= h($request->client_household_suburb) ?></td>

            <td><?= count($request->request_items ?? []) ?></td>

            <td>
                <?= $request->submitted_at
                    ? h($request->submitted_at->format('d M Y'))
                    : '—' ?>
            </td>

            <td>
                <span class="rh-status rh-status-<?= h(strtolower(str_replace(' ', '-', $request->status))) ?>">
                    <?= h($request->status) ?>
                </span>
            </td>

            <td>
                <?= $this->Html->link('View', [
                    'action' => 'view',
                    $request->request_id,
                ], ['class' => 'button']) ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<div class="paginator">
    <ul class="pagination">
        <?= $this->Paginator->first('«') ?>
        <?= $this->Paginator->prev('‹') ?>
        <?= $this->Paginator->numbers() ?>
        <?= $this->Paginator->next('›') ?>
        <?= $this->Paginator->last('»') ?>
    </ul>
    <p><?= $this->Paginator->counter('Page {{page}} of {{pages}}, {{count}} requests') ?></p>
</div>

<?php endif; ?>