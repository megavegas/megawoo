<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="invoice-container">
    <div class="tax-banner"><?php echo megawoo_te('tax_banner'); ?></div>
    <div class="invoice-header">
        <?php include MEGAWOO_DIR . 'templates/partials/logos.php'; ?>
        <div class="invoice-title"><h1><?php echo megawoo_h($data['title']); ?></h1></div>
        <div class="invoice-meta"><?php echo megawoo_te('tax_number'); ?><br><strong class="number"><?php echo megawoo_h($data['invoice_number']); ?></strong><br><?php echo megawoo_h($data['date']); ?></div>
    </div>
    <table class="party-table">
        <tr><th colspan="4"><?php echo megawoo_te('seller_details'); ?></th></tr>
        <tr><td><?php echo megawoo_te('name'); ?></td><td><?php echo megawoo_h($seller['name']); ?></td><td><?php echo megawoo_label($id_label); ?></td><td class="number"><?php echo megawoo_h(megawoo_dash($seller_id)); ?></td></tr>
        <tr><td><?php echo megawoo_label($tax_id_label); ?></td><td class="number"><?php echo megawoo_h(megawoo_dash($seller_tax)); ?></td><td><?php echo megawoo_te('postal'); ?></td><td class="number"><?php echo megawoo_h(megawoo_dash($seller['postal_code'])); ?></td></tr>
        <tr><td><?php echo megawoo_te('address'); ?></td><td colspan="3"><?php echo megawoo_h(megawoo_dash($seller['address'])); ?></td></tr>
        <tr><th colspan="4"><?php echo megawoo_te('buyer_details'); ?></th></tr>
        <tr><td><?php echo megawoo_te('name'); ?></td><td><?php echo megawoo_h($buyer['name']); ?></td><td><?php echo megawoo_te('buyer_id'); ?></td><td class="number"><?php echo megawoo_h($buyer_id); ?></td></tr>
        <?php if ($buyer_tax !== '') : ?>
            <tr><td><?php echo megawoo_label($tax_id_label); ?></td><td colspan="3" class="number"><?php echo megawoo_h($buyer_tax); ?></td></tr>
        <?php endif; ?>
        <tr><td><?php echo megawoo_te('address'); ?></td><td colspan="3"><?php echo megawoo_h($buyer['address']); ?></td></tr>
    </table>
    <table class="items-table">
        <thead>
            <tr>
                <th>#</th><th><?php echo megawoo_te('code_short'); ?></th><th><?php echo megawoo_te('description'); ?></th><th><?php echo megawoo_te('qty'); ?></th><th><?php echo megawoo_te('unit_price'); ?></th><th><?php echo megawoo_te('line_total'); ?></th><th><?php echo megawoo_te('discount'); ?></th><th><?php echo megawoo_te('after_discount'); ?></th><?php if ($show_vat) : ?><th><?php echo megawoo_label($tax_name); ?></th><?php endif; ?><th><?php echo megawoo_te('sum'); ?></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($data['items'] as $item) :
            $after = (float) $item['final_price'] - (float) $item['discount'];
            ?>
            <tr>
                <td><?php echo megawoo_h($item['row']); ?></td>
                <td class="number"><?php echo megawoo_h(megawoo_dash($item['code'])); ?></td>
                <td class="name"><?php echo megawoo_h($item['name']); ?></td>
                <td><?php echo megawoo_h($item['quantity']); ?></td>
                <td class="ltr"><?php echo megawoo_n($item['unit_price']); ?></td>
                <td class="ltr"><?php echo megawoo_n($item['total_price']); ?></td>
                <td class="ltr"><?php echo megawoo_n($item['discount']); ?></td>
                <td class="ltr"><?php echo megawoo_n($after); ?></td>
                <?php if ($show_vat) : ?><td class="ltr"><?php echo megawoo_n($item['vat']); ?></td><?php endif; ?>
                <td class="ltr"><?php echo megawoo_n($after + ($show_vat ? (float) $item['vat'] : 0)); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><td colspan="<?php echo $show_vat ? 9 : 8; ?>"><?php echo megawoo_te('grand_short'); ?></td><td class="ltr"><?php echo megawoo_n($data['totals']['grand_total']); ?></td></tr>
        </tfoot>
    </table>
    <?php include MEGAWOO_DIR . 'templates/partials/notes.php'; ?>
    <?php include MEGAWOO_DIR . 'templates/partials/signatures.php'; ?>
</div>
