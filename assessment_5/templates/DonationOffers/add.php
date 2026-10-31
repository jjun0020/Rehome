<?php
/** @var \App\View\AppView $this */
/** @var array $values */
/** @var array $errors */
$this->disableAutoLayout();
$field = function (string $key, string $label, array $options = [], int|string|null $index = null) use ($values, $errors): void {
    $name = $index === null ? $key : "items.$index.$key";
    $row = $index === null ? $values : ($values['items'][$index] ?? []);
    $row = is_array($row) ? $row : [];
    $messages = $index === null ? ($errors[$key] ?? []) : ($errors['items'][$index][$key] ?? []);
    $id = $index === null ? 'offer-' . $key : 'item-' . $index . '-' . $key;
    $required = $options['required'] ?? false;
    $type = $options['type'] ?? 'text';
    $control = [
            'id' => $id,
            'label' => $label . ($required ? ' *' : ''),
            'templates' => ['inputContainer' => '{{content}}'],
        ] + $options;
    if ($type !== 'file' && $type !== 'checkbox') {
        $control['value'] = is_scalar($row[$key] ?? null) ? $row[$key] : '';
    }
    if ($messages) {
        $control['aria-invalid'] = 'true';
        $control['aria-describedby'] = $id . '-error';
    }
    echo '<div class="field">' . $this->Form->control($name, $control);
    if ($messages && is_array($messages)) {
        echo '<p class="field-error" id="' . h($id) . '-error">' . h(implode(' ', array_filter($messages, 'is_string'))) . '</p>';
    }
    echo '</div>';
};
$itemCard = function (int|string $index) use ($field): void {
    ?>
    <fieldset class="item-card" data-item>
        <legend>Item <span data-item-number><?= is_int($index) ? $index + 1 : 1 ?></span></legend>
        <div class="item-heading">
            <p>Describe one distinct item. Add another item below if needed.</p>
            <button type="button" class="remove-item" data-remove>Remove item</button>
        </div>
        <div class="field-grid">
            <?php $field('category', 'Category', ['type' => 'select', 'options' => ['Furniture' => 'Furniture', 'Appliance' => 'Appliance'], 'empty' => 'Select category', 'required' => true], $index); ?>
            <?php $field('item_type', 'Item type', ['required' => true, 'maxlength' => 128, 'placeholder' => 'e.g. sofa, dining table, fridge'], $index); ?>
            <?php $field('condition', 'Condition', ['type' => 'select', 'options' => array_combine(['New', 'Good', 'Fair - minor wear', 'Poor'], ['New', 'Good', 'Fair - minor wear', 'Poor']), 'empty' => 'Select condition', 'required' => true], $index); ?>
            <?php $field('approximate_dimensions', 'Approximate dimensions', ['required' => true, 'maxlength' => 128, 'placeholder' => 'W × D × H in cm — an estimate is okay'], $index); ?>
        </div>
        <?php $field('description', 'Description', ['type' => 'textarea', 'required' => true, 'maxlength' => 5000, 'rows' => 3, 'placeholder' => 'Colour, material, age and general condition'], $index); ?>
        <?php $field('movement_information', 'Movement information', ['type' => 'textarea', 'required' => true, 'maxlength' => 5000, 'rows' => 2, 'placeholder' => 'Weight, number of people needed, whether it comes apart, or any moving risks'], $index); ?>
        <?php $field('concern_notes', 'Damage or other concerns (optional)', ['type' => 'textarea', 'maxlength' => 5000, 'rows' => 2, 'placeholder' => 'Tell us about stains, damage, missing parts or other concerns'], $index); ?>
        <details class="extra-details" open>
            <summary>Brand and appliance details (optional)</summary>
            <p class="hint">For appliances, please describe how well they work and any electrical concerns.</p>
            <div class="field-grid">
                <?php $field('brand', 'Brand', ['maxlength' => 128], $index); ?>
                <?php $field('model', 'Model', ['maxlength' => 128], $index); ?>
            </div>
            <?php $field('working_condition', 'Working condition', ['type' => 'textarea', 'rows' => 2, 'maxlength' => 5000, 'placeholder' => 'Does it work fully? Describe any faults.'], $index); ?>
            <?php $field('electrical_safety_notes', 'Electrical safety notes', ['type' => 'textarea', 'rows' => 2, 'maxlength' => 5000, 'placeholder' => 'e.g. damaged plug, frayed cable, or known safety concerns'], $index); ?>
        </details>
        <div class="photo-box">
            <div><strong>Add one clear photo *</strong><p class="hint">JPG or PNG, up to 10 MB. One photo per item.</p></div>
            <?php $field('photo', 'Choose photo', ['type' => 'file', 'accept' => 'image/jpeg,image/png', 'required' => true], $index); ?>
        </div>
    </fieldset>
<?php }; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Donate furniture | ReHome Furniture Collective</title>
    <?= $this->Html->css('donation-form') ?>
    <?= $this->Html->script('donation-form', ['defer' => true]) ?>
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= h($this->Url->build('/')) ?>">
        <span class="brand-mark" aria-hidden="true">♧</span>
        <span><strong>ReHome</strong><small>Furniture Collective</small></span>
    </a>
    <nav aria-label="Main navigation">
        <?= $this->Html->link('Home', '/') ?>
        <?= $this->Html->link('Donate furniture', ['controller' => 'DonationOffers', 'action' => 'add'], ['class' => 'active', 'aria-current' => 'page']) ?>
        <?= $this->Html->link('Login', ['controller' => 'Users', 'action' => 'login']) ?>
    </nav>
