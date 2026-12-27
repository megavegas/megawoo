<?php
/**
 * Uninstall MegaWoo.
 *
 * @package MegaWoo
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('megawoo_settings');
delete_option('megawoo_invoice_seq');
