<div class="caseworker-dashboard">
    <h1>Available items</h1>
    <p class="muted">
        <?= h($caseworker->first_name . ' ' . $caseworker->last_name) ?>
        <br><?= h($agency->agency_name) ?>
        <br><?= count($cart) ?> item(s) in cart
        <?= $this->Html->link('View cart', ['controller' => 'Cart', 'action' => 'view']) ?>
    </p>

    <?= // Filter
    $this->Form->create(null, ['type' => 'get', 'class' => 'filter-bar']) ?>
        <?= $this->Form->select('category', [  // Category
            '' => 'All categories',
            'Furniture' => 'Furniture',
            'Appliance' => 'Appliance',
        ], ['value' => $category, 'empty' => false]) ?>
        <?= $this->Form->select('item_type', $typeOptions, [ // Item type
            'empty' => 'All item types',
            'value' => $item_type,
        ]) ?>
        <?= $this->Form->select('condition', $conditionOptions, [
            'empty' => 'All conditions',
            'value' => $condition,
        ]) ?>
        <?= $this->Form->button('Filter') ?>
    <?= $this->Form->end() ?>

    <?php if (count($items) === 0): ?>
        <p>No available items match your filters right now.</p>
    <?php else: ?>
        <div class="item-grid">
        <?php foreach ($items as $item): ?>
            <article class="item-card">
                <h2><?= h($item->item_name) ?></h2>
                <p class="badge"><?= h($item->category) ?> - <?= h($item->item_type) ?></p>

                <p><?= h($item->description) ?></p>

                <dl>
                    <dt>Condition</dt>
                    <dd><?= h($item->condition ?? 'Not recorded') ?></dd>

                    <dt>Dimensions</dt>
                    <dd><?= h($item->approximate_dimensions ?? 'Not recorded') ?></dd>

                    <dt>Movement Information</dt>
                    <dd><?= h($item->movement_information ?? 'Not recorded') ?></dd>

                    <dt>Concerns</dt>
                    <dd><?= h($item->concern_notes ?? 'None noted') ?></dd>

                    <dt>Availability</dt>
                    <dd><?= h($item->status) ?></dd>
                </dl>

                <?= $this->Form->create(null, [
                    'url' => ['controller' => 'Cart', 'action' => 'add', $item->item_id],
                    'class' => 'add-to-cart',
                ]) ?>
                    <?= $this->Form->button(
                        isset($cart[$item->item_id]) ? 'In cart' : 'Add to cart',
                        ['disabled' => isset($cart[$item->item_id])]
                    ) ?>
                <?= $this->Form->end() ?>
            </article>
        <?php endforeach; ?>
        </div>

        <div class="paginator">
            <?= $this->Paginator->prev('Previous') ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('Next') ?>
        </div>
    <?php endif; ?>
</div>