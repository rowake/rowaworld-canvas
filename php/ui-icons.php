<?php

/**
 * Liefert kleine eingebettete SVG-Symbole, die die aktuelle Textfarbe übernehmen.
 */


function canvasUiIcon(string $name): string
{
    $paths = [
        'search' => 'M15.5 15.5 21 21M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z',
        'home' => 'm3 11 9-8 9 8M5 10v11h5v-6h4v6h5V10',
        'menu' => 'M4 6h16M4 12h16M4 18h16',
    ];
    if (!isset($paths[$name])) return '';

    return '<svg class="canvas-ui-icon" viewBox="0 0 24 24" width="16" height="16"'
        . ' fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"'
        . ' aria-hidden="true" focusable="false"><path d="' . $paths[$name] . '"/></svg>';
}
