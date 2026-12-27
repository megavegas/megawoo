<?php
/**
 * Price and stock updates from the MegaWoo panel and Excel.
 *
 * @package MegaWoo
 */

if (!defined('ABSPATH')) {
    exit;
}

class MegaWoo_Catalog
{
    public const HEADERS = ['id', 'sku', 'name', 'regular_price', 'sale_price', 'stock_quantity', 'stock_status', 'manage_stock'];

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
        add_action('wp_ajax_megawoo_save_product', [$this, 'ajax_save_product']);
        add_action('admin_post_megawoo_export', [$this, 'export']);
        add_action('admin_post_megawoo_import', [$this, 'import']);
        add_action('admin_post_megawoo_sample', [$this, 'sample']);
    }

    public function ajax_save_product(): void
    {
        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error(['message' => 'دسترسی ندارید.'], 403);
        }
        check_ajax_referer('megawoo_catalog', 'nonce');

        $id = isset($_POST['id']) ? absint($_POST['id']) : 0;
        $product = $id ? wc_get_product($id) : null;
        if (!$product) {
            wp_send_json_error(['message' => 'محصول پیدا نشد.'], 404);
        }

        $payload = [
            'regular_price' => isset($_POST['regular_price']) ? wc_format_decimal(wp_unslash($_POST['regular_price'])) : '',
            'sale_price' => isset($_POST['sale_price']) ? wc_format_decimal(wp_unslash($_POST['sale_price'])) : '',
            'stock_quantity' => isset($_POST['stock_quantity']) ? wp_unslash($_POST['stock_quantity']) : '',
            'stock_status' => isset($_POST['stock_status']) ? sanitize_text_field(wp_unslash($_POST['stock_status'])) : '',
            'manage_stock' => isset($_POST['manage_stock']) ? sanitize_text_field(wp_unslash($_POST['manage_stock'])) : '',
        ];

        $result = $this->apply_to_product($product, $payload);
        if (is_wp_error($result)) {
            wp_send_json_error(['message' => $result->get_error_message()], 400);
        }
        wp_send_json_success(['message' => 'ذخیره شد.', 'product' => $this->row_from_product($product)]);
    }

    public function export(): void
    {
        if (!current_user_can('manage_woocommerce')) {
            wp_die('دسترسی ندارید.');
        }
        check_admin_referer('megawoo_export');
        $format = isset($_GET['format']) ? sanitize_key(wp_unslash($_GET['format'])) : 'xls';
        $rows = $this->all_rows();
        $filename = 'megawoo-catalog-' . gmdate('Ymd-His');
        if ($format === 'csv') {
            MegaWoo_Excel::download_csv($filename . '.csv', self::HEADERS, $rows);
        }
        MegaWoo_Excel::download_xls($filename . '.xls', self::HEADERS, $rows);
    }

    public function sample(): void
    {
        if (!current_user_can('manage_woocommerce')) {
            wp_die('دسترسی ندارید.');
        }
        check_admin_referer('megawoo_sample');
        $rows = [[
            'id' => '123',
            'sku' => 'SKU-100',
            'name' => 'نمونه کالا',
            'regular_price' => '1500000',
            'sale_price' => '1290000',
            'stock_quantity' => '12',
            'stock_status' => 'instock',
            'manage_stock' => 'yes',
        ]];
        MegaWoo_Excel::download_xls('megawoo-sample.xls', self::HEADERS, $rows);
    }

    public function import(): void
    {
        if (!current_user_can('manage_woocommerce')) {
            wp_die('دسترسی ندارید.');
        }
        check_admin_referer('megawoo_import');

        $parsed = MegaWoo_Excel::parse_upload($_FILES['megawoo_file'] ?? []);
        if (is_wp_error($parsed)) {
            $this->redirect_notice('error', $parsed->get_error_message());
        }

        $updated = 0;
        $skipped = 0;
        $errors = [];
        foreach ($parsed['rows'] as $index => $row) {
            $product = $this->find_product($row);
            if (!$product) {
                $skipped++;
                $errors[] = 'ردیف ' . ($index + 2) . ': محصول پیدا نشد.';
                continue;
            }
            $result = $this->apply_to_product($product, $row);
            if (is_wp_error($result)) {
                $skipped++;
                $errors[] = 'ردیف ' . ($index + 2) . ': ' . $result->get_error_message();
                continue;
            }
            $updated++;
        }

        $message = $updated . ' محصول به‌روز شد.';
        if ($skipped > 0) {
            $message .= ' ' . $skipped . ' ردیف رد شد.';
        }
        if (!empty($errors)) {
            $message .= ' ' . implode(' ', array_slice($errors, 0, 8));
        }
        $this->redirect_notice($skipped > 0 && $updated === 0 ? 'error' : 'success', $message);
    }

    /**
     * @return array{items:array<int,array<string,mixed>>,total:int,pages:int,page:int}
     */
    public function query(array $args): array
    {
        $page = max(1, (int) ($args['page'] ?? 1));
        $per_page = 40;
        $search = isset($args['s']) ? sanitize_text_field((string) $args['s']) : '';
        $stock = isset($args['stock']) ? sanitize_key((string) $args['stock']) : '';

        $query_args = [
            'status' => ['publish', 'private', 'draft'],
            'limit' => $per_page,
            'page' => $page,
            'paginate' => true,
            'orderby' => 'ID',
            'order' => 'DESC',
            'return' => 'objects',
            'type' => ['simple', 'variable', 'variation'],
        ];
        if ($search !== '') {
            $query_args['s'] = $search;
        }
        if (in_array($stock, ['instock', 'outofstock', 'onbackorder'], true)) {
            $query_args['stock_status'] = $stock;
        }

        $result = wc_get_products($query_args);
        $products = is_object($result) && isset($result->products) ? $result->products : [];
        $total = is_object($result) && isset($result->total) ? (int) $result->total : count($products);
        $pages = is_object($result) && isset($result->max_num_pages) ? (int) $result->max_num_pages : 1;

        $items = [];
        foreach ($products as $product) {
            if ($product instanceof WC_Product) {
                $items[] = $this->row_from_product($product);
            }
        }

        return [
            'items' => $items,
            'total' => $total,
            'pages' => max(1, $pages),
            'page' => $page,
            'search' => $search,
            'stock' => $stock,
        ];
    }

    public function all_rows(): array
    {
        $rows = [];
        $page = 1;
        do {
            $result = wc_get_products([
                'status' => ['publish', 'private', 'draft'],
                'limit' => 100,
                'page' => $page,
                'paginate' => true,
                'orderby' => 'ID',
                'order' => 'ASC',
                'return' => 'objects',
                'type' => ['simple', 'variation'],
            ]);
            $products = is_object($result) && isset($result->products) ? $result->products : [];
            foreach ($products as $product) {
                if ($product instanceof WC_Product) {
                    $rows[] = $this->row_from_product($product);
                }
            }
            $max = is_object($result) && isset($result->max_num_pages) ? (int) $result->max_num_pages : 1;
            $page++;
        } while ($page <= $max && $page < 200);

        return $rows;
    }

    public function row_from_product(WC_Product $product): array
    {
        return [
            'id' => $product->get_id(),
            'sku' => $product->get_sku(),
            'name' => $product->get_name(),
            'type' => $product->get_type(),
            'regular_price' => $product->get_regular_price(),
            'sale_price' => $product->get_sale_price(),
            'stock_quantity' => $product->get_stock_quantity(),
            'stock_status' => $product->get_stock_status(),
            'manage_stock' => $product->managing_stock() ? 'yes' : 'no',
            'editable' => $product->get_type() !== 'variable',
        ];
    }

    private function find_product(array $row): ?WC_Product
    {
        $id = isset($row['id']) ? absint($row['id']) : 0;
        if ($id > 0) {
            $product = wc_get_product($id);
            if ($product) {
                return $product;
            }
        }
        $sku = isset($row['sku']) ? trim((string) $row['sku']) : '';
        if ($sku !== '') {
            $found = wc_get_product_id_by_sku($sku);
            if ($found) {
                $product = wc_get_product($found);
                if ($product) {
                    return $product;
                }
            }
        }
        return null;
    }

    /**
     * @return true|WP_Error
     */
    private function apply_to_product(WC_Product $product, array $row)
    {
        if ($product->get_type() === 'variable') {
            return new WP_Error('megawoo_variable', 'محصول متغیر را از روی تنوع‌ها به‌روز کنید.');
        }

        if (array_key_exists('regular_price', $row) && $row['regular_price'] !== '' && $row['regular_price'] !== null) {
            $product->set_regular_price(wc_format_decimal($row['regular_price']));
        }
        if (array_key_exists('sale_price', $row)) {
            $sale = $row['sale_price'];
            if ($sale === '' || $sale === null) {
                $product->set_sale_price('');
            } else {
                $product->set_sale_price(wc_format_decimal($sale));
            }
        }

        $manage = null;
        if (isset($row['manage_stock']) && $row['manage_stock'] !== '') {
            $manage = in_array(strtolower((string) $row['manage_stock']), ['1', 'yes', 'true', 'بله'], true);
            $product->set_manage_stock($manage);
        }

        if (array_key_exists('stock_quantity', $row) && $row['stock_quantity'] !== '' && $row['stock_quantity'] !== null) {
            $product->set_manage_stock(true);
            $product->set_stock_quantity((int) $row['stock_quantity']);
        }

        if (!empty($row['stock_status'])) {
            $status = $this->normalize_stock_status((string) $row['stock_status']);
            if ($status !== '') {
                $product->set_stock_status($status);
            }
        }

        $product->save();
        wc_delete_product_transients($product->get_id());
        return true;
    }

    private function normalize_stock_status(string $status): string
    {
        $status = trim($status);
        $map = [
            'instock' => 'instock',
            'موجود' => 'instock',
            'outofstock' => 'outofstock',
            'ناموجود' => 'outofstock',
            'onbackorder' => 'onbackorder',
            'پیش خرید' => 'onbackorder',
            'پیش‌خرید' => 'onbackorder',
        ];
        $key = function_exists('mb_strtolower') ? mb_strtolower($status, 'UTF-8') : strtolower($status);
        return $map[$key] ?? $map[$status] ?? '';
    }

    private function redirect_notice(string $type, string $message): void
    {
        $url = add_query_arg(
            [
                'page' => 'megawoo-catalog',
                'megawoo_notice' => $type,
                'megawoo_msg' => rawurlencode($message),
            ],
            admin_url('admin.php')
        );
        wp_safe_redirect($url);
        exit;
    }
}
