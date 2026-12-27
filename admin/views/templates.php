<?php
if (!defined('ABSPATH')) {
    exit;
}
$invoice = MegaWoo_Invoice::instance();
?>
<div class="wrap megawoo-wrap" dir="rtl">
    <h1>مدل‌های فاکتور</h1>
    <p>ده شیوه نمایش آماده است. یکی را انتخاب کنید تا فاکتورهای بعدی با همان شکل چاپ شوند. پیش‌نمایش با داده نمونه ساخته می‌شود.</p>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="megawoo_save_settings">
        <?php wp_nonce_field('megawoo_save_settings'); ?>
        <?php
        foreach ($settings as $key => $value) {
            if ($key === 'invoice_template' || is_array($value)) {
                continue;
            }
            if (in_array($key, ['prices_include_vat', 'use_order_id', 'show_bank', 'show_signatures', 'customer_can_download'], true)) {
                if ((string) $value === '1') {
                    echo '<input type="hidden" name="' . esc_attr($key) . '" value="1">';
                }
                continue;
            }
            echo '<input type="hidden" name="' . esc_attr($key) . '" value="' . esc_attr((string) $value) . '">';
        }
        ?>
        <div class="megawoo-template-grid">
            <?php foreach ($templates as $id => $info) : ?>
                <label class="megawoo-template-card <?php echo $current === $id ? 'is-active' : ''; ?>">
                    <input type="radio" name="invoice_template" value="<?php echo esc_attr($id); ?>" <?php checked($current, $id); ?>>
                    <strong><?php echo esc_html($info['label']); ?></strong>
                    <span><?php echo esc_html($info['desc']); ?></span>
                    <a href="<?php echo esc_url($invoice->preview_url($id)); ?>" target="_blank" rel="noopener">پیش‌نمایش</a>
                </label>
            <?php endforeach; ?>
        </div>
        <?php submit_button('ذخیره مدل انتخاب‌شده'); ?>
    </form>
</div>
