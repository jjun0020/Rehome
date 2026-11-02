
<?php
/**
 * ReHome Caseworker - My Requests
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Request> $requests
 */

$this->assign('title', 'My requests');
$this->Html->css('caseworker-request', ['block' => true]);
?>

<div class="rh-my-requests">

    <header class="rh-my-requests-header">
        <p class="rh-my-requests-eyebrow">REQUEST HISTORY</p>

        <h1>My requests</h1>

        <p class="rh-my-requests-subtitle">
            Track requests you've submitted for client households.
        </p>
    </header>

    <section class="rh-my-requests-card">

        <div class="rh-my-requests-table-wrap">

            <table class="rh-my-requests-table">
                <thead>
                <tr>
                    <th>REQUEST</th>
                    <th>PRIORITY</th>
                    <th>HOUSEHOLD SUBURB</th>
                    <th>ITEMS</th>
                    <th>SUBMITTED</th>
                    <th>STATUS</th>
                    <th></th>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($requests as $request): ?>
                    <?php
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
                    ?>

                    <tr>
                        <td>
                                <span class="rh-my-request-ref">
                                    RQ-<?= h($request->request_id) ?>
                                </span>
                        </td>

                        <td>
                                <span class="rh-my-priority <?= h($priorityClass) ?>">
                                    <?= h($request->priority) ?>
                                </span>
                        </td>

                        <td>
                            <?= h($request->client_household_suburb) ?>
                        </td>

                        <td>
                            <?php
                            $itemCount = count($request->request_items ?? []);
                            ?>
                            <?= $itemCount ?>
                            <?= $itemCount === 1 ? 'item' : 'items' ?>
                        </td>

                        <td>
                            <?= $request->submitted_at
                                ? h($request->submitted_at->format('d M Y'))
                                : '—' ?>
                        </td>

                        <td>
                                <span class="rh-my-status <?= h($statusClass) ?>">
                                    <span class="rh-my-status-dot"></span>
                                    <?= h($request->status) ?>
                                </span>
                        </td>

                        <td>
                            <?= $this->Html->link(
                                'View',
                                [
                                    'controller' => 'Requests',
                                    'action' => 'view',
                                    $request->request_id
                                ],
                                [
                                    'class' => 'rh-my-request-view'
                                ]
                            ) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>
                </tbody>
            </table>

            <?php if ($requests->isEmpty()): ?>
                <div class="rh-my-requests-empty">
                    <i class="bi bi-clipboard2"></i>
                    <h3>No requests yet</h3>
                    <p>
                        Your submitted requests will appear here.
                    </p>

                    <?= $this->Html->link(
                        'Browse furniture',
                        [
                            'controller' => 'Users',
                            'action' => 'caseworkerDashboard'
                        ],
                        [
                            'class' => 'rh-my-requests-browse'
                        ]
                    ) ?>
                </div>
            <?php endif; ?>

        </div>

        <?php if (!$requests->isEmpty()): ?>
            <div class="rh-my-requests-pagination">

                <span>
                    <?= $this->Paginator->counter(
                        'Page {{page}} of {{pages}} · {{count}} requests'
                    ) ?>
                </span>

                <div class="rh-my-pagination-links">
                    <?= $this->Paginator->prev('‹ Previous') ?>
                    <?= $this->Paginator->numbers() ?>
                    <?= $this->Paginator->next('Next ›') ?>
                </div>

            </div>
        <?php endif; ?>

    </section>

</div>
