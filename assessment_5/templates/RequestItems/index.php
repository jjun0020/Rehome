<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\RequestItem> $requestItems
 */
?>
<div class="requestItems index content">
    <?= $this->Html->link(__('New Request Item'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Request Items') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('request_item_id') ?></th>
                    <th><?= $this->Paginator->sort('request_id') ?></th>
                    <th><?= $this->Paginator->sort('item_id') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requestItems as $requestItem): ?>
                <tr>
                    <td><?= $this->Number->format($requestItem->request_item_id) ?></td>
                    <td><?= $requestItem->hasValue('request') ? $this->Html->link($requestItem->request->client_household_suburb, ['controller' => 'Requests', 'action' => 'view', $requestItem->request->request_id]) : '' ?></td>
                    <td><?= $requestItem->hasValue('item') ? $this->Html->link($requestItem->item->category, ['controller' => 'Items', 'action' => 'view', $requestItem->item->item_id]) : '' ?></td>
                    <td><?= h($requestItem->status) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $requestItem->request_item_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $requestItem->request_item_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $requestItem->request_item_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $requestItem->request_item_id),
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