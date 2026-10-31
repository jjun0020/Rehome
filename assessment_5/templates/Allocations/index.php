<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Allocation> $allocations
 */
?>
<div class="allocations index content">
    <?= $this->Html->link(__('New Allocation'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Allocations') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('allocation_id') ?></th>
                    <th><?= $this->Paginator->sort('request_item_id') ?></th>
                    <th><?= $this->Paginator->sort('allocated_by') ?></th>
                    <th><?= $this->Paginator->sort('allocated_at') ?></th>
                    <th><?= $this->Paginator->sort('pickup_deadline') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th><?= $this->Paginator->sort('expired_at') ?></th>
                    <th><?= $this->Paginator->sort('collected_at') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($allocations as $allocation): ?>
                <tr>
                    <td><?= $this->Number->format($allocation->allocation_id) ?></td>
                    <td><?= $allocation->hasValue('request_item') ? $this->Html->link($allocation->request_item->status, ['controller' => 'RequestItems', 'action' => 'view', $allocation->request_item->request_item_id]) : '' ?></td>
                    <td><?= $this->Number->format($allocation->allocated_by) ?></td>
                    <td><?= h($allocation->allocated_at) ?></td>
                    <td><?= h($allocation->pickup_deadline) ?></td>
                    <td><?= h($allocation->status) ?></td>
                    <td><?= h($allocation->expired_at) ?></td>
                    <td><?= h($allocation->collected_at) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $allocation->allocation_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $allocation->allocation_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $allocation->allocation_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $allocation->allocation_id),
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