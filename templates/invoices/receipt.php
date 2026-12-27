<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="invoice-container">
    <div class="receipt-center">
        <?php include MEGAWOO_DIR . 'templates/partials/logos.php'; ?>
        <h1><?php echo megawoo_h($seller['name']); ?></h1>
        <div><?php echo megawoo_h($data['title']); ?></div>
        <div class="number"><?php echo megawoo_h($data['invoice_number']); ?> · <?php echo megawoo_h($data['date']); ?></div>
    </div>
    <div class="receipt-line"></div>
    <div><?php echo megawoo_te('buyer'); ?>: <?php echo megawoo_h($buyer['name']); ?></div>
    <div><?php echo megawoo_te('phone'); ?>: <span class="number"><?php echo megawoo_h($buyer['phone']); ?></span></div>
    <div class="receipt-line"></div>
    <?php foreach ($data['items'] as $item) : ?>
        <div class="receipt-item">
            <div><?php echo megawoo_h($item['name']); ?></div>
            <div class="receipt-row"><span><?php echo megawoo_h($item['quantity']); ?> × <?php echo megawoo_n($item['unit_price']); ?></span><strong class="ltr"><?php echo megawoo_n($item['final_price']); ?></strong></div>
        </div>
    <?php endforeach; ?>
    <div class="receipt-line"></div>
    <div class="receipt-row total"><span><?php echo megawoo_te('sum'); ?></span><strong><?php echo megawoo_n($data['totals']['grand_total']); ?> <?php echo megawoo_h($data['currency_label']); ?></strong></div>
    <?php include MEGAWOO_DIR . 'templates/partials/notes.php'; ?>
    <div class="receipt-center thanks"><?php echo megawoo_te('thanks'); ?></div>
</div>
