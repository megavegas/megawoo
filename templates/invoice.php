<?php
/**
 * Official invoice template.
 *
 * @var array $data
 * @package MegaWoo
 */

if (!defined('ABSPATH')) {
    exit;
}

$seller = $data['seller'];
$buyer = $data['buyer'];
$settings = $data['settings'];
$show_vat = $settings['vat_mode'] !== 'none';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html($data['title'] . ' - ' . $data['invoice_number']); ?></title>
    <style>
        @page { size: A4 portrait; margin: 10mm; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Tahoma, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.5;
            direction: rtl;
            background: #fff;
            color: #333;
            padding-top: 70px;
        }
        .invoice-container {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 10mm;
            background: #fff;
            border: 1px solid #ccc;
        }
        @media print {
            body { padding-top: 0; }
            .invoice-container { width: 100%; min-height: auto; border: none; padding: 0; }
            .no-print { display: none !important; }
        }
        .invoice-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2px; }
        .invoice-logo { width: 140px; display: flex; align-items: center; gap: 8px; }
        .invoice-logo img { max-width: 80px; max-height: 60px; }
        .invoice-title { flex: 1; text-align: center; }
        .invoice-title h1 { font-size: 16px; font-weight: bold; margin-bottom: 5px; }
        .invoice-meta { width: 150px; text-align: left; font-size: 10px; }
        .invoice-meta > div { margin-bottom: 4px; }
        .info-section { display: flex; border: 1px solid #333; margin-bottom: 1px; }
        .info-column { flex: 1; padding: 5px 8px; border-left: 1px solid #333; }
        .info-column:last-child { border-left: none; }
        .info-column.seller { background: #f8f9fa; }
        .info-row { display: flex; font-size: 10px; }
        .info-label { font-weight: bold; min-width: 90px; }
        .info-value { flex: 1; }
        .items-section h3 {
            font-size: 11px; font-weight: bold; padding: 5px; background: #e9ecef;
            border: 1px solid #333; border-bottom: none; text-align: center;
        }
        .items-table { width: 100%; border-collapse: collapse; font-size: 9px; }
        .items-table th, .items-table td {
            border: 1px solid #333; padding: 6px 4px; text-align: center; vertical-align: middle;
        }
        .items-table th { background: #e9ecef; font-weight: bold; }
        .items-table .product-name { text-align: right; }
        .items-table .product-code { direction: ltr; }
        .items-table tfoot td { font-weight: bold; background: #f8f9fa; }
        .total-words { margin: 8px 0; font-size: 11px; }
        .total-words strong { color: #d63384; }
        .notes { margin: 8px 0; font-size: 10px; line-height: 1.8; }
        .invoice-footer { display: flex; justify-content: space-between; gap: 12px; margin-top: 8px; }
        .footer-section {
            flex: 1; text-align: center; padding: 10px 8px; min-height: 120px;
            border: 1px dashed #555; display: flex; flex-direction: column; justify-content: space-between;
        }
        .footer-section img { max-height: 60px; max-width: 120px; margin: 0 auto; }
        .signature-line { border-top: 1px dashed #555; margin-top: auto; padding-top: 8px; font-size: 9px; color: #444; }
        .print-toolbar {
            position: fixed; top: 0; left: 0; right: 0;
            background: linear-gradient(135deg, #1d4e89 0%, #163a66 100%);
            padding: 12px 20px; display: flex; justify-content: center; align-items: center; gap: 15px; z-index: 1000;
        }
        .print-toolbar .btn {
            display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border: none;
            border-radius: 8px; font-family: Tahoma, Arial, sans-serif; font-size: 13px; font-weight: bold; cursor: pointer;
        }
        .btn-print { background: #fff; color: #1d4e89; }
        .btn-download { background: #28a745; color: #fff; }
        .btn-back { background: rgba(255,255,255,0.2); color: #fff; }
        .invoice-info { color: #fff; font-size: 12px; margin-right: auto; }
        .number { font-family: Tahoma, Arial, sans-serif; direction: ltr; display: inline-block; }
        .ltr { direction: ltr; }
    </style>
</head>
<body>
    <div class="print-toolbar no-print">
        <button type="button" class="btn btn-print" onclick="window.print()">چاپ فاکتور</button>
        <button type="button" class="btn btn-download" onclick="downloadPDF()">دانلود PDF</button>
        <button type="button" class="btn btn-back" onclick="history.back()">بازگشت</button>
        <span class="invoice-info">فاکتور شماره: <?php echo esc_html($data['invoice_number']); ?></span>
    </div>

    <div class="invoice-container">
        <div class="invoice-header">
            <div class="invoice-logo">
                <?php if ($data['logo_url']) : ?>
                    <img src="<?php echo esc_url($data['logo_url']); ?>" alt="">
                <?php endif; ?>
                <?php if ($data['logo2_url']) : ?>
                    <img src="<?php echo esc_url($data['logo2_url']); ?>" alt="">
                <?php endif; ?>
            </div>
            <div class="invoice-title">
                <h1><?php echo esc_html($data['title']); ?></h1>
            </div>
            <div class="invoice-meta">
                <div>شماره: <strong class="number"><?php echo esc_html($data['invoice_number']); ?></strong></div>
                <div>تاریخ: <strong class="number"><?php echo esc_html($data['date']); ?></strong></div>
            </div>
        </div>

        <div class="info-section">
            <div class="info-column seller">
                <div class="info-row"><span class="info-label">فروشنده:</span><span class="info-value"><?php echo esc_html($seller['name']); ?></span></div>
                <div class="info-row"><span class="info-label">شناسه ملی:</span><span class="info-value number"><?php echo esc_html($seller['national_id'] ?: '-'); ?></span></div>
                <div class="info-row"><span class="info-label">شماره اقتصادی:</span><span class="info-value number"><?php echo esc_html($seller['economic_code'] ?: '-'); ?></span></div>
                <div class="info-row"><span class="info-label">شماره ثبت:</span><span class="info-value number"><?php echo esc_html($seller['registration_number'] ?: '-'); ?></span></div>
                <div class="info-row"><span class="info-label">استان / شهر:</span><span class="info-value"><?php echo esc_html(trim($seller['state'] . ' / ' . $seller['city'], ' /') ?: '-'); ?></span></div>
                <div class="info-row"><span class="info-label">نشانی:</span><span class="info-value"><?php echo esc_html($seller['address'] ?: '-'); ?></span></div>
                <div class="info-row"><span class="info-label">کدپستی:</span><span class="info-value number"><?php echo esc_html($seller['postal_code'] ?: '-'); ?></span></div>
                <div class="info-row"><span class="info-label">تلفن:</span><span class="info-value number"><?php echo esc_html($seller['phone'] ?: '-'); ?></span></div>
                <?php if (!empty($seller['show_bank'])) : ?>
                    <div class="info-row" style="margin-top:8px;padding-top:8px;border-top:1px dashed #ccc;"><span class="info-label">بانک:</span><span class="info-value"><?php echo esc_html($seller['bank_name'] ?: '-'); ?></span></div>
                    <div class="info-row"><span class="info-label">صاحب حساب:</span><span class="info-value"><?php echo esc_html($seller['account_holder'] ?: '-'); ?></span></div>
                    <div class="info-row"><span class="info-label">شماره حساب:</span><span class="info-value number"><?php echo esc_html($seller['account_number'] ?: '-'); ?></span></div>
                    <div class="info-row"><span class="info-label">شبا:</span><span class="info-value number"><?php echo esc_html($seller['iban'] ?: '-'); ?></span></div>
                    <div class="info-row"><span class="info-label">کارت:</span><span class="info-value number"><?php echo esc_html($seller['card_number'] ?: '-'); ?></span></div>
                <?php endif; ?>
            </div>
            <div class="info-column">
                <div class="info-row"><span class="info-label">نام خریدار:</span><span class="info-value"><?php echo esc_html($buyer['name']); ?></span></div>
                <?php if ($buyer['company'] !== '') : ?>
                    <div class="info-row"><span class="info-label">شرکت خریدار:</span><span class="info-value"><?php echo esc_html($buyer['company']); ?></span></div>
                <?php endif; ?>
                <div class="info-row"><span class="info-label">شماره اقتصادی:</span><span class="info-value number"><?php echo esc_html($buyer['economic_code'] ?: '-'); ?></span></div>
                <div class="info-row"><span class="info-label">کد/شناسه ملی:</span><span class="info-value number"><?php echo esc_html($buyer['national_id']); ?></span></div>
                <div class="info-row"><span class="info-label">استان:</span><span class="info-value"><?php echo esc_html($buyer['state']); ?></span></div>
                <div class="info-row"><span class="info-label">شهرستان:</span><span class="info-value"><?php echo esc_html($buyer['city']); ?></span></div>
                <div class="info-row"><span class="info-label">نشانی:</span><span class="info-value"><?php echo esc_html($buyer['address']); ?></span></div>
                <div class="info-row"><span class="info-label">کدپستی:</span><span class="info-value number"><?php echo esc_html($buyer['postal_code']); ?></span></div>
                <div class="info-row"><span class="info-label">تلفن:</span><span class="info-value number"><?php echo esc_html($buyer['phone']); ?></span></div>
            </div>
        </div>

        <div class="items-section">
            <h3>مشخصات کالا یا خدمات مورد معامله</h3>
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width:25px;">#</th>
                        <th style="width:100px;">کد کالا</th>
                        <th>شرح کالا یا خدمات</th>
                        <th style="width:50px;">تعداد</th>
                        <th style="width:45px;">واحد</th>
                        <th style="width:100px;">بهای واحد</th>
                        <?php if ($show_vat) : ?><th style="width:80px;">مالیات</th><?php endif; ?>
                        <th style="width:110px;">مبلغ کل (<?php echo esc_html($data['currency_label']); ?>)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['items'] as $item) : ?>
                    <tr>
                        <td><?php echo esc_html((string) $item['row']); ?></td>
                        <td class="product-code"><?php echo esc_html($item['code'] ?: '-'); ?></td>
                        <td class="product-name"><?php echo esc_html($item['name']); ?></td>
                        <td><?php echo esc_html((string) $item['quantity']); ?></td>
                        <td><?php echo esc_html($item['unit']); ?></td>
                        <td class="ltr"><?php echo esc_html(number_format((float) $item['unit_price'])); ?></td>
                        <?php if ($show_vat) : ?><td class="ltr"><?php echo esc_html(number_format((float) $item['vat'])); ?></td><?php endif; ?>
                        <td class="ltr"><strong><?php echo esc_html(number_format((float) $item['final_price'])); ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <?php $colspan = $show_vat ? 7 : 6; ?>
                    <tr>
                        <td colspan="3">جمع آیتم‌ها</td>
                        <td><?php echo esc_html((string) $data['totals']['quantity']); ?></td>
                        <td>-</td>
                        <td>-</td>
                        <?php if ($show_vat) : ?><td class="ltr"><?php echo esc_html(number_format((float) $data['totals']['vat'])); ?></td><?php endif; ?>
                        <td class="ltr"><?php echo esc_html(number_format((float) $data['totals']['subtotal'])); ?></td>
                    </tr>
                    <?php foreach ($data['discounts'] as $discount) : ?>
                    <tr style="background:#d4edda;">
                        <td colspan="<?php echo (int) $colspan; ?>">تخفیف: <?php echo esc_html($discount['name']); ?></td>
                        <td class="ltr">- <?php echo esc_html(number_format((float) $discount['amount'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if ($show_vat) : ?>
                    <tr>
                        <td colspan="<?php echo (int) $colspan; ?>">مالیات بر ارزش افزوده</td>
                        <td class="ltr"><?php echo esc_html(number_format((float) $data['totals']['vat'])); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr style="background:#e9ecef;">
                        <td colspan="<?php echo (int) $colspan; ?>"><strong>جمع کل فاکتور</strong></td>
                        <td class="ltr"><strong style="color:#d63384;"><?php echo esc_html(number_format((float) $data['totals']['grand_total'])); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="total-words">
            مبلغ به حروف: <strong><?php echo esc_html($data['total_in_words']); ?></strong>
        </div>

        <?php if ($data['payment_method'] || $data['transaction_id']) : ?>
            <div class="notes">
                <?php if ($data['payment_method']) : ?><div>روش پرداخت: <?php echo esc_html($data['payment_method']); ?></div><?php endif; ?>
                <?php if ($data['transaction_id']) : ?><div>کد پیگیری: <span class="number"><?php echo esc_html($data['transaction_id']); ?></span></div><?php endif; ?>
                <?php if ($data['is_paid']) : ?><div><strong style="color:green;">این سفارش پرداخت شده است.</strong></div><?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($settings['footer_notes'])) : ?>
            <div class="notes"><?php echo nl2br(esc_html($settings['footer_notes'])); ?></div>
        <?php endif; ?>
        <?php if (!empty($data['customer_note'])) : ?>
            <div class="notes"><strong>یادداشت مشتری:</strong> <?php echo esc_html($data['customer_note']); ?></div>
        <?php endif; ?>

        <?php if ($settings['show_signatures'] === '1') : ?>
        <div class="invoice-footer">
            <div class="footer-section">
                <h4>مهر و امضای فروشنده</h4>
                <?php if ($data['stamp_url']) : ?><img src="<?php echo esc_url($data['stamp_url']); ?>" alt=""><?php endif; ?>
                <?php if ($data['signature_url']) : ?><img src="<?php echo esc_url($data['signature_url']); ?>" alt=""><?php endif; ?>
                <div class="signature-line">محل امضا و مهر</div>
            </div>
            <div class="footer-section">
                <h4>امضای خریدار</h4>
                <div class="signature-line">محل امضا و اثر انگشت</div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script src="<?php echo esc_url(MEGAWOO_URL . 'assets/js/html2canvas.min.js'); ?>"></script>
    <script src="<?php echo esc_url(MEGAWOO_URL . 'assets/js/jspdf.umd.min.js'); ?>"></script>
    <script>
    function downloadPDF() {
        var btn = document.querySelector('.btn-download');
        var originalText = btn.innerHTML;
        btn.innerHTML = 'در حال ایجاد...';
        btn.disabled = true;
        var element = document.querySelector('.invoice-container');
        var invoiceNumber = <?php echo wp_json_encode($data['invoice_number']); ?>;
        var toolbar = document.querySelector('.print-toolbar');
        toolbar.style.display = 'none';
        document.body.style.paddingTop = '0';
        html2canvas(element, { scale: 2, useCORS: true, logging: false, backgroundColor: '#ffffff' }).then(function (canvas) {
            var jsPDF = window.jspdf.jsPDF;
            var pdf = new jsPDF('p', 'mm', 'a4');
            var imgWidth = 210;
            var pageHeight = 297;
            var imgHeight = (canvas.height * imgWidth) / canvas.width;
            var heightLeft = imgHeight;
            var position = 0;
            var img = canvas.toDataURL('image/jpeg', 0.95);
            pdf.addImage(img, 'JPEG', 0, position, imgWidth, imgHeight);
            heightLeft -= pageHeight;
            while (heightLeft > 0) {
                position = heightLeft - imgHeight;
                pdf.addPage();
                pdf.addImage(img, 'JPEG', 0, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;
            }
            pdf.save('invoice-' + invoiceNumber + '.pdf');
            toolbar.style.display = 'flex';
            document.body.style.paddingTop = '70px';
            btn.innerHTML = originalText;
            btn.disabled = false;
        }).catch(function () {
            alert('خطا در ایجاد PDF. از چاپ استفاده کنید.');
            toolbar.style.display = 'flex';
            document.body.style.paddingTop = '70px';
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }
    </script>
</body>
</html>
