<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\PartnerAgency $partnerAgency
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $partnerAgency->partner_agency_id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $partnerAgency->partner_agency_id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Partner Agencies'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="partnerAgencies form content">
            <?= $this->Form->create($partnerAgency) ?>
            <fieldset>
                <legend><?= __('Edit Partner Agency') ?></legend>
                <?php
                    echo $this->Form->control('agency_name');
                    echo $this->Form->control('business_address');
                    echo $this->Form->control('primary_contact_name');
                    echo $this->Form->control('phone_number');
                    echo $this->Form->control('status');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
