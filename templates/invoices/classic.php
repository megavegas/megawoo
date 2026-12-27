<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="invoice-container">
    <div class="invoice-header">
        <?php include MEGAWOO_DIR . 'templates/partials/logos.php'; ?>
        <div class="invoice-title"><h1><?php echo megawoo_h($data['title']); ?></h1></div>
        <div class="invoice-meta">
            <div><?php echo megawoo_te('number'); ?>: <strong class="number"><?php echo megawoo_h($data['invoice_number']); ?></strong></div>
            <div><?php echo megawoo_te('date'); ?>: <strong class="number"><?php echo megawoo_h($data['date']); ?></strong></div>
        </div>
    </div>
    <div class="info-section">
        <div class="info-column seller">
            <div class="info-row"><span class="info-label"><?php echo megawoo_te('seller'); ?>:</span><span><?php echo megawoo_h($seller['name']); ?></span></div>
            <div class="info-row"><span class="info-label"><?php echo megawoo_label($id_label); ?>:</span><span class="number"><?php echo megawoo_h(megawoo_dash($seller_id)); ?></span></div>
            <div class="info-row"><span class="info-label"><?php echo megawoo_label($tax_id_label); ?>:</span><span class="number"><?php echo megawoo_h(megawoo_dash($seller_tax)); ?></span></div>
            <div class="info-row"><span class="info-label"><?php echo megawoo_te('registration'); ?>:</span><span class="number"><?php echo megawoo_h(megawoo_dash($seller['registration_number'])); ?></span></div>
            <div class="info-row"><span class="info-label"><?php echo megawoo_te('address'); ?>:</span><span><?php echo megawoo_h(megawoo_dash($seller['address'])); ?></span></div>
            <div class="info-row"><span class="info-label"><?php echo megawoo_te('phone'); ?>:</span><span class="number"><?php echo megawoo_h(megawoo_dash($seller['phone'])); ?></span></div>
            <?php if (!empty($seller['show_bank'])) : ?>
                <div class="info-row"><span class="info-label"><?php echo megawoo_te('iban'); ?>:</span><span class="number"><?php echo megawoo_h(megawoo_dash($seller['iban'])); ?></span></div>
            <?php endif; ?>
        </div>
        <div class="info-column">
            <div class="info-row"><span class="info-label"><?php echo megawoo_te('buyer'); ?>:</span><span><?php echo megawoo_h($buyer['name']); ?></span></div>
            <div class="info-row"><span class="info-label"><?php echo megawoo_te('buyer_id'); ?>:</span><span class="number"><?php echo megawoo_h($buyer_id); ?></span></div>
            <div class="info-row"><span class="info-label"><?php echo megawoo_te('state_city'); ?>:</span><span><?php echo megawoo_h($buyer['state'] . ' / ' . $buyer['city']); ?></span></div>
            <div class="info-row"><span class="info-label"><?php echo megawoo_te('address'); ?>:</span><span><?php echo megawoo_h($buyer['address']); ?></span></div>
            <div class="info-row"><span class="info-label"><?php echo megawoo_te('postal'); ?>:</span><span class="number"><?php echo megawoo_h($buyer['postal_code']); ?></span></div>
            <div class="info-row"><span class="info-label"><?php echo megawoo_te('phone'); ?>:</span><span class="number"><?php echo megawoo_h($buyer['phone']); ?></span></div>
        </div>
    </div>
    <h3 class="items-title"><?php echo megawoo_te('items_title'); ?></h3>
    <table class="items-table">
        <thead><tr><th>#</th><th><?php echo megawoo_te('code'); ?></th><th><?php echo megawoo_te('description'); ?></th><th><?php echo megawoo_te('qty'); ?></th><th><?php echo megawoo_te('unit'); ?></th><th><?php echo megawoo_te('unit_price'); ?></th><?php if ($show_vat) : ?><th><?php echo megawoo_label($tax_name); ?></th><?php endif; ?><th><?php echo megawoo_te('line_total'); ?></th></tr></thead>
        <tbody>
        <?php foreach ($data['items'] as $item) : ?>
            <tr>
                <td><?php echo megawoo_h($item['row']); ?></td>
                <td class="number"><?php echo megawoo_h(megawoo_dash($item['code'])); ?></td>
                <td class="name"><?php echo megawoo_h($item['name']); ?></td>
                <td><?php echo megawoo_h($item['quantity']); ?></td>
                <td><?php echo megawoo_h($item['unit']); ?></td>
                <td class="ltr"><?php echo megawoo_n($item['unit_price']); ?></td>
                <?php if ($show_vat) : ?><td class="ltr"><?php echo megawoo_n($item['vat']); ?></td><?php endif; ?>
                <td class="ltr"><strong><?php echo megawoo_n($item['final_price']); ?></strong></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><td colspan="<?php echo $show_vat ? 7 : 6; ?>"><?php echo megawoo_te('grand_total'); ?> (<?php echo megawoo_h($data['currency_label']); ?>)</td><td class="ltr"><?php echo megawoo_n($data['totals']['grand_total']); ?></td></tr>
        </tfoot>
    </table>
    <?php include MEGAWOO_DIR . 'templates/partials/notes.php'; ?>
    <?php include MEGAWOO_DIR . 'templates/partials/signatures.php'; ?>
</div>
