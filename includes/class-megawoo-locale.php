<?php
/**
 * Regional invoice standards.
 *
 * @package MegaWoo
 */

if (!defined('ABSPATH')) {
    exit;
}

class MegaWoo_Locale
{
    public static function regions(): array
    {
        return [
            'iran' => [
                'label' => 'ایران',
                'lang' => 'fa',
                'dir' => 'rtl',
                'calendar' => 'jalali',
                'timezone' => 'Asia/Tehran',
                'date_format' => 'Y/m/d',
                'decimals' => 0,
                'decimal_sep' => '.',
                'thousands_sep' => ',',
                'currency' => 'ریال',
                'tax_name' => 'مالیات بر ارزش افزوده',
                'id_label' => 'شناسه ملی',
                'tax_id_label' => 'شماره اقتصادی',
                'paid_title' => 'فاکتور فروش کالا/خدمات',
                'unpaid_title' => 'پیش‌فاکتور',
            ],
            'europe' => [
                'label' => 'اروپا',
                'lang' => 'en',
                'dir' => 'ltr',
                'calendar' => 'gregorian',
                'timezone' => 'Europe/Berlin',
                'date_format' => 'd/m/Y',
                'decimals' => 2,
                'decimal_sep' => ',',
                'thousands_sep' => '.',
                'currency' => 'EUR',
                'tax_name' => 'VAT',
                'id_label' => 'Company No.',
                'tax_id_label' => 'VAT ID',
                'paid_title' => 'VAT Invoice',
                'unpaid_title' => 'Proforma Invoice',
            ],
            'arabic' => [
                'label' => 'کشورهای عربی',
                'lang' => 'ar',
                'dir' => 'rtl',
                'calendar' => 'gregorian',
                'timezone' => 'Asia/Riyadh',
                'date_format' => 'd/m/Y',
                'decimals' => 2,
                'decimal_sep' => '.',
                'thousands_sep' => ',',
                'currency' => 'SAR',
                'tax_name' => 'ضريبة القيمة المضافة',
                'id_label' => 'السجل التجاري',
                'tax_id_label' => 'الرقم الضريبي',
                'paid_title' => 'فاتورة ضريبية',
                'unpaid_title' => 'فاتورة أولية',
            ],
            'usa' => [
                'label' => 'آمریکا',
                'lang' => 'en',
                'dir' => 'ltr',
                'calendar' => 'gregorian',
                'timezone' => 'America/New_York',
                'date_format' => 'm/d/Y',
                'decimals' => 2,
                'decimal_sep' => '.',
                'thousands_sep' => ',',
                'currency' => 'USD',
                'tax_name' => 'Sales Tax',
                'id_label' => 'EIN',
                'tax_id_label' => 'Tax ID',
                'paid_title' => 'Invoice',
                'unpaid_title' => 'Proforma Invoice',
            ],
            'china' => [
                'label' => 'چین',
                'lang' => 'zh',
                'dir' => 'ltr',
                'calendar' => 'gregorian',
                'timezone' => 'Asia/Shanghai',
                'date_format' => 'Y-m-d',
                'decimals' => 2,
                'decimal_sep' => '.',
                'thousands_sep' => ',',
                'currency' => 'CNY',
                'tax_name' => '增值税',
                'id_label' => '统一社会信用代码',
                'tax_id_label' => '纳税人识别号',
                'paid_title' => '增值税发票',
                'unpaid_title' => '形式发票',
            ],
            'india' => [
                'label' => 'هند',
                'lang' => 'hi',
                'dir' => 'ltr',
                'calendar' => 'gregorian',
                'timezone' => 'Asia/Kolkata',
                'date_format' => 'd/m/Y',
                'decimals' => 2,
                'decimal_sep' => '.',
                'thousands_sep' => ',',
                'indian_grouping' => true,
                'currency' => 'INR',
                'tax_name' => 'GST',
                'id_label' => 'PAN',
                'tax_id_label' => 'GSTIN',
                'paid_title' => 'Tax Invoice',
                'unpaid_title' => 'Proforma Invoice',
            ],
        ];
    }

    public static function ids(): array
    {
        return array_keys(self::regions());
    }

    public static function sanitize(string $region): string
    {
        return in_array($region, self::ids(), true) ? $region : 'iran';
    }

    /** @var array<string,mixed>|null */
    private static $context = null;

    public static function set_context(array $settings): void
    {
        self::$context = $settings;
    }

    public static function current(?array $settings = null): array
    {
        if ($settings === null) {
            if (self::$context !== null) {
                $settings = self::$context;
            } elseif (class_exists('MegaWoo_Settings') && function_exists('get_option')) {
                $settings = MegaWoo_Settings::get();
            } else {
                $settings = ['market_region' => 'iran'];
            }
        }
        $id = self::sanitize((string) ($settings['market_region'] ?? 'iran'));
        $region = self::regions()[$id];
        $region['id'] = $id;
        return $region;
    }

