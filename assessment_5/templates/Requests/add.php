<h2>Items in this request</h2>
<ul class="request-items">
<?php foreach ($cartItems as $row): ?>
    <li> <!--Items that the request is for.--> 
        <?= h($row->item->category) ?> -
        <?= h($row->item->item_type) ?> -
        <?= h($row->item->status) ?>
    </li>
<?php endforeach; ?>
</ul>

<?= $this->Form->create($request) ?>

<?= $this->Form->control('client_household_suburb', [
    'label' => 'Client household suburb',
]) ?>

<?= $this->Form->control('priority', [
    'type' => 'select',
    'options' => ['Low' => 'Low', 'Normal' => 'Normal', 'High' => 'High'],
    'empty' => 'Select priority',
]) ?>

<?= $this->Form->control('relevant_circumstances', [
    'type' => 'textarea',
    'label' => 'Relevant circumstances',
]) ?>

<?= $this->Form->control('transport_constraints', [
    'type' => 'textarea',
    'label' => 'Transport constraints',
]) ?>

<?= $this->Form->button('Submit request', [
    'name' => 'action',
    'value' => 'submit',
    'class' => 'button',
]) ?>

<?= $this->Form->end() ?>