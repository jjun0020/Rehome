<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Request> $requests
 */
?>
<div class="requests index content">
    <?= $this->Html->link(__('New Request'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Requests') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('request_id') ?></th>
                    <th><?= $this->Paginator->sort('caseworker_id') ?></th>
                    <th><?= $this->Paginator->sort('partner_agency_id') ?></th>
                    <th><?= $this->Paginator->sort('client_household_suburb') ?></th>
                    <th><?= $this->Paginator->sort('priority') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th><?= $this->Paginator->sort('submitted_at') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $request): ?>
                <tr>
                    <td><?= $this->Number->format($request->request_id) ?></td>
                    <td><?= $request->hasValue('caseworker') ? $this->Html->link($request->caseworker->first_name, ['controller' => 'Users', 'action' => 'view', $request->caseworker->user_id]) : '' ?></td>
                    <td><?= $request->hasValue('partner_agency') ? $this->Html->link($request->partner_agency->agency_name, ['controller' => 'PartnerAgencies', 'action' => 'view', $request->partner_agency->partner_agency_id]) : '' ?></td>
                    <td><?= h($request->client_household_suburb) ?></td>
                    <td><?= h($request->priority) ?></td>
                    <td><?= h($request->status) ?></td>
                    <td><?= h($request->submitted_at) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $request->request_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $request->request_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $request->request_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $request->request_id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>