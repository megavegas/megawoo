<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="invoice-container">
    <div class="bi-head">
        <?php include MEGAWOO_DIR . 'templates/partials/logos.php'; ?>
        <div>
            <h1><?php echo megawoo_h($data['title']); ?></h1>
            <div class="en">Sales Invoice</div>
        </div>
        <div>
            <div><?php echo megawoo_te('number'); ?> / No. <span class="number"><?php echo megawoo_h($data['invoice_number']); ?></span></div>
            <div><?php echo megawoo_te('date'); ?> / Date <span class="number"><?php echo megawoo_h($data['date']); ?></span></div>
        </div>
    </div>
    <div class="bi-parties">
        <div>
            <h3><?php echo megawoo_te('seller'); ?> / Seller</h3>
            <p><?php echo megawoo_h($seller['name']); ?></p>
            <p><?php echo megawoo_h(megawoo_dash($seller['address'])); ?></p>
        </div>
        <div>
            <h3><?php echo megawoo_te('buyer'); ?> / Buyer</h3>
            <p><?php echo megawoo_h($buyer['name']); ?></p>
            <p><?php echo megawoo_h($buyer['address']); ?></p>
        </div>
    </div>
    <table class="items-table">
        <thead><tr><th><?php echo megawoo_te('row'); ?> / #</th><th><?php echo megawoo_te('description'); ?> / Description</th><th><?php echo megawoo_te('qty'); ?> / Qty</th><th><?php echo megawoo_te('amount'); ?> / Amount</th></tr></thead>
        <tbody>
        <?php foreach ($data['items'] as $item) : ?>
            <tr>
                <td><?php echo megawoo_h($item['row']); ?></td>
                <td class="name"><?php echo megawoo_h($item['name']); ?></td>
                <td><?php echo megawoo_h($item['quantity']); ?></td>
                <td class="ltr"><?php echo megawoo_n($item['final_price']); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="bi-total"><?php echo megawoo_te('sum'); ?> / Total: <strong><?php echo megawoo_n($data['totals']['grand_total']); ?></strong> <?php echo megawoo_h($data['currency_label']); ?></div>
    <?php include MEGAWOO_DIR . 'templates/partials/notes.php'; ?>
    <?php include MEGAWOO_DIR . 'templates/partials/signatures.php'; ?>
</div>
