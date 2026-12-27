<?php
/**
 * Official Persian invoice for ordinary WooCommerce orders.
 *
 * @package MegaWoo
 */

if (!defined('ABSPATH')) {
    exit;
}

class MegaWoo_Invoice
{
    /** @var self|null */
    private static $instance = null;

    public static function instance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function hooks(): void
    {
        add_action('admin_post_megawoo_invoice', [$this, 'render_admin']);
        add_action('admin_post_megawoo_invoice_customer', [$this, 'render_customer']);
        add_action('admin_post_megawoo_preview_invoice', [$this, 'render_preview']);
        add_filter('woocommerce_my_account_my_orders_actions', [$this, 'account_actions'], 10, 2);
        add_action('woocommerce_order_details_after_order_table', [$this, 'account_order_button']);
        add_filter('woocommerce_admin_order_actions', [$this, 'admin_order_actions'], 20, 2);
        add_action('add_meta_boxes', [$this, 'order_metabox']);
    }

    public function render_admin(): void
    {
        if (!current_user_can('manage_woocommerce')) {
            wp_die('دسترسی ندارید.');
        }
        $order_id = isset($_GET['order_id']) ? absint($_GET['order_id']) : 0;
        check_admin_referer('megawoo_invoice_' . $order_id);
        $this->output($order_id, $this->requested_template());
    }

    public function render_customer(): void
    {
        if (!is_user_logged_in()) {
            wp_die('برای دانلود فاکتور وارد شوید.');
        }
        if (MegaWoo_Settings::get_value('customer_can_download') !== '1') {
            wp_die('دانلود فاکتور برای مشتری غیرفعال است.');
        }
        $order_id = isset($_GET['order_id']) ? absint($_GET['order_id']) : 0;
        check_admin_referer('megawoo_invoice_customer_' . $order_id);
        $order = wc_get_order($order_id);
        if (!$order || (int) $order->get_customer_id() !== get_current_user_id()) {
            wp_die('سفارش یافت نشد.');
        }
        $this->output($order_id, $this->requested_template());
    }

    public function render_preview(): void
    {
        if (!current_user_can('manage_woocommerce')) {
            wp_die('دسترسی ندارید.');
        }
        check_admin_referer('megawoo_preview_invoice');
        $template = $this->requested_template();
        $data = $this->sample_data($template);
        nocache_headers();
        $this->boot_locale($data['settings']);
        include MEGAWOO_DIR . 'templates/invoice.php';
        exit;
    }

    public function account_actions(array $actions, $order): array
    {
        if (MegaWoo_Settings::get_value('customer_can_download') !== '1' || !$order) {
            return $actions;
        }
        $actions['megawoo_invoice'] = [
            'url' => $this->customer_url((int) $order->get_id()),
            'name' => 'فاکتور',
        ];
        return $actions;
    }

    public function account_order_button($order): void
    {
        if (MegaWoo_Settings::get_value('customer_can_download') !== '1' || !$order) {
            return;
        }
        if ((int) $order->get_customer_id() !== get_current_user_id()) {
            return;
        }
        echo '<p><a class="button" href="' . esc_url($this->customer_url((int) $order->get_id())) . '" target="_blank" rel="noopener">مشاهده و دانلود فاکتور</a></p>';
    }

    public function admin_order_actions(array $actions, $order): array
    {
        if (!$order || !current_user_can('manage_woocommerce')) {
            return $actions;
        }
        $actions['megawoo_invoice'] = [
            'url' => $this->admin_url((int) $order->get_id()),
            'name' => 'فاکتور مگاوو',
            'action' => 'megawoo-invoice',
        ];
        return $actions;
    }

    public function order_metabox(): void
    {
        $screens = ['shop_order'];
        if (function_exists('wc_get_page_screen_id')) {
            $screens[] = wc_get_page_screen_id('shop-order');
        }
        foreach (array_unique($screens) as $screen) {
            add_meta_box(
                'megawoo-invoice-box',
                'فاکتور مگاوو',
                [$this, 'render_metabox'],
                $screen,
                'side',
                'high'
            );
        }
    }

