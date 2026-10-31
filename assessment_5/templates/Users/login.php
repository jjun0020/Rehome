<?php
/** @var \App\View\AppView $this */
$this->disableAutoLayout();
$errors = $errors ?? [];
$email = $email ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in | ReHome Furniture Collective</title>
    <?= $this->Html->css('login') ?>
</head>

<body>
<header class="site-header">
    <a class="brand" href="<?= h($this->Url->build('/')) ?>">
        <span class="brand-mark" aria-hidden="true">♧</span>
        <span>
            <strong>ReHome</strong>
            <small>Furniture Collective</small>
        </span>
    </a>

    <nav class="site-nav" aria-label="Main navigation">
        <?= $this->Html->link('Home', '/') ?>

        <?= $this->Html->link('Donate furniture', [
            'controller' => 'DonationOffers',
            'action' => 'add',
        ]) ?>

        <?= $this->Html->link('Login', [
            'controller' => 'Users',
            'action' => 'login',
        ], [
            'class' => 'active',
            'aria-current' => 'page',
        ]) ?>
    </nav>
</header>

<main class="login-layout">
    <aside class="login-story" aria-labelledby="story-heading">
        <p class="eyebrow">ReHome Furniture Collective</p>

        <h2 id="story-heading">
            A second home for furniture.<br>
            A fresh start for someone.
        </h2>

        <p>
            Working together to help people create comfortable homes
            through the reuse of good furniture and appliances.
        </p>
    </aside>

    <section class="login-panel" aria-labelledby="login-heading">
        <div class="login-card">
            <?= $this->Flash->render() ?>

            <p class="eyebrow">Staff &amp; caseworker access</p>
            <h1 id="login-heading">Welcome back.</h1>

            <p class="intro">
                Log in with your ReHome account to continue.
            </p>

            <?= $this->Form->create(null, ['novalidate' => true]) ?>

            <?= $this->Form->control('email', [
                'type' => 'email',
                'label' => 'Email address',
                'required' => true,
                'autocomplete' => 'username',
                'placeholder' => 'Enter your email address',
                'value' => $email ?? '',
                'error' => false,
                'aria-invalid' => isset($errors['email']) ? 'true' : 'false',
                'aria-describedby' => isset($errors['email']) ? 'email-error' : null,
            ]) ?>

            <?php if (isset($errors['email'])): ?>
                <p class="field-error" id="email-error">
                    <?= h($errors['email']) ?>
                </p>
            <?php endif; ?>

            <?= $this->Form->control('password', [
                'type' => 'password',
                'label' => 'Password',
                'required' => true,
                'autocomplete' => 'current-password',
                'placeholder' => 'Enter your password',
                'value' => '',
                'error' => false,
                'aria-invalid' => isset($errors['password']) ? 'true' : 'false',
                'aria-describedby' => isset($errors['password'])
                    ? 'password-error'
                    : null,
            ]) ?>

            <?php if (isset($errors['password'])): ?>
                <p class="field-error" id="password-error">
                    <?= h($errors['password']) ?>
                </p>
            <?php endif; ?>

            <?= $this->Form->button(__('Log in'), [
                'class' => 'login-button',
                'type' => 'submit',
            ]) ?>

            <?= $this->Form->end() ?>

            <p class="donor-note">
                Looking to donate? You don’t need an account.
                <?= $this->Html->link('Make a donation offer', [
                    'controller' => 'DonationOffers',
                    'action' => 'add',
                ]) ?>
            </p>
        </div>
    </section>
</main>
</body>
</html>
