<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DonationOffer $donationOffer
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $donationOffer->donation_offer_id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $donationOffer->donation_offer_id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Donation Offers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="donationOffers form content">
            <?= $this->Form->create($donationOffer) ?>
            <fieldset>
                <legend><?= __('Edit Donation Offer') ?></legend>
                <?php
                    echo $this->Form->control('donor_name');
                    echo $this->Form->control('phone_number');
                    echo $this->Form->control('pick_up_suburb');
                    echo $this->Form->control('can_deliver');
                    echo $this->Form->control('availability');
                    echo $this->Form->control('access_notes');
                    echo $this->Form->control('collection_arrangement_details');
                    echo $this->Form->control('submission_date');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
