<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Item $item
 * @var string[]|\Cake\Collection\CollectionInterface $donationOffers
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $item->item_id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $item->item_id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="items form content">
            <?= $this->Form->create($item) ?>
            <fieldset>
                <legend><?= __('Edit Item') ?></legend>
                <?php
                    echo $this->Form->control('donation_offer_id', ['options' => $donationOffers]);
                    echo $this->Form->control('category');
                    echo $this->Form->control('item_type');
                    echo $this->Form->control('description');
                    echo $this->Form->control('image');
                    echo $this->Form->control('condition');
                    echo $this->Form->control('approximate_dimensions');
                    echo $this->Form->control('movement_information');
                    echo $this->Form->control('concern_notes');
                    echo $this->Form->control('brand');
                    echo $this->Form->control('model');
                    echo $this->Form->control('working_condition');
                    echo $this->Form->control('electrical_safety_notes');
                    echo $this->Form->control('status');
                    echo $this->Form->control('arrival_confirmed_at', ['empty' => true]);
                    echo $this->Form->control('arrival_confirmed_by');
                    echo $this->Form->control('staff_review_notes');
                    echo $this->Form->control('rejection_reason');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
