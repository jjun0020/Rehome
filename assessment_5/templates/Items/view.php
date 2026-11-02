<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Item $item
 */

$this->assign('title', 'Item Details');
$this->Html->css('item-details', ['block' => true]);
$this->Html->css('donation-offers', ['block' => true]);
$notesError = $this->request->getQuery('error') === 'notes';


$from = $this->request->getQuery('from', 'items');

$backUrl = $from === 'donations'
    ? ['controller' => 'DonationOffers', 'action' => 'index']
    : ['controller' => 'Items', 'action' => 'index'];

$offerId = $item->donation_offer_id;
$status = (string)($item->status ?? 'Submitted');

$statusClass = match ($status) {
    'Submitted' => 'submitted',
    'Under review' => 'review',
    'Rejected' => 'rejected',
    'Accepted - awaiting arrival' => 'accepted',
    'Available' => 'available',
    'Allocated' => 'allocated',
    default => 'default',
};

$display = static function ($value): string {
    if ($value === null || trim((string)$value) === '') {
        return 'Not provided';
    }

    return nl2br(h((string)$value));
};

// Uploaded images are stored in storage/donation-images.
// They need a protected controller endpoint to display in the browser.
?>

<div class="rh-item-view">
    <!-- Back navigation -->
    <div class="rh-offer-back">
        <?= $this->Html->link(
            '<i class="bi bi-arrow-left"></i> Back to ' .
            ($from === 'donations' ? 'Donation Offers' : 'Items Management'),
            $backUrl,
            [
                'escape' => false,
                'class' => 'rh-item-back-btn'
            ]
        ) ?>
    </div>

    <!-- Header -->
    <div class="rh-item-header">
        <div>
            <div class="rh-item-eyebrow">
                DONATION MANAGEMENT / ITEM DETAILS
            </div>

            <h1>
                <?= h(ucwords((string)$item->item_type)) ?>
            </h1>

            <p>
                Item #<?= h($item->item_id) ?>
                · Donation Offer RH-<?= h($offerId) ?>
            </p>
        </div>

        <span class="rh-item-status rh-status-<?= h($statusClass) ?>">
            <?= h($status) ?>
        </span>
    </div>

    <!-- Item photo and basic information -->
    <section class="rh-item-card">


        <div class="rh-item-card-heading">

            <div class="rh-item-card-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <div>
                <h2>Item information</h2>
                <p>Details provided by the donor</p>
            </div>

            <div class="rh-edit-button-wrap">
                <?= $this->Html->link(
                    '<i class="bi bi-pencil-square"></i> Edit item details',
                    [
                        'controller' => 'Items',
                        'action' => 'edit',
                        $item->item_id
                    ],
                    [
                        'class' => 'rh-edit-item-btn',
                        'escape' => false
                    ]
                ) ?>
            </div>
        </div>

        <div class="rh-item-grid">

            <div class="rh-item-field">
                <span>CATEGORY</span>
                <strong><?= $display($item->category) ?></strong>
            </div>

            <div class="rh-item-field">
                <span>ITEM TYPE</span>
                <strong><?= $display($item->item_type) ?></strong>
            </div>

            <div class="rh-item-field">
                <span>BRAND</span>
                <strong><?= $display($item->brand) ?></strong>
            </div>

            <div class="rh-item-field">
                <span>MODEL</span>
                <strong><?= $display($item->model) ?></strong>
            </div>

            <div class="rh-item-field">
                <span>APPROXIMATE DIMENSIONS</span>
                <strong>
                    <?= $display($item->approximate_dimensions) ?>
                </strong>
            </div>

            <div class="rh-item-field">
                <span>DONATION OFFER</span>

                <?= $this->Html->link(
                    'RH-' . $offerId,
                    [
                        'controller' => 'DonationOffers',
                        'action' => 'view',
                        $offerId,
                    ],
                    ['class' => 'rh-item-offer-link']
                ) ?>
            </div>

        </div>

        <div class="rh-item-note">
            <div class="rh-item-note-label">DESCRIPTION</div>
            <p><?= $display($item->description) ?></p>
        </div>

        <div class="rh-item-note">
            <div class="rh-item-note-label">
                UPLOADED IMAGE
            </div>

            <?php if (!empty($item->image)): ?>
                <?= $this->Html->image(
                    [
                        'controller' => 'Items',
                        'action' => 'image',
                        $item->item_id,
                    ],
                    [
                        'class' => 'rh-item-photo',
                        'alt' => 'Photo of ' . $item->item_type,
                    ]
                ) ?>
            <?php else: ?>
                <p>No image uploaded.</p>
            <?php endif; ?>
        </div>

    </section>

    <!-- Condition and handling -->
    <section class="rh-item-card">

        <div class="rh-item-card-heading">
            <div class="rh-item-card-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>

            <div>
                <h2>Condition & handling</h2>
                <p>Physical condition, movement and safety information</p>
            </div>
        </div>

        <div class="rh-item-grid">

            <div class="rh-item-field">
                <span>CONDITION</span>
                <strong><?= $display($item->condition) ?></strong>
            </div>

            <div class="rh-item-field">
                <span>WORKING CONDITION</span>
                <strong><?= $display($item->working_condition) ?></strong>
            </div>

        </div>

        <div class="rh-item-note">
            <div class="rh-item-note-label">
                MOVEMENT INFORMATION
            </div>
            <p><?= $display($item->movement_information) ?></p>
        </div>

        <div class="rh-item-note">
            <div class="rh-item-note-label">
                CONCERN NOTES
            </div>
            <p><?= $display($item->concern_notes) ?></p>
        </div>

        <div class="rh-item-note">
            <div class="rh-item-note-label">
                ELECTRICAL SAFETY NOTES
            </div>
            <p><?= $display($item->electrical_safety_notes) ?></p>
        </div>

    </section>


    <!-- Source donation offer -->
    <section class="rh-item-card">
        <div class="rh-item-card-heading">
            <div class="rh-item-card-icon">
                <i class="bi bi-box-arrow-in-down"></i>
            </div>
            <div>
                <h2>Source donation offer</h2>
                <p>Where this inventory item came from</p>
            </div>
        </div>

        <div class="rh-item-grid">
            <div class="rh-item-field">
                <span>OFFER REFERENCE</span>
                <strong>
                    <?= $this->Html->link(
                        'RH-' . $item->donation_offer_id,
                        [
                            'controller' => 'DonationOffers',
                            'action' => 'view',
                            $item->donation_offer_id,
                        ],
                        ['class' => 'rh-item-offer-link']
                    ) ?>
                </strong>
            </div>

            <div class="rh-item-field">
                <span>DONOR</span>
                <strong>
                    <?= h($item->donation_offer?->donor_name ?? 'Not available') ?>
                </strong>
            </div>

            <div class="rh-item-field">
                <span>PICKUP SUBURB</span>
                <strong>
                    <?= h($item->donation_offer?->pick_up_suburb ?? 'Not available') ?>
                </strong>
            </div>

            <div class="rh-item-field">
                <span>COLLECTION ARRANGEMENTS</span>
                <strong>
                    <?= $display(
                        $item->donation_offer?->collection_arrangement_details
                    ) ?>
                </strong>
            </div>
        </div>
    </section>

    <!-- All requests for this item -->
    <section class="rh-item-card">
        <div class="rh-item-card-heading">
            <div class="rh-item-card-icon">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <h2>Item requests</h2>
                <p>All caseworker requests for this furniture item</p>
            </div>
        </div>

        <?php if ($requestItems->isEmpty()): ?>
            <p class="rh-related-empty">
                No caseworkers have requested this item yet.
            </p>
        <?php else: ?>
            <div class="rh-related-table-wrap">
                <table class="rh-related-table">
                    <thead>
                    <tr>
                        <th>Request</th>
                        <th>Caseworker</th>
                        <th>Partner agency</th>
                        <th>Item status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($requestItems as $requestItem): ?>
                        <?php
                        $request = $requestItem->request;
                        $caseworker = $request?->caseworker;
                        $agency = $request?->partner_agency;

                        $caseworkerName = trim(
                            ($caseworker?->first_name ?? '') . ' ' .
                            ($caseworker?->last_name ?? '')
                        );
                        ?>
                        <tr>
                            <td>
                                <?php if ($request): ?>
                                    <?= $this->Html->link(
                                        'Request #' . $request->request_id,
                                        [
                                            'controller' => 'Requests',
                                            'action' => 'view',
                                            $request->request_id,
                                        ]
                                    ) ?>
                                <?php else: ?>
                                    Not available
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= h($caseworkerName ?: 'Not available') ?>
                            </td>

                            <td>
                                <?= h($agency?->agency_name ?? 'Not available') ?>
                            </td>

                            <td>
                                <span class="rh-related-status">
                                    <?= h($requestItem->status) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <!-- Current allocation -->
    <section class="rh-item-card">
        <div class="rh-item-card-heading">
            <div class="rh-item-card-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>
            <div>
                <h2>Current allocation</h2>
                <p>Current allocation and pickup information</p>
            </div>
        </div>

        <?php if ($currentAllocation === null): ?>
            <p class="rh-related-empty">
                This item has no active allocation.
            </p>
        <?php else: ?>
            <?php
            $allocatedRequest = $currentAllocation->request_item?->request;
            $allocatedCaseworker = $allocatedRequest?->caseworker;
            $allocatedName = trim(
                ($allocatedCaseworker?->first_name ?? '') . ' ' .
                ($allocatedCaseworker?->last_name ?? '')
            );
            ?>

            <div class="rh-item-grid">
                <div class="rh-item-field">
                    <span>ALLOCATION</span>
                    <strong>
                        <?= $this->Html->link(
                            'AL-' . str_pad(
                                (string)$currentAllocation->allocation_id,
                                4,
                                '0',
                                STR_PAD_LEFT
                            ),
                            [
                                'controller' => 'Allocations',
                                'action' => 'view',
                                $currentAllocation->allocation_id,
                            ]
                        ) ?>
                    </strong>
                </div>

                <div class="rh-item-field">
                    <span>CASEWORKER</span>
                    <strong><?= h($allocatedName ?: 'Not available') ?></strong>
                </div>

                <div class="rh-item-field">
                    <span>ALLOCATED BY</span>
                    <strong>
                        <?= h(
                            $staffNames[$currentAllocation->allocated_by]
                            ?? 'Unknown staff'
                        ) ?>
                    </strong>
                </div>

                <div class="rh-item-field">
                    <span>PICKUP DEADLINE</span>
                    <strong>
                        <?= $currentAllocation->pickup_deadline
                            ? h($currentAllocation->pickup_deadline->format('d M Y, h:i A'))
                            : 'Not set' ?>
                    </strong>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <!-- Allocation history -->
    <section class="rh-item-card">
        <div class="rh-item-card-heading">
            <div class="rh-item-card-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <h2>Allocation history</h2>
                <p>Previous and current allocation records</p>
            </div>
        </div>

        <?php if ($allocations->isEmpty()): ?>
            <p class="rh-related-empty">
                No allocation history recorded.
            </p>
        <?php else: ?>
            <div class="rh-related-table-wrap">
                <table class="rh-related-table">
                    <thead>
                    <tr>
                        <th>Allocation</th>
                        <th>Caseworker</th>
                        <th>Allocated at</th>
                        <th>Status</th>
                        <th>Collected / expired</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($allocations as $allocation): ?>
                        <?php
                        $historyCaseworker =
                            $allocation->request_item?->request?->caseworker;

                        $historyName = trim(
                            ($historyCaseworker?->first_name ?? '') . ' ' .
                            ($historyCaseworker?->last_name ?? '')
                        );

                        $outcomeDate = $allocation->collected_at
                            ?? $allocation->expired_at;
                        ?>
                        <tr>
                            <td>
                                <?= $this->Html->link(
                                    'AL-' . str_pad(
                                        (string)$allocation->allocation_id,
                                        4,
                                        '0',
                                        STR_PAD_LEFT
                                    ),
                                    [
                                        'controller' => 'Allocations',
                                        'action' => 'view',
                                        $allocation->allocation_id,
                                    ]
                                ) ?>
                            </td>

                            <td><?= h($historyName ?: 'Not available') ?></td>

                            <td>
                                <?= $allocation->allocated_at
                                    ? h($allocation->allocated_at->format('d M Y'))
                                    : 'Not recorded' ?>
                            </td>

                            <td>
                                <span class="rh-related-status">
                                    <?= h($allocation->status) ?>
                                </span>
                            </td>

                            <td>
                                <?= $outcomeDate
                                    ? h($outcomeDate->format('d M Y, h:i A'))
                                    : '—' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>


    <!-- Staff review -->
    <section class="rh-item-card">

        <div class="rh-item-card-heading">
            <div class="rh-item-card-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <div>
                <h2>Staff review</h2>
                <p>Assessment outcome and internal notes</p>
            </div>
        </div>

        <div class="rh-item-grid">

            <div class="rh-item-field">
                <span>CURRENT STATUS</span>
                <div>
                    <span class="rh-item-status rh-status-<?= h($statusClass) ?>">
                        <?= h($status) ?>
                    </span>
                </div>
            </div>

            <div class="rh-item-field">
                <span>ARRIVAL CONFIRMED AT</span>
                <strong>
                    <?= $item->arrival_confirmed_at
                        ? h($item->arrival_confirmed_at->format('d M Y, h:i A'))
                        : 'Not confirmed' ?>
                </strong>
            </div>

            <div class="rh-item-field">
                <span>ARRIVAL CONFIRMED BY</span>
                <strong>
                    <?= h(
                        $item->arrival_confirmed_by !== null
                            ? ($staffNames[$item->arrival_confirmed_by] ?? 'Unknown staff')
                            : 'Not confirmed'
                    ) ?>
                </strong>
            </div>

        </div>

        <div class="rh-item-note">
            <div class="rh-item-note-label">
                STAFF REVIEW NOTES
            </div>
            <p><?= $display($item->staff_review_notes) ?></p>
        </div>

        <?php if ($status === 'Rejected' || !empty($item->rejection_reason)): ?>
            <div class="rh-item-note rh-item-rejection-note">
                <div class="rh-item-note-label">
                    REJECTION REASON
                </div>
                <p><?= $display($item->rejection_reason) ?></p>
            </div>
        <?php endif; ?>
    </section>




    <?php if ($item->status === 'Submitted'): ?>

        <!-- STEP 1: Start review -->
        <section class="rh-item-card rh-start-review-card">
            <h2>Start item review</h2>

            <p class="rh-review-description">
                This item has been submitted and is waiting for staff review.
                Start reviewing this item before making a decision.
            </p>

            <?= $this->Form->create(null, [
                'url' => [
                    'controller' => 'Items',
                    'action' => 'startReview',
                    $item->item_id
                ]
            ]) ?>

            <?= $this->Form->button(
                '<i class="bi bi-clipboard-check"></i> Start review',
                [
                    'type' => 'submit',
                    'class' => 'rh-start-review-btn',
                    'escapeTitle' => false
                ]
            ) ?>

            <?= $this->Form->end() ?>
        </section>

    <?php elseif ($item->status === 'Under review'): ?>

        <!-- STEP 2: Accept or reject -->
        <section class="rh-item-card rh-review-form-card" id="review-this-item">
            <h2>Review this item</h2>

            <p class="rh-review-description">
                Check the item information before making a decision.
                Your decision will update this item's status.
            </p>

            <?php
            $notesError = $this->request->getQuery('error') === 'notes';
            ?>

            <?php if ($notesError): ?>
                <div class="rh-review-error-summary" role="alert">
                    <strong>Please check your review.</strong>
                    <p>
                        Correct the errors below.
                        Your review has not been submitted.
                    </p>
                </div>
            <?php endif; ?>

            <?= $this->Form->create(null, [
                'url' => [
                    'controller' => 'Items',
                    'action' => 'review',
                    $item->item_id
                ]
            ]) ?>

            <div class="rh-review-field">
                <label for="staff-review-notes">
                    Staff review notes <span class="rh-required">*</span>
                </label>

                <?= $this->Form->textarea('staff_review_notes', [
                    'id' => 'staff-review-notes',
                    'rows' => 4,
                    'maxlength' => 2000,
                    'placeholder' => 'Enter your observations about this item...',
                    'aria-invalid' => $notesError ? 'true' : 'false',
                    'aria-describedby' => $notesError
                        ? 'staff-review-notes-error'
                        : null
                ]) ?>

                <?php if ($notesError): ?>
                    <p class="rh-review-field-error" id="staff-review-notes-error">
                        This field cannot be empty.
                    </p>
                <?php endif; ?>
            </div>

            <div class="rh-review-field">
                <label for="rejection-reason">
                    Rejection reason
                    <span class="rh-optional">(Optional)</span>
                </label>

                <?= $this->Form->textarea('rejection_reason', [
                    'id' => 'rejection-reason',
                    'rows' => 3,
                    'maxlength' => 2000,
                    'placeholder' => 'Explain why this item cannot be accepted (optional)...'
                ]) ?>
            </div>

            <div class="rh-review-actions">
                <?= $this->Form->button(
                    'Accept item',
                    [
                        'type' => 'submit',
                        'name' => 'decision',
                        'value' => 'accept',
                        'class' => 'rh-accept-btn'
                    ]
                ) ?>

                <?= $this->Form->button(
                    'Reject item',
                    [
                        'type' => 'submit',
                        'name' => 'decision',
                        'value' => 'reject',
                        'class' => 'rh-reject-btn'
                    ]
                ) ?>
            </div>

            <?= $this->Form->end() ?>
        </section>

    <?php elseif ($item->status === 'Rejected'): ?>

        <!-- STEP 3A: Rejected outcome -->
        <section class="rh-item-card rh-review-result">
            <h2>Review outcome</h2>

            <p class="rh-review-rejected">
                <i class="bi bi-x-circle-fill"></i>
                This item has been rejected.
            </p>

            <div class="rh-review-field">
                <strong>Staff review notes</strong>
                <p>
                    <?= nl2br(h($item->staff_review_notes ?: 'Not recorded')) ?>
                </p>
            </div>

            <div class="rh-review-field">
                <strong>Rejection reason</strong>
                <p>
                    <?= nl2br(h($item->rejection_reason ?: 'Not provided')) ?>
                </p>
            </div>
        </section>

    <?php elseif ($item->status === 'Accepted - awaiting arrival'): ?>

        <!-- STEP 3B: Accepted outcome -->
        <section class="rh-item-card rh-review-result">
            <h2>Review outcome</h2>

            <p class="rh-review-accepted">
                <i class="bi bi-check-circle-fill"></i>
                This item has been accepted and is awaiting arrival.
            </p>

            <div class="rh-review-field">
                <strong>Staff review notes</strong>
                <p>
                    <?= nl2br(h($item->staff_review_notes ?: 'Not recorded')) ?>
                </p>
            </div>
        </section>

    <?php endif; ?>


    <?php if ($item->status === 'Accepted - awaiting arrival'): ?>

        <section class="rh-item-card rh-arrival-card">

            <div class="rh-item-card-heading">
                <div class="rh-item-card-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

                <div>
                    <h2>Confirm item arrival</h2>
                    <p>Update inventory when the item has arrived.</p>
                </div>
            </div>

            <p class="rh-arrival-description">
                Only confirm once this item has physically arrived at ReHome.
                After confirmation, its status will change to Available
                and it can be used in inventory.
            </p>

            <?= $this->Form->create(null, [
                'url' => [
                    'controller' => 'Items',
                    'action' => 'confirmArrival',
                    $item->item_id
                ]
            ]) ?>

            <?= $this->Form->button(
                '<i class="bi bi-check-circle"></i> Confirm arrival',
                [
                    'type' => 'submit',
                    'class' => 'rh-confirm-arrival-btn',
                    'escapeTitle' => false,
                    'confirm' => 'Has this item physically arrived at ReHome?'
                ]
            ) ?>

            <?= $this->Form->end() ?>

        </section>

    <?php endif; ?>

</div>
