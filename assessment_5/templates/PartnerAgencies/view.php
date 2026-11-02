
<?php
$this->assign('title', 'Partner Agency Details');
$this->Html->css('staff-directory', ['block' => true]);
?>

<div class="rh-directory">
    <?= $this->Html->link(
        '← Back to partner agencies',
        ['action' => 'index'],
        ['class' => 'rh-directory-back']
    ) ?>

    <div class="rh-directory-header">
        <div>
            <p class="rh-directory-eyebrow">
                PARTNERS / AGENCY DETAILS
            </p>
            <h1><?= h($agency->agency_name) ?></h1>
            <p>Caseworkers and related requests</p>
        </div>
    </div>

    <div class="rh-directory-stats">
        <div>
            <strong><?= count($caseworkers) ?></strong>
            <span>Caseworkers</span>
        </div>
        <div>
            <strong><?= count($requests) ?></strong>
            <span>Related requests</span>
        </div>
    </div>

    <section class="rh-directory-card">
        <div class="rh-directory-card-head">
            <h2>Caseworkers</h2>
            <span>Registered with this agency</span>
        </div>

        <div class="rh-directory-table-wrap">
            <table class="rh-directory-table">
                <thead>
                <tr>
                    <th>Caseworker</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th></th>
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
                        <td><?= h($caseworker->email) ?></td>
                        <td>
                                <span class="rh-directory-status">
                                    <?= h($caseworker->account_status) ?>
                                </span>
                        </td>
                        <td>
                            <?= $this->Html->link(
                                'View caseworker',
                                [
                                    'controller' => 'Users',
                                    'action' => 'viewCaseworker',
                                    $caseworker->user_id,
                                ],
                                ['class' => 'rh-directory-link']
                            ) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($caseworkers->isEmpty()): ?>
            <p class="rh-directory-empty">
                No caseworkers are registered with this agency.
            </p>
        <?php endif; ?>
    </section>

    <section class="rh-directory-card">
        <div class="rh-directory-card-head">
            <h2>Related requests</h2>
            <span>Requests submitted by agency caseworkers</span>
        </div>

        <div class="rh-directory-table-wrap">
            <table class="rh-directory-table">
                <thead>
                <tr>
                    <th>Request</th>
                    <th>Caseworker</th>
                    <th>Status</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($requests as $request): ?>
                    <?php
                    $worker = $request->caseworker;
                    $workerName = $worker
                        ? trim(
                            $worker->first_name . ' ' .
                            $worker->last_name
                        )
                        : 'Not available';
                    ?>
                    <tr>
                        <td>
                            <strong>
                                REQ-<?= str_pad(
                                    (string)$request->request_id,
                                    4,
                                    '0',
                                    STR_PAD_LEFT
                                ) ?>
                            </strong>
                        </td>
                        <td><?= h($workerName) ?></td>
                        <td>
                                <span class="rh-directory-status">
                                    <?= h($request->status) ?>
                                </span>
                        </td>
                        <td>
                            <?= $this->Html->link(
                                'View request',
                                [
                                    'controller' => 'Requests',
                                    'action' => 'view',
                                    $request->request_id,
                                ],
                                ['class' => 'rh-directory-link']
                            ) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if (empty($requests)): ?>
            <p class="rh-directory-empty">
                No related requests have been submitted.
            </p>
        <?php endif; ?>
    </section>
</div>