    public function render_metabox($post_or_order): void
    {
        $order = $post_or_order instanceof WC_Order ? $post_or_order : wc_get_order($post_or_order->ID ?? 0);
        if (!$order) {
            echo '<p>سفارش پیدا نشد.</p>';
            return;
        }
        $url = $this->admin_url((int) $order->get_id());
        echo '<p><a class="button button-primary" href="' . esc_url($url) . '" target="_blank" rel="noopener">مشاهده / دانلود PDF</a></p>';
    }

    public function admin_url(int $order_id, string $template = ''): string
    {
        $url = admin_url('admin-post.php?action=megawoo_invoice&order_id=' . $order_id);
        if ($template !== '') {
            $url .= '&template=' . rawurlencode(MegaWoo_Templates::sanitize($template));
        }
        return wp_nonce_url($url, 'megawoo_invoice_' . $order_id);
    }

    public function preview_url(string $template = ''): string
    {
        $template = MegaWoo_Templates::sanitize($template !== '' ? $template : MegaWoo_Templates::current());
        return wp_nonce_url(
            admin_url('admin-post.php?action=megawoo_preview_invoice&template=' . rawurlencode($template)),
            'megawoo_preview_invoice'
        );
    }

    public function customer_url(int $order_id): string
    {
        return wp_nonce_url(
            admin_url('admin-post.php?action=megawoo_invoice_customer&order_id=' . $order_id),
            'megawoo_invoice_customer_' . $order_id
        );
    }

    public function output(int $order_id, string $template = ''): void
    {
        $data = $this->get_data($order_id);
        if ($data === null) {
            wp_die('سفارش یافت نشد.');
        }
        $data = $this->attach_template($data, $template, $order_id, false);
        nocache_headers();
        $this->boot_locale($data['settings']);
        include MEGAWOO_DIR . 'templates/invoice.php';
        exit;
    }

    private function requested_template(): string
    {
        $raw = isset($_GET['template']) ? sanitize_key(wp_unslash($_GET['template'])) : '';
        return $raw !== '' ? MegaWoo_Templates::sanitize($raw) : MegaWoo_Templates::current();
    }

    private function attach_template(array $data, string $template, int $order_id, bool $preview): array
    {
        $template = MegaWoo_Templates::sanitize($template !== '' ? $template : MegaWoo_Templates::current());
        $meta = MegaWoo_Templates::meta($template);
        $data['template_id'] = $template;
        $data['orientation'] = $meta['orientation'];
        $links = [];
        foreach (MegaWoo_Templates::all() as $id => $info) {
            $links[] = [
                'label' => $info['label'],
                'url' => $preview ? $this->preview_url($id) : $this->admin_url($order_id, $id),
                'active' => $id === $template,
            ];
        }
        $data['template_links'] = current_user_can('manage_woocommerce') ? $links : [];
        return $this->attach_locale($data);
    }

    private function boot_locale(array $settings): void
    {
        MegaWoo_Locale::set_context($settings);
        MegaWoo_I18n::boot($settings);
    }

    private function attach_locale(array $data): array
    {
        $settings = $data['settings'];
        $this->boot_locale($settings);
        $region = MegaWoo_Locale::current($settings);
        $data['region'] = $region;
        $data['html_lang'] = MegaWoo_I18n::lang();
        $data['html_dir'] = MegaWoo_I18n::dir();
        $data['font_stack'] = MegaWoo_I18n::font_stack();
        $data['id_label'] = $region['id_label'];
        $data['tax_id_label'] = $region['tax_id_label'];
        $data['tax_name'] = $region['tax_name'];
        return $data;
    }

