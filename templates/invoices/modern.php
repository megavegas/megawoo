<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="invoice-container">
    <div class="modern-top">
        <?php include MEGAWOO_DIR . 'templates/partials/logos.php'; ?>
        <div>
            <div class="modern-kicker"><?php echo megawoo_te('sales_slip'); ?></div>
            <h1><?php echo megawoo_h($data['title']); ?></h1>
        </div>
        <div class="modern-chip">
            <div><?php echo megawoo_te('number'); ?> <?php echo megawoo_h($data['invoice_number']); ?></div>
            <div><?php echo megawoo_h($data['date']); ?></div>
        </div>
    </div>
    <div class="modern-cards">
        <div class="modern-card">
            <h3><?php echo megawoo_te('seller'); ?></h3>
            <p><?php echo megawoo_h($seller['name']); ?></p>
            <p><?php echo megawoo_h(megawoo_dash($seller['phone'])); ?></p>
            <p><?php echo megawoo_h(megawoo_dash($seller['address'])); ?></p>
        </div>
        <div class="modern-card">
            <h3><?php echo megawoo_te('buyer'); ?></h3>
            <p><?php echo megawoo_h($buyer['name']); ?></p>
            <p><?php echo megawoo_h($buyer['phone']); ?></p>
            <p><?php echo megawoo_h($buyer['address']); ?></p>
        </div>
        <div class="modern-card accent">
            <h3><?php echo megawoo_te('payable'); ?></h3>
            <p class="modern-amount"><?php echo megawoo_n($data['totals']['grand_total']); ?></p>
            <p><?php echo megawoo_h($data['currency_label']); ?></p>
        </div>
    </div>
    <div class="modern-items">
        <?php foreach ($data['items'] as $item) : ?>
            <div class="modern-item">
                <div>
                    <strong><?php echo megawoo_h($item['name']); ?></strong>
                    <div class="muted"><?php echo megawoo_h(megawoo_dash($item['code'])); ?> · <?php echo megawoo_h($item['quantity'] . ' ' . $item['unit']); ?></div>
                </div>
                <div class="ltr"><?php echo megawoo_n($item['final_price']); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php include MEGAWOO_DIR . 'templates/partials/notes.php'; ?>
    <?php include MEGAWOO_DIR . 'templates/partials/signatures.php'; ?>
</div>
