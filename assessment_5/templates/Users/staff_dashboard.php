<?php
/**
 * @var \App\View\AppView $this
 * @var array $counts
 */

$this->assign('title', 'Staff Dashboard');
echo $this->Html->css('staff-dashboard');

$identity = $this->request->getAttribute('identity');
$firstName = $identity?->get('first_name') ?? 'Staff';

$hour = (int)date('G');
$greeting = $hour < 12
    ? 'Good morning'
    : ($hour < 17 ? 'Good afternoon' : 'Good evening');

$sections = [
    'Donation Items' => [
        [
            'label' => 'Submitted items',
            'key' => 'submittedItems',
            'icon' => 'bi-gift',
            'color' => 'orange',
            'status' => 'Submitted',
            'controller' => 'Items',
        ],
        [
            'label' => 'Under review',
            'key' => 'underReviewItems',
            'icon' => 'bi-clipboard-check',
            'color' => 'blue',
            'status' => 'Under review',
            'controller' => 'Items',
        ],
        [
            'label' => 'Awaiting arrival',
            'key' => 'awaitingArrivalItems',
            'icon' => 'bi-truck',
            'color' => 'green',
            'status' => 'Accepted - awaiting arrival',
            'controller' => 'Items',
        ],
        [
            'label' => 'Available items',
            'key' => 'availableItems',
            'icon' => 'bi-house-check',
            'color' => 'gold',
            'status' => 'Available',
            'controller' => 'Items',
        ],
        [
            'label' => 'Allocated items',
            'key' => 'allocatedItems',
            'icon' => 'bi-box-seam',
            'color' => 'green',
            'status' => 'Allocated',
            'controller' => 'Items',
        ],
    ],
    'Caseworker Requests' => [
        [
            'label' => 'Submitted requests',
            'key' => 'submittedRequests',
            'icon' => 'bi-clipboard',
            'color' => 'blue',
            'status' => 'Submitted',
            'controller' => 'Requests',
        ],
        [
            'label' => 'Partially allocated',
            'key' => 'partiallyAllocatedRequests',
            'icon' => 'bi-diagram-3',
            'color' => 'orange',
            'status' => 'Partially allocated',
            'controller' => 'Requests',
        ],
    ],
    'Allocations This Month' => [
        [
            'label' => 'Confirmed',
            'key' => 'confirmedAllocations',
            'icon' => 'bi-check-circle',
            'color' => 'green',
            'status' => null,
            'controller' => null,
        ],
        [
            'label' => 'Collected',
            'key' => 'collectedAllocations',
            'icon' => 'bi-bag-check',
            'color' => 'gold',
            'status' => null,
            'controller' => null,
        ],
        [
            'label' => 'Expired',
            'key' => 'expiredAllocations',
            'icon' => 'bi-clock-history',
            'color' => 'orange',
            'status' => null,
            'controller' => null,
        ],
    ],
];
?>

<?= $this->Html->css(
    'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'
) ?>

<div class="rh-dashboard">

    <!-- Sidebar -->
    <aside class="rh-sidebar">

        <div class="rh-brand">
            <div class="rh-brand-icon">
                <div class="rh-brand-icon">
                    <span aria-hidden="true">♧</span>
                </div>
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
                '<i class="bi bi-grid rh-nav-icon"></i> Overview',
                ['controller' => 'Users', 'action' => 'staffDashboard'],
                [
                    'escape' => false,
                    'class' => 'rh-nav-link active',
                ]
            ) ?>

            <?= $this->Html->link(
                '<i class="bi bi-gift rh-nav-icon"></i> Donation offers',
                ['controller' => 'DonationOffers', 'action' => 'index'],
                [
                    'escape' => false,
                    'class' => 'rh-nav-link',
                ]
            ) ?>

            <?= $this->Html->link(
                '<i class="bi bi-box-seam rh-nav-icon"></i> Furniture inventory',
                ['controller' => 'Items', 'action' => 'index'],
                [
                    'escape' => false,
                    'class' => 'rh-nav-link',
                ]
            ) ?>

            <?= $this->Html->link(
                '<i class="bi bi-clipboard rh-nav-icon"></i> Item requests',
                ['controller' => 'RequestItems', 'action' => 'view'],
                [
                    'escape' => false,
                    'class' => 'rh-nav-link',
                ]
            ) ?>

            <?= $this->Html->link(
                '<i class="bi bi-clipboard rh-nav-icon"></i> Allocations',
                ['controller' => 'Allocations', 'action' => 'view'],
                [
                    'escape' => false,
                    'class' => 'rh-nav-link',
                ]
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
                        <span class="rh-online-dot"></span>
                        ReHome Staff
                    </div>
                </div>

                <?= $this->Html->link(
                    '<i class="bi bi-box-arrow-right"></i>',
                    ['controller' => 'Users', 'action' => 'logout'],
                    [
                        'escape' => false,
                        'class' => 'rh-logout-btn',
                        'title' => 'Log out',
                        'aria-label' => 'Log out',
                    ]
                ) ?>

            </div>
        </div>
    </aside>

    <!-- Main dashboard -->
    <main class="rh-main">

        <div class="rh-date">
            <?= h(strtoupper(date('l, j F'))) ?>
        </div>

        <div class="rh-header">

            <div>
                <h1 class="rh-heading">
                    <?= h($greeting) ?>, <?= h($firstName) ?>
                </h1>

                <p class="rh-subtitle">
                    Here's what needs attention across ReHome today.
                </p>
            </div>

            <?= $this->Html->link(
                'Review new offers <i class="bi bi-arrow-up-right"></i>',
                [
                    'controller' => 'Items',
                    'action' => 'index',
                    '?' => ['status' => 'Submitted'],
                ],
                [
                    'escape' => false,
                    'class' => 'rh-action',
                ]
            ) ?>

        </div>

        <?php foreach ($sections as $section => $cards): ?>

        <section class="rh-section">

            <h2 class="rh-section-title">
                <?= h($section) ?>
            </h2>

            <div class="rh-stats">

                <?php foreach ($cards as $card): ?>

                <?php
                $url = $card['controller'] !== null
                    ? [
                        'controller' => $card['controller'],
                        'action' => 'index',
                        '?' => ['status' => $card['status']],
                    ]
                    : null;
                ?>

                <?php if ($url !== null): ?>
                <a href="<?= h($this->Url->build($url)) ?>"
                   class="rh-stat-card">
                    <?php else: ?>
                    <div class="rh-stat-card">
                        <?php endif; ?>

                        <div class="rh-stat-icon rh-icon-<?= h($card['color']) ?>">
                            <i class="bi <?= h($card['icon']) ?>"></i>
                        </div>

                        <div>
                            <div class="rh-stat-label">
                                <?= h($card['label']) ?>
                            </div>

                            <div class="rh-stat-number">
                                <?= $counts[$card['key']] === null
                                    ? '—'
                                    : (int)$counts[$card['key']] ?>
                            </div>
                        </div>

                        <?php if ($url !== null): ?>
                </a>
                <?php else: ?>
            </div>
            <?php endif; ?>

            <?php endforeach; ?>

</div>

    </section>

<?php endforeach; ?>

</main>

</div>
