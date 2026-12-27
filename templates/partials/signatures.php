<?php
if (!defined('ABSPATH')) {
    exit;
}
if (($settings['show_signatures'] ?? '1') !== '1') {
    return;
}
?>
<div class="invoice-footer">
    <div class="footer-section">
        <h4><?php echo megawoo_te('seller_sign'); ?></h4>
        <?php if (!empty($data['stamp_url'])) : ?><img src="<?php echo esc_url($data['stamp_url']); ?>" alt=""><?php endif; ?>
        <?php if (!empty($data['signature_url'])) : ?><img src="<?php echo esc_url($data['signature_url']); ?>" alt=""><?php endif; ?>
        <div class="signature-line"><?php echo megawoo_te('stamp_place'); ?></div>
    </div>
    <div class="footer-section">
        <h4><?php echo megawoo_te('buyer_sign'); ?></h4>
        <div class="signature-line"><?php echo megawoo_te('buyer_stamp'); ?></div>
    </div>
</div>
