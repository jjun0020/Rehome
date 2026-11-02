
<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Allocation $allocation
 * @var \App\Model\Entity\Item $item
 */

$this->assign('title', 'Allocation Details');
$this->Html->css('staff-allocations', ['block' => true]);
$this->Html->css('donation-offers', ['block' => true]);

$requestItem = $allocation->request_item;
$request = $requestItem?->request;
$caseworker = $request?->caseworker;
$staffName = $staff
    ? trim($staff->first_name . ' ' . $staff->last_name)
    : 'Not available';
$agency = $request?->partner_agency;

$status = (string)($allocation->status ?? '');

$statusClass = match (strtolower($status)) {
    'allocated', 'pending pickup', 'pending' => 'pending',
    'collected', 'completed' => 'collected',
    'expired' => 'expired',
    'cancelled', 'canceled' => 'cancelled',
    default => 'default',
};
?>

<div class="rh-alloc-page">

    <div class="rh-offer-back">
        <?= $this->Html->link(
            '<i class="bi bi-arrow-left"></i> Back to Allocations',
            [
                'controller' => 'Allocations',
                'action' => 'index',
            ],
            [
                'escape' => false,
                'class' => 'rh-back-btn'
            ]
        ) ?>
    </div>
    <header class="rh-alloc-header">
        <div>
            <p class="rh-alloc-eyebrow">ALLOCATION MANAGEMENT</p>
            <h1>
                Allocation #<?= h($allocation->allocation_id) ?>
            </h1>
            <p class="rh-alloc-subtitle">
                View allocation details, caseworker information
                and pickup progress.
            </p>
        </div>
    </header>

    <section class="rh-alloc-card">

        <div class="rh-alloc-card-header">
            <div>
                <h2>Allocation details</h2>
                <p>
                    <?= h(
                        $item->description
                            ?: ucwords(str_replace('_', ' ', (string)$item->item_type))
                    ) ?>
                </p>
            </div>

            <span class="rh-alloc-status <?= h($statusClass) ?>">
                <span class="rh-alloc-status-dot"></span>
                <?= h($status ?: 'Unknown') ?>
            </span>
        </div>

        <div class="rh-alloc-detail-grid">


            <!-- Selected request item -->
            <div class="rh-alloc-detail-field">
                <span>Selected Request Item</span>
                <strong>
                    <?= h($requestItem?->request_item_id ?? 'Not available') ?>
                </strong>
            </div>

            <!-- Confirming staff member -->
            <div class="rh-alloc-detail-field">
                <span>Allocated By</span>
                <strong>
                    <?= h($staffName) ?>
                </strong>
            </div>

            <!-- Fulfilment notes -->
            <div class="rh-alloc-detail-field">
                <span>Fulfilment Notes</span>
                <strong>
                    <?= nl2br(h(
                        $allocation->fulfilment_notes ?: 'No notes recorded'
                    )) ?>
                </strong>
            </div>



            <div class="rh-alloc-detail-field">
                <span>Furniture Item</span>
                <strong>
                    <?= $this->Html->link(
                        'RH-' . str_pad(
                            (string)$item->item_id,
                            4,
                            '0',
                            STR_PAD_LEFT
                        ),
                        [
                            'controller' => 'Items',
                            'action' => 'view',
                            $item->item_id,
                        ]
                    ) ?>
                </strong>
            </div>


            <div class="rh-alloc-detail-field">
                <span>Category</span>
                <strong><?= h($item->category) ?></strong>
            </div>

            <div class="rh-alloc-detail-field">
                <span>Request reference</span>
                <strong>
                    <?= h($request?->request_reference
                        ?? $request?->request_id
                        ?? 'Not available') ?>
                </strong>
            </div>

            <div class="rh-alloc-detail-field">
                <span>Caseworker</span>
                <strong>
                    <?= h(
                        trim(
                            ($caseworker?->first_name ?? '') . ' ' .
                            ($caseworker?->last_name ?? '')
                        ) ?: 'Not available'
                    ) ?>
                </strong>
            </div>

            <div class="rh-alloc-detail-field">
                <span>Partner agency</span>
                <strong>
                    <?= h($agency?->agency_name ?? 'Not available') ?>
                </strong>
            </div>

            <div class="rh-alloc-detail-field">
                <span>Client suburb</span>
                <strong>
                    <?= h(
                        $request?->client_household_suburb
                        ?? 'Not available'
                    ) ?>
                </strong>
            </div>

            <div class="rh-alloc-detail-field">
                <span>Allocated at</span>
                <strong>
                    <?= $allocation->allocated_at
                        ? h($allocation->allocated_at->format('d M Y, h:i A'))
                        : 'Not recorded' ?>
                </strong>
            </div>

            <div class="rh-alloc-detail-field">
                <span>Pickup deadline</span>
                <strong>
                    <?= $allocation->pickup_deadline
                        ? h($allocation->pickup_deadline->format('d M Y, h:i A'))
                        : 'Not set' ?>
                </strong>
            </div>

            <div class="rh-alloc-detail-field">
                <span>Collected at</span>
                <strong>
                    <?= $allocation->collected_at
                        ? h($allocation->collected_at->format('d M Y, h:i A'))
                        : 'Not collected yet' ?>
                </strong>
            </div>

            <div class="rh-alloc-detail-field">
                <span>Expired at</span>
                <strong>
                    <?= $allocation->expired_at
                        ? h($allocation->expired_at->format('d M Y, h:i A'))
                        : 'Not expired' ?>
                </strong>
            </div>

        </div>

    </section>

</div>
