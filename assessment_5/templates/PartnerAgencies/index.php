<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\PartnerAgency> $partnerAgencies
 */
?>
<div class="partnerAgencies index content">
    <?= $this->Html->link(__('New Partner Agency'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Partner Agencies') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('partner_agency_id') ?></th>
                    <th><?= $this->Paginator->sort('agency_name') ?></th>
                    <th><?= $this->Paginator->sort('business_address') ?></th>
                    <th><?= $this->Paginator->sort('primary_contact_name') ?></th>
                    <th><?= $this->Paginator->sort('phone_number') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($partnerAgencies as $partnerAgency): ?>
                <tr>
                    <td><?= $this->Number->format($partnerAgency->partner_agency_id) ?></td>
                    <td><?= h($partnerAgency->agency_name) ?></td>
                    <td><?= h($partnerAgency->business_address) ?></td>
                    <td><?= h($partnerAgency->primary_contact_name) ?></td>
                    <td><?= h($partnerAgency->phone_number) ?></td>
                    <td><?= h($partnerAgency->status) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $partnerAgency->partner_agency_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $partnerAgency->partner_agency_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $partnerAgency->partner_agency_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $partnerAgency->partner_agency_id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>