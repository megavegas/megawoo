<?php
/**
 * Render sample invoices for local preview without WordPress.
 */

$root = dirname(__DIR__);
define('ABSPATH', $root);
define('MEGAWOO_DIR', $root . '/');
define('MEGAWOO_URL', '../../');
define('MEGAWOO_OPTION', 'megawoo_settings');

function esc_html($text) { return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8'); }
function esc_attr($text) { return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8'); }
function esc_url($url) { return htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8'); }
function wp_json_encode($data) { return json_encode($data, JSON_UNESCAPED_UNICODE); }
function current_user_can($cap) { return true; }

require_once $root . '/includes/class-megawoo-jalali.php';
require_once $root . '/includes/class-megawoo-locale.php';
require_once $root . '/includes/class-megawoo-i18n.php';
require_once $root . '/includes/class-megawoo-templates.php';
require_once $root . '/includes/class-megawoo-invoice.php';
require_once $root . '/templates/partials/helpers.php';

$outDir = $root . '/tests/previews';
if (!is_dir($outDir)) {
    mkdir($outDir, 0777, true);
}

$region_id = isset($_GET['region']) ? MegaWoo_Locale::sanitize((string) $_GET['region']) : 'iran';
$lang_id = isset($_GET['lang']) ? (string) $_GET['lang'] : 'auto';
if ($lang_id !== 'auto') {
    $lang_id = MegaWoo_I18n::sanitize_lang($lang_id);
}
$settings = [
    'vat_mode' => 'woocommerce',
    'show_signatures' => '1',
    'footer_notes' => '',
    'paid_title' => 'فاکتور فروش کالا/خدمات',
    'market_region' => $region_id,
    'invoice_lang' => $lang_id,
    'date_calendar' => 'auto',
    'national_id' => '14000000000',
    'economic_code' => '411111111111',
    'registration_number' => '12345',
    'vat_number' => 'DE123456789',
    'trn' => '300000000000003',
    'ein' => '12-3456789',
    'uscc' => '91310000MA1FL0XXXX',
    'gstin' => '27AAAAA0000A1Z5',
];
MegaWoo_Locale::set_context($settings);
MegaWoo_I18n::boot($settings);
$region = MegaWoo_Locale::current($settings);
$ids = MegaWoo_Locale::seller_ids($settings);
$amount = 33550.5;
if ($region_id === 'iran') {
    $amount = 33550000;
}

$base = [
    'invoice_number' => '1404-1001',
    'date' => MegaWoo_Locale::format_timestamp(time(), $settings),
    'is_paid' => true,
    'title' => $region['paid_title'],
    'seller' => [
        'name' => 'فروشگاه نمونه',
        'national_id' => $settings['national_id'],
        'economic_code' => $settings['economic_code'],
        'id_number' => $ids['id_number'],
        'tax_id' => $ids['tax_id'],
        'registration_number' => $settings['registration_number'],
        'address' => 'تهران، خیابان نمونه',
        'postal_code' => '1911111111',
        'phone' => '02100000000',
        'iban' => 'IR000000000000000000000000',
        'show_bank' => true,
    ],
    'buyer' => [
        'name' => 'خریدار نمونه',
        'national_id' => '0012345678',
        'id_number' => '0012345678',
        'tax_id' => $ids['tax_id'],
        'state' => 'تهران',
        'city' => 'تهران',
        'address' => 'خیابان آزادی',
        'postal_code' => '1411111111',
        'phone' => '09120000000',
    ],
    'items' => [
        ['row' => 1, 'code' => 'SKU-100', 'name' => 'یخچال نمونه', 'quantity' => 1, 'unit' => megawoo_t('piece'), 'unit_price' => $region_id === 'iran' ? 15000000 : 150.5, 'discount' => 0, 'total_price' => $region_id === 'iran' ? 15000000 : 150.5, 'vat' => $region_id === 'iran' ? 1500000 : 15.05, 'final_price' => $region_id === 'iran' ? 15000000 : 150.5],
        ['row' => 2, 'code' => 'SKU-220', 'name' => 'ماشین لباسشویی نمونه', 'quantity' => 2, 'unit' => megawoo_t('piece'), 'unit_price' => $region_id === 'iran' ? 8000000 : 80, 'discount' => $region_id === 'iran' ? 500000 : 5, 'total_price' => $region_id === 'iran' ? 16000000 : 160, 'vat' => $region_id === 'iran' ? 1550000 : 15.5, 'final_price' => $region_id === 'iran' ? 16000000 : 160],
    ],
    'discounts' => [['name' => 'جشنواره', 'amount' => $region_id === 'iran' ? 500000 : 5]],
    'totals' => [
        'quantity' => 3,
        'subtotal' => $region_id === 'iran' ? 31000000 : 310.5,
        'discount' => $region_id === 'iran' ? 500000 : 5,
        'vat' => $region_id === 'iran' ? 3050000 : 30.55,
        'grand_total' => $amount,
    ],
    'total_in_words' => (MegaWoo_I18n::lang() === 'fa')
        ? ((new MegaWoo_Invoice())->number_to_words((int) round($amount)) . ' ' . $region['currency'])
        : (MegaWoo_Locale::format_number($amount, $region) . ' ' . $region['currency']),
    'currency_label' => $region['currency'],
    'payment_method' => 'پرداخت آنلاین',
    'transaction_id' => 'TRX-1001',
    'customer_note' => '',
    'settings' => $settings,
    'region' => $region,
    'html_lang' => MegaWoo_I18n::lang(),
    'html_dir' => MegaWoo_I18n::dir(),
    'font_stack' => MegaWoo_I18n::font_stack(),
    'id_label' => $region['id_label'],
    'tax_id_label' => $region['tax_id_label'],
    'tax_name' => $region['tax_name'],
    'logo_url' => '',
    'logo2_url' => '',
    'stamp_url' => '',
    'signature_url' => '',
    'template_links' => [],
];

$index = "<!DOCTYPE html><html lang='fa' dir='rtl'><head><meta charset='UTF-8'><title>پیش‌نمایش مدل‌ها</title>";
$index .= "<link rel='stylesheet' href='../../assets/css/iransans.css'><style>body{font-family:IRANSans,Tahoma,sans-serif;padding:24px} a{display:block;margin:8px 0}</style></head><body>";
$index .= "<h1>ده مدل فاکتور مگاوو</h1>";
$index .= "<p>بازار: " . htmlspecialchars($region['label'], ENT_QUOTES, 'UTF-8') . "</p>";
foreach (MegaWoo_Locale::regions() as $id => $info) {
    $index .= "<a href='?region=" . rawurlencode($id) . "'>" . htmlspecialchars($info['label'], ENT_QUOTES, 'UTF-8') . "</a>";
}

foreach (MegaWoo_Templates::all() as $id => $info) {
    $data = $base;
    $data['template_id'] = $id;
    $data['orientation'] = $info['orientation'];
    ob_start();
    include $root . '/templates/invoice.php';
    $html = ob_get_clean();
    $prefix = $region_id === 'iran' ? '' : $region_id . '-';
    if ($lang_id !== 'auto') {
        $prefix .= $lang_id . '-';
    }
    $file = $prefix . $id . '.html';
    file_put_contents($outDir . '/' . $file, $html);
    $index .= "<a href='{$file}'>{$info['label']}</a>";
}

$index .= '</body></html>';
file_put_contents($outDir . '/index.html', $index);
$direct = isset($_SERVER['SCRIPT_FILENAME']) && realpath((string) $_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__);
if (PHP_SAPI !== 'cli' && $direct) {
    echo $index;
    return;
}
if (PHP_SAPI === 'cli') {
    echo "rendered " . count(MegaWoo_Templates::all()) . " templates for {$region_id}\n";
}
