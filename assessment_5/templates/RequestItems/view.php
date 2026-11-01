<h1>Items with pending requests</h1>

<?php if ($items->isEmpty()): ?>
    <p>No items currently have pending requests.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Item ID</th>
            <th>Category</th>
            <th>Item Type</th>
            <th>Description</th>
            <th>Status</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($items as $item): ?>
        <tr>
            <td><?= h($item->item_id) ?></td>
            <td><?= h($item->category) ?></td>
            <td><?= h($item->item_type) ?></td>
            <td><?= h($item->description) ?></td>
            <td><?= h($item->status) ?></td>
            <td><?= $this->Html->link('View requests', [
                'action' => 'details',
                $item->item_id,
            ]) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
