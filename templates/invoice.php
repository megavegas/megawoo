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
$show_vat = $settings['vat_mode'] !== 'none';
$template_id = MegaWoo_Templates::sanitize((string) ($data['template_id'] ?? 'classic'));
$template_file = MegaWoo_Templates::file($template_id);
$orientation = $data['orientation'] ?? 'portrait';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html($data['title'] . ' - ' . $data['invoice_number']); ?></title>
    <link rel="stylesheet" href="<?php echo esc_url(MEGAWOO_URL . 'assets/css/iransans.css'); ?>">
    <link rel="stylesheet" href="<?php echo esc_url(MEGAWOO_URL . 'assets/css/invoice-base.css'); ?>">
    <link rel="stylesheet" href="<?php echo esc_url(MEGAWOO_URL . 'assets/css/templates/' . $template_id . '.css'); ?>">
</head>
<body class="megawoo-invoice megawoo-invoice-<?php echo esc_attr($template_id); ?>" data-orientation="<?php echo esc_attr($orientation); ?>">
    <?php include MEGAWOO_DIR . 'templates/partials/toolbar.php'; ?>
    <?php include $template_file; ?>
    <?php include MEGAWOO_DIR . 'templates/partials/scripts.php'; ?>
</body>
</html>
