<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\DonationOffer> $donationOffers
 */
?>
<div class="donationOffers index content">
    <?= $this->Html->link(__('New Donation Offer'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Donation Offers') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('donation_offer_id') ?></th>
                    <th><?= $this->Paginator->sort('donor_name') ?></th>
                    <th><?= $this->Paginator->sort('phone_number') ?></th>
                    <th><?= $this->Paginator->sort('pick_up_suburb') ?></th>
                    <th><?= $this->Paginator->sort('can_deliver') ?></th>
                    <th><?= $this->Paginator->sort('submission_date') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($donationOffers as $donationOffer): ?>
                <tr>
                    <td><?= $this->Number->format($donationOffer->donation_offer_id) ?></td>
                    <td><?= h($donationOffer->donor_name) ?></td>
                    <td><?= h($donationOffer->phone_number) ?></td>
                    <td><?= h($donationOffer->pick_up_suburb) ?></td>
                    <td><?= h($donationOffer->can_deliver) ?></td>
                    <td><?= h($donationOffer->submission_date) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $donationOffer->donation_offer_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $donationOffer->donation_offer_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $donationOffer->donation_offer_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $donationOffer->donation_offer_id),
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