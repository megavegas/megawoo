<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="invoice-container">
    <div class="tax-banner">صورتحساب فروش کالا و خدمات</div>
    <div class="invoice-header">
        <?php include MEGAWOO_DIR . 'templates/partials/logos.php'; ?>
        <div class="invoice-title"><h1><?php echo megawoo_h($data['title']); ?></h1></div>
        <div class="invoice-meta">شماره مالیاتی / داخلی<br><strong class="number"><?php echo megawoo_h($data['invoice_number']); ?></strong><br><?php echo megawoo_h($data['date']); ?></div>
    </div>
    <table class="party-table">
        <tr><th colspan="4">مشخصات فروشنده</th></tr>
        <tr><td>نام</td><td><?php echo megawoo_h($seller['name']); ?></td><td>شناسه ملی</td><td class="number"><?php echo megawoo_h(megawoo_dash($seller['national_id'])); ?></td></tr>
        <tr><td>شماره اقتصادی</td><td class="number"><?php echo megawoo_h(megawoo_dash($seller['economic_code'])); ?></td><td>کدپستی</td><td class="number"><?php echo megawoo_h(megawoo_dash($seller['postal_code'])); ?></td></tr>
        <tr><td>نشانی</td><td colspan="3"><?php echo megawoo_h(megawoo_dash($seller['address'])); ?></td></tr>
        <tr><th colspan="4">مشخصات خریدار</th></tr>
        <tr><td>نام</td><td><?php echo megawoo_h($buyer['name']); ?></td><td>کد ملی</td><td class="number"><?php echo megawoo_h($buyer['national_id']); ?></td></tr>
        <tr><td>نشانی</td><td colspan="3"><?php echo megawoo_h($buyer['address']); ?></td></tr>
    </table>
    <table class="items-table">
        <thead>
            <tr>
                <th>#</th><th>کد</th><th>شرح</th><th>تعداد</th><th>مبلغ واحد</th><th>مبلغ کل</th><th>تخفیف</th><th>پس از تخفیف</th><?php if ($show_vat) : ?><th>مالیات</th><?php endif; ?><th>جمع</th>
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
            <tr><td colspan="<?php echo $show_vat ? 9 : 8; ?>">جمع کل</td><td class="ltr"><?php echo megawoo_n($data['totals']['grand_total']); ?></td></tr>
        </tfoot>
    </table>
    <?php include MEGAWOO_DIR . 'templates/partials/notes.php'; ?>
    <?php include MEGAWOO_DIR . 'templates/partials/signatures.php'; ?>
</div>
