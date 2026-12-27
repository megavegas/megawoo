<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="invoice-logo">
    <?php if (!empty($data['logo_url'])) : ?>
        <img src="<?php echo esc_url($data['logo_url']); ?>" alt="">
    <?php endif; ?>
    <?php if (!empty($data['logo2_url'])) : ?>
        <img src="<?php echo esc_url($data['logo2_url']); ?>" alt="">
    <?php endif; ?>
</div>
