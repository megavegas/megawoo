<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="invoice-container">
    <div class="brand-hero">
        <?php include MEGAWOO_DIR . 'templates/partials/logos.php'; ?>
        <div>
            <h1><?php echo megawoo_h($seller['name']); ?></h1>
            <div><?php echo megawoo_h($data['title']); ?></div>
        </div>
        <div class="brand-meta">
            <div><?php echo megawoo_h($data['invoice_number']); ?></div>
            <div><?php echo megawoo_h($data['date']); ?></div>
        </div>
    </div>
    <div class="brand-grid">
        <div>
            <h3><?php echo megawoo_te('from'); ?></h3>
            <p><?php echo megawoo_h(megawoo_dash($seller['address'])); ?></p>
            <p class="number"><?php echo megawoo_h(megawoo_dash($seller['phone'])); ?></p>
        </div>
        <div>
            <h3><?php echo megawoo_te('to'); ?></h3>
            <p><?php echo megawoo_h($buyer['name']); ?></p>
            <p><?php echo megawoo_h($buyer['address']); ?></p>
        </div>
    </div>
    <table class="items-table">
        <thead><tr><th><?php echo megawoo_te('description'); ?></th><th><?php echo megawoo_te('qty'); ?></th><th><?php echo megawoo_te('amount'); ?></th></tr></thead>
        <tbody>
        <?php foreach ($data['items'] as $item) : ?>
            <tr><td class="name"><?php echo megawoo_h($item['name']); ?></td><td><?php echo megawoo_h($item['quantity']); ?></td><td class="ltr"><?php echo megawoo_n($item['final_price']); ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="brand-sum"><?php echo megawoo_te('payable'); ?>: <strong><?php echo megawoo_n($data['totals']['grand_total']); ?></strong> <?php echo megawoo_h($data['currency_label']); ?></div>
    <?php include MEGAWOO_DIR . 'templates/partials/notes.php'; ?>
    <?php include MEGAWOO_DIR . 'templates/partials/signatures.php'; ?>
</div>
