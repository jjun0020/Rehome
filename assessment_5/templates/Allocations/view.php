<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Allocation $allocation
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Allocation'), ['action' => 'edit', $allocation->allocation_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Allocation'), ['action' => 'delete', $allocation->allocation_id], ['confirm' => __('Are you sure you want to delete # {0}?', $allocation->allocation_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Allocations'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Allocation'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="allocations view content">
            <h3><?= h($allocation->status) ?></h3>
            <table>
                <tr>
                    <th><?= __('Request Item') ?></th>
                    <td><?= $allocation->hasValue('request_item') ? $this->Html->link($allocation->request_item->status, ['controller' => 'RequestItems', 'action' => 'view', $allocation->request_item->request_item_id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($allocation->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Allocation Id') ?></th>
                    <td><?= $this->Number->format($allocation->allocation_id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Allocated By') ?></th>
                    <td><?= $this->Number->format($allocation->allocated_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Allocated At') ?></th>
                    <td><?= h($allocation->allocated_at) ?></td>
                </tr>
                <tr>
                    <th><?= __('Pickup Deadline') ?></th>
                    <td><?= h($allocation->pickup_deadline) ?></td>
                </tr>
                <tr>
                    <th><?= __('Expired At') ?></th>
                    <td><?= h($allocation->expired_at) ?></td>
                </tr>
                <tr>
                    <th><?= __('Collected At') ?></th>
                    <td><?= h($allocation->collected_at) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Fulfilment Notes') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($allocation->fulfilment_notes)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>