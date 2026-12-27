<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="invoice-container">
    <div class="compact-head">
        <?php include MEGAWOO_DIR . 'templates/partials/logos.php'; ?>
        <div>
            <h1><?php echo megawoo_h($data['title']); ?></h1>
            <div><?php echo megawoo_h($seller['name']); ?> | <?php echo megawoo_h($data['invoice_number']); ?> | <?php echo megawoo_h($data['date']); ?></div>
        </div>
        <div class="compact-buyer"><?php echo megawoo_te('buyer'); ?>: <?php echo megawoo_h($buyer['name']); ?><br><?php echo megawoo_h($buyer['phone']); ?></div>
    </div>
    <table class="items-table">
        <thead><tr><th>#</th><th><?php echo megawoo_te('item'); ?></th><th><?php echo megawoo_te('qty'); ?></th><th><?php echo megawoo_te('price'); ?></th><th><?php echo megawoo_te('amount'); ?></th></tr></thead>
        <tbody>
        <?php foreach ($data['items'] as $item) : ?>
            <tr>
                <td><?php echo megawoo_h($item['row']); ?></td>
                <td class="name"><?php echo megawoo_h($item['name']); ?><?php if ($item['code']) : ?> <small class="number"><?php echo megawoo_h($item['code']); ?></small><?php endif; ?></td>
                <td><?php echo megawoo_h($item['quantity']); ?></td>
                <td class="ltr"><?php echo megawoo_n($item['unit_price']); ?></td>
                <td class="ltr"><?php echo megawoo_n($item['final_price']); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="compact-total"><?php echo megawoo_te('sum'); ?>: <strong><?php echo megawoo_n($data['totals']['grand_total']); ?></strong> <?php echo megawoo_h($data['currency_label']); ?></div>
    <?php include MEGAWOO_DIR . 'templates/partials/notes.php'; ?>
    <?php include MEGAWOO_DIR . 'templates/partials/signatures.php'; ?>
</div>
