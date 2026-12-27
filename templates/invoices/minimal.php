<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="invoice-container">
    <div class="min-head">
        <?php include MEGAWOO_DIR . 'templates/partials/logos.php'; ?>
        <h1><?php echo megawoo_h($data['title']); ?></h1>
        <div class="number"><?php echo megawoo_h($data['invoice_number']); ?> — <?php echo megawoo_h($data['date']); ?></div>
    </div>
    <p class="min-party"><strong><?php echo megawoo_h($seller['name']); ?></strong> <?php echo megawoo_te('to'); ?> <strong><?php echo megawoo_h($buyer['name']); ?></strong></p>
    <table class="items-table">
        <thead><tr><th><?php echo megawoo_te('item'); ?></th><th><?php echo megawoo_te('qty'); ?></th><th><?php echo megawoo_te('amount'); ?></th></tr></thead>
        <tbody>
        <?php foreach ($data['items'] as $item) : ?>
            <tr><td class="name"><?php echo megawoo_h($item['name']); ?></td><td><?php echo megawoo_h($item['quantity']); ?></td><td class="ltr"><?php echo megawoo_n($item['final_price']); ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p class="min-total"><?php echo megawoo_n($data['totals']['grand_total']); ?> <?php echo megawoo_h($data['currency_label']); ?></p>
    <?php include MEGAWOO_DIR . 'templates/partials/notes.php'; ?>
    <?php include MEGAWOO_DIR . 'templates/partials/signatures.php'; ?>
</div>