    public function sample_data(string $template = ''): array
    {
        $settings = MegaWoo_Settings::get();
        $this->boot_locale($settings);
        $template = MegaWoo_Templates::sanitize($template !== '' ? $template : MegaWoo_Templates::current());
        $ids = MegaWoo_Locale::seller_ids($settings);
        $data = [
            'order_id' => 0,
            'invoice_number' => '1404-1001',
            'date' => MegaWoo_Locale::format_timestamp(time(), $settings),
            'is_paid' => true,
            'title' => MegaWoo_Settings::invoice_title(true, $settings),
            'seller' => [
                'name' => $settings['company_name'] !== '' ? $settings['company_name'] : 'فروشگاه نمونه',
                'economic_code' => $settings['economic_code'] ?: '411111111111',
                'national_id' => $settings['national_id'] ?: '14000000000',
                'id_number' => $ids['id_number'] !== '' ? $ids['id_number'] : ($settings['national_id'] ?: '14000000000'),
                'tax_id' => $ids['tax_id'] !== '' ? $ids['tax_id'] : ($settings['economic_code'] ?: '411111111111'),
                'registration_number' => $settings['registration_number'] ?: '12345',
                'state' => $settings['state'] ?: 'تهران',
                'city' => $settings['city'] ?: 'تهران',
                'address' => $settings['address'] ?: 'تهران، خیابان نمونه',
                'postal_code' => $settings['postal_code'] ?: '1911111111',
                'phone' => $settings['phone'] ?: '02100000000',
                'fax' => $settings['fax'],
                'email' => $settings['email'],
                'website' => $settings['website'],
                'bank_name' => $settings['bank_name'] ?: 'بانک نمونه',
                'bank_branch' => $settings['bank_branch'],
                'account_holder' => $settings['account_holder'],
                'account_number' => $settings['account_number'],
                'iban' => $settings['iban'] ?: 'IR000000000000000000000000',
                'card_number' => $settings['card_number'],
                'show_bank' => $settings['show_bank'] === '1',
            ],
            'buyer' => [
                'name' => 'خریدار نمونه',
                'company' => '',
                'economic_code' => '',
                'national_id' => '0012345678',
                'state' => 'تهران',
                'city' => 'تهران',
                'address' => 'خیابان آزادی',
                'postal_code' => '1411111111',
                'phone' => '09120000000',
                'email' => 'buyer@example.com',
            ],
            'items' => [
                ['row' => 1, 'code' => 'SKU-100', 'name' => 'یخچال نمونه', 'quantity' => 1, 'unit' => megawoo_t('piece'), 'unit_price' => 15000000, 'discount' => 0, 'total_price' => 15000000, 'vat' => 1500000, 'final_price' => 15000000, 'type' => 'product'],
                ['row' => 2, 'code' => 'SKU-220', 'name' => 'ماشین لباسشویی نمونه', 'quantity' => 2, 'unit' => megawoo_t('piece'), 'unit_price' => 8000000, 'discount' => 500000, 'total_price' => 16000000, 'vat' => 1550000, 'final_price' => 16000000, 'type' => 'product'],
            ],
            'discounts' => [
                ['name' => 'جشنواره', 'amount' => 500000],
            ],
            'totals' => [
                'quantity' => 3,
                'subtotal' => 31000000,
                'discount' => 500000,
                'vat' => 3050000,
                'grand_total' => 33550000,
            ],
            'total_in_words' => $this->amount_in_words(33550000, $settings),
            'currency_label' => MegaWoo_Settings::currency_label(),
            'payment_method' => 'پرداخت آنلاین',
            'transaction_id' => 'TRX-1001',
            'customer_note' => '',
            'settings' => $settings,
            'logo_url' => MegaWoo_Settings::media_url((int) $settings['logo_id']),
            'logo2_url' => MegaWoo_Settings::media_url((int) $settings['logo2_id']),
            'stamp_url' => MegaWoo_Settings::media_url((int) $settings['stamp_id']),
            'signature_url' => MegaWoo_Settings::media_url((int) $settings['signature_id']),
        ];
        return $this->attach_template($data, $template, 0, true);
    }

