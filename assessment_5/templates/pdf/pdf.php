<?php
/**
 * Printable request form. Only whitelisted fields appear here.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Request $request
 */
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    /* print-friendly: dark text, generous line height, no colour reliance */
    body { font-family: DejaVu Sans, sans-serif; font-size: 11pt; color: #000; line-height: 1.45; }
    h1 { font-size: 16pt; margin: 0 0 4px; }
    .sub { font-size: 9pt; color: #444; margin-bottom: 16px; }
    h2 { font-size: 12pt; margin: 18px 0 6px; border-bottom: 1px solid #000; padding-bottom: 2px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { text-align: left; vertical-align: top; padding: 4px 6px; border-bottom: 1px solid #ccc; }
    th { width: 32%; font-weight: bold; }
    .items th { width: auto; background: #eee; }
    .items td { font-size: 10pt; }
</style>
</head>
<body>

<h1>ReHome — Furniture request</h1>
<div class="sub">
    Reference: <?= h($request->request_reference ?? $request->request_id) ?>
    &nbsp;|&nbsp;
    Submitted: <?= $request->submitted_at ? h($request->submitted_at->format('d M Y')) : '—' ?>
</div>

<h2>Request details</h2>
<table>
    <tr><th>Caseworker</th>
        <td><?= h(trim(($request->caseworker->first_name ?? '') . ' ' . ($request->caseworker->last_name ?? ''))) ?></td></tr>
    <tr><th>Partner agency</th>
        <td><?= h($request->partner_agency->agency_name ?? '—') ?></td></tr>
    <tr><th>Client household suburb</th>
        <td><?= h($request->client_household_suburb) ?></td></tr>
    <tr><th>Priority</th>
        <td><?= h($request->priority) ?></td></tr>
    <tr><th>Relevant circumstances</th>
        <td><?= nl2br(h($request->relevant_circumstances ?? '—')) ?></td></tr>
    <tr><th>Transport / collection constraints</th>
        <td><?= nl2br(h($request->transport_constraints ?? '—')) ?></td></tr>
    <tr><th>Request status</th>
        <td><?= h($request->status) ?></td></tr>
</table>

<h2>Requested items</h2>
<?php if (empty($request->request_items)): ?>
    <p>No items recorded.</p>
<?php else: ?>
<table class="items">
    <thead>
        <tr><th>#</th><th>Item</th><th>Category</th><th>Condition</th><th>Item status</th></tr>
    </thead>
    <tbody>
    <?php foreach ($request->request_items as $i => $ri): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= h(trim(($ri->item->brand ?? '') . ' ' . ($ri->item->model ?? '') . ' — ' . ($ri->item->item_type ?? ''), ' —')) ?></td>
            <td><?= h($ri->item->category ?? '—') ?></td>
            <td><?= h($ri->item->condition ?? '—') ?></td>
            <td><?= h($ri->status) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
</body>
</html>