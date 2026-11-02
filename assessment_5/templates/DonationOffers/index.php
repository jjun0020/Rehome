
<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\DonationOffer> $donationOffers
 */

$this->assign('title', 'Donation Offers');

$this->Html->css('donation-offers', ['block' => true]);

$filters = [
    'all' => 'All offers',
    'new' => 'Submitted',
    'available' => 'Available',
    'review' => 'Under review',
    'accepted' => 'Accepted',
    'rejected' => 'Rejected',
];
?>

        <div class="rh-date">
            DONATION MANAGEMENT
        </div>

        <div class="rh-header">
            <div>
                <h1 class="rh-heading">
                    Donation offers
                </h1>

                <p class="rh-subtitle">
                    Review incoming furniture offers and assess
                    each item individually.
                </p>
            </div>
        </div>

        <!-- Search and filters -->
        <div class="rh-offer-toolbar">

            <?= $this->Form->create(null, [
                'type' => 'get',
                'url' => ['action' => 'index'],
                'class' => 'rh-offer-search',
            ]) ?>

            <input
                type="search"
                name="search"
                value="<?= h($search) ?>"
                placeholder="Search offers, donors or suburbs..."
                aria-label="Search donation offers"
            >

            <input
                type="hidden"
                name="filter"
                value="<?= h($filter) ?>"
            >

            <button type="submit">Search</button>

            <?= $this->Form->end() ?>

            <div class="rh-offer-filters">

                <?php foreach ($filters as $key => $label): ?>

                    <?= $this->Html->link(
                        $label,
                        [
                            'action' => 'index',
                            '?' => [
                                'filter' => $key,
                                'search' => $search,
                            ],
                        ],
                        [
                            'class' => 'rh-filter-pill' .
                                ($filter === $key ? ' active' : ''),
                        ]
                    ) ?>

                <?php endforeach; ?>

            </div>

        </div>

        <!-- Donation offers table -->
        <div class="rh-offer-table-wrap">

            <table class="rh-offer-table">

                <thead>
                <tr>
                    <th>REFERENCE</th>
                    <th>DONOR</th>
                    <th>SUBURB</th>
                    <th>ITEMS</th>
                    <th>RECEIVED</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
                </thead>

                <tbody>

                <?php if (count($donationOffers) === 0): ?>
                    <tr>
                        <td colspan="7">
                            <div class="rh-empty-state">
                                <i class="bi bi-search"></i>

                                <h3>No donation offers found</h3>

                                <p>
                                    <?php if ($search !== ''): ?>
                                        No results found for
                                        <strong><?= h($search) ?></strong>.
                                        Try a different reference, donor name or suburb.
                                    <?php else: ?>
                                        There are no donation offers matching this filter.
                                    <?php endif; ?>
                                </p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($donationOffers as $offer): ?>


                    <?php
                    $items = $offer->items ?? [];

                    $statuses = array_map(
                        fn($item) => $item->status,
                        $items
                    );

                    $total = count($statuses);

                    $submitted = count(array_filter(
                        $statuses,
                        fn($s) => $s === 'Submitted'
                    ));

                    $underReview = count(array_filter(
                        $statuses,
                        fn($s) => $s === 'Under review'
                    ));

                    $rejected = count(array_filter(
                        $statuses,
                        fn($s) => $s === 'Rejected'
                    ));

                    $accepted = count(array_filter(
                        $statuses,
                        fn($s) => in_array($s, [
                            'Accepted - awaiting arrival',
                            'Available',
                            'Allocated'
                        ], true)
                    ));

                    if ($total === 0) {
                        $offerStatus = 'No items';

                    } elseif ($submitted === $total) {
                        $offerStatus = 'Submitted';

                    } elseif ($submitted > 0 || $underReview > 0) {
                        // At least one item still needs a review decision
                        $offerStatus = 'In progress';

                    } elseif ($rejected === $total) {
                        $offerStatus = 'Rejected';

                    } elseif ($accepted === $total) {
                        // All items were accepted, regardless of arrival/allocation
                        $offerStatus = 'Accepted';

                    } elseif ($accepted > 0 && $rejected > 0) {
                        // All decisions made, but some accepted and some rejected
                        $offerStatus = 'Mixed outcome';

                    } else {
                        $offerStatus = 'In progress';
                    }
                    ?>

                    <tr class="rh-offer-row">

                        <td class="rh-reference">
                            RH-<?= h($offer->donation_offer_id) ?>
                        </td>

                        <td><?= h($offer->donor_name) ?></td>

                        <td><?= h($offer->pick_up_suburb) ?></td>

                        <td>
                            <?= $total ?>
                            <?= $total === 1 ? 'item' : 'items' ?>
                        </td>

                        <td>
                            <?= $offer->submission_date
                                ? h($offer->submission_date->format('d M Y'))
                                : '—' ?>
                        </td>

                        <td>
                                <span class="rh-offer-status">
                                    <?= h($offerStatus) ?>
                                </span>
                        </td>


                        <td>
                            <div class="rh-offer-actions">

                                <?= $this->Html->link(
                                    'View Details',
                                    [
                                        'controller' => 'DonationOffers',
                                        'action' => 'view',
                                        $offer->donation_offer_id,
                                    ],
                                    ['class' => 'rh-review-btn']
                                ) ?>


                                <?= $this->Html->link(
                                    '<i class="bi bi-pencil-square"></i> Edit',
                                    [
                                        'controller' => 'DonationOffers',
                                        'action' => 'edit',
                                        $offer->donation_offer_id
                                    ],
                                    [
                                        'class' => 'rh-index-edit-btn',
                                        'escape' => false
                                    ]
                                ) ?>


                                <button
                                    type="button"
                                    class="rh-expand-btn"
                                    data-target="offer-items-<?= (int)$offer->donation_offer_id ?>"
                                    aria-expanded="false"
                                    aria-controls="offer-items-<?= (int)$offer->donation_offer_id ?>"
                                >
                                    All items ▾
                                </button>

                            </div>
                        </td>


                    </tr>

                    <!-- Expandable items -->
                    <tr
                        id="offer-items-<?= (int)$offer->donation_offer_id ?>"
                        class="rh-expanded-row"
                        hidden
                    >
                        <td colspan="7">

                            <div class="rh-expanded-content">

                                <div class="rh-expanded-heading">
                                    Items in offer
                                    RH-<?= h($offer->donation_offer_id) ?>
                                </div>

                                <?php foreach ($items as $item): ?>

                                    <div class="rh-item-row">

                                        <div class="rh-item-info">
                                            <div class="rh-item-name">
                                                <?= h($item->item_type) ?>
                                            </div>

                                            <div class="rh-item-description">
                                                <?= h($item->description) ?>
                                            </div>

                                            <div class="rh-item-meta">
                                                Item #<?= h($item->item_id) ?>
                                                · <?= h($item->category) ?>
                                            </div>
                                        </div>

                                        <div class="rh-item-actions">
                                            <?php
                                            $displayStatus = match ($item->status) {
                                                'Submitted' => 'Submitted',
                                                'Under review' => 'Under review',
                                                'Rejected' => 'Rejected',
                                                'Accepted - awaiting arrival',
                                                'Allocated' => 'Accepted',
                                                'Available' => 'Available',
                                                default => 'Under review',
                                            };

                                            $statusClass = match ($displayStatus) {
                                                'Submitted' => 'status-submitted',
                                                'Under review' => 'status-review',
                                                'Accepted' => 'status-accepted',
                                                'Rejected' => 'status-rejected',
                                                'Available' => 'status-available',
                                            };
                                            ?>

                                            <span class="rh-item-status <?= h($statusClass) ?>">
                                                <?= h($displayStatus) ?>
                                            </span>

                                            <?= $this->Html->link(
                                                'View item',
                                                [
                                                    'controller' => 'Items',
                                                    'action' => 'view',
                                                    $item->item_id,
                                                    '?' => ['from' => 'donations']
                                                ],
                                                [
                                                    'class' => 'rh-review-btn'
                                                ]
                                            ) ?>

                                            <?= $this->Html->link(
                                                '<i class="bi bi-pencil-square"></i> Edit',
                                                [
                                                    'controller' => 'Items',
                                                    'action' => 'edit',
                                                    $item->item_id,
                                                    '?' => ['from' => 'donations']
                                                ],
                                                [
                                                    'class' => 'rh-index-edit-btn',
                                                    'escape' => false
                                                ]
                                            ) ?>

                                        </div>


                                    </div>

                                <?php endforeach; ?>

                                <?php if (!$items): ?>
                                    <p>No items found for this offer.</p>
                                <?php endif; ?>

                            </div>

                        </td>
                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <div class="rh-offer-pagination">
            <?= $this->Paginator->prev('Previous') ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('Next') ?>
            <p><?= $this->Paginator->counter() ?></p>
        </div>

<script>
    document.querySelectorAll('.rh-expand-btn').forEach(button => {
        button.addEventListener('click', () => {
            const target = document.getElementById(button.dataset.target);
            if (!target) return;

            const isOpen = !target.hidden;
            target.hidden = isOpen;

            button.setAttribute('aria-expanded', String(!isOpen));
            button.textContent = isOpen ? 'All items ▾' : 'Hide items ▴';
        });
    });
</script>