    public function get_data(int $order_id): ?array
    {
        $order = wc_get_order($order_id);
        if (!$order) {
            return null;
        }

        $settings = MegaWoo_Settings::get();
        $this->boot_locale($settings);
        $is_paid = $order->is_paid() || in_array($order->get_status(), ['processing', 'completed'], true);
        $items = $this->collect_items($order, $settings);
        $discounts = $this->collect_discounts($order);
        $totals = $this->calculate_totals($order, $items, $discounts, $settings);
        $invoice_number = $this->invoice_number($order, $settings);

        return [
            'order_id' => $order_id,
            'invoice_number' => $invoice_number,
            'date' => MegaWoo_Locale::format_order_date($order, $settings),
            'is_paid' => $is_paid,
            'title' => MegaWoo_Settings::invoice_title($is_paid, $settings),
            'seller' => $this->seller($settings),
            'buyer' => $this->buyer($order, $settings),
            'items' => $items,
            'discounts' => $discounts,
            'totals' => $totals,
            'total_in_words' => $this->amount_in_words($totals['grand_total'], $settings),
            'currency_label' => MegaWoo_Settings::currency_label(),
            'payment_method' => $order->get_payment_method_title(),
            'transaction_id' => $order->get_transaction_id(),
            'customer_note' => $order->get_customer_note(),
            'settings' => $settings,
            'logo_url' => MegaWoo_Settings::media_url((int) $settings['logo_id']),
            'logo2_url' => MegaWoo_Settings::media_url((int) $settings['logo2_id']),
            'stamp_url' => MegaWoo_Settings::media_url((int) $settings['stamp_id']),
            'signature_url' => MegaWoo_Settings::media_url((int) $settings['signature_id']),
        ];
    }

    private function invoice_number($order, array $settings): string
    {
        $existing = (string) $order->get_meta('_megawoo_invoice_number');
        if ($existing !== '') {
            return $existing;
        }

        if ($settings['use_order_id'] === '1') {
            $number = (string) $order->get_order_number();
        } else {
            $seq = (int) get_option('megawoo_invoice_seq', 1000);
            $seq++;
            update_option('megawoo_invoice_seq', $seq, false);
            $number = (string) $seq;
        }

        $prefix = trim((string) $settings['invoice_prefix']);
        $full = $prefix !== '' ? $prefix . $number : $number;
        $order->update_meta_data('_megawoo_invoice_number', $full);
        $order->save();
        return $full;
    }

    private function seller(array $settings): array
    {
        $name = trim((string) $settings['company_name']);
        if ($settings['trade_name'] !== '') {
            $name .= ($name !== '' ? ' (' . $settings['trade_name'] . ')' : $settings['trade_name']);
        }
        $ids = MegaWoo_Locale::seller_ids($settings);
        return [
            'name' => $name !== '' ? $name : get_bloginfo('name'),
            'economic_code' => $settings['economic_code'],
            'national_id' => $settings['national_id'],
            'id_number' => $ids['id_number'],
            'tax_id' => $ids['tax_id'],
            'registration_number' => $settings['registration_number'],
            'state' => $settings['state'],
            'city' => $settings['city'],
            'address' => $settings['address'],
            'postal_code' => $settings['postal_code'],
            'phone' => $settings['phone'],
            'fax' => $settings['fax'],
            'email' => $settings['email'],
            'website' => $settings['website'],
            'bank_name' => $settings['bank_name'],
            'bank_branch' => $settings['bank_branch'],
            'account_holder' => $settings['account_holder'],
            'account_number' => $settings['account_number'],
            'iban' => $settings['iban'],
            'card_number' => $settings['card_number'],
            'show_bank' => $settings['show_bank'] === '1',
        ];
    }

