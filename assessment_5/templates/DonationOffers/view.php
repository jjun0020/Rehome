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
            <?= $this->Html->link(__('Edit Donation Offer'), ['action' => 'edit', $donationOffer->donation_offer_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Donation Offer'), ['action' => 'delete', $donationOffer->donation_offer_id], ['confirm' => __('Are you sure you want to delete # {0}?', $donationOffer->donation_offer_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Donation Offers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Donation Offer'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="donationOffers view content">
            <h3><?= h($donationOffer->donor_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Donor Name') ?></th>
                    <td><?= h($donationOffer->donor_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Phone Number') ?></th>
                    <td><?= h($donationOffer->phone_number) ?></td>
                </tr>
                <tr>
                    <th><?= __('Pick Up Suburb') ?></th>
                    <td><?= h($donationOffer->pick_up_suburb) ?></td>
                </tr>
                <tr>
                    <th><?= __('Donation Offer Id') ?></th>
                    <td><?= $this->Number->format($donationOffer->donation_offer_id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Submission Date') ?></th>
                    <td><?= h($donationOffer->submission_date) ?></td>
                </tr>
                <tr>
                    <th><?= __('Can Deliver') ?></th>
                    <td><?= $donationOffer->can_deliver ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Availability') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($donationOffer->availability)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Access Notes') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($donationOffer->access_notes)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Collection Arrangement Details') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($donationOffer->collection_arrangement_details)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>