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
        <h4>مهر و امضای فروشنده</h4>
        <?php if (!empty($data['stamp_url'])) : ?><img src="<?php echo esc_url($data['stamp_url']); ?>" alt=""><?php endif; ?>
        <?php if (!empty($data['signature_url'])) : ?><img src="<?php echo esc_url($data['signature_url']); ?>" alt=""><?php endif; ?>
        <div class="signature-line">محل امضا و مهر</div>
    </div>
    <div class="footer-section">
        <h4>امضای خریدار</h4>
        <div class="signature-line">محل امضا و اثر انگشت</div>
    </div>
</div>
