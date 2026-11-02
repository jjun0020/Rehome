
<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DonationOffer $donationOffer
 */

$this->assign('title', 'Edit donation offer');
$this->Html->css('item-details', ['block' => true]);
?>

<div class="rh-item-view rh-edit-page">

    <div class="rh-edit-header">
        <div>
            <p class="rh-edit-eyebrow">DONATION MANAGEMENT</p>
            <h1>Edit donation offer</h1>
            <p>
                Correct donor and collection information for
                RH-<?= h($donationOffer->donation_offer_id) ?>.
            </p>
        </div>

        <?= $this->Html->link(
            'Cancel',
            [
                'action' => 'view',
                $donationOffer->donation_offer_id
            ],
            ['class' => 'rh-edit-cancel']
        ) ?>
    </div>

    <section class="rh-item-card rh-edit-card">

        <h2>Donor information</h2>
        <p class="rh-review-description">
            Update any incorrect donor or collection details.
            The items and their review statuses will remain unchanged.
        </p>

        <?= $this->Form->create($donationOffer) ?>

        <div class="rh-edit-grid">

            <div class="rh-edit-field">
                <?= $this->Form->control('donor_name', [
                    'label' => 'Donor name',
                    'required' => true
                ]) ?>
            </div>

            <div class="rh-edit-field">
                <?= $this->Form->control('phone_number', [
                    'label' => 'Phone number',
                    'required' => true
                ]) ?>
            </div>

            <div class="rh-edit-field">
                <?= $this->Form->control('pick_up_suburb', [
                    'label' => 'Pick-up suburb',
                    'required' => true
                ]) ?>
            </div>

            <div class="rh-edit-field">
                <?= $this->Form->control('can_deliver', [
                    'label' => 'Donor can deliver',
                    'type' => 'select',
                    'options' => [
                        1 => 'Yes',
                        0 => 'No'
                    ],
                    'empty' => false
                ]) ?>
            </div>

            <div class="rh-edit-field rh-edit-full">
                <?= $this->Form->control('availability', [
                    'label' => 'Availability',
                    'type' => 'textarea',
                    'rows' => 3
                ]) ?>
            </div>

            <div class="rh-edit-field rh-edit-full">
                <?= $this->Form->control('access_notes', [
                    'label' => 'Access notes',
                    'type' => 'textarea',
                    'rows' => 3
                ]) ?>
            </div>

            <div class="rh-edit-field rh-edit-full">
                <?= $this->Form->control('collection_arrangement_details', [
                    'label' => 'Collection arrangement details',
                    'type' => 'textarea',
                    'rows' => 3
                ]) ?>
            </div>

        </div>

        <div class="rh-edit-actions">

            <?= $this->Html->link(
                'Cancel',
                [
                    'action' => 'view',
                    $donationOffer->donation_offer_id
                ],
                ['class' => 'rh-edit-cancel']
            ) ?>

            <?= $this->Form->button(
                '<i class="bi bi-check-circle"></i> Save changes',
                [
                    'type' => 'submit',
                    'class' => 'rh-edit-save',
                    'escapeTitle' => false
                ]
            ) ?>

        </div>

        <?= $this->Form->end() ?>

    </section>

</div>