</header>
<main class="donation-layout">
    <aside class="donation-sidebar">
        <p class="eyebrow">Furniture donation</p>
        <h1>Give good furniture a meaningful next chapter.</h1>
        <p class="sidebar-intro">Your pre-loved furniture and appliances can help create a safe, comfortable home for someone starting again.</p>
        <ol class="steps">
            <li><span>1</span><div><strong>Your details</strong><small>How we can reach you</small></div></li>
            <li><span>2</span><div><strong>Item details</strong><small>Tell us about each item</small></div></li>
            <li><span>3</span><div><strong>Delivery or collection</strong><small>Availability and access</small></div></li>
        </ol>
        <div class="sidebar-note"><strong>Every item gets its own review.</strong><p>Submitting an offer does not guarantee acceptance or collection. Please wait for our team to confirm arrangements.</p></div>
    </aside>
    <div class="form-panel">
        <?= $this->Flash->render() ?>
        <p class="eyebrow">Donation offer</p>
        <h2>Tell us what you’d like to donate</h2>
        <p class="intro">Fields marked with an asterisk are required.</p>
        <?php if ($errors): ?>
            <div class="error-summary" role="alert" tabindex="-1" id="error-summary">
                <strong>Please check your offer.</strong>
                <p>Correct the errors below. Nothing has been submitted.</p>
                <?php foreach (['_form', 'items'] as $key): ?>
                    <?php foreach (($errors[$key] ?? []) as $message): ?>
                        <?php if (is_string($message)): ?><p><?= h($message) ?></p><?php endif; ?>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?= $this->Form->create(null, [
            'type' => 'file',
            'url' => ['action' => 'add'],
            'id' => 'donation-form',
            'novalidate' => true,
        ]) ?>
        <?php $this->Form->unlockField('items'); ?>
        <section class="form-section" aria-labelledby="contact-heading">
            <div class="section-heading"><span>01</span><div><h3 id="contact-heading">Contact details</h3><p>We’ll use these details to discuss your offer.</p></div></div>
            <div class="field-grid">
                <?php $field('donor_name', 'Donor name', ['required' => true, 'maxlength' => 128, 'autocomplete' => 'name', 'placeholder' => 'Full name']); ?>
                <?php
                $field('phone_number', 'Phone number', [
                    'type' => 'tel',
                    'required' => true,
                    'maxlength' => 10,
                    'inputmode' => 'numeric',
                    'autocomplete' => 'tel',
                    'placeholder' => 'e.g. 0400123456',
                ]);
                ?>
            </div>
        </section>
        <section class="form-section" aria-labelledby="items-heading">
            <div class="section-heading"><span>02</span><div><h3 id="items-heading">Item details</h3><p>Each item is reviewed separately. Include one distinct item per section.</p></div></div>
            <div id="items-container">
                <?php foreach ($values['items'] as $index => $row) { $itemCard($index); } ?>
            </div>
            <div class="add-item-row"><button class="button-secondary" type="button" id="add-item">+ Add another item</button><span class="hint">Up to 5 items per offer</span></div>
            <p id="item-announcement" class="sr-only" aria-live="polite"></p>
        </section>
        <section class="form-section" aria-labelledby="collection-heading">
            <div class="section-heading"><span>03</span><div><h3 id="collection-heading">Delivery or collection</h3><p>These details help us assess possible arrangements.</p></div></div>
            <div class="field-grid">
                <?php $field('pick_up_suburb', 'Pick-up suburb', ['required' => true, 'maxlength' => 128, 'placeholder' => 'e.g. Carlton']); ?>
                <?php $field('can_deliver', 'Can you deliver if approved?', ['type' => 'select', 'required' => true, 'options' => ['0' => 'No — collection would be needed', '1' => 'Yes — I can deliver after approval']]); ?>
            </div>
            <?php $field('availability', 'Availability', ['type' => 'textarea', 'required' => true, 'maxlength' => 5000, 'rows' => 2, 'placeholder' => 'e.g. weekdays after 4 pm, or Saturday morning']); ?>
            <?php $field('access_notes', 'Access notes (optional)', ['type' => 'textarea', 'maxlength' => 5000, 'rows' => 2, 'placeholder' => 'Stairs, lift access, parking, narrow doorways or other access details']); ?>
            <?php $field('collection_arrangement_details', 'Arrangement requests (optional)', ['type' => 'textarea', 'maxlength' => 5000, 'rows' => 2, 'placeholder' => 'e.g. please call before arriving — requests are subject to confirmation']); ?>
        </section>
        <div class="review-notice"><strong>What happens after submission?</strong><p>Our team will review each item separately and contact you about the outcome. Submission does not guarantee acceptance or collection. Do not deliver any items until arrangements have been confirmed.</p></div>
        <?php $field('acknowledge', 'I understand that each item is reviewed separately and submission does not guarantee acceptance or collection.', ['type' => 'checkbox', 'required' => true, 'checked' => in_array($values['acknowledge'] ?? '0', ['1', 1, true], true), 'value' => '1']); ?>
        <button class="button-primary" type="submit">Submit donation offer <span aria-hidden="true">→</span></button>
        <?= $this->Form->end() ?>
        <template id="item-template"><?php $itemCard('__INDEX__'); ?></template>
        <noscript><p class="hint">JavaScript is needed to add extra items. You can submit one item with JavaScript disabled.</p></noscript>
    </div>
</main>
</body>
</html>
