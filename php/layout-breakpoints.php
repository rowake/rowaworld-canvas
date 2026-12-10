<?php

/**
 * Definiert Geräteklassen und Layoutbereiche. Liest die gespeicherten Sichtbarkeits- und Geräteoptionen.
 */


const CANVAS_DEFAULT_BREAKPOINTS = ['tablet' => 768, 'desktop' => 992];

const CANVAS_PAGE_AREAS = ['header', 'headnav', 'info', 'content', 'sidebar', 'footer'];
const CANVAS_PAGE_AREA_DEVICES = ['mobile', 'tablet', 'desktop'];
const CANVAS_PAGE_AREA_ELEMENTS = ['logo', 'copyright', 'tagline'];

/**
 * Liest die gemeinsamen Layout- und Zuordnungseinstellungen aus der Template-Konfiguration.
 */
function canvasPageAreaSettings(): array
{
    $saved = json_decode((string) tpl_getConf('page_areas'), true, 16);
    return is_array($saved) ? $saved : [];
}

/**
 * Ermittelt die Geräteklassen, auf denen ein Bereich eingeblendet ist. Ohne gespeicherte Auswahl gilt er für alle Geräte.
 */
function canvasPageAreaDevices(array $settings, string $area): array
{
    $devices = $settings[$area]['devices'] ?? CANVAS_PAGE_AREA_DEVICES;
    return is_array($devices) ? array_values(array_intersect(CANVAS_PAGE_AREA_DEVICES, array_filter($devices, 'is_string'))) : [];
}

function canvasPageAreaElementDevices(array $settings, string $area, string $element): array
{
    $default = match ([$area, $element]) {
        ['header', 'logo'], ['header', 'tagline'] => true,
        ['footer', 'copyright'], ['footer', 'tagline'] => (bool) tpl_getConf('footer_' . $element . '_enabled'),
        default => false,
    };
    $devices = $settings[$area]['elements'][$element] ?? ($default ? CANVAS_PAGE_AREA_DEVICES : []);
    return is_array($devices)
        ? array_values(array_intersect(canvasPageAreaDevices($settings, $area), array_filter($devices, 'is_string'))) : [];
}

function canvasHeaderLayoutOrder(array $items, array $areas, string $area = 'header'): array
{
    $saved = $areas[$area]['order'] ?? [];
    if (!is_array($saved)) return $items;
    $known = array_intersect(array_filter($saved, 'is_string'), $items);
    return array_values(array_unique([...$known, ...$items]));
}

function canvasHeaderLayoutFlow(array $areas, string $area = 'header'): string
{
    $flow = $areas[$area]['flow'] ?? 'default';
    return in_array($flow, ['horizontal', 'vertical'], true) ? $flow : 'default';
}

/**
 * Prüft die Umschaltpunkte in Pixeln. Der Desktop-Wert muss größer als der Tablet-Wert sein.
 *
 * @return array{tablet: int, desktop: int}|null Geprüfte Breiten oder null bei ungültigen Werten.
 */
function canvasValidateBreakpoints(mixed $tablet, mixed $desktop): ?array
{
    $range = ['options' => ['min_range' => 320, 'max_range' => 2560]];
    $tablet = filter_var($tablet, FILTER_VALIDATE_INT, $range);
    $desktop = filter_var($desktop, FILTER_VALIDATE_INT, $range);
    if ($tablet === false || $desktop === false || $tablet >= $desktop) return null;

    return ['tablet' => $tablet, 'desktop' => $desktop];
}

function canvasLayoutBreakpoints(): array
{
    return canvasValidateBreakpoints(tpl_getConf('layout_breakpoint_tablet'), tpl_getConf('layout_breakpoint_desktop'))
        ?? CANVAS_DEFAULT_BREAKPOINTS;
}

const CANVAS_LAYOUT_VARIANTS = ['standard', 'sidebar-left', 'sidebar-right', 'without-footer'];

function canvasLayoutVariant(string $device): string
{
    $variant = tpl_getConf('layout_variant_' . $device);
    return in_array($variant, CANVAS_LAYOUT_VARIANTS, true) ? $variant : 'standard';
}

/**
 * Liest die Position der Seitenleiste je Gerät und berücksichtigt alte Layoutvarianten, wenn keine Position hinterlegt ist.
 */
function canvasSidebarPositionChoice(array $areas, string $device): string
{
    $position = $areas['sidebar']['positions'][$device] ?? null;
    if (in_array($position, ['standard', 'left', 'right'], true)) return $position;
    return match (canvasLayoutVariant($device)) {
        'sidebar-left' => 'left',
        'sidebar-right' => 'right',
        default => 'standard',
    };
}
