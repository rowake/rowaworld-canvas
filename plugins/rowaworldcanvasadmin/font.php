<?php

/**
 * Liefert eine gespeicherte Schriftdatei anhand ihrer Kennung und des gewählten Schriftschnitts aus.
 */


if (!defined('DOKU_INC')) define('DOKU_INC', __DIR__ . '/../../../');
if (!defined('DOKU_DISABLE_GZIP_OUTPUT')) define('DOKU_DISABLE_GZIP_OUTPUT', 1);
require_once DOKU_INC . 'inc/init.php';

$id = $INPUT->str('id');
if ($conf['template'] !== 'rowaworld_canvas') {
    http_response_code(404);
    exit;
}
require_once tpl_incdir('rowaworld_canvas') . 'php/font-library.php';
require_once tpl_incdir('rowaworld_canvas') . 'php/typography.php';
if (!auth_isadmin() && !in_array($id, canvasUsedFontFamilies(), true)) {
    http_response_code(404);
    exit;
}
session_write_close();

$font = canvasFontRecord($id);
$cut = $INPUT->str('cut', '400-normal');
$path = $font !== null ? (canvasFontCuts($font)[$cut] ?? null) : null;
$stream = $path !== null ? @fopen($path, 'rb') : false;
if ($stream === false) {
    http_response_code(404);
    exit;
}
header('Content-Type: font/' . pathinfo($path, PATHINFO_EXTENSION));
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
fpassthru($stream);
fclose($stream);
