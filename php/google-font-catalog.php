<?php

const CANVAS_GOOGLE_FONT_CATALOG_URL = 'https://fonts.google.com/metadata/fonts';
const CANVAS_GOOGLE_FONT_CATALOG_LIMIT = 12 * 1024 * 1024;

function canvasGoogleFontCatalogPath(): string
{
    return $GLOBALS['conf']['metadir'] . '/rowaworldcanvas/google-fonts.json';
}

function canvasGoogleFontCatalog(): array
{
    $json = @file_get_contents(canvasGoogleFontCatalogPath(), false, null, 0, CANVAS_GOOGLE_FONT_CATALOG_LIMIT);
    $catalog = $json === false ? null : json_decode($json, true);
    if (is_int($catalog['updated'] ?? null) && $catalog['updated'] > 0
        && is_array($catalog['families'] ?? null) && $catalog['families']
        && array_is_list($catalog['families'])
        && count(array_filter($catalog['families'], 'is_string')) === count($catalog['families'])) {
        return $catalog;
    }

    return ['updated' => null, 'families' => ['Atkinson Hyperlegible Next', 'Source Sans 3']];
}

function canvasGoogleFontCatalogFamilies(string $json): array
{
    // Google may prefix its JSON response with an anti-XSSI guard.
    if (str_starts_with($json, ")]}'")) $json = substr($json, 4);
    $data = json_decode($json, true, 64);
    $entries = $data['familyMetadataList'] ?? null;
    if (!is_array($entries) || !$entries || !array_is_list($entries)) return [];

    $families = [];
    foreach ($entries as $entry) {
        $family = $entry['family'] ?? null;
        if (!is_string($family) || trim($family) === '' || !preg_match('/^[^\p{C}]{1,120}$/uD', $family)) return [];
        $families[] = trim($family);
    }
    $families = array_values(array_unique($families));
    natcasesort($families);
    return array_values($families);
}

function canvasRefreshGoogleFontCatalog(): bool
{
    $context = stream_context_create(['http' => [
        'timeout' => 8,
        'follow_location' => 0,
        'header' => "Accept: application/json\r\n",
    ]]);
    $response = @file_get_contents(CANVAS_GOOGLE_FONT_CATALOG_URL, false, $context, 0, CANVAS_GOOGLE_FONT_CATALOG_LIMIT + 1);
    if ($response === false || strlen($response) > CANVAS_GOOGLE_FONT_CATALOG_LIMIT) return false;
    $families = canvasGoogleFontCatalogFamilies($response);
    if (!$families) return false;

    $path = canvasGoogleFontCatalogPath();
    $directory = dirname($path);
    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) return false;
    $content = json_encode(['updated' => time(), 'families' => $families], JSON_UNESCAPED_UNICODE);
    if ($content === false) return false;
    $staging = @tempnam($directory, '.google-fonts-');
    if ($staging === false) return false;
    try {
        return @file_put_contents($staging, $content) === strlen($content) && @rename($staging, $path);
    } finally {
        if (is_file($staging)) @unlink($staging);
    }
}
