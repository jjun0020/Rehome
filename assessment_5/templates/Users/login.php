<?php

?>

<div class="users form content">
    <?= $this->Form->create() ?>
    <fieldset>
        <legend><?= __('Please log in') ?></legend>
        <?= $this->Form->control('email', [
            'type' => 'email',
            'required' => true,
            'autofocus' => true,
        ]) ?>
        <?= $this->Form->control('password', [
            'type' => 'password',
            'required' => true,
        ]) ?>
    </fieldset>
    <?= $this->Form->button(__('Log in')) ?>
    <?= $this->Form->end() ?>
</div>
