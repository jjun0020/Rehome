
<?php
/**
 * ReHome Staff - Allocations Management
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Allocation> $allocations
 */

$this->assign('title', 'Allocations Management');
$this->Html->css('staff-allocations', ['block' => true]);
?>

<div class="rh-alloc-page">

    <!-- Page header -->
    <header class="rh-alloc-header">
        <div>
            <p class="rh-alloc-eyebrow">ALLOCATION MANAGEMENT</p>
            <h1>Allocations</h1>
            <p class="rh-alloc-subtitle">
                Track allocated furniture and appliances,
                monitor pickup deadlines and manage collections.
            </p>
        </div>
    </header>

    <!-- Allocations table -->
    <section class="rh-alloc-card">

        <div class="rh-alloc-card-header">
            <div>
                <h2>Allocation records</h2>
                <p>
                    View allocation details and update collection progress.
                </p>
            </div>

            <span class="rh-alloc-count">
                <?= $this->Paginator->counter('{{count}} allocations') ?>
            </span>
        </div>

        <div class="rh-alloc-table-wrap">
            <table class="rh-alloc-table">

                <thead>
                <tr>
                    <th>
                        <?= $this->Paginator->sort(
                            'allocation_id',
                            'ALLOCATION'
                        ) ?>
                    </th>

                    <th>REQUEST ITEM</th>

                    <th>
                        <?= $this->Paginator->sort(
                            'allocated_by',
                            'ALLOCATED BY'
                        ) ?>
                    </th>

                    <th>
                        <?= $this->Paginator->sort(
                            'allocated_at',
                            'ALLOCATED AT'
                        ) ?>
                    </th>

                    <th>
                        <?= $this->Paginator->sort(
                            'pickup_deadline',
                            'PICKUP DEADLINE'
                        ) ?>
                    </th>

                    <th>
                        <?= $this->Paginator->sort(
                            'status',
                            'STATUS'
                        ) ?>
                    </th>

                    <th>
                        <?= $this->Paginator->sort(
                            'expired_at',
                            'EXPIRED AT'
                        ) ?>
                    </th>

                    <th>
                        <?= $this->Paginator->sort(
                            'collected_at',
                            'COLLECTED AT'
                        ) ?>
                    </th>

                    <th>ACTIONS</th>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($allocations as $allocation): ?>

                    <?php
                    $status = (string)($allocation->status ?? '');

                    $statusClass = match (strtolower($status)) {
                        'allocated',
                        'pending pickup',
                        'pending' => 'pending',

                        'collected',
                        'completed' => 'collected',

                        'expired' => 'expired',

                        'cancelled',
                        'canceled' => 'cancelled',

                        default => 'default',
                    };
                    ?>

                    <tr>
                        <!-- Allocation ID -->
                        <td>
                                <span class="rh-alloc-reference">
                                    AL-<?= str_pad(
                                        (string)$allocation->allocation_id,
                                        4,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>
                                </span>
                        </td>

                        <!-- Request item -->
                        <td>
                            <?php if ($allocation->hasValue('request_item')): ?>
                                <span class="rh-alloc-item">
                                        Request item
                                        #<?= h(
                                        $allocation->request_item->request_item_id
                                    ) ?>
                                    </span>
                            <?php else: ?>
                                <span class="rh-alloc-muted">
                                        #<?= h($allocation->request_item_id) ?>
                                    </span>
                            <?php endif; ?>
                        </td>

                        <!-- Allocated by -->
                        <td>
                            <span class="rh-alloc-person">
                                <i class="bi bi-person-circle"></i>
                                <?= h(
                                    $staffNames[$allocation->allocated_by] ?? 'Unknown staff'
                                ) ?>
                            </span>
                        </td>


                        <!-- Allocated at -->
                        <td>
                            <?php if ($allocation->allocated_at): ?>
                                <span class="rh-alloc-date">
                                        <?= h(
                                            $allocation->allocated_at->format('d M Y')
                                        ) ?>
                                    </span>
                                <span class="rh-alloc-time">
                                        <?= h(
                                            $allocation->allocated_at->format('h:i A')
                                        ) ?>
                                    </span>
                            <?php else: ?>
                                <span class="rh-alloc-muted">—</span>
                            <?php endif; ?>
                        </td>

                        <!-- Pickup deadline -->
                        <td>
                            <?php if ($allocation->pickup_deadline): ?>
                                <span class="rh-alloc-deadline">
                                        <i class="bi bi-calendar-event"></i>
                                        <?= h(
                                            $allocation->pickup_deadline->format('d M Y')
                                        ) ?>
                                    </span>
                                <span class="rh-alloc-time">
                                        <?= h(
                                            $allocation->pickup_deadline->format('h:i A')
                                        ) ?>
                                    </span>
                            <?php else: ?>
                                <span class="rh-alloc-muted">
                                        Not set
                                    </span>
                            <?php endif; ?>
                        </td>

                        <!-- Status -->
                        <td>
                                <span class="rh-alloc-status <?= h($statusClass) ?>">
                                    <span class="rh-alloc-status-dot"></span>
                                    <?= h($status ?: 'Unknown') ?>
                                </span>
                        </td>

                        <!-- Expired at -->
                        <td>
                            <?php if ($allocation->expired_at): ?>
                                <span class="rh-alloc-date">
                                        <?= h(
                                            $allocation->expired_at->format('d M Y')
                                        ) ?>
                                    </span>
                            <?php else: ?>
                                <span class="rh-alloc-muted">—</span>
                            <?php endif; ?>
                        </td>

                        <!-- Collected at -->
                        <td>
                            <?php if ($allocation->collected_at): ?>
                                <span class="rh-alloc-collected">
                                        <i class="bi bi-check-circle-fill"></i>
                                        <?= h(
                                            $allocation->collected_at->format('d M Y')
                                        ) ?>
                                    </span>
                            <?php else: ?>
                                <span class="rh-alloc-muted">—</span>
                            <?php endif; ?>
                        </td>

                        <!-- Actions -->
                        <td>
                            <div class="rh-alloc-actions">

                                <?= $this->Html->link(
                                    '<i class="bi bi-eye"></i> View',
                                    [
                                        'action' => 'view',
                                        $allocation->allocation_id
                                    ],
                                    [
                                        'escape' => false,
                                        'class' => 'rh-alloc-view-btn'
                                    ]
                                ) ?>

                            </div>
                        </td>
                    </tr>

                <?php endforeach; ?>
                </tbody>

            </table>
        </div>

        <?php if (count($allocations) === 0): ?>
            <div class="rh-alloc-empty">
                <i class="bi bi-inboxes"></i>
                <h3>No allocations yet</h3>
                <p>
                    Allocations will appear here once staff
                    allocate items to caseworker requests.
                </p>
            </div>
        <?php endif; ?>

        <!-- Pagination -->
        <div class="rh-alloc-pagination">

            <span class="rh-alloc-page-info">
                <?= $this->Paginator->counter(
                    'Page {{page}} of {{pages}} · {{count}} allocations'
                ) ?>
            </span>

            <ul class="rh-alloc-pagination-links">
                <?= $this->Paginator->prev('‹ Previous') ?>
                <?= $this->Paginator->numbers() ?>
                <?= $this->Paginator->next('Next ›') ?>
            </ul>

        </div>

    </section>

</div>
