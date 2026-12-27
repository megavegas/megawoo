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

require_once $root . '/includes/class-megawoo-templates.php';
require_once $root . '/templates/partials/helpers.php';

$outDir = $root . '/tests/previews';
if (!is_dir($outDir)) {
    mkdir($outDir, 0777, true);
}

$settings = [
    'vat_mode' => 'woocommerce',
    'show_signatures' => '1',
    'footer_notes' => 'کالای فروخته‌شده با هماهنگی فروشگاه تعویض می‌شود.',
    'paid_title' => 'فاکتور فروش کالا/خدمات',
];

$base = [
    'invoice_number' => '1404-1001',
    'date' => '1404/10/06',
    'is_paid' => true,
    'title' => 'فاکتور فروش کالا/خدمات',
    'seller' => [
        'name' => 'فروشگاه نمونه',
        'national_id' => '14000000000',
        'economic_code' => '411111111111',
        'registration_number' => '12345',
        'address' => 'تهران، خیابان نمونه',
        'postal_code' => '1911111111',
        'phone' => '02100000000',
        'iban' => 'IR000000000000000000000000',
        'show_bank' => true,
    ],
    'buyer' => [
        'name' => 'خریدار نمونه',
        'national_id' => '0012345678',
        'state' => 'تهران',
        'city' => 'تهران',
        'address' => 'خیابان آزادی',
        'postal_code' => '1411111111',
        'phone' => '09120000000',
    ],
    'items' => [
        ['row' => 1, 'code' => 'SKU-100', 'name' => 'یخچال نمونه', 'quantity' => 1, 'unit' => 'عدد', 'unit_price' => 15000000, 'discount' => 0, 'total_price' => 15000000, 'vat' => 1500000, 'final_price' => 15000000],
        ['row' => 2, 'code' => 'SKU-220', 'name' => 'ماشین لباسشویی نمونه', 'quantity' => 2, 'unit' => 'عدد', 'unit_price' => 8000000, 'discount' => 500000, 'total_price' => 16000000, 'vat' => 1550000, 'final_price' => 16000000],
    ],
    'discounts' => [['name' => 'جشنواره', 'amount' => 500000]],
    'totals' => ['quantity' => 3, 'subtotal' => 31000000, 'discount' => 500000, 'vat' => 3050000, 'grand_total' => 33550000],
    'total_in_words' => 'سی و سه میلیون و پانصد و پنجاه هزار ریال',
    'currency_label' => 'ریال',
    'payment_method' => 'پرداخت آنلاین',
    'transaction_id' => 'TRX-1001',
    'customer_note' => '',
    'settings' => $settings,
    'logo_url' => '',
    'logo2_url' => '',
    'stamp_url' => '',
    'signature_url' => '',
    'template_links' => [],
];

$index = "<!DOCTYPE html><html lang='fa' dir='rtl'><head><meta charset='UTF-8'><title>پیش‌نمایش مدل‌ها</title>";
$index .= "<link rel='stylesheet' href='../../assets/css/iransans.css'><style>body{font-family:IRANSans,Tahoma,sans-serif;padding:24px} a{display:block;margin:8px 0}</style></head><body>";
$index .= "<h1>ده مدل فاکتور مگاوو</h1>";

foreach (MegaWoo_Templates::all() as $id => $info) {
    $data = $base;
    $data['template_id'] = $id;
    $data['orientation'] = $info['orientation'];
    ob_start();
    include $root . '/templates/invoice.php';
    $html = ob_get_clean();
    file_put_contents($outDir . '/' . $id . '.html', $html);
    $index .= "<a href='{$id}.html'>{$info['label']}</a>";
}

$index .= '</body></html>';
file_put_contents($outDir . '/index.html', $index);
echo "rendered " . count(MegaWoo_Templates::all()) . " templates\n";