    public static function language_for_region(string $region): string
    {
        $region = self::sanitize($region);
        return self::regions()[$region]['lang'];
    }

    public static function calendar(array $settings): string
    {
        $calendar = (string) ($settings['date_calendar'] ?? 'auto');
        if ($calendar === '' || $calendar === 'auto') {
            return (string) self::current($settings)['calendar'];
        }
        return in_array($calendar, ['jalali', 'gregorian', 'hijri'], true) ? $calendar : 'gregorian';
    }

    public static function format_timestamp(int $timestamp, array $settings): string
    {
        $region = self::current($settings);
        return MegaWoo_Jalali::format_timestamp(
            $timestamp,
            self::calendar($settings),
            (string) $region['timezone'],
            (string) $region['date_format']
        );
    }

    public static function format_order_date($order, array $settings): string
    {
        if (!is_object($order) || !method_exists($order, 'get_date_created')) {
            return '-';
        }
        $created = $order->get_date_created();
        if (!$created || !method_exists($created, 'getTimestamp')) {
            return '-';
        }
        return self::format_timestamp((int) $created->getTimestamp(), $settings);
    }

    /**
     * @return array{id_number:string,tax_id:string}
     */
    public static function seller_ids(array $settings): array
    {
        $region = self::current($settings)['id'];
        $national = trim((string) ($settings['national_id'] ?? ''));
        $economic = trim((string) ($settings['economic_code'] ?? ''));
        $registration = trim((string) ($settings['registration_number'] ?? ''));
        $vat = trim((string) ($settings['vat_number'] ?? ''));
        $gstin = trim((string) ($settings['gstin'] ?? ''));
        $ein = trim((string) ($settings['ein'] ?? ''));
        $uscc = trim((string) ($settings['uscc'] ?? ''));
        $trn = trim((string) ($settings['trn'] ?? ''));

        if ($region === 'europe') {
            return [
                'id_number' => $registration !== '' ? $registration : $national,
                'tax_id' => $vat !== '' ? $vat : $economic,
            ];
        }
        if ($region === 'arabic') {
            return [
                'id_number' => $registration !== '' ? $registration : $national,
                'tax_id' => $trn !== '' ? $trn : $economic,
            ];
        }
        if ($region === 'usa') {
            return [
                'id_number' => $ein !== '' ? $ein : $national,
                'tax_id' => $ein !== '' ? $ein : $economic,
            ];
        }
        if ($region === 'china') {
            $code = $uscc !== '' ? $uscc : $national;
            return [
                'id_number' => $code,
                'tax_id' => $code !== '' ? $code : $economic,
            ];
        }
        if ($region === 'india') {
            return [
                'id_number' => $national,
                'tax_id' => $gstin !== '' ? $gstin : $economic,
            ];
        }
        return [
            'id_number' => $national,
            'tax_id' => $economic,
        ];
    }

    public static function buyer_tax_keys(array $settings): array
    {
        $region = self::current($settings)['id'];
        if ($region === 'europe') {
            return ['_billing_vat', 'billing_vat', 'vat_number', '_vat_number', '_billing_eu_vat_number'];
        }
        if ($region === 'arabic') {
            return ['_billing_trn', 'trn', 'vat_number', '_billing_vat'];
        }
        if ($region === 'usa') {
            return ['_billing_ein', 'ein', 'tax_id', '_tax_id'];
        }
        if ($region === 'china') {
            return ['_billing_uscc', 'uscc', 'tax_id'];
        }
        if ($region === 'india') {
            return ['_billing_gstin', 'gstin', 'billing_gstin', '_gstin'];
        }
        return ['_billing_economic_code', 'economic_code', '_economic_code'];
    }

    public static function format_number($value, ?array $region = null): string
    {
        $region = $region ?? self::current();
        $decimals = (int) ($region['decimals'] ?? 0);
        $number = (float) $value;
        if (!empty($region['indian_grouping'])) {
            return self::indian_format($number, $decimals);
        }
        return number_format($number, $decimals, (string) $region['decimal_sep'], (string) $region['thousands_sep']);
    }

    public static function indian_format(float $number, int $decimals = 2): string
    {
        $negative = $number < 0;
        $number = abs($number);
        $formatted = number_format($number, $decimals, '.', '');
        $parts = explode('.', $formatted);
        $int = $parts[0];
        $dec = $parts[1] ?? '';
        $last3 = substr($int, -3);
        $rest = substr($int, 0, -3);
        if ($rest !== '' && $rest !== false) {
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            $int = $rest . ',' . $last3;
        } else {
            $int = $last3;
        }
        $out = $int . ($decimals > 0 ? '.' . $dec : '');
        return $negative ? '-' . $out : $out;
    }
}
