<?php if (!defined('ABSPATH')) { exit; } ?>
<div class="print-toolbar no-print">
    <button type="button" class="btn btn-print" onclick="window.print()"><?php echo megawoo_te('print'); ?></button>
    <button type="button" class="btn btn-download" onclick="downloadPDF()"><?php echo megawoo_te('download_pdf'); ?></button>
    <button type="button" class="btn btn-back" onclick="history.back()"><?php echo megawoo_te('back'); ?></button>
    <span class="invoice-info"><?php echo megawoo_te('invoice_number'); ?>: <?php echo megawoo_h($data['invoice_number']); ?></span>
    <?php if (!empty($data['template_links']) && is_array($data['template_links'])) : ?>
        <div class="toolbar-templates">
            <?php foreach ($data['template_links'] as $link) : ?>
                <a class="<?php echo !empty($link['active']) ? 'is-active' : ''; ?>" href="<?php echo esc_url($link['url']); ?>"><?php echo megawoo_h($link['label']); ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
