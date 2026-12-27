<?php
if (!defined('ABSPATH')) {
    exit;
}

$notice = isset($_GET['megawoo_notice']) ? sanitize_key(wp_unslash($_GET['megawoo_notice'])) : '';
$msg = isset($_GET['megawoo_msg']) ? sanitize_text_field(rawurldecode(wp_unslash($_GET['megawoo_msg']))) : '';
$export_xls = wp_nonce_url(admin_url('admin-post.php?action=megawoo_export&format=xls'), 'megawoo_export');
$export_csv = wp_nonce_url(admin_url('admin-post.php?action=megawoo_export&format=csv'), 'megawoo_export');
$sample = wp_nonce_url(admin_url('admin-post.php?action=megawoo_sample'), 'megawoo_sample');
?>
<div class="wrap megawoo-wrap" dir="rtl">
    <h1>قیمت و موجودی</h1>
    <p>قیمت عادی، قیمت فروش، و موجودی را همین‌جا عوض کنید. برای کار گروهی فایل اکسل را خروجی بگیرید، ویرایش کنید، و دوباره وارد کنید.</p>

    <?php if ($msg !== '') : ?>
        <div class="notice notice-<?php echo $notice === 'error' ? 'error' : 'success'; ?> is-dismissible"><p><?php echo esc_html($msg); ?></p></div>
    <?php endif; ?>

    <div class="megawoo-toolbar">
        <form method="get" class="megawoo-search">
            <input type="hidden" name="page" value="megawoo-catalog">
            <input type="search" name="s" value="<?php echo esc_attr($catalog['search']); ?>" placeholder="جستجوی نام یا کد کالا">
            <select name="stock">
                <option value="">همه موجودی‌ها</option>
                <option value="instock" <?php selected($catalog['stock'], 'instock'); ?>>موجود</option>
                <option value="outofstock" <?php selected($catalog['stock'], 'outofstock'); ?>>ناموجود</option>
                <option value="onbackorder" <?php selected($catalog['stock'], 'onbackorder'); ?>>پیش‌خرید</option>
            </select>
            <button class="button">فیلتر</button>
        </form>
        <div class="megawoo-actions">
            <a class="button" href="<?php echo esc_url($export_xls); ?>">خروجی اکسل</a>
            <a class="button" href="<?php echo esc_url($export_csv); ?>">خروجی CSV</a>
            <a class="button" href="<?php echo esc_url($sample); ?>">نمونه اکسل</a>
        </div>
    </div>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" enctype="multipart/form-data" class="megawoo-import">
        <input type="hidden" name="action" value="megawoo_import">
        <?php wp_nonce_field('megawoo_import'); ?>
        <label>ورود از اکسل یا CSV
            <input type="file" name="megawoo_file" accept=".csv,.xls,.xlsx,text/csv,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
        </label>
        <button class="button button-primary">اعمال فایل</button>
        <span class="description">ستون‌ها: id یا sku، regular_price، sale_price، stock_quantity، stock_status، manage_stock</span>
    </form>

    <table class="widefat striped megawoo-catalog-table">
        <thead>
            <tr>
                <th>شناسه</th>
                <th>کد</th>
                <th>نام</th>
                <th>قیمت عادی</th>
                <th>قیمت فروش</th>
                <th>موجودی</th>
                <th>وضعیت</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($catalog['items'])) : ?>
            <tr><td colspan="8">محصولی پیدا نشد.</td></tr>
        <?php endif; ?>
        <?php foreach ($catalog['items'] as $item) : ?>
            <tr data-id="<?php echo esc_attr((string) $item['id']); ?>">
                <td><?php echo esc_html((string) $item['id']); ?></td>
                <td><?php echo esc_html((string) $item['sku']); ?></td>
                <td>
                    <?php echo esc_html((string) $item['name']); ?>
                    <?php if ($item['type'] === 'variable') : ?>
                        <em>متغیر — تنوع‌ها را جدا ویرایش کنید</em>
                    <?php endif; ?>
                </td>
                <td><input type="text" class="small-text" data-field="regular_price" value="<?php echo esc_attr((string) $item['regular_price']); ?>" <?php disabled(!$item['editable']); ?>></td>
                <td><input type="text" class="small-text" data-field="sale_price" value="<?php echo esc_attr((string) $item['sale_price']); ?>" <?php disabled(!$item['editable']); ?>></td>
                <td><input type="number" class="small-text" data-field="stock_quantity" value="<?php echo esc_attr((string) $item['stock_quantity']); ?>" <?php disabled(!$item['editable']); ?>></td>
                <td>
                    <select data-field="stock_status" <?php disabled(!$item['editable']); ?>>
                        <option value="instock" <?php selected($item['stock_status'], 'instock'); ?>>موجود</option>
                        <option value="outofstock" <?php selected($item['stock_status'], 'outofstock'); ?>>ناموجود</option>
                        <option value="onbackorder" <?php selected($item['stock_status'], 'onbackorder'); ?>>پیش‌خرید</option>
                    </select>
                </td>
                <td>
                    <?php if ($item['editable']) : ?>
                        <button type="button" class="button button-small megawoo-save-row">ذخیره</button>
                        <span class="megawoo-row-status"></span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ($catalog['pages'] > 1) : ?>
        <div class="tablenav"><div class="tablenav-pages">
            <?php
            echo wp_kses_post(paginate_links([
                'base' => add_query_arg('paged', '%#%'),
                'format' => '',
                'current' => $catalog['page'],
                'total' => $catalog['pages'],
            ]));
            ?>
        </div></div>
    <?php endif; ?>
</div>
