<h1>Your cart</h1>
<?php if (empty($cart)): ?>
    <p>Your cart is empty.</p>
    <p><?= $this->Html->link('Browse available items', ['controller' => 'Users', 'action' => 'caseworkerDashboard']) ?></p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Type</th>
                <th>Description</th>
                <th>Condition</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($cart as $itemId): ?>
            <?php $item = $items[$itemId] ?? null; ?>
            <tr>
            <?php if (!$item): ?>
                <td colspan="4"><em>Item #<?= h($itemId) ?> no longer exists.</em></td>
            <?php else: ?>
                <td><?= h($item->category) ?></td>
                <td><?= h($item->item_type) ?></td>
                <td><?= h($item->description) ?></td>
                <td><?= h($item->condition ?? 'Not recorded') ?></td>
                <td>
                    <?= h($item->status) ?>
                    <?php if ($item->status !== 'Available'): ?>
                        <strong>no longer available</strong>
                    <?php endif; ?>
                </td>
            <?php endif; ?>
                <td>
                    <?= $this->Form->postLink(
                        'Remove',
                        ['action' => 'remove', $itemId],
                        ['confirm' => 'Remove this item from your cart?']
                    ) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?= $this->Html->link(
        'Submit request',
        ['controller' => 'Requests', 'action' => 'add'],
        ['class' => 'button']
    ) ?>
<?php endif; ?>