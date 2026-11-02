
<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Item $item
 */

$this->assign('title', 'Edit item details');
$this->Html->css('item-details', ['block' => true]);
$this->Html->css('donation-offers', ['block' => true]);

$from = $this->request->getQuery('from', 'items');

$backUrl = $from === 'donations'
    ? ['controller' => 'DonationOffers', 'action' => 'index']
    : ['controller' => 'Items', 'action' => 'index'];

?>

<div class="rh-item-view rh-edit-page">
    <div class="rh-offer-back">
        <?= $this->Html->link(
            '<i class="bi bi-arrow-left"></i> Back to ' .
            ($from === 'donations' ? 'Donation Offers' : 'Items Management'),
            $backUrl,
            [
                'escape' => false,
                'class' => 'rh-item-back-btn'
            ]
        ) ?>
    </div>

    <div class="rh-edit-header">
        <div>
            <p class="rh-edit-eyebrow">DONATION MANAGEMENT</p>
            <h1>Edit item details</h1>
            <p>
                Correct the donor-supplied information for
                Item #<?= h($item->item_id) ?>.
            </p>
        </div>

        <?= $this->Html->link(
            'Cancel',
            ['action' => 'view', $item->item_id],
            ['class' => 'rh-edit-cancel']
        ) ?>
    </div>

    <section class="rh-item-card rh-edit-card">

        <h2>Item information</h2>

        <p class="rh-review-description">
            Review the details below and correct any inaccurate information.
            The item's review status will not change.
        </p>

        <?= $this->Form->create($item, ['type' => 'file']) ?>

        <div class="rh-edit-grid">

            <div class="rh-edit-field">
                <?= $this->Form->control('category', [
                    'label' => 'Category',
                    'type' => 'select',
                    'options' => [
                        'Furniture' => 'Furniture',
                        'Appliance' => 'Appliance',
                    ],
                    'empty' => 'Select a category',
                    'required' => true
                ]) ?>
            </div>

            <div class="rh-edit-field">
                <?= $this->Form->control('item_type', [
                    'label' => 'Item type',
                    'required' => true
                ]) ?>
            </div>

            <div class="rh-edit-field rh-edit-full">
                <?= $this->Form->control('description', [
                    'label' => 'Description',
                    'type' => 'textarea',
                    'rows' => 4,
                    'required' => true
                ]) ?>
            </div>

            <div class="rh-edit-field">
                <?= $this->Form->control('condition', [
                    'label' => 'Condition',
                    'type' => 'select',
                    'options' => [
                        'Excellent' => 'Excellent',
                        'Good' => 'Good',
                        'Fair' => 'Fair',
                        'Poor' => 'Poor',
                    ],
                    'empty' => 'Select a condition',
                    'required' => true
                ]) ?>
            </div>

            <div class="rh-edit-field">
                <?= $this->Form->control('approximate_dimensions', [
                    'label' => 'Approximate dimensions'
                ]) ?>
            </div>

            <div class="rh-edit-field rh-edit-full">
                <?= $this->Form->control('movement_information', [
                    'label' => 'Movement information',
                    'type' => 'textarea',
                    'rows' => 3
                ]) ?>
            </div>

            <div class="rh-edit-field rh-edit-full">
                <?= $this->Form->control('concern_notes', [
                    'label' => 'Concerns or damage notes',
                    'type' => 'textarea',
                    'rows' => 3
                ]) ?>
            </div>

            <div class="rh-edit-field">
                <?= $this->Form->control('brand', [
                    'label' => 'Brand'
                ]) ?>
            </div>

            <div class="rh-edit-field">
                <?= $this->Form->control('model', [
                    'label' => 'Model'
                ]) ?>
            </div>

            <div class="rh-edit-field">
                <?= $this->Form->control('working_condition', [
                    'label' => 'Working condition'
                ]) ?>
            </div>

            <div class="rh-edit-field rh-edit-full">
                <?= $this->Form->control('electrical_safety_notes', [
                    'label' => 'Electrical safety notes',
                    'type' => 'textarea',
                    'rows' => 3
                ]) ?>
            </div>
        </div>


        <section class="rh-edit-image-section">

            <h2>Item image</h2>

            <p class="rh-review-description">
                Replace the current image if it is blurry, incorrect or unsuitable.
                Leave the upload field empty to keep the existing image.
            </p>

            <?php if (!empty($item->image)): ?>

                <div class="rh-edit-current-image">
                    <p class="rh-edit-image-label">CURRENT IMAGE</p>

                    <?= $this->Html->image(
                        [
                            'controller' => 'Items',
                            'action' => 'image',
                            $item->item_id
                        ],
                        [
                            'class' => 'rh-edit-image-preview',
                            'alt' => 'Current image of ' . $item->item_type
                        ]
                    ) ?>
                </div>

            <?php else: ?>

                <p class="rh-edit-no-image">
                    No image is currently associated with this item.
                    Please upload an image.
                </p>

            <?php endif; ?>

            <div class="rh-edit-field">
                <?= $this->Form->control('replacement_image', [
                    'type' => 'file',
                    'label' => 'Upload replacement image',
                    'accept' => 'image/jpeg,image/png,image/webp',
                    'required' => empty($item->image)
                ]) ?>

                <p class="rh-edit-image-hint">
                    Accepted formats: JPG, PNG and WebP. Maximum file size: 5 MB.
                </p>
            </div>

        </section>


        <div class="rh-edit-actions">

            <?= $this->Html->link(
                'Cancel',
                ['action' => 'view', $item->item_id],
                ['class' => 'rh-edit-cancel']
            ) ?>

            <?= $this->Form->button(
                '<i class="bi bi-check-circle"></i> Save changes',
                [
                    'type' => 'submit',
                    'class' => 'rh-edit-save',
                    'escapeTitle' => false
                ]
            ) ?>

        </div>



        <?= $this->Form->end() ?>

    </section>

</div>
