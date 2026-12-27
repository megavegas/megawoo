<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="invoice-container">
    <div class="land-head">
        <?php include MEGAWOO_DIR . 'templates/partials/logos.php'; ?>
        <div>
            <h1><?php echo megawoo_h($data['title']); ?> <?php echo megawoo_te('wholesale'); ?></h1>
            <div><?php echo megawoo_h($seller['name']); ?></div>
        </div>
        <div>
            <div><?php echo megawoo_te('number'); ?> <span class="number"><?php echo megawoo_h($data['invoice_number']); ?></span></div>
            <div><?php echo megawoo_te('date'); ?> <span class="number"><?php echo megawoo_h($data['date']); ?></span></div>
            <div><?php echo megawoo_te('buyer'); ?>: <?php echo megawoo_h($buyer['name']); ?></div>
        </div>
    </div>
    <table class="items-table">
        <thead>
            <tr>
                <th>#</th><th><?php echo megawoo_te('code_short'); ?></th><th><?php echo megawoo_te('description'); ?></th><th><?php echo megawoo_te('qty'); ?></th><th><?php echo megawoo_te('unit'); ?></th><th><?php echo megawoo_te('price'); ?></th><th><?php echo megawoo_te('discount'); ?></th><?php if ($show_vat) : ?><th><?php echo megawoo_label($tax_name); ?></th><?php endif; ?><th><?php echo megawoo_te('amount'); ?></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($data['items'] as $item) : ?>
            <tr>
                <td><?php echo megawoo_h($item['row']); ?></td>
                <td class="number"><?php echo megawoo_h(megawoo_dash($item['code'])); ?></td>
                <td class="name"><?php echo megawoo_h($item['name']); ?></td>
                <td><?php echo megawoo_h($item['quantity']); ?></td>
                <td><?php echo megawoo_h($item['unit']); ?></td>
                <td class="ltr"><?php echo megawoo_n($item['unit_price']); ?></td>
                <td class="ltr"><?php echo megawoo_n($item['discount']); ?></td>
                <?php if ($show_vat) : ?><td class="ltr"><?php echo megawoo_n($item['vat']); ?></td><?php endif; ?>
                <td class="ltr"><?php echo megawoo_n($item['final_price']); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><td colspan="<?php echo $show_vat ? 8 : 7; ?>"><?php echo megawoo_te('grand_short'); ?></td><td class="ltr"><?php echo megawoo_n($data['totals']['grand_total']); ?></td></tr>
        </tfoot>
    </table>
    <?php include MEGAWOO_DIR . 'templates/partials/notes.php'; ?>
    <?php include MEGAWOO_DIR . 'templates/partials/signatures.php'; ?>
</div>
