<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Request $request
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Request'), ['action' => 'edit', $request->request_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Request'), ['action' => 'delete', $request->request_id], ['confirm' => __('Are you sure you want to delete # {0}?', $request->request_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Requests'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Request'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="requests view content">
            <h3><?= h($request->client_household_suburb) ?></h3>
            <table>
                <tr>
                    <th><?= __('Caseworker') ?></th>
                    <td><?= $request->hasValue('caseworker') ? $this->Html->link($request->caseworker->first_name, ['controller' => 'Users', 'action' => 'view', $request->caseworker->user_id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Partner Agency') ?></th>
                    <td><?= $request->hasValue('partner_agency') ? $this->Html->link($request->partner_agency->agency_name, ['controller' => 'PartnerAgencies', 'action' => 'view', $request->partner_agency->partner_agency_id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Client Household Suburb') ?></th>
                    <td><?= h($request->client_household_suburb) ?></td>
                </tr>
                <tr>
                    <th><?= __('Priority') ?></th>
                    <td><?= h($request->priority) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($request->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Request Id') ?></th>
                    <td><?= $this->Number->format($request->request_id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Submitted At') ?></th>
                    <td><?= h($request->submitted_at) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Staff Decision Notes') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($request->staff_decision_notes)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Decline Or Closure Reason') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($request->decline_or_closure_reason)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Relevant Circumstances') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($request->relevant_circumstances)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Transport Constraints') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($request->transport_constraints)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>