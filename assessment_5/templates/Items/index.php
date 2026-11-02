
<?php
/**
 * ReHome Staff - Items Management
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Item> $items
 */

$this->assign('title', 'Items Management');
$this->Html->css('staff-items', ['block' => true]);

$status = $status ?? '';
$itemType = $itemType ?? '';
$condition = $condition ?? '';
$category = $category ?? '';
$statusOptions = $statusOptions ?? [];
$itemTypes = $itemTypes ?? [];
$conditions = $conditions ?? [];
$categories = $categories ?? [];

$typeOptions = array_combine($itemTypes, $itemTypes);
$conditionOptions = array_combine($conditions, $conditions);
$categoryOptions = array_combine($categories, $categories);
?>

<div class="rh-items-page">

    <!-- Header -->
    <header class="rh-items-header">
        <div>
            <p class="rh-items-eyebrow">INVENTORY MANAGEMENT</p>
            <h1>Items Management</h1>
            <p class="rh-items-subtitle">
                Manage donated furniture and appliances, review their
                condition and track inventory availability.
            </p>
        </div>
    </header>

    <!-- Filter -->
    <section class="rh-catalogue-filters">

        <div class="rh-filter-heading">
            <div>
                <h2>
                    <i class="bi bi-sliders"></i>
                    Filter items
                </h2>

                <p>Narrow the list by status, type, condition or category.</p>
            </div>
        </div>

        <?= $this->Form->create(null, [
            'type' => 'get',
            'class' => 'rh-filter-form'
        ]) ?>

        <div class="rh-filter-grid">

            <div class="rh-filter-field">
                <label for="status">Status</label>

                <?= $this->Form->select(
                    'status',
                    $statusOptions,
                    [
                        'id' => 'status',
                        'empty' => 'All statuses',
                        'value' => $status
                    ]
                ) ?>
            </div>

            <div class="rh-filter-field">
                <label for="item-type">Item type</label>

                <?= $this->Form->select(
                    'item_type',
                    $typeOptions,
                    [
                        'id' => 'item-type',
                        'empty' => 'All item types',
                        'value' => $itemType
                    ]
                ) ?>
            </div>

            <div class="rh-filter-field">
                <label for="condition">Condition</label>

                <?= $this->Form->select(
                    'condition',
                    $conditionOptions,
                    [
                        'id' => 'condition',
                        'empty' => 'All conditions',
                        'value' => $condition
                    ]
                ) ?>
            </div>

            <div class="rh-filter-field">
                <label for="category">Category</label>

                <?= $this->Form->select(
                    'category',
                    $categoryOptions,
                    [
                        'id' => 'category',
                        'empty' => 'All categories',
                        'value' => $category
                    ]
                ) ?>
            </div>

            <div class="rh-filter-submit">
                <?= $this->Form->button(
                    '<i class="bi bi-search"></i> Apply filters',
                    [
                        'type' => 'submit',
                        'class' => 'rh-filter-button',
                        'escapeTitle' => false
                    ]
                ) ?>
            </div>

        </div>

        <?= $this->Form->end() ?>

    </section>

    <!-- Main card -->
    <section class="rh-items-card">

        <div class="rh-items-card-header">
            <div>
                <h2>All inventory items</h2>
                <p>View and manage items registered in ReHome.</p>
            </div>
        </div>

        <div class="rh-items-table-wrap">
            <table class="rh-items-table">

                <thead>
                <tr>
                    <th><?= $this->Paginator->sort('item_id', 'ITEM') ?></th>
                    <th><?= $this->Paginator->sort('category', 'CATEGORY') ?></th>
                    <th><?= $this->Paginator->sort('item_type', 'ITEM TYPE') ?></th>
                    <th><?= $this->Paginator->sort('condition', 'CONDITION') ?></th>
                    <th><?= $this->Paginator->sort('status', 'STATUS') ?></th>
                    <th>DONATION OFFER</th>
                    <th><?= $this->Paginator->sort('arrival_confirmed_at', 'ARRIVAL') ?></th>
                    <th>ACTIONS</th>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($items as $item): ?>
                    <?php
                    $statusClass = match ($item->status) {
                        'Available' => 'available',
                        'Allocated' => 'allocated',
                        'Collected' => 'collected',
                        'Unavailable' => 'unavailable',
                        default => 'default',
                    };
                    ?>
                    <tr>
                        <!-- Item reference -->
                        <td>
                            <div class="rh-items-name-cell">
                                    <span class="rh-items-reference">
                                        RH-<?= str_pad(
                                            (string)$item->item_id,
                                            4,
                                            '0',
                                            STR_PAD_LEFT
                                        ) ?>
                                    </span>

                                <span class="rh-items-small-text">
                                        <?= h($item->description ?: 'No description') ?>
                                    </span>
                            </div>
                        </td>

                        <!-- Category -->
                        <td>
                                <span class="rh-items-category">
                                    <?= h($item->category) ?>
                                </span>
                        </td>

                        <!-- Item type -->
                        <td>
                            <strong class="rh-items-type">
                                <?= h(ucwords(str_replace(
                                    '_',
                                    ' ',
                                    (string)$item->item_type
                                ))) ?>
                            </strong>

                            <?php if ($item->brand): ?>
                                <span class="rh-items-small-text">
                                        <?= h($item->brand) ?>
                                        <?= h($item->model ?? '') ?>
                                    </span>
                            <?php endif; ?>
                        </td>

                        <!-- Condition -->
                        <td>
                                <span class="rh-items-condition">
                                    <?= h($item->condition ?: 'Not specified') ?>
                                </span>
                        </td>

                        <!-- Status -->

                        <td>
                            <span class="rh-items-status <?= h($statusClass) ?>">
                                <span class="rh-items-status-dot"></span>
                                <?= h($item->status) ?>
                            </span>
                        </td>


                        <!-- Donation offer -->
                        <td>
                            <?php if ($item->hasValue('donation_offer')): ?>
                                <?= $this->Html->link(
                                    'Offer #' . $item->donation_offer->donation_offer_id,
                                    [
                                        'controller' => 'DonationOffers',
                                        'action' => 'view',
                                        $item->donation_offer->donation_offer_id
                                    ],
                                    ['class' => 'rh-items-offer-link']
                                ) ?>
                            <?php else: ?>
                                <span class="rh-items-muted">—</span>
                            <?php endif; ?>
                        </td>

                        <!-- Arrival -->
                        <td>
                            <?php if ($item->arrival_confirmed_at): ?>
                                <span class="rh-items-arrival">
                                        <i class="bi bi-check-circle-fill"></i>
                                        <?= h($item->arrival_confirmed_at->format('d M Y')) ?>
                                    </span>
                            <?php else: ?>
                                <span class="rh-items-muted">
                                        Not confirmed
                                    </span>
                            <?php endif; ?>
                        </td>

                        <!-- Actions -->
                        <td>
                            <div class="rh-items-actions">

                                <?= $this->Html->link(
                                    '<i class="bi bi-eye"></i> View',
                                    [
                                        'controller' => 'Items',
                                        'action' => 'view',
                                        $item->item_id,
                                        '?' => ['from' => 'items']
                                    ],
                                    [
                                        'escape' => false,
                                        'class' => 'rh-items-view-btn'
                                    ]
                                ) ?>

                                <?= $this->Html->link(
                                    '<i class="bi bi-pencil-square"></i> Edit',
                                    [
                                        'controller' => 'Items',
                                        'action' => 'edit',
                                        $item->item_id,
                                        '?' => ['from' => 'items']
                                    ],
                                    [
                                        'escape' => false,
                                        'class' => 'rh-items-edit-btn'
                                    ]
                                ) ?>
                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>
                </tbody>

            </table>
        </div>

        <!-- Pagination -->
        <div class="rh-items-pagination">
            <span>
                <?= $this->Paginator->counter(
                    'Page {{page}} of {{pages}} · {{count}} items'
                ) ?>
            </span>

            <ul class="rh-items-pagination-links">
                <?= $this->Paginator->prev('‹ Previous') ?>
                <?= $this->Paginator->numbers() ?>
                <?= $this->Paginator->next('Next ›') ?>
            </ul>
        </div>

    </section>

</div>
