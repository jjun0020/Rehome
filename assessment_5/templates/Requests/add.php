
<?php
/**
 * ReHome Caseworker - New Request
 *
 * @var \App\View\AppView $this
 */

$this->assign('title', 'New item request');
$this->Html->css('caseworker-request', ['block' => true]);

$cartItems = $cartItems ?? [];
?>

<div class="rh-request-page">

    <!-- Back to cart -->
    <div class="rh-request-back">
        <?= $this->Html->link(
            '<i class="bi bi-arrow-left"></i> Back to cart',
            ['controller' => 'CartItems', 'action' => 'view'],
            [
                'escape' => false,
                'class' => 'rh-request-back-link'
            ]
        ) ?>
    </div>

    <!-- Page heading -->
    <header class="rh-request-header">
        <p class="rh-request-eyebrow">NEW ITEM REQUEST</p>

        <h1>Request these items</h1>

        <p>
            Share enough context for our team to make
            a safe and fair allocation.
        </p>
    </header>

    <div class="rh-request-layout">

        <!-- LEFT: Selected items -->
        <section class="rh-request-items-card">

            <div class="rh-request-section-heading">
                <div>
                    <p class="rh-request-small-label">YOUR SELECTION</p>
                    <h2>Items in this request</h2>
                </div>

                <span class="rh-request-item-count">
                    <?= count($cartItems) ?>
                    <?= count($cartItems) === 1 ? 'item' : 'items' ?>
                </span>
            </div>

            <?php if (empty($cartItems)): ?>

                <div class="rh-request-empty">
                    <i class="bi bi-box-seam"></i>
                    <p>No items selected yet.</p>
                </div>

            <?php else: ?>

                <div class="rh-request-items-list">

                    <?php foreach ($cartItems as $row): ?>

                        <?php
                        $item = $row->item;
                        $isAvailable = $item->status === 'Available';

                        $itemTitle = !empty($item->item_name)
                            ? $item->item_name
                            : ucwords(str_replace(
                                '_',
                                ' ',
                                (string)$item->item_type
                            ));
                        ?>

                        <article class="rh-request-item">

                            <div class="rh-request-item-image">

                                <?php if (!empty($item->image)): ?>

                                    <?= $this->Html->image(
                                        [
                                            'controller' => 'Items',
                                            'action' => 'image',
                                            $item->item_id
                                        ],
                                        [
                                            'alt' => $itemTitle,
                                            'loading' => 'lazy'
                                        ]
                                    ) ?>

                                <?php else: ?>

                                    <div class="rh-request-image-placeholder">
                                        <i class="bi bi-house-heart"></i>
                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="rh-request-item-info">

                                <span class="rh-request-item-reference">
                                    RH-<?= str_pad(
                                        (string)$item->item_id,
                                        4,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>
                                </span>

                                <h3><?= h($itemTitle) ?></h3>

                                <p class="rh-request-item-category">
                                    <?= h($item->category) ?>
                                    ·
                                    <?= h($item->item_type) ?>
                                </p>

                                <span class="rh-request-status <?= $isAvailable
                                    ? 'is-available'
                                    : 'is-unavailable' ?>">

                                    <i class="bi <?= $isAvailable
                                        ? 'bi-check-circle-fill'
                                        : 'bi-exclamation-circle-fill' ?>"></i>

                                    <?= $isAvailable
                                        ? 'Available'
                                        : 'No longer available' ?>
                                </span>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <div class="rh-request-items-footer">
                <i class="bi bi-info-circle"></i>
                <span>
                    Your request will be reviewed by ReHome staff.
                    Submitting a request does not guarantee allocation.
                </span>
            </div>

        </section>

        <!-- RIGHT: Request details -->
        <section class="rh-request-form-card">

            <div class="rh-request-section-heading">
                <div>
                    <p class="rh-request-small-label">REQUEST DETAILS</p>
                    <h2>Household information</h2>
                </div>
            </div>

            <p class="rh-request-form-intro">
                Tell us about the household's needs so our team
                can assess the request.
            </p>

            <?= $this->Form->create($request, [
                'class' => 'rh-request-form',
                'novalidate' => true
            ]) ?>

            <div class="rh-request-form-grid">

                <div class="rh-request-field">

                    <?= $this->Form->control(
                        'client_household_suburb',
                        [
                            'label' => 'Client household suburb',
                            'placeholder' => 'e.g. Preston',
                            'required' => true
                        ]
                    ) ?>

                </div>

                <div class="rh-request-field">

                    <?= $this->Form->control(
                        'priority',
                        [
                            'type' => 'select',
                            'label' => 'Priority',
                            'options' => [
                                'Low' => 'Low',
                                'Normal' => 'Normal',
                                'High' => 'High'
                            ],
                            'empty' => 'Select priority',
                            'required' => true
                        ]
                    ) ?>

                </div>

                <div class="rh-request-field rh-request-full">

                    <?= $this->Form->control(
                        'relevant_circumstances',
                        [
                            'type' => 'textarea',
                            'label' => 'Relevant circumstances',
                            'placeholder' =>
                                'Briefly explain the household needs and priority context',
                            'rows' => 5
                        ]
                    ) ?>

                </div>

                <div class="rh-request-field rh-request-full">

                    <?= $this->Form->control(
                        'transport_constraints',
                        [
                            'type' => 'textarea',
                            'label' => 'Pickup or delivery constraints',
                            'placeholder' =>
                                'Access, timing, transport or delivery considerations',
                            'rows' => 4,
                            'required' => true
                        ]
                    ) ?>

                </div>

            </div>

            <div class="rh-request-form-footer">

                <p>
                    <i class="bi bi-shield-check"></i>
                    ReHome staff will review your request
                    before any items are allocated.
                </p>

                <?= $this->Form->button(
                    '<i class="bi bi-send"></i> Submit request',
                    [
                        'name' => 'action',
                        'value' => 'submit',
                        'type' => 'submit',
                        'class' => 'rh-request-submit',
                        'escapeTitle' => false,
                        'disabled' => empty($cartItems)
                    ]
                ) ?>

            </div>

            <?= $this->Form->end() ?>

        </section>

    </div>

</div>
