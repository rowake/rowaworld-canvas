<?php

/**
 * Erzeugt aus geprüften Farbwerten die CSS-Variablen für Farbmodi und Layoutbereiche.
 */


require_once __DIR__ . '/layout-breakpoints.php';

const CANVAS_BASE_COLORS = [
    'light' => ['primary' => '#0d6efd', 'secondary' => '#6c757d', 'text' => '#212529', 'background' => '#ffffff', 'border' => '#dee2e6'],
    'dark' => ['primary' => '#0d6efd', 'secondary' => '#6c757d', 'text' => '#dee2e6', 'background' => '#212529', 'border' => '#495057'],
];
const CANVAS_DARK_OUTLINE_BUTTON_TEXT = ['primary' => '#6ea8fe', 'secondary' => '#adb5bd'];

const CANVAS_LAYOUT_COLOR_FIELDS = ['background', 'text', 'border', 'link', 'hover'];

function canvasNormalizeBaseColor(mixed $value): ?string
{
    if (!is_string($value)) return null;
    $value = trim($value);
    if ($value === '') return '';
    return preg_match('/^#[a-f0-9]{6}$/iD', $value) === 1 ? strtolower($value) : null;
}

/**
 * Erzeugt CSS-Variablen für die Grundfarben der verfügbaren Farbmodi.
 */
function canvasBaseColorCss(): string
{
    $variables = ['primary' => '--bs-primary', 'secondary' => '--bs-secondary', 'text' => '--bs-body-color',
        'background' => '--bs-body-bg', 'border' => '--bs-border-color'];
    $rules = [];
    foreach (CANVAS_BASE_COLORS as $mode => $defaults) {
        $selector = "html[data-bs-theme={$mode}]";
        $declarations = [];
        foreach (array_keys($defaults) as $name) {
            $hex = canvasNormalizeBaseColor(tpl_getConf("color_base_{$mode}_{$name}"));
            if ($hex === null || $hex === '') {
                if ($mode === 'dark' && isset(CANVAS_DARK_OUTLINE_BUTTON_TEXT[$name])) {
                    $text = CANVAS_DARK_OUTLINE_BUTTON_TEXT[$name];
                    $rules[] = "{$selector} .btn-outline-{$name}{--bs-btn-color:{$text}}";
                }
                continue;
            }
            $property = $variables[$name];
            $declarations[] = "{$property}:{$hex}";
            if ($name !== 'border') {
                $rgb = array_map('hexdec', str_split(substr($hex, 1), 2));
                $declarations[] = "{$property}-rgb:" . implode(',', $rgb);
                if ($name === 'primary' || $name === 'secondary') {
                    $rules[] = canvasBaseButtonCss($selector, $name, $hex, $rgb);
                }
                if ($name === 'primary') $declarations[] = '--canvas-base-link-color:' . $hex;
            }
        }
        if ($declarations) $rules[] = $selector . '{' . implode(';', $declarations) . '}';
    }

    return implode("\n", $rules);
}

/** Liefert die drei mitgelieferten Paletten je Farbmodus. */
function canvasBuiltInPalettes(string $mode): array
{
    $fields = array_keys(CANVAS_BASE_COLORS[$mode]);
    $schemes = $mode === 'light' ? [
        'nature' => ['#256343', '#525f47', '#22342a', '#f4faf5', '#a8bcad'],
        'contrast' => ['#003c9e', '#444444', '#111111', '#ffffff', '#555555'],
    ] : [
        'nature' => ['#8cdaa8', '#b5c5a1', '#e3efe7', '#18251e', '#60796a'],
        'contrast' => ['#ffe564', '#dedede', '#ffffff', '#111111', '#a0a0a0'],
    ];
    return [
        'canvas' => array_replace(CANVAS_BASE_COLORS[$mode], $mode === 'dark'
            ? ['primary' => '#6ea8fe', 'secondary' => '#adb5bd'] : []),
        ...array_map(static fn (array $colors): array => array_combine($fields, $colors), $schemes),
    ];
}

/** Prüft alle fünf Farbfelder und liefert normalisierte Hexwerte. */
function canvasPaletteLibraryColors(string $mode, array $input): array
{
    if (!isset(CANVAS_BASE_COLORS[$mode])) throw new InvalidArgumentException('Unknown palette mode');
    $colors = [];
    foreach (CANVAS_BASE_COLORS[$mode] as $field => $default) {
        $color = canvasNormalizeBaseColor($input[$field] ?? null);
        if (!$color) throw new InvalidArgumentException('Invalid palette color');
        $colors[$field] = $color;
    }
    return $colors;
}

