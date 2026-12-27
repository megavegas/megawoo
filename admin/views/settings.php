<?php
if (!defined('ABSPATH')) {
    exit;
}

$media_fields = [
    'logo_id' => 'لوگوی اصلی',
    'logo2_id' => 'لوگوی دوم',
    'stamp_id' => 'مهر',
    'signature_id' => 'امضا',
];
?>
<div class="wrap megawoo-wrap" dir="rtl">
    <h1>تنظیمات مگاوو</h1>
    <p>این اطلاعات روی فاکتور چاپ می‌شود. هر فروشگاه می‌تواند مشخصات خودش را وارد کند.</p>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="megawoo-settings">
        <input type="hidden" name="action" value="megawoo_save_settings">
        <?php wp_nonce_field('megawoo_save_settings'); ?>

        <h2>بازار و زبان فاکتور</h2>
        <table class="form-table" role="presentation">
            <tr>
                <th>استاندارد بازار</th>
                <td>
                    <select name="market_region">
                        <?php foreach (MegaWoo_Locale::regions() as $id => $region) : ?>
                            <option value="<?php echo esc_attr($id); ?>" <?php selected($settings['market_region'] ?? 'iran', $id); ?>><?php echo esc_html($region['label']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="description">زبان، جهت صفحه، تقویم، اعشار، برچسب مالیات و عنوان فاکتور از همین انتخاب ساخته می‌شود. ایران پیش‌فرض است.</p>
                </td>
            </tr>
            <tr>
                <th>زبان فاکتور</th>
                <td>
                    <select name="invoice_lang">
                        <option value="auto" <?php selected($settings['invoice_lang'] ?? 'auto', 'auto'); ?>>مطابق بازار</option>
                        <?php foreach (MegaWoo_I18n::languages() as $code => $label) : ?>
                            <option value="<?php echo esc_attr($code); ?>" <?php selected($settings['invoice_lang'] ?? 'auto', $code); ?>><?php echo esc_html($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
        </table>

        <h2>اطلاعات شرکت</h2>
        <table class="form-table" role="presentation">
            <tr><th>نام شرکت</th><td><input type="text" name="company_name" class="regular-text" value="<?php echo esc_attr($settings['company_name']); ?>"></td></tr>
            <tr><th>نام تجاری</th><td><input type="text" name="trade_name" class="regular-text" value="<?php echo esc_attr($settings['trade_name']); ?>"></td></tr>
            <tr><th>شناسه ملی</th><td><input type="text" name="national_id" class="regular-text" value="<?php echo esc_attr($settings['national_id']); ?>"></td></tr>
            <tr><th>شماره اقتصادی</th><td><input type="text" name="economic_code" class="regular-text" value="<?php echo esc_attr($settings['economic_code']); ?>"></td></tr>
            <tr><th>شماره ثبت</th><td><input type="text" name="registration_number" class="regular-text" value="<?php echo esc_attr($settings['registration_number']); ?>"></td></tr>
            <tr><th>شماره VAT اروپا</th><td><input type="text" name="vat_number" class="regular-text" value="<?php echo esc_attr($settings['vat_number'] ?? ''); ?>"></td></tr>
            <tr><th>شماره مالیاتی عربی TRN</th><td><input type="text" name="trn" class="regular-text" value="<?php echo esc_attr($settings['trn'] ?? ''); ?>"></td></tr>
            <tr><th>EIN آمریکا</th><td><input type="text" name="ein" class="regular-text" value="<?php echo esc_attr($settings['ein'] ?? ''); ?>"></td></tr>
            <tr><th>کد اعتبار چین USCC</th><td><input type="text" name="uscc" class="regular-text" value="<?php echo esc_attr($settings['uscc'] ?? ''); ?>"></td></tr>
            <tr><th>GSTIN هند</th><td><input type="text" name="gstin" class="regular-text" value="<?php echo esc_attr($settings['gstin'] ?? ''); ?>"></td></tr>
            <tr><th>استان</th><td><input type="text" name="state" class="regular-text" value="<?php echo esc_attr($settings['state']); ?>"></td></tr>
            <tr><th>شهر</th><td><input type="text" name="city" class="regular-text" value="<?php echo esc_attr($settings['city']); ?>"></td></tr>
            <tr><th>نشانی</th><td><input type="text" name="address" class="large-text" value="<?php echo esc_attr($settings['address']); ?>"></td></tr>
            <tr><th>کدپستی</th><td><input type="text" name="postal_code" class="regular-text" value="<?php echo esc_attr($settings['postal_code']); ?>"></td></tr>
            <tr><th>تلفن</th><td><input type="text" name="phone" class="regular-text" value="<?php echo esc_attr($settings['phone']); ?>"></td></tr>
            <tr><th>نمابر</th><td><input type="text" name="fax" class="regular-text" value="<?php echo esc_attr($settings['fax']); ?>"></td></tr>
            <tr><th>ایمیل</th><td><input type="email" name="email" class="regular-text" value="<?php echo esc_attr($settings['email']); ?>"></td></tr>
            <tr><th>وب‌سایت</th><td><input type="text" name="website" class="regular-text" value="<?php echo esc_attr($settings['website']); ?>"></td></tr>
        </table>

        <h2>اطلاعات مالی</h2>
        <table class="form-table" role="presentation">
            <tr>
                <th>مالیات</th>
                <td>
                    <select name="vat_mode">
                        <option value="woocommerce" <?php selected($settings['vat_mode'], 'woocommerce'); ?>>از مالیات خود سفارش ووکامرس</option>
                        <option value="custom" <?php selected($settings['vat_mode'], 'custom'); ?>>نرخ ثابت مگاوو</option>
                        <option value="none" <?php selected($settings['vat_mode'], 'none'); ?>>بدون مالیات روی فاکتور</option>
                    </select>
                </td>
            </tr>
            <tr><th>نرخ مالیات ثابت</th><td><input type="number" step="0.01" min="0" max="100" name="vat_rate" value="<?php echo esc_attr($settings['vat_rate']); ?>"> درصد</td></tr>
            <tr><th>قیمت‌ها شامل مالیات است</th><td><label><input type="checkbox" name="prices_include_vat" value="1" <?php checked($settings['prices_include_vat'], '1'); ?>> بله، فقط وقتی نرخ ثابت انتخاب شده باشد</label></td></tr>
            <tr><th>برچسب واحد پول</th><td><input type="text" name="currency_label" class="regular-text" value="<?php echo esc_attr($settings['currency_label']); ?>" placeholder="ریال یا تومان"></td></tr>
            <tr><th>نام بانک</th><td><input type="text" name="bank_name" class="regular-text" value="<?php echo esc_attr($settings['bank_name']); ?>"></td></tr>
            <tr><th>شعبه</th><td><input type="text" name="bank_branch" class="regular-text" value="<?php echo esc_attr($settings['bank_branch']); ?>"></td></tr>
            <tr><th>صاحب حساب</th><td><input type="text" name="account_holder" class="regular-text" value="<?php echo esc_attr($settings['account_holder']); ?>"></td></tr>
            <tr><th>شماره حساب</th><td><input type="text" name="account_number" class="regular-text" value="<?php echo esc_attr($settings['account_number']); ?>"></td></tr>
            <tr><th>شبا</th><td><input type="text" name="iban" class="regular-text" value="<?php echo esc_attr($settings['iban']); ?>"></td></tr>
            <tr><th>شماره کارت</th><td><input type="text" name="card_number" class="regular-text" value="<?php echo esc_attr($settings['card_number']); ?>"></td></tr>
            <tr><th>نمایش حساب روی فاکتور</th><td><label><input type="checkbox" name="show_bank" value="1" <?php checked($settings['show_bank'], '1'); ?>> نمایش داده شود</label></td></tr>
        </table>

        <h2>لوگو و مهر</h2>
        <table class="form-table" role="presentation">
            <?php foreach ($media_fields as $key => $label) :
                $id = (int) $settings[$key];
                $url = MegaWoo_Settings::media_url($id);
                ?>
                <tr>
                    <th><?php echo esc_html($label); ?></th>
                    <td>
                        <input type="hidden" name="<?php echo esc_attr($key); ?>" id="megawoo-<?php echo esc_attr($key); ?>" value="<?php echo esc_attr((string) $id); ?>">
                        <div class="megawoo-media-preview" data-preview="<?php echo esc_attr($key); ?>">
                            <?php if ($url) : ?>
                                <img src="<?php echo esc_url($url); ?>" alt="">
                            <?php endif; ?>
                        </div>
                        <button type="button" class="button megawoo-pick-media" data-target="megawoo-<?php echo esc_attr($key); ?>" data-preview="<?php echo esc_attr($key); ?>">انتخاب تصویر</button>
                        <button type="button" class="button megawoo-clear-media" data-target="megawoo-<?php echo esc_attr($key); ?>" data-preview="<?php echo esc_attr($key); ?>">حذف</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h2>فاکتور</h2>
        <table class="form-table" role="presentation">
            <tr>
                <th>مدل نمایش</th>
                <td>
                    <select name="invoice_template">
                        <?php foreach (MegaWoo_Templates::all() as $id => $info) : ?>
                            <option value="<?php echo esc_attr($id); ?>" <?php selected($settings['invoice_template'] ?? 'classic', $id); ?>><?php echo esc_html($info['label']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="description">ده مدل در صفحه مدل فاکتور قابل پیش‌نمایش است. فونت همه مدل‌ها ایران‌سنس است.</p>
                </td>
            </tr>
            <tr><th>عنوان فاکتور پرداخت‌شده</th><td><input type="text" name="paid_title" class="regular-text" value="<?php echo esc_attr($settings['paid_title']); ?>"></td></tr>
            <tr><th>عنوان پیش‌فاکتور</th><td><input type="text" name="unpaid_title" class="regular-text" value="<?php echo esc_attr($settings['unpaid_title']); ?>"></td></tr>
            <tr><th>شماره سفارش همان شماره فاکتور باشد</th><td><label><input type="checkbox" name="use_order_id" value="1" <?php checked($settings['use_order_id'], '1'); ?>> بله</label></td></tr>
            <tr><th>پیشوند شماره فاکتور</th><td><input type="text" name="invoice_prefix" class="regular-text" value="<?php echo esc_attr($settings['invoice_prefix']); ?>" placeholder="MW-"></td></tr>
            <tr><th>شروع شمارنده</th><td><input type="number" min="1" name="invoice_start" value="<?php echo esc_attr($settings['invoice_start']); ?>"></td></tr>
            <tr>
                <th>تقویم تاریخ</th>
                <td>
                    <select name="date_calendar">
                        <option value="auto" <?php selected($settings['date_calendar'], 'auto'); ?>>مطابق بازار</option>
                        <option value="jalali" <?php selected($settings['date_calendar'], 'jalali'); ?>>شمسی</option>
                        <option value="gregorian" <?php selected($settings['date_calendar'], 'gregorian'); ?>>میلادی</option>
                        <option value="hijri" <?php selected($settings['date_calendar'], 'hijri'); ?>>قمری</option>
                    </select>
                </td>
            </tr>
            <tr><th>امضا و مهر</th><td><label><input type="checkbox" name="show_signatures" value="1" <?php checked($settings['show_signatures'], '1'); ?>> در پایین فاکتور نمایش داده شود</label></td></tr>
            <tr><th>دانلود مشتری</th><td><label><input type="checkbox" name="customer_can_download" value="1" <?php checked($settings['customer_can_download'], '1'); ?>> مشتری از حساب کاربری فاکتور را ببیند</label></td></tr>
            <tr><th>متن پایین فاکتور</th><td><textarea name="footer_notes" rows="5" class="large-text"><?php echo esc_textarea($settings['footer_notes']); ?></textarea></td></tr>
        </table>

        <?php submit_button('ذخیره تنظیمات'); ?>
    </form>
</div>
