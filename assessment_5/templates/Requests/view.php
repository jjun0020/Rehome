
<?php
/**
 * ReHome Caseworker - Request Details
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Request $request
 */

$this->assign('title', 'Request details');
$this->Html->css('caseworker-request', ['block' => true]);

$reference = $request->request_reference
    ?? 'RQ-' . str_pad((string)$request->request_id, 4, '0', STR_PAD_LEFT);

$statusClass = match ($request->status) {
    'Draft' => 'draft',
    'Submitted' => 'submitted',
    'Partially allocated' => 'partial',
    'Ready for pickup' => 'ready',
    'Fulfilled' => 'fulfilled',
    'Cancelled' => 'cancelled',
    'Closed' => 'closed',
    default => 'default',
};

$priorityClass = match ($request->priority) {
    'High' => 'high',
    'Normal' => 'normal',
    'Low' => 'low',
    default => 'normal',
};

$requestItems = $request->request_items ?? [];
?>

<div class="rh-request-detail-page">

    <div class="rh-request-detail-back">
        <?= $this->Html->link(
            '<i class="bi bi-arrow-left"></i> Back to my requests',
            ['controller' => 'Requests', 'action' => 'index'],
            [
                'escape' => false,
                'class' => 'rh-request-back-btn'
            ]
        ) ?>
    </div>

    <header class="rh-request-detail-header">
        <div>
            <p class="rh-detail-eyebrow">REQUEST DETAILS</p>
            <h1>Request <?= h($reference) ?></h1>
            <p>Review the household information and track your requested items.</p>
        </div>

        <span class="rh-detail-status <?= h($statusClass) ?>">
            <span class="rh-detail-status-dot"></span>
            <?= h($request->status) ?>
        </span>
    </header>

    <div class="rh-request-detail-grid">

        <!-- Request information -->
        <section class="rh-detail-card">
            <div class="rh-detail-card-header">
                <div>
                    <p class="rh-detail-small-label">OVERVIEW</p>
                    <h2>Request information</h2>
                </div>
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div class="rh-detail-info-grid">

                <div class="rh-detail-info">
                    <span>Request reference</span>
                    <strong><?= h($reference) ?></strong>
                </div>

                <div class="rh-detail-info">
                    <span>Priority</span>
                    <div>
                        <span class="rh-detail-priority <?= h($priorityClass) ?>">
                            <?= h($request->priority) ?>
                        </span>
                    </div>
                </div>

                <div class="rh-detail-info">
                    <span>Partner agency</span>
                    <strong>
                        <?= h($request->partner_agency->agency_name ?? '—') ?>
                    </strong>
                </div>

                <div class="rh-detail-info">
                    <span>Household suburb</span>
                    <strong><?= h($request->client_household_suburb) ?></strong>
                </div>

                <div class="rh-detail-info">
                    <span>Submitted on</span>
                    <strong>
                        <?= $request->submitted_at
                            ? h($request->submitted_at->format('d M Y, g:ia'))
                            : 'Not submitted' ?>
                    </strong>
                </div>

                <div class="rh-detail-info">
                    <span>Items requested</span>
                    <strong>
                        <?= count($requestItems) ?>
                        <?= count($requestItems) === 1 ? 'item' : 'items' ?>
                    </strong>
                </div>

            </div>
        </section>

        <!-- Household details -->
        <section class="rh-detail-card">
            <div class="rh-detail-card-header">
                <div>
                    <p class="rh-detail-small-label">HOUSEHOLD DETAILS</p>
                    <h2>Request context</h2>
                </div>
                <i class="bi bi-house-heart"></i>
            </div>

            <div class="rh-detail-context">
                <div>
                    <h3>Relevant circumstances</h3>
                    <p><?= nl2br(h($request->relevant_circumstances ?: 'Not provided')) ?></p>
                </div>

                <div>
                    <h3>Pickup or delivery constraints</h3>
                    <p><?= nl2br(h($request->transport_constraints ?: 'Not provided')) ?></p>
                </div>
            </div>
        </section>

    </div>

    <!-- Requested items -->
    <section class="rh-detail-card rh-detail-items-card">

        <div class="rh-detail-card-header">
            <div>
                <p class="rh-detail-small-label">YOUR SELECTION</p>
                <h2>Items in this request</h2>
            </div>

            <span class="rh-detail-count">
                <?= count($requestItems) ?>
                <?= count($requestItems) === 1 ? 'item' : 'items' ?>
            </span>
        </div>

        <?php if (empty($requestItems)): ?>

            <div class="rh-detail-empty">
                <i class="bi bi-box-seam"></i>
                <p>This request has no items yet.</p>
            </div>

        <?php else: ?>

            <div class="rh-detail-items-table-wrap">
                <table class="rh-detail-items-table">
                    <thead>
                    <tr>
                        <th>ITEM</th>
                        <th>CATEGORY</th>
                        <th>CONDITION</th>
                        <th>REQUEST ITEM STATUS</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($requestItems as $ri): ?>
                        <?php
                        $item = $ri->item ?? null;

                        $itemName = $item
                            ? trim(
                                ($item->brand ?? '') . ' ' .
                                ($item->model ?? '') . ' ' .
                                ($item->item_type ?? '')
                            )
                            : 'Item no longer listed';

                        $itemStatusClass = match ($ri->status) {
                            'Pending' => 'pending',
                            'Allocated' => 'allocated',
                            'Cancelled - allocated elsewhere' => 'cancelled',
                            'Expired' => 'expired',
                            'Collected' => 'collected',
                            default => 'default',
                        };
                        ?>

                        <tr>
                            <td>
                                <div class="rh-detail-item-name">
                                        <span class="rh-detail-item-icon">
                                            <i class="bi bi-box-seam"></i>
                                        </span>

                                    <div>
                                        <strong><?= h($itemName) ?></strong>

                                        <?php if ($item): ?>
                                            <small>
                                                RH-<?= h($item->item_id) ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>

                            <td><?= h($item->category ?? '—') ?></td>

                            <td><?= h($item->condition ?? '—') ?></td>

                            <td>
                                    <span class="rh-detail-item-status <?= h($itemStatusClass) ?>">
                                        <span class="rh-detail-status-dot"></span>
                                        <?= h($ri->status) ?>
                                    </span>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>


        <!-- Download PDF -->
        <div class="rh-request-pdf-section">
            <div class="rh-request-pdf-info">
        <span class="rh-request-pdf-icon">
            <i class="bi bi-file-earmark-pdf"></i>
        </span>

                <div>
                    <strong>Request summary</strong>
                    <p>Download a PDF copy of this request and its items.</p>
                </div>
            </div>

            <?= $this->Html->link(
                '<i class="bi bi-download"></i> Download PDF',
                [
                    'controller' => 'Requests',
                    'action' => 'generatepdf',
                    $request->request_id,
                ],
                [
                    'class' => 'rh-request-pdf-btn',
                    'escape' => false,
                    'target' => '_blank',
                    'rel' => 'noopener',
                    'aria-label' => 'Download PDF for request ' . $reference,
                ]
            ) ?>
        </div>



        <div class="rh-detail-items-footer">
            <i class="bi bi-info-circle"></i>
            <span>
                Submitting a request does not guarantee allocation.
                ReHome staff will review each item individually.
            </span>
        </div>

    </section>

</div>
