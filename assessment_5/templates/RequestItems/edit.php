<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RequestItem $requestItem
 * @var string[]|\Cake\Collection\CollectionInterface $requests
 * @var string[]|\Cake\Collection\CollectionInterface $items
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $requestItem->request_item_id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $requestItem->request_item_id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Request Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="requestItems form content">
            <?= $this->Form->create($requestItem) ?>
            <fieldset>
                <legend><?= __('Edit Request Item') ?></legend>
                <?php
                    echo $this->Form->control('request_id', ['options' => $requests]);
                    echo $this->Form->control('item_id', ['options' => $items]);
                    echo $this->Form->control('status');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
