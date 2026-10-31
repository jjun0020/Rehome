<h1>Your cart</h1>
<?php if (count($cartItems) === 0): ?>
    <p>Your cart is empty.</p>
    <p><?= $this->Html->link('Browse available items', [
        'controller' => 'Users', 'action' => 'caseworkerDashboard']) 
    ?></p>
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
        <?php foreach ($cartItems as $row): ?>
            <tr>
                <td><?= h($row->item->category) ?></td>
                <td><?= h($row->item->item_type) ?></td>
                <td><?= h($row->item->description) ?></td>
                <td><?= h($row->item->condition ?? 'Not noted') ?></td>
                <td>
                    <?= h($row->item->status) ?>
                    <?php if ($row->item->status !== 'Available'): ?>
                        <strong>no longer available</strong>
                    <?php endif; ?>
                </td>
                <td>
                    <?= $this->Form->postLink('Remove',
                        ['action' => 'remove', $row->item->item_id],
                        ['confirm' => 'Are you sure you want to remove this item from your cart?']) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?= $this->Html->link( 'Submit request',
        ['controller' => 'Requests', 'action' => 'add'],
        ['class' => 'button']
    ) ?>
<?php endif; ?>