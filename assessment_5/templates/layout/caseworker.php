
<?php
/**
 * Shared ReHome caseworker layout
 *
 * @var \App\View\AppView $this
 */

$identity = $this->getRequest()->getAttribute('identity');

$firstName = (string)($identity?->get('first_name') ?? 'Caseworker');
$lastName = (string)($identity?->get('last_name') ?? '');

$fullName = trim($firstName . ' ' . $lastName);

$initials = strtoupper(
    substr($firstName, 0, 1) . substr($lastName, 0, 1)
);

$controller = $this->getRequest()->getParam('controller');
$action = $this->getRequest()->getParam('action');

// Caseworker navigation
$navItems = [
    [
        'label' => 'Browse furniture',
        'icon' => 'bi-house-door',
        'controller' => 'Users',
        'action' => 'caseworkerDashboard',
        'active' => $controller === 'Users'
            && $action === 'caseworkerDashboard',
    ],
    [
        'label' => 'My requests',
        'icon' => 'bi-clipboard-check',
        'controller' => 'Requests',
        'action' => 'index',
        'active' => $controller === 'Requests',
    ],
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?= $this->Html->charset() ?>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= h($this->fetch('title') ?: 'ReHome Caseworker') ?> | ReHome
    </title>

    <?= $this->Html->meta('icon') ?>

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <!-- Shared dashboard styles -->
    <?= $this->Html->css('staff-dashboard') ?>

    <!-- Page-specific styles -->
    <?= $this->fetch('css') ?>

</head>

<body class="rh-staff-body">

<div class="rh-dashboard">

    <!-- Sidebar -->
    <aside class="rh-sidebar">

        <!-- ReHome branding -->
        <div class="rh-brand">

            <div class="rh-brand-icon">
                <span aria-hidden="true">♧</span>
            </div>

            <div>
                <div class="rh-brand-name">
                    ReHome
                </div>

                <div class="rh-brand-subtitle">
                    FURNITURE COLLECTIVE
                </div>
            </div>

        </div>

        <!-- Caseworker navigation -->
        <nav class="rh-nav" aria-label="Caseworker navigation">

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

        <!-- Caseworker profile -->
        <div class="rh-sidebar-bottom">

            <div class="rh-profile-card">

                <!-- Profile initials -->
                <div class="rh-profile-avatar">
                    <?= h($initials ?: 'C') ?>
                </div>

                <!-- Profile information -->
                <div class="rh-profile-info">

                    <div class="rh-profile-name">
                        <?= h($fullName) ?>
                    </div>

                    <div class="rh-profile-role">
                        ReHome Caseworker
                    </div>

                </div>

                <!-- Logout button -->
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

    <!-- Main page content -->
    <main class="rh-main">

        <?= $this->Flash->render() ?>

        <?= $this->fetch('content') ?>

    </main>

</div>

<!-- Page-specific JavaScript -->
<?= $this->fetch('script') ?>

</body>
</html>
