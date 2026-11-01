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


    </section>

<?php endforeach; ?>
