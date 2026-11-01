
<?php
/**
 * ReHome Caseworker Cart
 *
 * @var \App\View\AppView $this
 */

$this->assign('title', 'Your cart');
$this->Html->css('caseworker-cart', ['block' => true]);

$cartItems = $cartItems ?? [];
$cartCount = count($cartItems);

$hasUnavailableItems = false;

foreach ($cartItems as $row) {
    if ($row->item->status !== 'Available') {
        $hasUnavailableItems = true;
        break;
    }
}
?>

<div class="rh-cart-page">

    <!-- Page header -->
    <div class="rh-cart-header">

        <div>
            <p class="rh-cart-eyebrow">
                REHOME FURNITURE COLLECTIVE
            </p>

            <h1>
                <i class="bi bi-cart3"></i>
                Your cart
            </h1>

            <p class="rh-cart-subtitle">
                Review your selected furniture and appliances
                before submitting a request.
            </p>
        </div>

        <div class="rh-cart-header-icon">
            <i class="bi bi-bag-heart"></i>
        </div>

    </div>

    <!-- Cart summary -->
    <div class="rh-cart-summary">

        <div class="rh-cart-summary-icon">
            <i class="bi bi-box-seam"></i>
        </div>

        <div>
            <h2>
                <?= $cartCount ?>
                <?= $cartCount === 1 ? 'item' : 'items' ?> in your cart
            </h2>

            <p>
                <?= $cartCount === 0
                    ? 'Your cart is currently empty.'
                    : 'Review your selections before submitting your request.'
                ?>
            </p>
        </div>

    </div>

    <?php if ($cartCount === 0): ?>

        <!-- Empty cart -->
        <div class="rh-cart-empty">

            <div class="rh-cart-empty-icon">
                <i class="bi bi-cart-x"></i>
            </div>

            <h2>Your cart is empty</h2>

            <p>
                Browse our available furniture and appliances
                and add items you would like to request.
            </p>

            <?= $this->Html->link(
                '<i class="bi bi-arrow-left"></i> Browse available items',
                [
                    'controller' => 'Users',
                    'action' => 'caseworkerDashboard'
                ],
                [
                    'escape' => false,
                    'class' => 'rh-cart-browse-btn'
                ]
            ) ?>

        </div>

    <?php else: ?>

        <!-- Unavailable item warning -->
        <?php if ($hasUnavailableItems): ?>

            <div class="rh-cart-warning">
                <i class="bi bi-exclamation-triangle-fill"></i>

                <div>
                    <strong>Some items are no longer available</strong>

                    <p>
                        Please remove unavailable items before
                        submitting your request.
                    </p>
                </div>
            </div>

        <?php endif; ?>

        <!-- Cart item list -->
        <div class="rh-cart-list">

            <?php foreach ($cartItems as $row): ?>

                <?php
                $item = $row->item;
                $isAvailable = $item->status === 'Available';

                $itemTitle = !empty($item->item_name)
                    ? $item->item_name
                    : ucwords(str_replace('_', ' ', (string)$item->item_type));
                ?>

                <article class="rh-cart-item">

                    <!-- Item image -->
                    <div class="rh-cart-item-image">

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

                            <div class="rh-cart-image-placeholder">
                                <i class="bi bi-house-heart"></i>
                            </div>

                        <?php endif; ?>

                    </div>

                    <!-- Item information -->
                    <div class="rh-cart-item-info">

                        <div class="rh-cart-item-tags">
                            <span class="rh-cart-category">
                                <?= h($item->category) ?>
                            </span>

                            <span class="rh-cart-type">
                                <?= h($item->item_type) ?>
                            </span>
                        </div>

                        <h3><?= h($itemTitle) ?></h3>

                        <p class="rh-cart-description">
                            <?= h($item->description ?: 'No description provided.') ?>
                        </p>

                        <div class="rh-cart-item-meta">

                            <div>
                                <span class="rh-meta-label">
                                    <i class="bi bi-stars"></i>
                                    Condition
                                </span>

                                <strong>
                                    <?= h($item->condition ?? 'Not noted') ?>
                                </strong>
                            </div>

                            <div>
                                <span class="rh-meta-label">
                                    <i class="bi bi-check-circle"></i>
                                    Status
                                </span>

                                <?php if ($isAvailable): ?>

                                    <span class="rh-cart-status available">
                                        Available
                                    </span>

                                <?php else: ?>

                                    <span class="rh-cart-status unavailable">
                                        <?= h($item->status) ?>
                                    </span>

                                    <small class="rh-cart-unavailable-note">
                                        No longer available
                                    </small>

                                <?php endif; ?>
                            </div>

                        </div>

                    </div>

                    <!-- Remove button -->
                    <div class="rh-cart-item-actions">

                        <?= $this->Form->postLink(
                            '<i class="bi bi-trash3"></i> Remove',
                            [
                                'controller' => 'CartItems',
                                'action' => 'remove',
                                $item->item_id
                            ],
                            [
                                'class' => 'rh-cart-remove-btn',
                                'escape' => false,
                                'confirm' => 'Are you sure you want to remove this item from your cart?'
                            ]
                        ) ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <!-- Bottom actions -->
        <div class="rh-cart-footer">

            <?= $this->Html->link(
                '<i class="bi bi-arrow-left"></i> Continue browsing',
                [
                    'controller' => 'Users',
                    'action' => 'caseworkerDashboard'
                ],
                [
                    'escape' => false,
                    'class' => 'rh-cart-continue-btn'
                ]
            ) ?>

            <?= $this->Html->link(
                '<i class="bi bi-send"></i> Submit request',
                [
                    'controller' => 'Requests',
                    'action' => 'add'
                ],
                [
                    'escape' => false,
                    'class' => 'rh-cart-submit-btn' .
                        ($hasUnavailableItems ? ' is-disabled' : ''),
                    'aria-disabled' => $hasUnavailableItems ? 'true' : 'false',
                    'tabindex' => $hasUnavailableItems ? '-1' : '0',
                    'onclick' => $hasUnavailableItems
                        ? 'return false;'
                        : null
                ]
            ) ?>

        </div>

    <?php endif; ?>

</div>
