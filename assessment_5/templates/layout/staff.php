<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= h($this->fetch('title')) ?> | ReHome
    </title>

    <?= $this->Html->meta('icon') ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>
<body style="margin: 0;">

<?= $this->Flash->render() ?>
<?= $this->fetch('content') ?>

<?= $this->fetch('script') ?>
</body>
</html>
