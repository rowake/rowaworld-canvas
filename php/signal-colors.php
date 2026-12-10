<?php

/**
 * Erzeugt Farbwerte für Erfolgs- und Fehlermeldungen.
 */


const CANVAS_SIGNAL_TYPES = [
    'info' => ['symbol' => 'i', 'light' => ['#cff4fc', '#055160', '#9eeaf9'], 'dark' => ['#032830', '#6edff6', '#087990']],
    'success' => ['symbol' => '✓', 'light' => ['#d1e7dd', '#0a3622', '#a3cfbb'], 'dark' => ['#051b11', '#75b798', '#0f5132']],
    'warning' => ['symbol' => '!', 'light' => ['#fff3cd', '#664d03', '#ffe69c'], 'dark' => ['#332701', '#ffda6a', '#997404']],
    'danger' => ['symbol' => '×', 'light' => ['#f8d7da', '#58151c', '#f1aeb5'], 'dark' => ['#2c0b0e', '#ea868f', '#842029']],
];

function canvasSignalDefaults(string $type, string $mode): array
{
    [$background, $text, $border] = CANVAS_SIGNAL_TYPES[$type][$mode];
    return ['background' => $background, 'text' => $text, 'border' => $border, 'icon' => $text];
}

function canvasSignalColorCss(): string
{
    $rules = [];
    foreach (['light', 'dark'] as $mode) {
        $declarations = [];
        foreach (array_keys(CANVAS_SIGNAL_TYPES) as $type) {
            $variables = [
                'background' => "--bs-{$type}-bg-subtle",
                'text' => "--bs-{$type}-text-emphasis",
                'border' => "--bs-{$type}-border-subtle",
                'icon' => "--canvas-signal-{$type}-icon",
            ];
            foreach ($variables as $field => $property) {
                $hex = canvasNormalizeBaseColor(tpl_getConf("color_signal_{$type}_{$mode}_{$field}"));
                if ($hex !== '' && $hex !== null) $declarations[] = "{$property}:{$hex}";
            }
        }
        if ($declarations) $rules[] = "html[data-bs-theme={$mode}]{" . implode(';', $declarations) . '}';
    }

    return implode("\n", $rules);
}
