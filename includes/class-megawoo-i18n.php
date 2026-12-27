<?php
/**
 * Invoice language packs.
 *
 * @package MegaWoo
 */

if (!defined('ABSPATH')) {
    exit;
}

class MegaWoo_I18n
{
    /** @var array<string,string>|null */
    private static $pack = null;

    /** @var string */
    private static $lang = 'fa';

    /** @var string */
    private static $dir = 'rtl';

    public static function languages(): array
    {
        return [
            'fa' => 'فارسی',
            'en' => 'English',
            'ar' => 'العربية',
            'zh' => '中文',
            'hi' => 'हिन्दी',
        ];
    }

    public static function sanitize_lang(string $lang): string
    {
        return array_key_exists($lang, self::languages()) ? $lang : 'fa';
    }

    public static function boot(?array $settings = null): void
    {
        $settings = $settings ?? (class_exists('MegaWoo_Settings') ? MegaWoo_Settings::get() : []);
        $lang = (string) ($settings['invoice_lang'] ?? 'auto');
        if ($lang === 'auto' || $lang === '') {
            $lang = MegaWoo_Locale::language_for_region((string) ($settings['market_region'] ?? 'iran'));
        }
        self::$lang = self::sanitize_lang($lang);
        self::$pack = self::load(self::$lang);
        $explicit = (string) ($settings['invoice_lang'] ?? 'auto');
        if ($explicit === 'auto' || $explicit === '') {
            self::$dir = (string) (MegaWoo_Locale::current($settings)['dir'] ?? 'rtl');
        } else {
            self::$dir = in_array(self::$lang, ['fa', 'ar'], true) ? 'rtl' : 'ltr';
        }
        if (self::$dir !== 'ltr') {
            self::$dir = 'rtl';
        }
    }

    public static function lang(): string
    {
        if (self::$pack === null) {
            self::boot();
        }
        return self::$lang;
    }

    public static function t(string $key): string
    {
        if (self::$pack === null) {
            self::boot();
        }
        if (isset(self::$pack[$key])) {
            return self::$pack[$key];
        }
        $fallback = self::load('en');
        return $fallback[$key] ?? $key;
    }

    public static function dir(): string
    {
        if (self::$pack === null) {
            self::boot();
        }
        return self::$dir;
    }

    public static function font_stack(): string
    {
        $lang = self::lang();
        if ($lang === 'zh') {
            return '"Microsoft YaHei","Noto Sans SC","PingFang SC",IRANSans,sans-serif';
        }
        if ($lang === 'hi') {
            return '"Nirmala UI","Noto Sans Devanagari",IRANSans,sans-serif';
        }
        return 'IRANSans,Tahoma,sans-serif';
    }

    private static function load(string $lang): array
    {
        $file = MEGAWOO_DIR . 'languages/' . $lang . '.php';
        if (is_readable($file)) {
            $pack = include $file;
            if (is_array($pack)) {
                return $pack;
            }
        }
        return [];
    }
}

function megawoo_t(string $key): string
{
    return MegaWoo_I18n::t($key);
}