/** Liest eigene Paletten aus der Template-Konfiguration oder einer Sicherung. */
function canvasReadColorPalettes(string $json): array
{
    $entries = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($entries) || !array_is_list($entries)) throw new InvalidArgumentException('Invalid palette library');
    $palettes = [];
    foreach ($entries as $entry) {
        $id = $entry['id'] ?? null;
        $mode = $entry['mode'] ?? null;
        $name = $entry['name'] ?? null;
        if (!is_string($id) || !preg_match('/^[a-f0-9]{32}$/D', $id) || isset($palettes[$id])
            || !is_string($mode) || !is_string($name) || trim($name) === '' || utf8_strlen($name) > 80
            || !is_array($entry['colors'] ?? null)) {
            throw new InvalidArgumentException('Invalid palette entry');
        }
        $palettes[$id] = ['id' => $id, 'mode' => $mode, 'name' => trim($name),
            'colors' => canvasPaletteLibraryColors($mode, $entry['colors'])];
    }
    return $palettes;
}

function canvasLayoutColorDefaults(string $mode, string $area = ''): array
{
    $colors = [];
    foreach (['background', 'text', 'border', 'primary'] as $name) {
        $colors[$name] = canvasNormalizeBaseColor(tpl_getConf("color_base_{$mode}_{$name}")) ?: '';
    }

    $defaults = [
        'background' => $colors['background'] ?: CANVAS_BASE_COLORS[$mode]['background'],
        'text' => $colors['text'] ?: CANVAS_BASE_COLORS[$mode]['text'],
        'border' => $colors['border'] ?: CANVAS_BASE_COLORS[$mode]['border'],
        'link' => $colors['primary'] ?: ($mode === 'dark' ? '#6ea8fe' : '#0d6efd'),
        'hover' => $colors['primary'] ?: ($mode === 'dark' ? '#8bb9fe' : '#0a58ca'),
    ];
    if (in_array($area, ['headnav', 'info'], true)) {
        foreach (CANVAS_LAYOUT_COLOR_FIELDS as $name) {
            $legacy = canvasNormalizeBaseColor(tpl_getConf("color_navigation_{$mode}_{$name}"));
            if ($legacy) $defaults[$name] = $legacy;
        }
    }
    return $defaults;
}

/**
 * Erzeugt die CSS-Regeln für die Farbpaletten der einzelnen Layoutbereiche.
 */
function canvasLayoutColorCss(): string
{
    $rules = [];
    foreach (array_keys(CANVAS_BASE_COLORS) as $mode) {
        foreach (CANVAS_PAGE_AREAS as $area) {
            $declarations = [];
            foreach (CANVAS_LAYOUT_COLOR_FIELDS as $name) {
                $color = canvasNormalizeBaseColor(tpl_getConf("color_{$area}_{$mode}_{$name}"));
                if (!$color && in_array($area, ['headnav', 'info'], true)) {
                    $color = canvasNormalizeBaseColor(tpl_getConf("color_navigation_{$mode}_{$name}"));
                }
                if ($color === null || $color === '') continue;
                $property = $name === 'border' ? '--bs-border-color' : "--canvas-layout-color-{$name}";
                $declarations[] = "{$property}:{$color}";
            }
            if ($declarations) {
                $rules[] = "html[data-bs-theme={$mode}] [data-canvas-layout-color={$area}]{"
                    . implode(';', $declarations) . '}';
            }
        }
    }
    return implode("\n", $rules);
}

function canvasBaseButtonUsesDarkInk(array $rgb): bool
{
    $linear = array_map(static function (int $value): float {
        $channel = $value / 255;
        return $channel <= 0.04045 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4;
    }, $rgb);
    $luminance = $linear[0] * 0.2126 + $linear[1] * 0.7152 + $linear[2] * 0.0722;
    return $luminance > 0.179;
}

function canvasBaseButtonCss(string $selector, string $name, string $color, array $rgb): string
{
    $ink = canvasBaseButtonUsesDarkInk($rgb) ? '#000' : '#fff';
    $shade = $ink === '#000' ? '#fff' : '#000';
    $hover = "color-mix(in srgb, {$color} 85%, {$shade})";
    $active = "color-mix(in srgb, {$color} 80%, {$shade})";
    $shared = "--bs-btn-hover-color:{$ink};--bs-btn-active-color:{$ink};--bs-btn-border-color:{$color};"
        . '--bs-btn-focus-shadow-rgb:' . implode(',', $rgb) . ';';

    return "{$selector} .btn-{$name}{{$shared}--bs-btn-color:{$ink};--bs-btn-bg:{$color};"
        . "--bs-btn-hover-bg:{$hover};--bs-btn-hover-border-color:{$hover};"
        . "--bs-btn-active-bg:{$active};--bs-btn-active-border-color:{$active};"
        . "--bs-btn-disabled-color:{$ink};--bs-btn-disabled-bg:{$color};--bs-btn-disabled-border-color:{$color}}\n"
        . "{$selector} .btn-outline-{$name}{{$shared}--bs-btn-color:{$color};"
        . "--bs-btn-hover-bg:{$color};--bs-btn-hover-border-color:{$color};"
        . "--bs-btn-active-bg:{$color};--bs-btn-active-border-color:{$color};"
        . "--bs-btn-disabled-color:{$color};--bs-btn-disabled-border-color:{$color}}";
}
