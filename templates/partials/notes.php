<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="total-words">مبلغ به حروف: <strong><?php echo megawoo_h($data['total_in_words']); ?></strong></div>
<?php if (!empty($data['payment_method']) || !empty($data['transaction_id'])) : ?>
    <div class="notes">
        <?php if (!empty($data['payment_method'])) : ?><div>روش پرداخت: <?php echo megawoo_h($data['payment_method']); ?></div><?php endif; ?>
        <?php if (!empty($data['transaction_id'])) : ?><div>کد پیگیری: <span class="number"><?php echo megawoo_h($data['transaction_id']); ?></span></div><?php endif; ?>
        <?php if (!empty($data['is_paid'])) : ?><div class="paid-flag">این سفارش پرداخت شده است.</div><?php endif; ?>
    </div>
<?php endif; ?>
<?php if (!empty($settings['footer_notes'])) : ?>
    <div class="notes"><?php echo nl2br(esc_html($settings['footer_notes'])); ?></div>
<?php endif; ?>
<?php if (!empty($data['customer_note'])) : ?>
    <div class="notes"><strong>یادداشت مشتری:</strong> <?php echo megawoo_h($data['customer_note']); ?></div>
<?php endif; ?>
