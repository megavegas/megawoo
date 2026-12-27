<?php
/**
 * Offline checks that do not need WordPress.
 */

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__);
}

require_once dirname(__DIR__) . '/includes/class-megawoo-jalali.php';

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

$invoice = file_get_contents(dirname(__DIR__) . '/includes/class-megawoo-invoice.php');
megawoo_assert(strpos($invoice, 'function number_to_words') !== false, 'number to words exists');

$plugin = file_get_contents(dirname(__DIR__) . '/megawoo.php');
megawoo_assert(strpos($plugin, 'Plugin Name:') !== false, 'plugin header');

require_once dirname(__DIR__) . '/includes/class-megawoo-templates.php';
$ids = MegaWoo_Templates::ids();
megawoo_assert(count($ids) >= 10, 'at least 10 invoice templates');
foreach ($ids as $id) {
    megawoo_assert(is_readable(dirname(__DIR__) . '/templates/invoices/' . $id . '.php'), 'template php ' . $id);
    megawoo_assert(is_readable(dirname(__DIR__) . '/assets/css/templates/' . $id . '.css'), 'template css ' . $id);
}
megawoo_assert(is_readable(dirname(__DIR__) . '/assets/fonts/IRANSansX-Regular.woff2'), 'IRANSans regular font');
megawoo_assert(is_readable(dirname(__DIR__) . '/assets/fonts/IRANSansX-Bold.woff2'), 'IRANSans bold font');

exit($fail === 0 ? 0 : 1);
