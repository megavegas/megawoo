<?php
/**
 * Browser preview for one region. Example: /tests/preview.php?region=europe&template=classic
 */
$root = dirname(__DIR__);
require __DIR__ . '/render-templates.php';
$region = isset($_GET['region']) ? preg_replace('/[^a-z]/', '', (string) $_GET['region']) : 'iran';
$lang = isset($_GET['lang']) ? preg_replace('/[^a-z]/', '', (string) $_GET['lang']) : 'auto';
$template = isset($_GET['template']) ? preg_replace('/[^a-z]/', '', (string) $_GET['template']) : 'classic';
$prefix = ($region === '' || $region === 'iran') ? '' : $region . '-';
if ($lang !== '' && $lang !== 'auto') {
    $prefix .= $lang . '-';
}
$file = $prefix . $template . '.html';
$path = __DIR__ . '/previews/' . $file;
if (is_readable($path)) {
    readfile($path);
    exit;
}
echo 'preview missing';
