<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Allocation $allocation
 * @var string[]|\Cake\Collection\CollectionInterface $requestItems
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $allocation->allocation_id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $allocation->allocation_id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Allocations'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="allocations form content">
            <?= $this->Form->create($allocation) ?>
            <fieldset>
                <legend><?= __('Edit Allocation') ?></legend>
                <?php
                    echo $this->Form->control('request_item_id', ['options' => $requestItems]);
                    echo $this->Form->control('allocated_by');
                    echo $this->Form->control('allocated_at');
                    echo $this->Form->control('pickup_deadline', ['empty' => true]);
                    echo $this->Form->control('status');
                    echo $this->Form->control('expired_at', ['empty' => true]);
                    echo $this->Form->control('collected_at', ['empty' => true]);
                    echo $this->Form->control('fulfilment_notes');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
