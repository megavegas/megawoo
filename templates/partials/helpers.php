<?php
if (!defined('ABSPATH')) {
    exit;
}

function megawoo_h($value): string
{
    return esc_html((string) $value);
}

function megawoo_n($value): string
{
    return esc_html(number_format((float) $value));
}

function megawoo_dash($value): string
{
    $value = trim((string) $value);
    return $value !== '' ? $value : '-';
}
