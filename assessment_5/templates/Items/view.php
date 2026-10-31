<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Item $item
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Item'), ['action' => 'edit', $item->item_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Item'), ['action' => 'delete', $item->item_id], ['confirm' => __('Are you sure you want to delete # {0}?', $item->item_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Item'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="items view content">
            <h3><?= h($item->category) ?></h3>
            <table>
                <tr>
                    <th><?= __('Donation Offer') ?></th>
                    <td><?= $item->hasValue('donation_offer') ? $this->Html->link($item->donation_offer->donor_name, ['controller' => 'DonationOffers', 'action' => 'view', $item->donation_offer->donation_offer_id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Category') ?></th>
                    <td><?= h($item->category) ?></td>
                </tr>
                <tr>
                    <th><?= __('Item Type') ?></th>
                    <td><?= h($item->item_type) ?></td>
                </tr>
                <tr>
                    <th><?= __('Image') ?></th>
                    <td><?= h($item->image) ?></td>
                </tr>
                <tr>
                    <th><?= __('Condition') ?></th>
                    <td><?= h($item->condition) ?></td>
                </tr>
                <tr>
                    <th><?= __('Approximate Dimensions') ?></th>
                    <td><?= h($item->approximate_dimensions) ?></td>
                </tr>
                <tr>
                    <th><?= __('Brand') ?></th>
                    <td><?= h($item->brand) ?></td>
                </tr>
                <tr>
                    <th><?= __('Model') ?></th>
                    <td><?= h($item->model) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($item->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Item Id') ?></th>
                    <td><?= $this->Number->format($item->item_id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Arrival Confirmed By') ?></th>
                    <td><?= $item->arrival_confirmed_by === null ? '' : $this->Number->format($item->arrival_confirmed_by) ?></td>
                </tr>
                <tr>
                    <th><?= __('Arrival Confirmed At') ?></th>
                    <td><?= h($item->arrival_confirmed_at) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Description') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($item->description)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Movement Information') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($item->movement_information)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Concern Notes') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($item->concern_notes)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Working Condition') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($item->working_condition)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Electrical Safety Notes') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($item->electrical_safety_notes)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Staff Review Notes') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($item->staff_review_notes)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Rejection Reason') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($item->rejection_reason)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>