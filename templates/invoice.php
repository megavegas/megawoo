<?php
/**
 * Invoice shell. Loads IRANSans and the selected display model.
 *
 * @var array $data
 * @package MegaWoo
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once MEGAWOO_DIR . 'templates/partials/helpers.php';

$seller = $data['seller'];
$buyer = $data['buyer'];
$settings = $data['settings'];
MegaWoo_Locale::set_context($settings);
MegaWoo_I18n::boot($settings);
$show_vat = $settings['vat_mode'] !== 'none';
$template_id = MegaWoo_Templates::sanitize((string) ($data['template_id'] ?? 'classic'));
$template_file = MegaWoo_Templates::file($template_id);
$orientation = $data['orientation'] ?? 'portrait';
$html_lang = (string) ($data['html_lang'] ?? MegaWoo_I18n::lang());
$html_dir = (string) ($data['html_dir'] ?? MegaWoo_I18n::dir());
$font_stack = (string) ($data['font_stack'] ?? MegaWoo_I18n::font_stack());
$id_label = (string) ($data['id_label'] ?? megawoo_t('national_id'));
$tax_id_label = (string) ($data['tax_id_label'] ?? megawoo_t('economic_code'));
$tax_name = (string) ($data['tax_name'] ?? megawoo_t('tax'));
$seller_id = (string) ($seller['id_number'] ?? $seller['national_id'] ?? '');
$seller_tax = (string) ($seller['tax_id'] ?? $seller['economic_code'] ?? '');
$buyer_id = (string) ($buyer['id_number'] ?? $buyer['national_id'] ?? '');
$buyer_tax = (string) ($buyer['tax_id'] ?? $buyer['economic_code'] ?? '');
?>
<!DOCTYPE html>
<html lang="<?php echo esc_attr($html_lang); ?>" dir="<?php echo esc_attr($html_dir); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html($data['title'] . ' - ' . $data['invoice_number']); ?></title>
    <link rel="stylesheet" href="<?php echo esc_url(MEGAWOO_URL . 'assets/css/iransans.css'); ?>">
    <link rel="stylesheet" href="<?php echo esc_url(MEGAWOO_URL . 'assets/css/invoice-base.css'); ?>">
    <link rel="stylesheet" href="<?php echo esc_url(MEGAWOO_URL . 'assets/css/templates/' . $template_id . '.css'); ?>">
    <style>html, body, button, input, select, textarea { font-family: <?php echo esc_attr($font_stack); ?>; }</style>
</head>
<body class="megawoo-invoice megawoo-invoice-<?php echo esc_attr($template_id); ?> megawoo-lang-<?php echo esc_attr($html_lang); ?> megawoo-dir-<?php echo esc_attr($html_dir); ?>" data-orientation="<?php echo esc_attr($orientation); ?>">
    <?php include MEGAWOO_DIR . 'templates/partials/toolbar.php'; ?>
    <?php include $template_file; ?>
    <?php include MEGAWOO_DIR . 'templates/partials/scripts.php'; ?>
</body>
</html>
