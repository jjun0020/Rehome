<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Item> $items
 */
?>
<div class="items index content">
    <?= $this->Html->link(__('New Item'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Items') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('item_id') ?></th>
                    <th><?= $this->Paginator->sort('donation_offer_id') ?></th>
                    <th><?= $this->Paginator->sort('category') ?></th>
                    <th><?= $this->Paginator->sort('item_type') ?></th>
                    <th><?= $this->Paginator->sort('image') ?></th>
                    <th><?= $this->Paginator->sort('condition') ?></th>
                    <th><?= $this->Paginator->sort('approximate_dimensions') ?></th>
                    <th><?= $this->Paginator->sort('brand') ?></th>
                    <th><?= $this->Paginator->sort('model') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th><?= $this->Paginator->sort('arrival_confirmed_at') ?></th>
                    <th><?= $this->Paginator->sort('arrival_confirmed_by') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= $this->Number->format($item->item_id) ?></td>
                    <td><?= $item->hasValue('donation_offer') ? $this->Html->link($item->donation_offer->donor_name, ['controller' => 'DonationOffers', 'action' => 'view', $item->donation_offer->donation_offer_id]) : '' ?></td>
                    <td><?= h($item->category) ?></td>
                    <td><?= h($item->item_type) ?></td>
                    <td><?= h($item->image) ?></td>
                    <td><?= h($item->condition) ?></td>
                    <td><?= h($item->approximate_dimensions) ?></td>
                    <td><?= h($item->brand) ?></td>
                    <td><?= h($item->model) ?></td>
                    <td><?= h($item->status) ?></td>
                    <td><?= h($item->arrival_confirmed_at) ?></td>
                    <td><?= $item->arrival_confirmed_by === null ? '' : $this->Number->format($item->arrival_confirmed_by) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $item->item_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $item->item_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $item->item_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $item->item_id),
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