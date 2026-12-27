<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="total-words"><?php echo megawoo_te('amount_words'); ?>: <strong><?php echo megawoo_h($data['total_in_words']); ?></strong></div>
<?php if (!empty($data['payment_method']) || !empty($data['transaction_id'])) : ?>
    <div class="notes">
        <?php if (!empty($data['payment_method'])) : ?><div><?php echo megawoo_te('payment_method'); ?>: <?php echo megawoo_h($data['payment_method']); ?></div><?php endif; ?>
        <?php if (!empty($data['transaction_id'])) : ?><div><?php echo megawoo_te('tracking'); ?>: <span class="number"><?php echo megawoo_h($data['transaction_id']); ?></span></div><?php endif; ?>
        <?php if (!empty($data['is_paid'])) : ?><div class="paid-flag"><?php echo megawoo_te('paid'); ?></div><?php endif; ?>
    </div>
<?php endif; ?>
<?php if (!empty($settings['footer_notes'])) : ?>
    <div class="notes"><?php echo nl2br(esc_html($settings['footer_notes'])); ?></div>
<?php endif; ?>
<?php if (!empty($data['customer_note'])) : ?>
    <div class="notes"><strong><?php echo megawoo_te('customer_note'); ?>:</strong> <?php echo megawoo_h($data['customer_note']); ?></div>
<?php endif; ?>
<?php if (($data['region']['id'] ?? '') === 'europe') : ?>
    <div class="notes"><?php echo megawoo_te('reverse_charge'); ?></div>
<?php endif; ?>
