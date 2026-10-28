<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RequestItem $requestItem
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Request Item'), ['action' => 'edit', $requestItem->request_item_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Request Item'), ['action' => 'delete', $requestItem->request_item_id], ['confirm' => __('Are you sure you want to delete # {0}?', $requestItem->request_item_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Request Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Request Item'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="requestItems view content">
            <h3><?= h($requestItem->status) ?></h3>
            <table>
                <tr>
                    <th><?= __('Request') ?></th>
                    <td><?= $requestItem->hasValue('request') ? $this->Html->link($requestItem->request->client_household_suburb, ['controller' => 'Requests', 'action' => 'view', $requestItem->request->request_id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Item') ?></th>
                    <td><?= $requestItem->hasValue('item') ? $this->Html->link($requestItem->item->category, ['controller' => 'Items', 'action' => 'view', $requestItem->item->item_id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($requestItem->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Request Item Id') ?></th>
                    <td><?= $this->Number->format($requestItem->request_item_id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>