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
            <?= $this->Html->link(__('Edit Partner Agency'), ['action' => 'edit', $partnerAgency->partner_agency_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Partner Agency'), ['action' => 'delete', $partnerAgency->partner_agency_id], ['confirm' => __('Are you sure you want to delete # {0}?', $partnerAgency->partner_agency_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Partner Agencies'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Partner Agency'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="partnerAgencies view content">
            <h3><?= h($partnerAgency->agency_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Agency Name') ?></th>
                    <td><?= h($partnerAgency->agency_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Business Address') ?></th>
                    <td><?= h($partnerAgency->business_address) ?></td>
                </tr>
                <tr>
                    <th><?= __('Primary Contact Name') ?></th>
                    <td><?= h($partnerAgency->primary_contact_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Phone Number') ?></th>
                    <td><?= h($partnerAgency->phone_number) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($partnerAgency->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Partner Agency Id') ?></th>
                    <td><?= $this->Number->format($partnerAgency->partner_agency_id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>