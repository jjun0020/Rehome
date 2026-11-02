
<?php
$this->assign('title', 'Caseworkers');
$this->Html->css('staff-directory', ['block' => true]);
?>

<div class="rh-directory">
    <div class="rh-directory-header">
        <div>
            <p class="rh-directory-eyebrow">REHOME / PEOPLE</p>
            <h1>Caseworkers</h1>
            <p>Manage and view registered caseworkers.</p>
        </div>
    </div>

    <section class="rh-directory-card">
        <div class="rh-directory-card-head">
            <h2>Registered caseworkers</h2>
            <span><?= count($caseworkers) ?> caseworkers</span>
        </div>

        <div class="rh-directory-table-wrap">
            <table class="rh-directory-table">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Partner agency</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($caseworkers as $caseworker): ?>
                    <tr>
                        <td>
                            <strong>
                                <?= h(trim(
                                    $caseworker->first_name . ' ' .
                                    $caseworker->last_name
                                )) ?>
                            </strong>
                        </td>
                        <td>
                            <?= h(
                                $caseworker->partner_agency?->agency_name
                                ?? 'Not assigned'
                            ) ?>
                        </td>
                        <td>
                                <span class="rh-directory-status">
                                    <?= h($caseworker->account_status) ?>
                                </span>
                        </td>
                        <td>

                            <?= $this->Html->link(
                                '<i class="bi bi-eye"></i> View details',
                                [
                                    'controller' => 'Users',
                                    'action' => 'viewCaseworker',
                                    $caseworker->user_id,
                                ],
                                [
                                    'class' => 'rh-directory-view-btn',
                                    'escape' => false,
                                ]
                            ) ?>

                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($caseworkers->isEmpty()): ?>
            <p class="rh-directory-empty">No caseworkers found.</p>
        <?php endif; ?>
    </section>
</div>
