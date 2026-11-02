
<?php
$this->assign('title', 'Partner Agencies');
$this->Html->css('staff-directory', ['block' => true]);
?>

<div class="rh-directory">
    <div class="rh-directory-header">
        <div>
            <p class="rh-directory-eyebrow">REHOME / PARTNERS</p>
            <h1>Partner agencies</h1>
            <p>Organisations working with ReHome.</p>
        </div>
    </div>

    <section class="rh-directory-card">
        <div class="rh-directory-card-head">
            <h2>Registered partner agencies</h2>
            <span><?= count($agencies) ?> agencies</span>
        </div>

        <div class="rh-directory-table-wrap">
            <table class="rh-directory-table">
                <thead>
                <tr>
                    <th>Agency</th>
                    <th>Reference</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($agencies as $agency): ?>
                    <tr>
                        <td>
                            <strong>
                                <?= h($agency->agency_name) ?>
                            </strong>
                        </td>
                        <td>
                            AG-<?= str_pad(
                                (string)$agency->partner_agency_id,
                                4,
                                '0',
                                STR_PAD_LEFT
                            ) ?>
                        </td>
                        <td>

                            <?= $this->Html->link(
                                '<i class="bi bi-eye"></i> View details',
                                [
                                    'controller' => 'PartnerAgencies',
                                    'action' => 'view',
                                    $agency->partner_agency_id,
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

        <?php if ($agencies->isEmpty()): ?>
            <p class="rh-directory-empty">
                No partner agencies found.
            </p>
        <?php endif; ?>
    </section>
</div>
