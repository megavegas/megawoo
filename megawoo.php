<?php
/**
 * Plugin Name:       مگاوو
 * Plugin URI:        https://github.com/megavegas/megawoo
 * Description:       فاکتور ووکامرس با استاندارد ایران، اروپا، عربی، آمریکا، چین و هند؛ تنظیمات شرکت، PDF، و بروزرسانی قیمت و موجودی.
 * Version:           1.2.1
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            megavegas
 * Author URI:        https://github.com/megavegas
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       megawoo
 * Domain Path:       /languages
 * WC requires at least: 7.0
 * WC tested up to:   9.9
 *
 * @package MegaWoo
 */

if (!defined('ABSPATH')) {
    exit;
}

define('MEGAWOO_VERSION', '1.2.1');
define('MEGAWOO_FILE', __FILE__);
define('MEGAWOO_DIR', plugin_dir_path(__FILE__));
define('MEGAWOO_URL', plugin_dir_url(__FILE__));
define('MEGAWOO_OPTION', 'megawoo_settings');

if (is_readable(MEGAWOO_DIR . 'ENCODED') && !extension_loaded('ionCube Loader')) {
    add_action('admin_notices', static function () {
        echo '<div class="notice notice-error"><p>نسخه قابل‌ارائه مگاوو به ionCube Loader نیاز دارد. Loader را روی PHP سرور نصب کنید.</p></div>';
    });
    return;
}

require_once MEGAWOO_DIR . 'includes/class-megawoo-jalali.php';
require_once MEGAWOO_DIR . 'includes/class-megawoo-locale.php';
require_once MEGAWOO_DIR . 'includes/class-megawoo-i18n.php';
require_once MEGAWOO_DIR . 'includes/class-megawoo-settings.php';
require_once MEGAWOO_DIR . 'includes/class-megawoo-templates.php';
require_once MEGAWOO_DIR . 'includes/class-megawoo-invoice.php';
require_once MEGAWOO_DIR . 'includes/class-megawoo-excel.php';
require_once MEGAWOO_DIR . 'includes/class-megawoo-catalog.php';
require_once MEGAWOO_DIR . 'includes/class-megawoo-admin.php';
require_once MEGAWOO_DIR . 'includes/class-megawoo-plugin.php';

register_activation_hook(__FILE__, ['MegaWoo_Plugin', 'activate']);

add_action('before_woocommerce_init', static function () {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', MEGAWOO_FILE, true);
    }
});

add_action('plugins_loaded', static function () {
    if (!class_exists('WooCommerce')) {
        add_action('admin_notices', static function () {
            echo '<div class="notice notice-error"><p>افزونه مگاوو برای کار کردن به ووکامرس نیاز دارد.</p></div>';
        });
        return;
    }
    MegaWoo_Plugin::instance()->boot();
});
