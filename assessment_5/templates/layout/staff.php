
<?php
/**
 * Shared ReHome staff layout
 *
 * @var \App\View\AppView $this
 */

$identity = $this->getRequest()->getAttribute('identity');

$firstName = (string)($identity?->get('first_name') ?? 'Staff');
$lastName = (string)($identity?->get('last_name') ?? '');

$fullName = trim($firstName . ' ' . $lastName);
$initials = strtoupper(
    substr($firstName, 0, 1) . substr($lastName, 0, 1)
);

// Current controller and navigation origin
$controller = $this->getRequest()->getParam('controller');
$from = $this->getRequest()->getQuery('from', 'items');

// Highlight Donation Offers when viewing/editing an item
// that was opened from Donation Offers.
$isDonationActive =
    $controller === 'DonationOffers' ||
    ($controller === 'Items' && $from === 'donations');

// Highlight Furniture Inventory when viewing/editing an item
// that was opened from Furniture Inventory.
$isInventoryActive =
    $controller === 'Items' && $from !== 'donations';

$navItems = [
    [
        'label' => 'Overview',
        'icon' => 'bi-grid-1x2',
        'controller' => 'Users',
        'action' => 'staffDashboard',
        'active' => $controller === 'Users'
            && $this->getRequest()->getParam('action') === 'staffDashboard',
    ],
    [
        'label' => 'Donation offers',
        'icon' => 'bi-box-seam',
        'controller' => 'DonationOffers',
        'action' => 'index',
        'active' => $isDonationActive,
    ],
    [
        'label' => 'Furniture inventory',
        'icon' => 'bi-house-door',
        'controller' => 'Items',
        'action' => 'index',
        'active' => $isInventoryActive,
    ],
    [
        'label' => 'Item requests',
        'icon' => 'bi-clipboard-check',
        'controller' => 'RequestItems',
        'action' => 'view',
        'active' => $controller === 'RequestItems',
    ],
    [
        'label' => 'Allocations',
        'icon' => 'bi-clipboard-check',
        'controller' => 'Allocations',
        'action' => 'index',
        'active' => $controller === 'Allocations',
    ],
    [
        'label' => 'Caseworkers',
        'icon' => 'bi-person-badge',
        'controller' => 'Users',
        'action' => 'caseworkers',
        'active' => $controller === 'Users'
            && in_array(
                $this->getRequest()->getParam('action'),
                ['caseworkers', 'viewCaseworker'],
                true
            ),
    ],
    [
        'label' => 'Partner agencies',
        'icon' => 'bi-buildings',
        'controller' => 'PartnerAgencies',
        'action' => 'index',
        'active' => $controller === 'PartnerAgencies',
    ],

];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= h($this->fetch('title') ?: 'ReHome Staff') ?> | ReHome
    </title>

    <?= $this->Html->meta('icon') ?>

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <!-- Shared staff styles -->
    <?= $this->Html->css('staff-dashboard') ?>

    <!-- Page-specific styles -->
    <?= $this->fetch('css') ?>
</head>

<body class="rh-staff-body">

<div class="rh-dashboard">

    <!-- Shared sidebar -->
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

        <nav class="rh-nav" aria-label="Staff navigation">

            <?php foreach ($navItems as $nav): ?>

                <?= $this->Html->link(
                    '<i class="bi ' . h($nav['icon']) . '"></i>' .
                    '<span>' . h($nav['label']) . '</span>',
                    [
                        'controller' => $nav['controller'],
                        'action' => $nav['action'],
                    ],
                    [
                        'escape' => false,
                        'class' => 'rh-nav-link' .
                            ($nav['active'] ? ' active' : ''),
                    ]
                ) ?>

            <?php endforeach; ?>

        </nav>

        <!-- Staff profile -->
        <div class="rh-sidebar-bottom">

            <div class="rh-profile-card">

                <div class="rh-profile-avatar">
                    <?= h($initials ?: 'S') ?>
                </div>

                <div class="rh-profile-info">
                    <div class="rh-profile-name">
                        <?= h($fullName) ?>
                    </div>

                    <div class="rh-profile-role">
                        ReHome Staff
                    </div>
                </div>

                <?= $this->Html->link(
                    '<i class="bi bi-box-arrow-right"></i>',
                    [
                        'controller' => 'Users',
                        'action' => 'logout',
                    ],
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

    <!-- Page content -->
    <main class="rh-main">

        <?= $this->Flash->render() ?>

        <?= $this->fetch('content') ?>

    </main>

</div>

<?= $this->fetch('script') ?>

</body>
</html>
