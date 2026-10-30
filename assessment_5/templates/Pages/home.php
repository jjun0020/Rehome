<?php

$this->disableAutoLayout();

$homeUrl = $this->Url->build('/');
$donateUrl = $this->Url->build([
    'controller' => 'DonationOffers',
    'action' => 'add',
]);
$loginUrl = $this->Url->build('/users/login');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ReHome | Furniture with purpose</title>
    <?= $this->Html->css('style') ?>
</head>

<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= h($homeUrl) ?>" aria-label="ReHome home">
            <span class="brand-mark" aria-hidden="true">♧</span>

            <span>
                <span class="brand-name">ReHome</span>
                <span class="brand-description">Furniture Collective</span>
            </span>
        </a>

        <nav class="navigation" aria-label="Main navigation">
            <a class="active" href="<?= h($homeUrl) ?>" aria-current="page">
                Home
            </a>
            <a href="<?= h($donateUrl) ?>">Donate furniture</a>
            <a href="<?= h($loginUrl) ?>">Login</a>
        </nav>
    </div>
</header>

<main>
    <section class="hero" aria-labelledby="hero-title">
        <div class="container hero-grid">
            <div>
                <p class="eyebrow">Furniture with purpose</p>

                <h1 id="hero-title">
                    Good furniture.<br>
                    New beginnings.
                </h1>

                <p class="hero-description">
                    We collect quality pre-loved furniture and connect
                    it with people rebuilding their homes through
                    trusted community partners.
                </p>

                <a class="button" href="<?= h($donateUrl) ?>">
                    Offer furniture <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="hero-visual">
                <?= $this->Html->image(
                    'https://images.unsplash.com/photo-1693578616322-c8abe6c7393d?auto=format&fit=crop&w=900&q=82',
                    [
                        'class' => 'hero-image',
                        'alt' => 'A welcoming living room with a sofa and coffee table',
                        'fetchpriority' => 'high',
                    ]
                ) ?>

                <div class="impact-badge">
                    <span class="badge-icon" aria-hidden="true">⌂</span>
                    <div>
                        <strong>126 homes furnished</strong>
                        <small>Together, this year</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Replace these sample impact figures with verified numbers. -->
    <section class="impact-strip" aria-label="Our community impact">
        <div class="container impact-grid">
            <div class="stat">
                <strong>480+</strong>
                <span>Items rehomed</span>
            </div>

            <div class="stat">
                <strong>12.4t</strong>
                <span>Diverted from landfill</span>
            </div>

            <div class="stat">
                <strong>18</strong>
                <span>Community partners</span>
            </div>

            <p class="impact-message">
                One practical act can make a room feel
                safe, settled and truly theirs.
            </p>
        </div>
    </section>

    <section class="how-it-works" aria-labelledby="how-title">
        <div class="container">
            <p class="eyebrow">How ReHome works</p>

            <h2 class="section-title" id="how-title">
                From one home to another,<br>with care.
            </h2>

            <div class="steps">
                <article class="step">
                    <div class="step-top">
                        <span class="step-icon" aria-hidden="true">♡</span>
                        <span class="step-number" aria-hidden="true">01</span>
                    </div>

                    <h3>You offer</h3>
                    <p>
                        Share a photo and a few details about
                        quality furniture you no longer need.
                    </p>
                </article>

                <article class="step">
                    <div class="step-top">
                        <span class="step-icon" aria-hidden="true">↔</span>
                        <span class="step-number" aria-hidden="true">02</span>
                    </div>

                    <h3>We coordinate</h3>
                    <p>
                        Our team reviews the item and arranges
                        a safe collection or drop-off.
                    </p>
                </article>

                <article class="step">
                    <div class="step-top">
                        <span class="step-icon" aria-hidden="true">♧</span>
                        <span class="step-number" aria-hidden="true">03</span>
                    </div>

                    <h3>A home grows</h3>
                    <p>
                        A trusted caseworker matches it with
                        a household that needs it most.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <div class="container">
        <section class="donation-banner" aria-labelledby="donation-title">
            <div>
                <p class="eyebrow">Ready to make room?</p>
                <h2 id="donation-title">
                    Your furniture can start a new chapter today.
                </h2>
            </div>

            <a class="button button-light" href="<?= h($donateUrl) ?>">
                Donate an item <span aria-hidden="true">→</span>
            </a>
        </section>
    </div>
</main>

<footer class="site-footer">
    <div class="container">
        &copy; <?= date('Y') ?> ReHome Furniture Collective
    </div>
</footer>
</body>
</html>
