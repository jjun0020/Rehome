<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Request $request
 * @var \Cake\Collection\CollectionInterface|string[] $caseworkers
 * @var \Cake\Collection\CollectionInterface|string[] $partnerAgencies
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Requests'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="requests form content">
            <?= $this->Form->create($request) ?>
            <fieldset>
                <legend><?= __('Add Request') ?></legend>
                <?php
                    echo $this->Form->control('caseworker_id', ['options' => $caseworkers]);
                    echo $this->Form->control('partner_agency_id', ['options' => $partnerAgencies]);
                    echo $this->Form->control('client_household_suburb');
                    echo $this->Form->control('priority');
                    echo $this->Form->control('status');
                    echo $this->Form->control('staff_decision_notes');
                    echo $this->Form->control('decline_or_closure_reason');
                    echo $this->Form->control('submitted_at', ['empty' => true]);
                    echo $this->Form->control('relevant_circumstances');
                    echo $this->Form->control('transport_constraints');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
