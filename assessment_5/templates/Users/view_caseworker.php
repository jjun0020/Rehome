
<?php
$this->assign('title', 'Caseworker Details');
$this->Html->css('staff-directory', ['block' => true]);

$name = trim(
    $caseworker->first_name . ' ' . $caseworker->last_name
);
?>

<div class="rh-directory">
    <?= $this->Html->link(
        '← Back to caseworkers',
        ['action' => 'caseworkers'],
        ['class' => 'rh-directory-back']
    ) ?>

    <div class="rh-directory-header">
        <div>
            <p class="rh-directory-eyebrow">
                PEOPLE / CASEWORKER DETAILS
            </p>
            <h1><?= h($name) ?></h1>
            <p>Caseworker profile and request history</p>
        </div>

        <span class="rh-directory-status">
            <?= h($caseworker->account_status) ?>
        </span>
    </div>

    <section class="rh-directory-card">
        <h2>Caseworker information</h2>

        <div class="rh-directory-grid">
            <div>
                <span>FULL NAME</span>
                <strong><?= h($name) ?></strong>
            </div>

            <div>
                <span>EMAIL</span>
                <strong><?= h($caseworker->email) ?></strong>
            </div>

            <div>
                <span>PHONE</span>
                <strong>
                    <?= h($caseworker->phone ?? 'Not provided') ?>
                </strong>
            </div>

            <div>
                <span>PARTNER AGENCY</span>
                <strong>
                    <?php if ($agency): ?>
                        <?= $this->Html->link(
                            $agency->agency_name,
                            [
                                'controller' => 'PartnerAgencies',
                                'action' => 'view',
                                $agency->partner_agency_id,
                            ]
                        ) ?>
                    <?php else: ?>
                        Not assigned
                    <?php endif; ?>
                </strong>
            </div>
        </div>
    </section>

    <section class="rh-directory-card">
        <div class="rh-directory-card-head">
            <h2>Submitted requests</h2>
            <span><?= count($requests) ?> requests</span>
        </div>

        <div class="rh-directory-table-wrap">
            <table class="rh-directory-table">
                <thead>
                <tr>
                    <th>Request</th>
                    <th>Status</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($requests as $request): ?>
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

        <?php if ($requests->isEmpty()): ?>
            <p class="rh-directory-empty">
                This caseworker has not submitted any requests.
            </p>
        <?php endif; ?>
    </section>
</div>
