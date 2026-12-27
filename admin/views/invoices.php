<?php
if (!defined('ABSPATH')) {
    exit;
}
$invoice = MegaWoo_Invoice::instance();
?>
<div class="wrap megawoo-wrap" dir="rtl">
    <h1>فاکتورها</h1>
    <p>هر سفارش ووکامرس را باز کنید، چاپ کنید، یا PDF بگیرید. مشخصات فروشنده از تنظیمات مگاوو می‌آید.</p>

    <form method="get" class="megawoo-search">
        <input type="hidden" name="page" value="megawoo-invoices">
        <input type="search" name="s" value="<?php echo esc_attr($search); ?>" placeholder="شماره سفارش یا نام خریدار">
        <button class="button">جستجو</button>
    </form>

    <table class="widefat striped">
        <thead>
            <tr>
                <th>سفارش</th>
                <th>تاریخ</th>
                <th>خریدار</th>
                <th>مبلغ</th>
                <th>وضعیت</th>
                <th>فاکتور</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($orders)) : ?>
            <tr><td colspan="6">سفارشی پیدا نشد.</td></tr>
        <?php endif; ?>
        <?php foreach ($orders as $order) :
            if (!$order instanceof WC_Order) {
                continue;
            }
            $url = $invoice->admin_url((int) $order->get_id());
            ?>
            <tr>
                <td>#<?php echo esc_html($order->get_order_number()); ?></td>
                <td><?php echo esc_html(MegaWoo_Jalali::format_order_date($order, (string) MegaWoo_Settings::get_value('date_calendar', 'jalali'))); ?></td>
                <td><?php echo esc_html(trim($order->get_formatted_billing_full_name()) ?: '-'); ?></td>
                <td><?php echo wp_kses_post($order->get_formatted_order_total()); ?></td>
                <td><?php echo esc_html(wc_get_order_status_name($order->get_status())); ?></td>
                <td><a class="button button-small" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener">مشاهده / PDF</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ($pages > 1) : ?>
        <div class="tablenav"><div class="tablenav-pages">
            <?php
            echo wp_kses_post(paginate_links([
                'base' => add_query_arg('paged', '%#%'),
                'format' => '',
                'current' => $page,
                'total' => $pages,
            ]));
            ?>
        </div></div>
    <?php endif; ?>
</div>
