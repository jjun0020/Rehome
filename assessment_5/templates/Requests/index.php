
<?php
/**
 * ReHome Staff - Item Requests
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Request> $requests
 */

$this->assign('title', 'Item requests');
$this->Html->css('staff-requests', ['block' => true]);

$requestList = is_array($requests)
    ? $requests
    : iterator_to_array($requests);

$totalOnPage = count($requestList);

$submittedCount = 0;
$highPriorityCount = 0;
$inProgressCount = 0;

foreach ($requestList as $request) {
    if ($request->status === 'Submitted') {
        $submittedCount++;
    }

    if ($request->priority === 'High') {
        $highPriorityCount++;
    }

    if (in_array($request->status, [
        'Partially allocated',
        'Ready for pickup'
    ], true)) {
        $inProgressCount++;
    }
}
?>

<div class="rh-staff-requests">

    <!-- Page header -->
    <header class="rh-requests-header">

        <div>
            <p class="rh-requests-eyebrow">
                REQUEST MANAGEMENT
            </p>

            <h1>Item requests</h1>

            <p class="rh-requests-subtitle">
                Review household requests, assess priorities
                and manage furniture allocations.
            </p>
        </div>

        <div class="rh-requests-header-icon">
            <i class="bi bi-clipboard-check"></i>
        </div>

    </header>

    <!-- Summary cards -->
    <div class="rh-requests-stats">

        <div class="rh-requests-stat">
            <div class="rh-stat-icon green">
                <i class="bi bi-clipboard-data"></i>
            </div>

            <div>
                <span class="rh-stat-label">Requests on this page</span>
                <strong><?= $totalOnPage ?></strong>
            </div>
        </div>

        <div class="rh-requests-stat">
            <div class="rh-stat-icon orange">
                <i class="bi bi-hourglass-split"></i>
            </div>

            <div>
                <span class="rh-stat-label">Awaiting review</span>
                <strong><?= $submittedCount ?></strong>
            </div>
        </div>

        <div class="rh-requests-stat">
            <div class="rh-stat-icon red">
                <i class="bi bi-exclamation-circle"></i>
            </div>

            <div>
                <span class="rh-stat-label">High priority</span>
                <strong><?= $highPriorityCount ?></strong>
            </div>
        </div>

        <div class="rh-requests-stat">
            <div class="rh-stat-icon blue">
                <i class="bi bi-arrow-repeat"></i>
            </div>

            <div>
                <span class="rh-stat-label">In progress</span>
                <strong><?= $inProgressCount ?></strong>
            </div>
        </div>

    </div>

    <!-- Main table card -->
    <section class="rh-requests-card">

        <div class="rh-requests-card-header">

            <div>
                <h2>All requests</h2>
                <p>
                    Requests submitted by partner agency caseworkers.
                </p>
            </div>

            <span class="rh-requests-count">
                <?= $this->Paginator->counter('{{count}}') ?> total
            </span>

        </div>

        <div class="rh-requests-table-wrap">

            <table class="rh-requests-table">

                <thead>
                <tr>
                    <th><?= $this->Paginator->sort('request_id', 'REFERENCE') ?></th>
                    <th>CASEWORKER</th>
                    <th>PARTNER AGENCY</th>
                    <th><?= $this->Paginator->sort('client_household_suburb', 'SUBURB') ?></th>
                    <th><?= $this->Paginator->sort('priority', 'PRIORITY') ?></th>
                    <th><?= $this->Paginator->sort('status', 'STATUS') ?></th>
                    <th><?= $this->Paginator->sort('submitted_at', 'SUBMITTED') ?></th>
                    <th>ACTIONS</th>
                </tr>
                </thead>

                <tbody>

                <?php if (empty($requestList)): ?>

                    <tr>
                        <td colspan="8">
                            <div class="rh-requests-empty">
                                <i class="bi bi-inbox"></i>
                                <h3>No requests found</h3>
                                <p>
                                    Submitted requests will appear here.
                                </p>
                            </div>
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($requestList as $request): ?>

                        <?php
                        $priorityClass = match ($request->priority) {
                            'High' => 'high',
                            'Normal' => 'normal',
                            'Low' => 'low',
                            default => 'default',
                        };

                        $statusClass = match ($request->status) {
                            'Draft' => 'draft',
                            'Submitted' => 'submitted',
                            'Partially allocated' => 'progress',
                            'Ready for pickup' => 'ready',
                            'Fulfilled' => 'fulfilled',
                            'Cancelled' => 'cancelled',
                            'Closed' => 'closed',
                            default => 'default',
                        };

                        $caseworkerName = $request->hasValue('caseworker')
                            ? trim(
                                (string)$request->caseworker->first_name . ' ' .
                                (string)$request->caseworker->last_name
                            )
                            : 'Not assigned';

                        $agencyName = $request->hasValue('partner_agency')
                            ? $request->partner_agency->agency_name
                            : 'Not available';
                        ?>

                        <tr>

                            <td>
                                <span class="rh-request-reference">
                                    REQ-<?= str_pad(
                                        (string)$request->request_id,
                                        4,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>
                                </span>
                            </td>

                            <td>
                                <div class="rh-request-person">
                                    <span class="rh-person-avatar">
                                        <?= h(strtoupper(substr($caseworkerName, 0, 1))) ?>
                                    </span>

                                    <span><?= h($caseworkerName) ?></span>
                                </div>
                            </td>

                            <td>
                                <span class="rh-request-agency">
                                    <?= h($agencyName) ?>
                                </span>
                            </td>

                            <td>
                                <?= h($request->client_household_suburb ?: 'Not provided') ?>
                            </td>

                            <td>
                                <span class="rh-priority-badge <?= h($priorityClass) ?>">
                                    <span class="rh-badge-dot"></span>
                                    <?= h($request->priority) ?>
                                </span>
                            </td>

                            <td>
                                <span class="rh-request-status <?= h($statusClass) ?>">
                                    <?= h($request->status) ?>
                                </span>
                            </td>

                            <td>
                                <span class="rh-request-date">
                                    <?= $request->submitted_at
                                        ? h($request->submitted_at->format('d M Y'))
                                        : 'Not submitted' ?>
                                </span>
                            </td>

                            <td>
                                <?= $this->Html->link(
                                    '<i class="bi bi-eye"></i> View',
                                    [
                                        'controller' => 'Requests',
                                        'action' => 'view',
                                        $request->request_id
                                    ],
                                    [
                                        'class' => 'rh-request-view-btn',
                                        'escape' => false
                                    ]
                                ) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="rh-requests-pagination">

            <div class="rh-pagination-info">
                <?= $this->Paginator->counter(
                    'Showing {{start}}–{{end}} of {{count}} requests'
                ) ?>
            </div>

            <div class="rh-pagination-controls">
                <?= $this->Paginator->prev('← Previous') ?>
                <?= $this->Paginator->numbers() ?>
                <?= $this->Paginator->next('Next →') ?>
            </div>

        </div>

    </section>

</div>
