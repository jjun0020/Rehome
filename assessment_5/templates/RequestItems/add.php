<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RequestItem $requestItem
 * @var \Cake\Collection\CollectionInterface|string[] $requests
 * @var \Cake\Collection\CollectionInterface|string[] $items
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Request Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="requestItems form content">
            <?= $this->Form->create($requestItem) ?>
            <fieldset>
                <legend><?= __('Add Request Item') ?></legend>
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
