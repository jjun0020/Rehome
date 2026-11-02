<?php
$this->assign('title', 'Donation Offer Details');
$this->Html->css('donation-offers', ['block' => true]);
?>

<div class="rh-offer-view">

    <div class="rh-offer-back">
        <?= $this->Html->link(
            '<i class="bi bi-arrow-left"></i> Back to donation offers',
            ['controller' => 'DonationOffers', 'action' => 'index'],
            [
                'class' => 'rh-back-btn',
                'escape' => false
            ]
        ) ?>
    </div>

    <div class="rh-offer-view-header">
        <div>
            <div class="rh-offer-eyebrow">
                DONATION MANAGEMENT / OFFER DETAILS
            </div>

            <h1>
                Donation Offer #<?= h($donationOffer->donation_offer_id) ?>
            </h1>

            <p>
                View donor information and collection arrangements.
            </p>
        </div>
    </div>


    <!-- Donor information -->
    <section class="rh-offer-detail-card">

        <div class="rh-offer-card-heading">
            <div class="rh-offer-card-icon">
                <i class="bi bi-person"></i>
            </div>

            <div>
                <h2>Donor information</h2>
                <p>Contact and submission details</p>
            </div>
        </div>

        <div class="rh-offer-detail-grid">

            <div class="rh-offer-detail-field">
                <span>DONOR NAME</span>
                <strong><?= h($donationOffer->donor_name) ?></strong>
            </div>

            <div class="rh-offer-detail-field">
                <span>PHONE NUMBER</span>
                <strong><?= h($donationOffer->phone_number) ?></strong>
            </div>

            <div class="rh-offer-detail-field">
                <span>PICKUP SUBURB</span>
                <strong><?= h($donationOffer->pick_up_suburb) ?></strong>
            </div>

            <div class="rh-offer-detail-field">
                <span>SUBMISSION DATE</span>
                <strong>
                    <?= $donationOffer->submission_date
                        ? h($donationOffer->submission_date->format('d M Y'))
                        : 'Not available' ?>
                </strong>
            </div>

        </div>

    </section>

    <!-- Collection arrangements -->
    <section class="rh-offer-detail-card">

        <div class="rh-offer-card-heading">
            <div class="rh-offer-card-icon">
                <i class="bi bi-truck"></i>
            </div>

            <div>
                <h2>Collection arrangements</h2>
                <p>Delivery and pickup information</p>
            </div>
        </div>

        <div class="rh-offer-detail-grid">

            <div class="rh-offer-detail-field">
                <span>CAN DELIVER</span>
                <strong>
                    <?= $donationOffer->can_deliver ? 'Yes' : 'No' ?>
                </strong>
            </div>

            <div class="rh-offer-detail-field">
                <span>AVAILABILITY</span>
                <p>
                    <?= nl2br(h($donationOffer->availability ?: 'Not provided')) ?>
                </p>
            </div>

        </div>

        <div class="rh-offer-notes">

            <div class="rh-offer-note-block">
                <div class="rh-offer-note-label">
                    ACCESS NOTES
                </div>

                <p>
                    <?= nl2br(h(
                        $donationOffer->access_notes ?: 'No access notes provided.'
                    )) ?>
                </p>
            </div>

            <div class="rh-offer-note-block">
                <div class="rh-offer-note-label">
                    COLLECTION ARRANGEMENT DETAILS
                </div>

                <p>
                    <?= nl2br(h(
                        $donationOffer->collection_arrangement_details
                            ?: 'No additional arrangements provided.'
                    )) ?>
                </p>
            </div>

        </div>

    </section>


</div>
