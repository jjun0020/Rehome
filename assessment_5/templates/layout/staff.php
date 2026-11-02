
<?php
/**
 * Shared ReHome Staff Layout
 *
 * @var \App\View\AppView $this
 */

$identity = $this->getRequest()->getAttribute('identity');

$firstName = (string)($identity?->get('first_name') ?? 'Staff');
$lastName = (string)($identity?->get('last_name') ?? '');

$fullName = trim($firstName . ' ' . $lastName);

$initials = strtoupper(
    substr($firstName, 0, 1) .
    substr($lastName, 0, 1)
);

// Current controller and navigation origin
$controller = $this->getRequest()->getParam('controller');
$action = $this->getRequest()->getParam('action');
$from = $this->getRequest()->getQuery('from', 'items');

// Highlight Donation Offers when viewing an item
// opened from Donation Offers.
$isDonationActive =
    $controller === 'DonationOffers' ||
    ($controller === 'Items' && $from === 'donations');

// Highlight Furniture Inventory when viewing an item
// opened from Furniture Inventory.
$isInventoryActive =
    $controller === 'Items' && $from !== 'donations';

$navItems = [
    [
        'label' => 'Overview',
        'icon' => 'bi-grid-1x2',
        'controller' => 'Users',
        'action' => 'staffDashboard',
        'active' => $controller === 'Users'
            && $action === 'staffDashboard',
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
        'icon' => 'bi-box-arrow-in-right',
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
                $action,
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

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        <?= h($this->fetch('title') ?: 'ReHome Staff') ?> | ReHome
    </title>

    <?= $this->Html->meta('icon') ?>

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <!-- Shared dashboard CSS -->
    <?= $this->Html->css('staff-dashboard') ?>

    <!-- Page-specific CSS -->
    <?= $this->fetch('css') ?>

    <!-- Responsive CSS -->
    <?= $this->Html->css('responsive') ?>

    <!-- Staff mobile navigation -->
    <?= $this->Html->css('staff-mobile') ?>
</head>

<body class="rh-staff-body">

<!-- Mobile header -->
<header class="rh-mobile-header">

    <!-- Menu button -->
    <button
        type="button"
        class="rh-mobile-menu-btn"
        id="rhMenuOpen"
        aria-label="Open navigation menu"
        aria-controls="rhStaffSidebar"
        aria-expanded="false"
    >
        <i class="bi bi-list" aria-hidden="true"></i>
    </button>

    <!-- ReHome branding -->
    <div class="rh-mobile-brand">
        <span class="rh-mobile-brand-icon" aria-hidden="true">♧</span>
        <span>ReHome</span>
    </div>

    <!-- Mobile logout -->
    <?= $this->Html->link(
        '<i class="bi bi-box-arrow-right" aria-hidden="true"></i>',
        [
            'controller' => 'Users',
            'action' => 'logout',
        ],
        [
            'escape' => false,
            'class' => 'rh-mobile-logout-btn',
            'title' => 'Log out',
            'aria-label' => 'Log out',
            'confirm' => 'Are you sure you want to log out?',
        ]
    ) ?>

</header>

<!-- Mobile background overlay -->
<div
    class="rh-sidebar-overlay"
    id="rhSidebarOverlay"
    aria-hidden="true"
></div>

<div class="rh-dashboard">

    <!-- Shared sidebar -->
    <aside
        class="rh-sidebar"
        id="rhStaffSidebar"
        aria-label="Staff sidebar"
    >

        <!-- Mobile close button -->
        <button
            type="button"
            class="rh-sidebar-close"
            id="rhMenuClose"
            aria-label="Close navigation menu"
        >
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>

        <!-- ReHome branding -->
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

        <!-- Staff navigation -->
        <nav class="rh-nav" aria-label="Staff navigation">

            <?php foreach ($navItems as $nav): ?>

                <?= $this->Html->link(
                    '<i class="bi ' . h($nav['icon']) .
                    '" aria-hidden="true"></i>' .
                    '<span>' . h($nav['label']) . '</span>',
                    [
                        'controller' => $nav['controller'],
                        'action' => $nav['action'],
                    ],
                    [
                        'escape' => false,
                        'class' => 'rh-nav-link' .
                            ($nav['active'] ? ' active' : ''),
                        'aria-current' => $nav['active']
                            ? 'page'
                            : null,
                    ]
                ) ?>

            <?php endforeach; ?>

        </nav>

        <!-- Staff profile -->
        <div class="rh-sidebar-bottom">

            <div class="rh-profile-card">

                <!-- Profile initials -->
                <div class="rh-profile-avatar" aria-hidden="true">
                    <?= h($initials ?: 'S') ?>
                </div>

                <!-- Profile information -->
                <div class="rh-profile-info">

                    <div class="rh-profile-name">
                        <?= h($fullName) ?>
                    </div>

                    <div class="rh-profile-role">
                        ReHome Staff
                    </div>

                </div>

                <!-- Desktop logout -->
                <?= $this->Html->link(
                    '<i class="bi bi-box-arrow-right" aria-hidden="true"></i>',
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

    <!-- Main page content -->
    <main class="rh-main" id="rhMainContent">

        <?= $this->Flash->render() ?>

        <?= $this->fetch('content') ?>

    </main>

</div>

<!-- Page-specific JavaScript -->
<?= $this->fetch('script') ?>

<!-- Responsive navigation JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const openBtn = document.getElementById('rhMenuOpen');
        const closeBtn = document.getElementById('rhMenuClose');
        const sidebar = document.getElementById('rhStaffSidebar');
        const overlay = document.getElementById('rhSidebarOverlay');
        const main = document.getElementById('rhMainContent');

        const mobileQuery = window.matchMedia('(max-width: 1024px)');

        if (!openBtn || !closeBtn || !sidebar || !overlay) {
            return;
        }

        let lastFocusedElement = null;

        function isOpen() {
            return sidebar.classList.contains('rh-sidebar-open');
        }

        function updateAccessibility() {
            const mobile = mobileQuery.matches;
            const open = isOpen();

            sidebar.inert = mobile && !open;
            openBtn.setAttribute('aria-expanded', String(open));

            if (main) {
                main.inert = mobile && open;
            }
        }

        function openMenu() {
            if (!mobileQuery.matches) return;

            lastFocusedElement = document.activeElement;

            sidebar.classList.add('rh-sidebar-open');
            overlay.classList.add('rh-overlay-visible');
            document.body.classList.add('rh-menu-open');

            updateAccessibility();
            closeBtn.focus();
        }

        function closeMenu(restoreFocus = true) {
            sidebar.classList.remove('rh-sidebar-open');
            overlay.classList.remove('rh-overlay-visible');
            document.body.classList.remove('rh-menu-open');

            updateAccessibility();

            if (
                restoreFocus &&
                mobileQuery.matches &&
                lastFocusedElement
            ) {
                lastFocusedElement.focus();
            }
        }

        openBtn.addEventListener('click', openMenu);

        closeBtn.addEventListener('click', function () {
            closeMenu();
        });

        overlay.addEventListener('click', function () {
            closeMenu();
        });

        document.addEventListener('keydown', function (event) {
            if (!isOpen()) return;

            if (event.key === 'Escape') {
                event.preventDefault();
                closeMenu();
                return;
            }

            if (event.key !== 'Tab') return;

            const focusable = Array.from(
                sidebar.querySelectorAll(
                    'a[href], button:not([disabled]), ' +
                    '[tabindex]:not([tabindex="-1"])'
                )
            ).filter(element => element.getClientRects().length > 0);

            if (!focusable.length) return;

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (
                event.shiftKey &&
                document.activeElement === first
            ) {
                event.preventDefault();
                last.focus();
            } else if (
                !event.shiftKey &&
                document.activeElement === last
            ) {
                event.preventDefault();
                first.focus();
            }
        });

        // Close menu after selecting a navigation link
        sidebar.querySelectorAll('a[href]').forEach(function (link) {
            link.addEventListener('click', function () {
                if (mobileQuery.matches) {
                    closeMenu(false);
                }
            });
        });

        // Reset when switching between mobile and desktop
        mobileQuery.addEventListener('change', function () {
            closeMenu(false);
        });

        updateAccessibility();
    });
</script>

</body>
</html>
