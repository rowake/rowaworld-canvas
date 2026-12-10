<?php

/**
 * Liest die zugelassenen Farbmodi und die Einstellungen für die persönliche Moduswahl.
 */


const CANVAS_COLOR_MODES = ['light', 'dark', 'auto'];

function canvasEnabledColorModes(): array
{
    return array_values(array_filter(CANVAS_COLOR_MODES,
        static fn (string $mode): bool => (bool) tpl_getConf('color_mode_enabled_' . $mode)));
}

function canvasDefaultColorMode(array $enabled): string
{
    $configured = tpl_getConf('color_mode_default');
    if (in_array($configured, $enabled, true)) return $configured;
    if (in_array('auto', $enabled, true)) return 'auto';
    return $enabled[0] ?? 'auto';
}