    private function buyer($order, array $settings): array
    {
        $name = trim($order->get_billing_first_name() . ' ' . $order->get_billing_last_name());
        if ($name === '') {
            $name = trim($order->get_formatted_billing_full_name());
        }
        $company = (string) $order->get_billing_company();
        $national = '';
        foreach (['_billing_national_id', 'billing_national_id', 'national_id', '_national_id', 'national_code'] as $key) {
            $value = trim((string) $order->get_meta($key));
            if ($value !== '') {
                $national = $value;
                break;
            }
        }
        $economic = '';
        foreach (MegaWoo_Locale::buyer_tax_keys($settings) as $key) {
            $value = trim((string) $order->get_meta($key));
            if ($value !== '') {
                $economic = $value;
                break;
            }
        }

        $state = (string) $order->get_billing_state();
        $country = (string) $order->get_billing_country();
        if ($country !== '' && function_exists('WC') && WC()->countries) {
            $states = WC()->countries->get_states($country);
            if (is_array($states) && isset($states[$state])) {
                $state = $states[$state];
            }
        }

        return [
            'name' => $name !== '' ? $name : '-',
            'company' => $company,
            'economic_code' => $economic,
            'tax_id' => $economic,
            'national_id' => $national !== '' ? $national : '-',
            'id_number' => $national !== '' ? $national : '-',
            'state' => $state !== '' ? $state : '-',
            'city' => $order->get_billing_city() ?: '-',
            'address' => trim($order->get_billing_address_1() . ' ' . $order->get_billing_address_2()) ?: '-',
            'postal_code' => $order->get_billing_postcode() ?: '-',
            'phone' => $order->get_billing_phone() ?: '-',
            'email' => $order->get_billing_email() ?: '-',
        ];
    }

    private function collect_items($order, array $settings): array
    {
        $items = [];
        $row = 0;
        $vat_mode = $settings['vat_mode'];
        $vat_rate = (float) $settings['vat_rate'];

        foreach ($order->get_items('line_item') as $item) {
            $row++;
            $qty = max(1, (int) $item->get_quantity());
            $line_subtotal = (float) $item->get_subtotal();
            $line_total = (float) $item->get_total();
            $line_tax = (float) $item->get_subtotal_tax();
            $product = $item->get_product();
            $sku = $product ? (string) $product->get_sku() : '';
            $unit = $qty > 0 ? $line_subtotal / $qty : $line_subtotal;
            $vat = $this->line_vat($line_subtotal, $line_tax, $vat_mode, $vat_rate, $settings);
            $items[] = [
                'row' => $row,
                'code' => $sku,
                'name' => $item->get_name(),
                'quantity' => $qty,
                'unit' => megawoo_t('piece'),
                'unit_price' => $unit,
                'discount' => max(0, $line_subtotal - $line_total),
                'total_price' => $line_subtotal,
                'vat' => $vat,
                'final_price' => $line_subtotal,
                'type' => 'product',
            ];
        }

        foreach ($order->get_items('fee') as $fee) {
            $row++;
            $amount = (float) $fee->get_total();
            $items[] = [
                'row' => $row,
                'code' => '',
                'name' => $fee->get_name(),
                'quantity' => 1,
                'unit' => megawoo_t('piece'),
                'unit_price' => $amount,
                'discount' => 0,
                'total_price' => $amount,
                'vat' => $this->line_vat($amount, (float) $fee->get_total_tax(), $vat_mode, $vat_rate, $settings),
                'final_price' => $amount,
                'type' => 'fee',
            ];
        }

        foreach ($order->get_items('shipping') as $ship) {
            $row++;
            $amount = (float) $ship->get_total();
            $items[] = [
                'row' => $row,
                'code' => '',
                'name' => megawoo_t('shipping') . ': ' . $ship->get_name(),
                'quantity' => 1,
                'unit' => megawoo_t('piece'),
                'unit_price' => $amount,
                'discount' => 0,
                'total_price' => $amount,
                'vat' => $this->line_vat($amount, (float) $ship->get_total_tax(), $vat_mode, $vat_rate, $settings),
                'final_price' => $amount,
                'type' => 'shipping',
            ];
        }

        return $items;
    }

    private function line_vat(float $amount, float $wc_tax, string $vat_mode, float $vat_rate, array $settings): float
    {
        if ($vat_mode === 'none') {
            return 0.0;
        }
        if ($vat_mode === 'woocommerce') {
            return $wc_tax;
        }
        if ($settings['prices_include_vat'] === '1') {
            return $amount - ($amount / (1 + ($vat_rate / 100)));
        }
        return $amount * ($vat_rate / 100);
    }

