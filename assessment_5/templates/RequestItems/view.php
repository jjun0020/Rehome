
<?php
/**
 * ReHome Staff - Items with Pending Requests
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Item> $items
 */

$this->assign('title', 'Pending item requests');
$this->Html->css('staff-pending-items', ['block' => true]);
?>

<div class="rh-pending-page">

    <!-- Page header -->
    <header class="rh-pending-header">
        <div>
            <p class="rh-pending-eyebrow">ALLOCATION MANAGEMENT</p>
            <h1>Items with pending requests</h1>
            <p class="rh-pending-subtitle">
                Review items requested by caseworkers and manage
                allocation decisions.
            </p>
        </div>

        <div class="rh-pending-header-icon">
            <i class="bi bi-box-seam"></i>
        </div>
    </header>

    <!-- Main card -->
    <section class="rh-pending-card">

        <div class="rh-pending-card-header">
            <div>
                <h2>Requested items</h2>
                <p>
                    Select an item to review its pending requests.
                </p>
            </div>
        </div>

        <?php if ($items->isEmpty()): ?>

            <div class="rh-pending-empty">
                <i class="bi bi-inbox"></i>
                <h3>No pending requests</h3>
                <p>
                    There are currently no items with pending requests.
                </p>
            </div>

        <?php else: ?>

            <div class="rh-pending-table-wrap">

                <table class="rh-pending-table">

                    <thead>
                    <tr>
                        <th>ITEM REFERENCE</th>
                        <th>CATEGORY</th>
                        <th>ITEM TYPE</th>
                        <th>DESCRIPTION</th>
                        <th>INVENTORY STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($items as $item): ?>

                        <?php
                        $statusClass = match ($item->status) {
                            'Available' => 'available',
                            'Allocated' => 'allocated',
                            'Accepted - awaiting arrival' => 'awaiting',
                            'Under review' => 'review',
                            'Rejected' => 'rejected',
                            default => 'default',
                        };
                        ?>

                        <tr>

                            <td>
                                    <span class="rh-pending-ref">
                                        RH-<?= str_pad(
                                            (string)$item->item_id,
                                            4,
                                            '0',
                                            STR_PAD_LEFT
                                        ) ?>
                                    </span>
                            </td>

                            <td>
                                    <span class="rh-pending-category">
                                        <?= h($item->category) ?>
                                    </span>
                            </td>

                            <td>
                                <strong class="rh-pending-item-type">
                                    <?= h(ucwords(str_replace(
                                        '_',
                                        ' ',
                                        (string)$item->item_type
                                    ))) ?>
                                </strong>
                            </td>

                            <td>
                                <p class="rh-pending-description">
                                    <?= h($item->description ?: 'No description') ?>
                                </p>
                            </td>

                            <td>
                                    <span class="rh-pending-status <?= h($statusClass) ?>">
                                        <span class="rh-pending-dot"></span>
                                        <?= h($item->status) ?>
                                    </span>
                            </td>

                            <td>
                                <?= $this->Html->link(
                                    '<i class="bi bi-eye"></i> View requests',
                                    [
                                        'action' => 'details',
                                        $item->item_id
                                    ],
                                    [
                                        'escape' => false,
                                        'class' => 'rh-pending-view-btn'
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
