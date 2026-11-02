
<?php
/**
 * ReHome Staff - Item Request Details
 *
 * @var \App\View\AppView $this
 */

$this->assign('title', 'Item Request Details');
$this->Html->css('staff-item-request-details', ['block' => true]);
?>

<div class="rh-item-details-page">

    <!-- Back button -->
    <div class="rh-item-details-back">
        <?= $this->Html->link(
            '<i class="bi bi-arrow-left"></i> Back to pending items',
            ['action' => 'view'],
            [
                'escape' => false,
                'class' => 'rh-item-back-btn'
            ]
        ) ?>
    </div>

    <!-- Header -->
    <header class="rh-item-details-header">
        <div>
            <p class="rh-item-eyebrow">ALLOCATION MANAGEMENT</p>

            <h1>
                <?= h($item->item_name ?: $item->item_type) ?>
            </h1>

            <p class="rh-item-subtitle">
                Review caseworker requests and allocate this item
                to the most appropriate household.
            </p>
        </div>

        <div class="rh-item-header-icon">
            <i class="bi bi-box-seam"></i>
        </div>
    </header>

    <!-- Item information -->
    <section class="rh-item-info-card">

        <div class="rh-item-card-heading">
            <div>
                <h2>Item overview</h2>
                <p>Details of the selected donated item.</p>
            </div>
        </div>

        <div class="rh-item-info-grid">

            <div class="rh-item-info-field">
                <span class="rh-item-info-label">ITEM REFERENCE</span>
                <strong>
                    RH-<?= str_pad(
                        (string)$item->item_id,
                        4,
                        '0',
                        STR_PAD_LEFT
                    ) ?>
                </strong>
            </div>

            <div class="rh-item-info-field">
                <span class="rh-item-info-label">CATEGORY</span>
                <strong><?= h($item->category) ?></strong>
            </div>

            <div class="rh-item-info-field">
                <span class="rh-item-info-label">INVENTORY STATUS</span>

                <?php
                $itemStatusClass = match ($item->status) {
                    'Available' => 'available',
                    'Allocated' => 'allocated',
                    'Rejected' => 'rejected',
                    default => 'default',
                };
                ?>

                <span class="rh-item-status <?= h($itemStatusClass) ?>">
                    <?= h($item->status) ?>
                </span>
            </div>

            <div class="rh-item-info-field">
                <span class="rh-item-info-label">CONDITION</span>
                <strong><?= h($item->condition ?: 'Not specified') ?></strong>
            </div>

            <div class="rh-item-info-field rh-item-info-full">
                <span class="rh-item-info-label">DESCRIPTION</span>
                <p><?= h($item->description ?: 'No description provided.') ?></p>
            </div>

        </div>

    </section>

    <!-- Requests table -->
    <section class="rh-claims-card">

        <div class="rh-claims-card-header">
            <div>
                <p class="rh-item-eyebrow">CASEWORKER REQUESTS</p>
                <h2>Requests featuring this item</h2>
                <p>
                    Compare pending requests before making an allocation.
                </p>
            </div>

            <span class="rh-claims-count">
                <?= count($claims) ?>
                <?= count($claims) === 1 ? 'request' : 'requests' ?>
            </span>
        </div>

        <?php if ($claims->isEmpty()): ?>

            <div class="rh-claims-empty">
                <i class="bi bi-inbox"></i>
                <h3>No pending requests</h3>
                <p>There are currently no pending requests for this item.</p>
            </div>

        <?php else: ?>

            <div class="rh-claims-table-wrap">

                <table class="rh-claims-table">

                    <thead>
                    <tr>
                        <th>CASEWORKER</th>
                        <th>AGENCY</th>
                        <th>HOUSEHOLD SUBURB</th>
                        <th>PRIORITY</th>
                        <th>CIRCUMSTANCES</th>
                        <th>TRANSPORT</th>
                        <th>SUBMITTED</th>
                        <th>ACTIONS</th>
                    </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($claims as $claim): ?>

                        <?php
                        $req = $claim->request;

                        $priorityClass = match ($req->priority) {
                            'High' => 'high',
                            'Normal' => 'normal',
                            'Low' => 'low',
                            default => 'normal',
                        };
                        ?>

                        <tr>

                            <td>
                                <strong class="rh-claim-caseworker">
                                    <?= h(
                                        trim(
                                            ($req->caseworker->first_name ?? '') .
                                            ' ' .
                                            ($req->caseworker->last_name ?? '')
                                        )
                                    ) ?>
                                </strong>
                            </td>

                            <td>
                                    <span class="rh-claim-agency">
                                        <?= h(
                                            $req->partner_agency->agency_name
                                            ?? 'Not specified'
                                        ) ?>
                                    </span>
                            </td>

                            <td>
                                <?= h($req->client_household_suburb) ?>
                            </td>

                            <td>
                                    <span class="rh-claim-priority <?= h($priorityClass) ?>">
                                        <?= h($req->priority) ?>
                                    </span>
                            </td>

                            <td>
                                <div class="rh-claim-long-text">
                                    <?= nl2br(h(
                                        $req->relevant_circumstances
                                            ?: 'Not provided'
                                    )) ?>
                                </div>
                            </td>

                            <td>
                                <div class="rh-claim-long-text">
                                    <?= nl2br(h(
                                        $req->transport_constraints
                                            ?: 'Not provided'
                                    )) ?>
                                </div>
                            </td>

                            <td>
                                    <span class="rh-claim-date">
                                        <?= $req->submitted_at
                                            ? h($req->submitted_at->format('d M Y'))
                                            : '—' ?>
                                    </span>
                            </td>

                            <td>
                                <?= $this->Form->postLink(
                                    '<i class="bi bi-check-circle"></i> Allocate',
                                    [
                                        'controller' => 'Allocations',
                                        'action' => 'allocate',
                                        $claim->request_item_id,
                                    ],
                                    [
                                        'escape' => false,
                                        'class' => 'rh-claim-allocate-btn',
                                        'confirm' => 'Allocate this item to this request?'
                                    ]
                                ) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

</div>
