<?php
/**
 * Admin menus and screens.
 *
 * @package MegaWoo
 */

if (!defined('ABSPATH')) {
    exit;
}

class MegaWoo_Admin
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
        add_action('admin_menu', [$this, 'menu']);
        add_action('admin_enqueue_scripts', [$this, 'assets']);
        add_action('admin_post_megawoo_save_settings', [$this, 'save_settings']);
        add_action('admin_notices', [$this, 'settings_notice']);
    }

    public function menu(): void
    {
        add_menu_page(
            'مگاوو',
            'مگاوو',
            'manage_woocommerce',
            'megawoo',
            [$this, 'render_dashboard'],
            'dashicons-media-spreadsheet',
            56
        );
        add_submenu_page('megawoo', 'پیشخوان', 'پیشخوان', 'manage_woocommerce', 'megawoo', [$this, 'render_dashboard']);
        add_submenu_page('megawoo', 'فاکتورها', 'فاکتورها', 'manage_woocommerce', 'megawoo-invoices', [$this, 'render_invoices']);
        add_submenu_page('megawoo', 'مدل فاکتور', 'مدل فاکتور', 'manage_woocommerce', 'megawoo-templates', [$this, 'render_templates']);
        add_submenu_page('megawoo', 'قیمت و موجودی', 'قیمت و موجودی', 'manage_woocommerce', 'megawoo-catalog', [$this, 'render_catalog']);
        add_submenu_page('megawoo', 'تنظیمات', 'تنظیمات', 'manage_woocommerce', 'megawoo-settings', [$this, 'render_settings']);
        add_submenu_page('megawoo', 'راهنما', 'راهنما', 'manage_woocommerce', 'megawoo-help', [$this, 'render_help']);
    }

    public function assets(string $hook): void
    {
        if (strpos($hook, 'megawoo') === false) {
            return;
        }
        wp_enqueue_style('megawoo-iransans', MEGAWOO_URL . 'assets/css/iransans.css', [], MEGAWOO_VERSION);
        wp_enqueue_style('megawoo-admin', MEGAWOO_URL . 'admin/css/admin.css', ['megawoo-iransans'], MEGAWOO_VERSION);
        wp_enqueue_media();
        wp_enqueue_script('megawoo-admin', MEGAWOO_URL . 'admin/js/admin.js', ['jquery'], MEGAWOO_VERSION, true);
        wp_localize_script('megawoo-admin', 'MegaWooAdmin', [
            'ajax' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('megawoo_catalog'),
        ]);
    }

    public function save_settings(): void
    {
        if (!current_user_can('manage_woocommerce')) {
            wp_die('دسترسی ندارید.');
        }
        check_admin_referer('megawoo_save_settings');
        MegaWoo_Settings::save(wp_unslash($_POST));
        wp_safe_redirect(add_query_arg(['page' => 'megawoo-settings', 'updated' => '1'], admin_url('admin.php')));
        exit;
    }

    public function settings_notice(): void
    {
        if (!isset($_GET['page']) || $_GET['page'] !== 'megawoo-settings') {
            return;
        }
        if (!empty($_GET['updated'])) {
            echo '<div class="notice notice-success is-dismissible"><p>تنظیمات مگاوو ذخیره شد.</p></div>';
        }
    }

    public function render_dashboard(): void
    {
        $settings = MegaWoo_Settings::get();
        include MEGAWOO_DIR . 'admin/views/dashboard.php';
    }

    public function render_settings(): void
    {
        $settings = MegaWoo_Settings::get();
        include MEGAWOO_DIR . 'admin/views/settings.php';
    }

    public function render_catalog(): void
    {
        $catalog = MegaWoo_Catalog::instance()->query([
            'page' => isset($_GET['paged']) ? absint($_GET['paged']) : 1,
            's' => isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '',
            'stock' => isset($_GET['stock']) ? sanitize_key(wp_unslash($_GET['stock'])) : '',
        ]);
        include MEGAWOO_DIR . 'admin/views/catalog.php';
    }

    public function render_invoices(): void
    {
        $search = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
        $page = max(1, isset($_GET['paged']) ? absint($_GET['paged']) : 1);
        $args = [
            'limit' => 30,
            'page' => $page,
            'paginate' => true,
            'orderby' => 'date',
            'order' => 'DESC',
            'return' => 'objects',
        ];
        if ($search !== '') {
            if (is_numeric($search)) {
                $args['include'] = [absint($search)];
            } else {
                $args['s'] = $search;
            }
        }
        $result = wc_get_orders($args);
        $orders = is_object($result) && isset($result->orders) ? $result->orders : (is_array($result) ? $result : []);
        $pages = is_object($result) && isset($result->max_num_pages) ? (int) $result->max_num_pages : 1;
        include MEGAWOO_DIR . 'admin/views/invoices.php';
    }

    public function render_help(): void
    {
        include MEGAWOO_DIR . 'admin/views/help.php';
    }

    public function render_templates(): void
    {
        $settings = MegaWoo_Settings::get();
        $templates = MegaWoo_Templates::all();
        $current = MegaWoo_Templates::current($settings);
        include MEGAWOO_DIR . 'admin/views/templates.php';
    }
}
