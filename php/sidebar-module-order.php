<?php

/**
 * Liest die Reihenfolge der Seitenleistenmodule und verwaltet gespeicherte Zuordnungen.
 */


const CANVAS_SIDEBAR_MODULE_ICONS = [
    'default' => '',
    'document' => '04-show_file-document.svg',
    'tree' => 'file-tree.svg',
    'folder' => 'folder-multiple-image.svg',
    'settings' => 'settings.svg',
];
const CANVAS_SIDEBAR_MODULE_DEVICES = ['mobile', 'tablet', 'desktop'];
const CANVAS_SIDEBAR_ASSIGNED_DEFAULTS = [
    'spacing' => '0', 'title' => '', 'icon' => '', 'collapsible' => '0', 'devices' => '',
    'hide_pages' => '', 'hide_namespaces' => '', 'hide_groups' => '',
];

function canvasSidebarModuleOrder(string $setting, array $menuKeys = []): array
{
    $defaults = array_merge(['toc', 'sitemap', 'wiki_page', 'tools'], $menuKeys);
    return array_values(array_unique(array_merge(array_intersect(canvasSidebarModuleKeys($setting), $defaults), $defaults)));
}

function canvasSidebarModuleKeys(string $setting): array
{
    return preg_split('/[,\s]+/', strtolower($setting), -1, PREG_SPLIT_NO_EMPTY);
}

function canvasSidebarValidAssignedValues(array $values, string $option): bool
{
    foreach ($values as $key => $value) {
        if (!is_string($key) || !preg_match('/^(?:menu|widget)-[a-z0-9_-]+$/D', $key) || !is_string($value)) return false;
        $valid = match ($option) {
            'spacing' => in_array($value, ['0', '1', '2', '3', '4'], true),
            'title' => utf8_strlen($value) <= 120 && !preg_match('/[\x00-\x1f\x7f]/', $value),
            'icon' => $value === '' || !empty(CANVAS_SIDEBAR_MODULE_ICONS[$value]),
            'collapsible' => in_array($value, ['0', '1'], true),
            'devices' => $value === '' || in_array($value, [
                'mobile', 'tablet', 'desktop', 'mobile tablet', 'mobile desktop', 'tablet desktop', 'mobile tablet desktop',
            ], true),
            'hide_pages', 'hide_namespaces', 'hide_groups' => utf8_strlen($value) <= 1000 && !preg_match('/[\x00-\x1f\x7f]/', $value),
            default => false,
        };
        if (!$valid) return false;
    }
    return true;
}

function canvasSidebarModuleVisibleDevices(string $hidden, array $available = CANVAS_SIDEBAR_MODULE_DEVICES): array
{
    return array_values(array_diff($available, explode(' ', $hidden)));
}

function canvasSidebarAssignedValues(string $setting, string $option): ?array
{
    $decoded = json_decode($setting);
    if (!$decoded instanceof stdClass) return null;
    $values = (array) $decoded;
    return canvasSidebarValidAssignedValues($values, $option) ? $values : null;
}

function canvasSidebarHiddenInContext(string $id, array $groups, string $module = ''): bool
{
    require_once __DIR__ . '/context-visibility.php';
    return $module === ''
        ? canvasHiddenInContext($id, $groups, 'sidebar_hide_')
        : canvasHiddenInContext($id, $groups, 'sidebar_module_hide_', '_' . $module);
}

function canvasSidebarAssignedHiddenInContext(string $id, array $groups): array
{
    require_once __DIR__ . '/context-visibility.php';
    $byModule = [];
    foreach (CANVAS_CONTEXT_FILTERS as $context) {
        $option = 'hide_' . $context;
        $rules = canvasSidebarAssignedValues((string) tpl_getConf('sidebar_assigned_module_' . $option), $option) ?? [];
        foreach ($rules as $module => $value) $byModule[$module][$context] = $value;
    }
    return array_keys(array_filter($byModule, static fn (array $rules): bool => canvasHiddenByContextRules($id, $groups, $rules)));
}
