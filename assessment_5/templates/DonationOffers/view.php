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

    <!-- Offered items -->
    <section class="rh-offer-detail-card">

        <div class="rh-offer-card-heading">
            <div class="rh-offer-card-icon">
                <i class="bi bi-box-seam" aria-hidden="true"></i>
            </div>

            <div>
                <h2>Offered items</h2>
                <p>
                    Review the individual items included in this
                    donation offer and their current decisions.
                </p>
            </div>
        </div>

        <?php
        $offeredItems = $donationOffer->items ?? [];
        ?>

        <?php if (!empty($offeredItems)): ?>

            <div class="rh-offer-items-summary">
                <i class="bi bi-boxes" aria-hidden="true"></i>
                <span>
                <?= count($offeredItems) ?>
                    <?= count($offeredItems) === 1 ? 'item' : 'items' ?>
                included in this offer
            </span>
            </div>

            <div class="rh-offer-items-list">

                <?php foreach ($offeredItems as $index => $item): ?>

                    <?php
                    $itemName = !empty($item->brand)
                        ? trim(
                            $item->brand . ' ' .
                            ($item->model ?? '')
                        )
                        : ucwords(
                            str_replace(
                                '_',
                                ' ',
                                (string)$item->item_type
                            )
                        );

                    $status = (string)($item->status ?? 'Submitted');

                    $statusClass = match ($status) {
                        'Submitted' => 'submitted',
                        'Under review' => 'review',
                        'Accepted - awaiting arrival' => 'accepted',
                        'Available' => 'accepted',
                        'Allocated' => 'accepted',
                        'Collected' => 'accepted',
                        'Rejected' => 'rejected',
                        'Unavailable' => 'unavailable',
                        default => 'submitted',
                    };

                    $decision = match ($status) {
                        'Rejected' => 'Rejected',
                        'Accepted - awaiting arrival',
                        'Available',
                        'Allocated',
                        'Collected' => 'Accepted',
                        default => 'Not decided yet',
                    };
                    ?>

                    <article class="rh-offer-item-card">

                        <div class="rh-offer-item-top">

                            <div class="rh-offer-item-heading">

                                <div class="rh-offer-item-icon">
                                    <i
                                        class="bi bi-box-seam"
                                        aria-hidden="true"
                                    ></i>
                                </div>

                                <div>
                                    <div class="rh-offer-item-number">
                                        Item <?= $index + 1 ?>
                                    </div>

                                    <h3>
                                        <?= h($itemName ?: 'Unnamed item') ?>
                                    </h3>

                                    <p>
                                        <?= h($item->category ?: 'Uncategorised') ?>
                                        <?php if (!empty($item->condition)): ?>
                                            · <?= h($item->condition) ?>
                                        <?php endif; ?>
                                    </p>
                                </div>

                            </div>

                            <span
                                class="rh-offer-item-status <?= h($statusClass) ?>"
                            >
                            <?= h($status) ?>
                        </span>

                        </div>

                        <?php if (!empty($item->description)): ?>
                            <p class="rh-offer-item-description">
                                <?= h($item->description) ?>
                            </p>
                        <?php endif; ?>

                        <div class="rh-offer-item-details">

                            <div>
                                <span>REVIEW DECISION</span>
                                <strong><?= h($decision) ?></strong>
                            </div>

                            <div>
                                <span>ITEM TYPE</span>
                                <strong>
                                    <?= h(
                                        ucwords(
                                            str_replace(
                                                '_',
                                                ' ',
                                                (string)$item->item_type
                                            )
                                        )
                                    ) ?>
                                </strong>
                            </div>

                        </div>

                        <?php if (!empty($item->staff_review_notes)): ?>

                            <div class="rh-offer-item-note">
                                <strong>Staff review notes</strong>
                                <p>
                                    <?= nl2br(h($item->staff_review_notes)) ?>
                                </p>
                            </div>

                        <?php endif; ?>

                        <?php if (
                            $status === 'Rejected' &&
                            !empty($item->rejection_reason)
                        ): ?>

                            <div class="rh-offer-item-note rejected-note">
                                <strong>Rejection reason</strong>
                                <p>
                                    <?= nl2br(h($item->rejection_reason)) ?>
                                </p>
                            </div>

                        <?php endif; ?>

                        <div class="rh-offer-item-footer">

                            <?= $this->Html->link(
                                'View item details ' .
                                '<i class="bi bi-arrow-right" aria-hidden="true"></i>',
                                [
                                    'controller' => 'Items',
                                    'action' => 'view',
                                    $item->item_id,
                                    '?' => ['from' => 'donations'],
                                ],
                                [
                                    'class' => 'rh-offer-item-link',
                                    'escape' => false,
                                ]
                            ) ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="rh-offer-items-empty">
                <i class="bi bi-inbox" aria-hidden="true"></i>
                <p>No items are associated with this donation offer.</p>
            </div>

        <?php endif; ?>

    </section>

</div>
