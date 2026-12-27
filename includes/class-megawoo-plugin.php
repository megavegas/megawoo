<?php
/**
 * Plugin bootstrap.
 *
 * @package MegaWoo
 */

if (!defined('ABSPATH')) {
    exit;
}

class MegaWoo_Plugin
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

    public static function activate(): void
    {
        if (get_option(MEGAWOO_OPTION, null) === null) {
            add_option(MEGAWOO_OPTION, MegaWoo_Settings::defaults());
        }
        if (get_option('megawoo_invoice_seq', null) === null) {
            add_option('megawoo_invoice_seq', 1000);
        }
    }

    public function boot(): void
    {
        MegaWoo_I18n::boot();
        MegaWoo_Locale::set_context(MegaWoo_Settings::get());
        MegaWoo_Admin::instance()->hooks();
        MegaWoo_Invoice::instance()->hooks();
        MegaWoo_Catalog::instance()->hooks();
    }
}
