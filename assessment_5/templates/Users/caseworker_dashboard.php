
<?php
/**
 * Caseworker furniture catalogue
 *
 * @var \App\View\AppView $this
 */

$this->assign('title', 'Browse furniture');
$this->Html->css('caseworker-furniture', ['block' => true]);

$cartItemIds = $cartItemIds ?? [];
$cartCount = $cartCount ?? 0;
$category = $category ?? '';
$item_type = $item_type ?? '';
$condition = $condition ?? '';
$typeOptions = $typeOptions ?? [];
$conditionOptions = $conditionOptions ?? [];

$displayName = trim(
    ($caseworker->first_name ?? '') . ' ' .
    ($caseworker->last_name ?? '')
);
?>

<div class="rh-catalogue">

    <!-- Page heading -->
    <header class="rh-catalogue-header">

        <div>
            <p class="rh-catalogue-eyebrow">
                REHOME FURNITURE COLLECTIVE
            </p>

            <h1>Browse furniture</h1>

            <p class="rh-catalogue-subtitle">
                Explore available furniture and appliances
                for the people your agency supports.
            </p>
        </div>

        <div class="rh-catalogue-header-actions">

            <?= $this->Html->link(
                '<i class="bi bi-cart3"></i>' .
                '<span>View cart</span>' .
                '<span class="rh-cart-count">' . (int)$cartCount . '</span>',
                [
                    'controller' => 'CartItems',
                    'action' => 'view'
                ],
                [
                    'class' => 'rh-cart-button',
                    'escape' => false
                ]
            ) ?>

        </div>

    </header>

    <!-- Filters -->
    <section class="rh-catalogue-filters">

        <div class="rh-filter-heading">
            <div>
                <h2>
                    <i class="bi bi-sliders"></i>
                    Filter items
                </h2>

                <p>Find furniture that meets your needs.</p>
            </div>
        </div>

        <?= $this->Form->create(null, [
            'type' => 'get',
            'class' => 'rh-filter-form'
        ]) ?>

        <div class="rh-filter-grid">

            <div class="rh-filter-field">
                <label for="category">Category</label>

                <?= $this->Form->select(
                    'category',
                    [
                        '' => 'All categories',
                        'Furniture' => 'Furniture',
                        'Appliance' => 'Appliance'
                    ],
                    [
                        'id' => 'category',
                        'value' => $category,
                        'empty' => false
                    ]
                ) ?>
            </div>

            <div class="rh-filter-field">
                <label for="item-type">Item type</label>

                <?= $this->Form->select(
                    'item_type',
                    $typeOptions,
                    [
                        'id' => 'item-type',
                        'empty' => 'All item types',
                        'value' => $item_type
                    ]
                ) ?>
            </div>

            <div class="rh-filter-field">
                <label for="condition">Condition</label>

                <?= $this->Form->select(
                    'condition',
                    $conditionOptions,
                    [
                        'id' => 'condition',
                        'empty' => 'All conditions',
                        'value' => $condition
                    ]
                ) ?>
            </div>

            <div class="rh-filter-submit">
                <?= $this->Form->button(
                    '<i class="bi bi-search"></i> Apply filters',
                    [
                        'type' => 'submit',
                        'class' => 'rh-filter-button',
                        'escapeTitle' => false
                    ]
                ) ?>
            </div>

        </div>

        <?= $this->Form->end() ?>

    </section>

    <!-- Catalogue heading -->
    <div class="rh-results-heading">

        <div>
            <p class="rh-results-eyebrow">AVAILABLE INVENTORY</p>
            <h2>Furniture & appliances</h2>
        </div>

        <span class="rh-results-count">
            <?= count($items) ?> shown on this page
        </span>

    </div>

    <?php if (count($items) === 0): ?>

        <div class="rh-empty-catalogue">

            <div class="rh-empty-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <h2>No matching items found</h2>

            <p>
                There are currently no available items matching
                your selected filters. Try adjusting your search.
            </p>

        </div>

    <?php else: ?>

        <!-- Item cards -->
        <div class="rh-furniture-grid">

            <?php foreach ($items as $item): ?>

                <?php
                $inCart = in_array(
                    $item->item_id,
                    $cartItemIds,
                    false
                );

                $itemTitle = !empty($item->item_name)
                    ? $item->item_name
                    : ucwords(str_replace('_', ' ', (string)$item->item_type));
                ?>

                <article class="rh-furniture-card">

                    <!-- Item image -->
                    <div class="rh-furniture-image-wrap">

                        <?php if (!empty($item->image)): ?>

                            <?= $this->Html->image(
                                [
                                    'controller' => 'Items',
                                    'action' => 'image',
                                    $item->item_id
                                ],
                                [
                                    'class' => 'rh-furniture-image',
                                    'alt' => $itemTitle,
                                    'loading' => 'lazy'
                                ]
                            ) ?>

                        <?php else: ?>

                            <div class="rh-furniture-image-placeholder">
                                <i class="bi bi-house-heart"></i>
                                <span>ReHome Furniture</span>
                            </div>

                        <?php endif; ?>

                        <span class="rh-available-badge">
                            <i class="bi bi-check-circle-fill"></i>
                            Available
                        </span>

                    </div>

                    <!-- Item details -->
                    <div class="rh-furniture-content">

                        <div class="rh-furniture-category">
                            <?= h($item->category) ?>
                            <span class="rh-category-dot">·</span>
                            <?= h($item->item_type) ?>
                        </div>

                        <h3><?= h($itemTitle) ?></h3>

                        <p class="rh-furniture-description">
                            <?= h($item->description ?: 'No description provided.') ?>
                        </p>

                        <div class="rh-furniture-details">

                            <div class="rh-detail-row">
                                <span>
                                    <i class="bi bi-stars"></i>
                                    Condition
                                </span>

                                <strong>
                                    <?= h($item->condition ?: 'Not recorded') ?>
                                </strong>
                            </div>

                            <div class="rh-detail-row">
                                <span>
                                    <i class="bi bi-rulers"></i>
                                    Dimensions
                                </span>

                                <strong>
                                    <?= h($item->approximate_dimensions ?: 'Not recorded') ?>
                                </strong>
                            </div>

                            <?php if (!empty($item->movement_information)): ?>
                                <div class="rh-detail-note">
                                    <i class="bi bi-truck"></i>
                                    <span>
                                        <?= h($item->movement_information) ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($item->concern_notes)): ?>
                                <div class="rh-detail-note rh-concern-note">
                                    <i class="bi bi-info-circle"></i>
                                    <span>
                                        <?= h($item->concern_notes) ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                        </div>

                        <div class="rh-furniture-actions">

                            <?php if ($inCart): ?>

                                <div class="rh-already-added">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Already in cart
                                </div>

                            <?php else: ?>

                                <?= $this->Form->postLink(
                                    '<i class="bi bi-cart-plus"></i> Add to cart',
                                    [
                                        'controller' => 'CartItems',
                                        'action' => 'add',
                                        $item->item_id
                                    ],
                                    [
                                        'class' => 'rh-add-cart-button',
                                        'escape' => false
                                    ]
                                ) ?>

                            <?php endif; ?>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>


        <!-- Pagination -->
        <div class="rh-catalogue-pagination">
            <ul class="rh-pagination-list">
                <?= $this->Paginator->prev(
                    '‹ Previous',
                    ['class' => 'rh-page-link']
                ) ?>

                <?= $this->Paginator->numbers() ?>

                <?= $this->Paginator->next(
                    'Next ›',
                    ['class' => 'rh-page-link']
                ) ?>
            </ul>
        </div>


    <?php endif; ?>

</div>
