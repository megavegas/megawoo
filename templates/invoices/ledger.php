<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="invoice-container">
    <div class="ledger-head">
        <div>
            <h1><?php echo megawoo_te('ledger'); ?></h1>
            <div><?php echo megawoo_h($seller['name']); ?></div>
        </div>
        <?php include MEGAWOO_DIR . 'templates/partials/logos.php'; ?>
        <div class="ledger-box">
            <div><?php echo megawoo_te('document'); ?> <?php echo megawoo_h($data['invoice_number']); ?></div>
            <div><?php echo megawoo_h($data['date']); ?></div>
        </div>
    </div>
    <div class="ledger-party"><?php echo megawoo_te('buyer_account'); ?>: <?php echo megawoo_h($buyer['name']); ?> / <?php echo megawoo_h($buyer['phone']); ?></div>
    <table class="items-table">
        <thead><tr><th><?php echo megawoo_te('row'); ?></th><th><?php echo megawoo_te('operation'); ?></th><th><?php echo megawoo_te('debit'); ?></th><th><?php echo megawoo_te('credit'); ?></th><th><?php echo megawoo_te('balance'); ?></th></tr></thead>
        <tbody>
        <?php $running = 0; foreach ($data['items'] as $item) : $running += (float) $item['final_price']; ?>
            <tr>
                <td><?php echo megawoo_h($item['row']); ?></td>
                <td class="name"><?php echo megawoo_h($item['name']); ?></td>
                <td class="ltr"><?php echo megawoo_n($item['final_price']); ?></td>
                <td>-</td>
                <td class="ltr"><?php echo megawoo_n($running); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php foreach ($data['discounts'] as $discount) : $running -= (float) $discount['amount']; ?>
            <tr>
                <td></td>
                <td class="name"><?php echo megawoo_te('discount'); ?> <?php echo megawoo_h($discount['name']); ?></td>
                <td>-</td>
                <td class="ltr"><?php echo megawoo_n($discount['amount']); ?></td>
                <td class="ltr"><?php echo megawoo_n($running); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="ledger-close"><?php echo megawoo_te('final_balance'); ?>: <strong><?php echo megawoo_n($data['totals']['grand_total']); ?></strong> <?php echo megawoo_h($data['currency_label']); ?></div>
    <?php include MEGAWOO_DIR . 'templates/partials/notes.php'; ?>
    <?php include MEGAWOO_DIR . 'templates/partials/signatures.php'; ?>
</div>
