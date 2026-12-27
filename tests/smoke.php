<?php
/**
 * Offline checks that do not need WordPress.
 */

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__);
}
if (!defined('MEGAWOO_DIR')) {
    define('MEGAWOO_DIR', dirname(__DIR__) . '/');
}

require_once dirname(__DIR__) . '/includes/class-megawoo-jalali.php';
require_once dirname(__DIR__) . '/includes/class-megawoo-locale.php';
require_once dirname(__DIR__) . '/includes/class-megawoo-i18n.php';

$fail = 0;

function megawoo_assert($ok, $label) {
    global $fail;
    if ($ok) {
        echo "OK  $label\n";
        return;
    }
    $fail++;
    echo "FAIL  $label\n";
}

[$jy, $jm, $jd] = MegaWoo_Jalali::gregorian_to_jalali(2026, 3, 21);
megawoo_assert($jy === 1405 && $jm === 1 && $jd === 1, 'Nowruz 1405');

[$jy, $jm, $jd] = MegaWoo_Jalali::gregorian_to_jalali(2025, 3, 21);
megawoo_assert($jy === 1404 && $jm === 1 && $jd === 1, 'Nowruz 1404');

$formatted = MegaWoo_Jalali::format_timestamp(strtotime('2026-03-21 12:00:00 UTC'), 'jalali');
megawoo_assert($formatted === '1405/01/01', 'format jalali date');

[$hy, $hm, $hd] = MegaWoo_Jalali::gregorian_to_hijri(2026, 3, 21);
megawoo_assert($hy >= 1447 && $hy <= 1448 && $hm >= 1 && $hm <= 12 && $hd >= 1 && $hd <= 30, 'hijri conversion range');

$invoice = file_get_contents(dirname(__DIR__) . '/includes/class-megawoo-invoice.php');
megawoo_assert(strpos($invoice, 'function number_to_words') !== false, 'number to words exists');

$plugin = file_get_contents(dirname(__DIR__) . '/megawoo.php');
megawoo_assert(strpos($plugin, 'Plugin Name:') !== false, 'plugin header');
megawoo_assert(strpos($plugin, 'ionCube Loader') !== false, 'ioncube loader check');

require_once dirname(__DIR__) . '/includes/class-megawoo-templates.php';
$ids = MegaWoo_Templates::ids();
megawoo_assert(count($ids) >= 10, 'at least 10 invoice templates');
foreach ($ids as $id) {
    megawoo_assert(is_readable(dirname(__DIR__) . '/templates/invoices/' . $id . '.php'), 'template php ' . $id);
    megawoo_assert(is_readable(dirname(__DIR__) . '/assets/css/templates/' . $id . '.css'), 'template css ' . $id);
}
megawoo_assert(is_readable(dirname(__DIR__) . '/assets/fonts/IRANSansX-Regular.woff2'), 'IRANSans regular font');
megawoo_assert(is_readable(dirname(__DIR__) . '/assets/fonts/IRANSansX-Bold.woff2'), 'IRANSans bold font');

$regions = MegaWoo_Locale::ids();
megawoo_assert($regions === ['iran', 'europe', 'arabic', 'usa', 'china', 'india'], 'six market regions');

MegaWoo_Locale::set_context(['market_region' => 'europe', 'invoice_lang' => 'auto', 'date_calendar' => 'auto']);
MegaWoo_I18n::boot(['market_region' => 'europe', 'invoice_lang' => 'auto']);
megawoo_assert(MegaWoo_I18n::lang() === 'en' && MegaWoo_I18n::dir() === 'ltr', 'europe english ltr');
megawoo_assert(MegaWoo_Locale::format_number(1234.5) === '1.234,50', 'europe number format');
megawoo_assert(megawoo_t('seller') === 'Seller', 'europe invoice label');

MegaWoo_Locale::set_context(['market_region' => 'india', 'invoice_lang' => 'auto']);
MegaWoo_I18n::boot(['market_region' => 'india', 'invoice_lang' => 'auto']);
megawoo_assert(MegaWoo_Locale::format_number(1234567.89) === '12,34,567.89', 'india grouping');
megawoo_assert(MegaWoo_I18n::lang() === 'hi', 'india hindi');

MegaWoo_Locale::set_context(['market_region' => 'arabic', 'invoice_lang' => 'auto']);
MegaWoo_I18n::boot(['market_region' => 'arabic', 'invoice_lang' => 'auto']);
megawoo_assert(MegaWoo_I18n::dir() === 'rtl' && megawoo_t('buyer') === 'المشتري', 'arabic rtl');

MegaWoo_I18n::boot(['market_region' => 'iran', 'invoice_lang' => 'en']);
megawoo_assert(MegaWoo_I18n::lang() === 'en' && MegaWoo_I18n::dir() === 'ltr', 'iran english invoice is ltr');

MegaWoo_I18n::boot(['market_region' => 'europe', 'invoice_lang' => 'fa']);
megawoo_assert(MegaWoo_I18n::lang() === 'fa' && MegaWoo_I18n::dir() === 'rtl', 'europe persian invoice is rtl');

MegaWoo_Locale::set_context(['market_region' => 'china', 'invoice_lang' => 'auto']);
MegaWoo_I18n::boot(['market_region' => 'china', 'invoice_lang' => 'auto']);
megawoo_assert(MegaWoo_I18n::dir() === 'ltr', 'china auto ltr');

MegaWoo_Locale::set_context(['market_region' => 'usa', 'invoice_lang' => 'auto', 'date_calendar' => 'auto']);
$usaDate = MegaWoo_Locale::format_timestamp(strtotime('2026-12-27 18:00:00 UTC'), ['market_region' => 'usa', 'date_calendar' => 'auto']);
megawoo_assert($usaDate === '12/27/2026', 'usa date format');

MegaWoo_Locale::set_context(['market_region' => 'china', 'invoice_lang' => 'auto']);
$cnDate = MegaWoo_Locale::format_timestamp(strtotime('2026-12-27 02:00:00 UTC'), ['market_region' => 'china', 'date_calendar' => 'auto']);
megawoo_assert($cnDate === '2026-12-27', 'china date format');

$idsEu = MegaWoo_Locale::seller_ids([
    'market_region' => 'europe',
    'registration_number' => 'HRB123',
    'vat_number' => 'DE123',
    'national_id' => '',
    'economic_code' => '',
]);
megawoo_assert($idsEu['id_number'] === 'HRB123' && $idsEu['tax_id'] === 'DE123', 'europe tax ids');

foreach (['fa', 'en', 'ar', 'zh', 'hi'] as $lang) {
    megawoo_assert(is_readable(dirname(__DIR__) . '/languages/' . $lang . '.php'), 'language pack ' . $lang);
}

$classic = file_get_contents(dirname(__DIR__) . '/templates/invoices/classic.php');
megawoo_assert(strpos($classic, 'megawoo_te(') !== false, 'classic template localized');

exit($fail === 0 ? 0 : 1);
