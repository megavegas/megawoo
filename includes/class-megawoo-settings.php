<?php
/**
 * Company, finance, logo, and invoice settings.
 *
 * @package MegaWoo
 */

if (!defined('ABSPATH')) {
    exit;
}

class MegaWoo_Settings
{
    public static function defaults(): array
    {
        return [
            'company_name' => '',
            'trade_name' => '',
            'economic_code' => '',
            'national_id' => '',
            'registration_number' => '',
            'state' => '',
            'city' => '',
            'address' => '',
            'postal_code' => '',
            'phone' => '',
            'fax' => '',
            'email' => '',
            'website' => '',
            'vat_mode' => 'woocommerce',
            'vat_rate' => '10',
            'prices_include_vat' => '0',
            'currency_label' => '',
            'invoice_prefix' => '',
            'use_order_id' => '1',
            'invoice_start' => '1001',
            'bank_name' => '',
            'bank_branch' => '',
            'account_holder' => '',
            'account_number' => '',
            'iban' => '',
            'card_number' => '',
            'show_bank' => '1',
            'logo_id' => 0,
            'logo2_id' => 0,
            'stamp_id' => 0,
            'signature_id' => 0,
            'footer_notes' => '',
            'paid_title' => 'فاکتور فروش کالا/خدمات',
            'unpaid_title' => 'پیش‌فاکتور',
            'show_signatures' => '1',
            'customer_can_download' => '1',
            'date_calendar' => 'auto',
            'invoice_template' => 'classic',
            'market_region' => 'iran',
            'invoice_lang' => 'auto',
            'vat_number' => '',
            'gstin' => '',
            'ein' => '',
            'uscc' => '',
            'trn' => '',
        ];
    }

    public static function get(): array
    {
        $stored = get_option(MEGAWOO_OPTION, []);
        if (!is_array($stored)) {
            $stored = [];
        }
        return array_merge(self::defaults(), $stored);
    }

    public static function get_value(string $key, $fallback = '')
    {
        $all = self::get();
        return array_key_exists($key, $all) ? $all[$key] : $fallback;
    }

    public static function save(array $input): array
    {
        $clean = self::sanitize($input);
        update_option(MEGAWOO_OPTION, $clean, false);
        $start = (int) $clean['invoice_start'];
        $seq = (int) get_option('megawoo_invoice_seq', 1000);
        if ($seq < $start - 1) {
            update_option('megawoo_invoice_seq', $start - 1, false);
        }
        return $clean;
    }

    public static function sanitize(array $input): array
    {
        $d = self::defaults();
        $out = $d;

        $text_keys = [
            'company_name', 'trade_name', 'economic_code', 'national_id', 'registration_number',
            'state', 'city', 'address', 'postal_code', 'phone', 'fax', 'email', 'website',
            'currency_label', 'invoice_prefix', 'bank_name', 'bank_branch', 'account_holder',
            'account_number', 'iban', 'card_number', 'paid_title', 'unpaid_title',
            'vat_number', 'gstin', 'ein', 'uscc', 'trn',
        ];
        foreach ($text_keys as $key) {
            $out[$key] = isset($input[$key]) ? sanitize_text_field((string) $input[$key]) : $d[$key];
        }

        $out['footer_notes'] = isset($input['footer_notes']) ? sanitize_textarea_field((string) $input['footer_notes']) : '';
        $out['vat_mode'] = in_array(($input['vat_mode'] ?? ''), ['woocommerce', 'custom', 'none'], true) ? $input['vat_mode'] : 'woocommerce';
        $out['vat_rate'] = isset($input['vat_rate']) ? (string) max(0, min(100, (float) $input['vat_rate'])) : '10';
        $out['prices_include_vat'] = !empty($input['prices_include_vat']) ? '1' : '0';
        $out['use_order_id'] = !empty($input['use_order_id']) ? '1' : '0';
        $out['invoice_start'] = isset($input['invoice_start']) ? (string) max(1, (int) $input['invoice_start']) : '1001';
        $out['show_bank'] = !empty($input['show_bank']) ? '1' : '0';
        $out['show_signatures'] = !empty($input['show_signatures']) ? '1' : '0';
        $out['customer_can_download'] = !empty($input['customer_can_download']) ? '1' : '0';
        $calendar = (string) ($input['date_calendar'] ?? 'auto');
        $out['date_calendar'] = in_array($calendar, ['auto', 'jalali', 'gregorian', 'hijri'], true) ? $calendar : 'auto';
        $out['invoice_template'] = MegaWoo_Templates::sanitize((string) ($input['invoice_template'] ?? 'classic'));
        $out['market_region'] = MegaWoo_Locale::sanitize((string) ($input['market_region'] ?? 'iran'));
        $lang = (string) ($input['invoice_lang'] ?? 'auto');
        $out['invoice_lang'] = ($lang === 'auto') ? 'auto' : MegaWoo_I18n::sanitize_lang($lang);

        foreach (['logo_id', 'logo2_id', 'stamp_id', 'signature_id'] as $media) {
            $out[$media] = isset($input[$media]) ? absint($input[$media]) : 0;
        }

        return $out;
    }

    public static function media_url(int $attachment_id): string
    {
        if ($attachment_id <= 0) {
            return '';
        }
        $url = wp_get_attachment_image_url($attachment_id, 'medium');
        if (!$url) {
            $url = wp_get_attachment_url($attachment_id);
        }
        return $url ? (string) $url : '';
    }

    public static function currency_label(): string
    {
        $custom = trim((string) self::get_value('currency_label'));
        if ($custom !== '') {
            return $custom;
        }
        $region = class_exists('MegaWoo_Locale') ? MegaWoo_Locale::current() : null;
        $code = function_exists('get_woocommerce_currency') ? get_woocommerce_currency() : 'IRR';
        if (in_array($code, ['IRT', 'TOMAN'], true)) {
            return 'تومان';
        }
        if ($code === 'IRR' && (!$region || ($region['id'] ?? '') === 'iran')) {
            return 'ریال';
        }
        if ($region && !empty($region['currency']) && in_array($code, ['IRR', 'IRT', 'TOMAN'], true) === false) {
            return $code;
        }
        if ($region && ($region['id'] ?? '') !== 'iran' && in_array($code, ['IRR', 'IRT', ''], true)) {
            return (string) $region['currency'];
        }
        return $code !== '' ? $code : (string) ($region['currency'] ?? 'IRR');
    }

    public static function invoice_title(bool $paid, array $settings): string
    {
        $custom = $paid ? (string) $settings['paid_title'] : (string) $settings['unpaid_title'];
        $defaults = self::defaults();
        $region = MegaWoo_Locale::current($settings);
        if ($paid && ($custom === '' || $custom === $defaults['paid_title'])) {
            return (string) $region['paid_title'];
        }
        if (!$paid && ($custom === '' || $custom === $defaults['unpaid_title'])) {
            return (string) $region['unpaid_title'];
        }
        return $custom;
    }
}