    private function collect_discounts($order): array
    {
        $discounts = [];
        foreach ($order->get_items('coupon') as $coupon) {
            $discounts[] = [
                'name' => $coupon->get_code() ?: $coupon->get_name(),
                'amount' => (float) $coupon->get_discount(),
            ];
        }
        $order_discount = (float) $order->get_discount_total();
        if ($order_discount > 0 && empty($discounts)) {
            $discounts[] = [
                'name' => megawoo_t('order_discount'),
                'amount' => $order_discount,
            ];
        }
        return $discounts;
    }

    private function calculate_totals($order, array $items, array $discounts, array $settings): array
    {
        $qty = 0;
        $subtotal = 0.0;
        $vat = 0.0;
        foreach ($items as $item) {
            $subtotal += (float) $item['total_price'];
            $vat += (float) $item['vat'];
            if (($item['type'] ?? '') === 'product') {
                $qty += (int) $item['quantity'];
            }
        }
        $discount = 0.0;
        foreach ($discounts as $row) {
            $discount += (float) $row['amount'];
        }

        if ($settings['vat_mode'] === 'woocommerce') {
            $grand = (float) $order->get_total();
            $vat = (float) $order->get_total_tax();
        } elseif ($settings['vat_mode'] === 'custom' && $settings['prices_include_vat'] !== '1') {
            $grand = $subtotal - $discount + $vat;
        } else {
            $grand = $subtotal - $discount;
        }

        return [
            'quantity' => $qty,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'vat' => $vat,
            'grand_total' => $grand,
        ];
    }

    private function amount_in_words($amount, array $settings): string
    {
        $currency = MegaWoo_Settings::currency_label();
        if (MegaWoo_I18n::lang() !== 'fa') {
            return MegaWoo_Locale::format_number($amount, MegaWoo_Locale::current($settings)) . ' ' . $currency;
        }
        return $this->number_to_words((int) round((float) $amount)) . ' ' . $currency;
    }

    public function number_to_words(int $number): string
    {
        if ($number === 0) {
            return 'صفر';
        }
        $ones = ['', 'یک', 'دو', 'سه', 'چهار', 'پنج', 'شش', 'هفت', 'هشت', 'نه'];
        $tens = ['', 'ده', 'بیست', 'سی', 'چهل', 'پنجاه', 'شصت', 'هفتاد', 'هشتاد', 'نود'];
        $teens = ['ده', 'یازده', 'دوازده', 'سیزده', 'چهارده', 'پانزده', 'شانزده', 'هفده', 'هجده', 'نوزده'];
        $hundreds = ['', 'یکصد', 'دویست', 'سیصد', 'چهارصد', 'پانصد', 'ششصد', 'هفتصد', 'هشتصد', 'نهصد'];
        $thousands = ['', 'هزار', 'میلیون', 'میلیارد', 'تریلیون'];

        $groups = [];
        $n = abs($number);
        while ($n > 0) {
            $groups[] = $n % 1000;
            $n = intdiv($n, 1000);
        }

        $result = [];
        for ($i = count($groups) - 1; $i >= 0; $i--) {
            $group = $groups[$i];
            if ($group === 0) {
                continue;
            }
            $parts = [];
            $h = intdiv($group, 100);
            if ($h > 0) {
                $parts[] = $hundreds[$h];
            }
            $remainder = $group % 100;
            if ($remainder >= 10 && $remainder <= 19) {
                $parts[] = $teens[$remainder - 10];
            } else {
                $t = intdiv($remainder, 10);
                $o = $remainder % 10;
                if ($t > 0) {
                    $parts[] = $tens[$t];
                }
                if ($o > 0) {
                    $parts[] = $ones[$o];
                }
            }
            if (!empty($parts)) {
                $label = $thousands[$i] ?? '';
                $result[] = implode(' و ', $parts) . ($label !== '' ? ' ' . $label : '');
            }
        }

        $words = implode(' و ', $result);
        return $number < 0 ? 'منفی ' . $words : $words;
    }
}
