
<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\DonationOffer> $donationOffers
 */

$this->assign('title', 'Donation Offers');

echo $this->Html->css('staff-dashboard');
echo $this->Html->css('donation-offers');

$identity = $this->request->getAttribute('identity');
$firstName = (string)($identity?->get('first_name') ?? 'Staff');

$filters = [
    'all' => 'All offers',
    'new' => 'New',
    'review' => 'Under review',
    'accepted' => 'Accepted',
];
?>

<div class="rh-dashboard">

    <aside class="rh-sidebar">

        <div class="rh-brand">
            <div class="rh-brand-icon">
                <span aria-hidden="true">♧</span>
            </div>

            <div>
                <div class="rh-brand-name">ReHome</div>
                <div class="rh-brand-subtitle">
                    FURNITURE COLLECTIVE
                </div>
            </div>
        </div>

        <nav class="rh-nav">

            <?= $this->Html->link(
                'Overview',
                ['controller' => 'Users', 'action' => 'staffDashboard'],
                ['class' => 'rh-nav-link']
            ) ?>

            <?= $this->Html->link(
                'Donation offers',
                ['controller' => 'DonationOffers', 'action' => 'index'],
                ['class' => 'rh-nav-link active']
            ) ?>

            <?= $this->Html->link(
                'Furniture inventory',
                ['controller' => 'Items', 'action' => 'index'],
                ['class' => 'rh-nav-link']
            ) ?>

            <?= $this->Html->link(
                'Item requests',
                ['controller' => 'Requests', 'action' => 'index'],
                ['class' => 'rh-nav-link']
            ) ?>

        </nav>

        <div class="rh-sidebar-bottom">
            <div class="rh-profile-card">
                <div class="rh-profile-avatar">
                    <?= h(strtoupper(substr($firstName, 0, 1))) ?>
                </div>

                <div class="rh-profile-info">
                    <div class="rh-profile-name">
                        <?= h($firstName) ?>
                    </div>
                    <div class="rh-profile-role">
                        ReHome Staff
                    </div>
                </div>

                <?= $this->Html->link(
                    'Log out',
                    ['controller' => 'Users', 'action' => 'logout'],
                    ['class' => 'rh-logout-btn']
                ) ?>
            </div>
        </div>

    </aside>

    <main class="rh-main">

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

                <?php foreach ($donationOffers as $offer): ?>

                    <?php
                    $items = $offer->items ?? [];
                    $statuses = array_map(
                        fn($item) => $item->status,
                        $items
                    );

                    $total = count($items);
                    $submitted = count(array_filter(
                        $statuses,
                        fn($s) => $s === 'Submitted'
                    ));
                    $rejected = count(array_filter(
                        $statuses,
                        fn($s) => $s === 'Rejected'
                    ));

                    if ($total === 0) {
                        $offerStatus = 'No items';
                    } elseif ($submitted === $total) {
                        $offerStatus = 'Submitted';
                    } elseif ($rejected === $total) {
                        $offerStatus = 'Rejected';
                    } else {
                        $offerStatus = 'Mixed / In progress';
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
                            <button
                                type="button"
                                class="rh-expand-btn"
                                data-target="offer-items-<?= (int)$offer->donation_offer_id ?>"
                                aria-expanded="false"
                                aria-controls="offer-items-<?= (int)$offer->donation_offer_id ?>"
                            >
                                View items ▾
                            </button>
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

                                            <span class="rh-item-status">
                                                <?= h($item->status) ?>
                                            </span>

                                            <?php if (in_array(
                                                $item->status,
                                                ['Submitted', 'Under review'],
                                                true
                                            )): ?>

                                                <?= $this->Html->link(
                                                    'Accept',
                                                    [
                                                        'controller' => 'Items',
                                                        'action' => 'review',
                                                        $item->item_id,
                                                        '?' => ['decision' => 'accept'],
                                                    ],
                                                    ['class' => 'rh-accept-btn']
                                                ) ?>

                                                <?= $this->Html->link(
                                                    'Reject',
                                                    [
                                                        'controller' => 'Items',
                                                        'action' => 'review',
                                                        $item->item_id,
                                                        '?' => ['decision' => 'reject'],
                                                    ],
                                                    ['class' => 'rh-reject-btn']
                                                ) ?>

                                                <?= $this->Html->link(
                                                    'Review',
                                                    [
                                                        'controller' => 'Items',
                                                        'action' => 'review',
                                                        $item->item_id,
                                                    ],
                                                    ['class' => 'rh-review-btn']
                                                ) ?>

                                            <?php else: ?>

                                                <?= $this->Html->link(
                                                    'View details',
                                                    [
                                                        'controller' => 'Items',
                                                        'action' => 'view',
                                                        $item->item_id,
                                                    ],
                                                    ['class' => 'rh-review-btn']
                                                ) ?>

                                            <?php endif; ?>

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

    </main>
</div>

<script>
    document.querySelectorAll('.rh-expand-btn').forEach(button => {
        button.addEventListener('click', () => {
            const target = document.getElementById(button.dataset.target);
            if (!target) return;

            const isOpen = !target.hidden;
            target.hidden = isOpen;

            button.setAttribute('aria-expanded', String(!isOpen));
            button.textContent = isOpen ? 'View items ▾' : 'Hide items ▴';
        });
    });
</script>
