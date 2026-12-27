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
    return esc_html(MegaWoo_Locale::format_number($value));
}

function megawoo_dash($value): string
{
    $value = trim((string) $value);
    return $value !== '' ? $value : '-';
}

function megawoo_te(string $key): string
{
    return megawoo_label(megawoo_t($key));
}

function megawoo_label($text): string
{
    return '<bdi>' . esc_html((string) $text) . '</bdi>';
}
