<?php

/**
 * Liest Einstellungen für DokuWiki-Werkzeuggruppen und einzelne Aktionen.
 */


use dokuwiki\Menu\PageMenu;
use dokuwiki\Menu\Item\Edit;
use dokuwiki\Menu\SiteMenu;
use dokuwiki\Menu\UserMenu;

require_once __DIR__ . '/navigation-print-tool.php';

const CANVAS_TOOL_FIELDS = [
    'tools_site_enabled' => null,
    'tools_page_enabled' => null,
    'tools_user_enabled' => null,
    'tools_disabled_items' => 'text',
    'tools_item_order' => 'text',
    'tools_group_order' => 'text',
    'tools_item_labels' => 'text',
    'tools_item_icons' => 'text',
    'tools_custom_groups' => 'text',
    'tools_group_labels' => 'text',
    'tools_group_assignments' => 'text',
    'tools_display' => ['text', 'icon', 'both'],
    'tools_visible_mobile' => null,
    'tools_visible_tablet' => null,
    'tools_visible_desktop' => null,
];

function canvasNavigationTools(array $overrides = [], ?Edit $primaryPageAction = null): array
{
    global $ACT, $ID, $INFO, $INPUT;
    $get = static fn (string $key): mixed => $overrides[$key] ?? tpl_getConf($key);
    $toolGroups = [
        'site_tools' => $get('tools_site_enabled')
            ? array_filter((new SiteMenu())->getItems(), static fn ($item) => $item->getType() !== 'index')
            : [],
        'page_tools' => $get('tools_page_enabled') ? (new PageMenu())->getItems() : [],
        'user_tools' => $get('tools_user_enabled') ? (new UserMenu())->getItems() : [],
    ];
    if ($primaryPageAction !== null) {
        $toolGroups['page_tools'] = array_filter($toolGroups['page_tools'], static fn ($item): bool =>
            get_class($item) !== Edit::class || $item->getLink() !== $primaryPageAction->getLink());
    }
    if ($get('tools_page_enabled') && $ACT === 'show' && !empty($INFO['exists'])
        && $INPUT->get->str('canvas_profile_frame') === '' && actionOK('print')
        && auth_quickaclcheck($ID) >= AUTH_READ) {
        $toolGroups['page_tools'][] = new CanvasPrintTool();
    }
    $readToolTypes = static fn (string $setting): array =>
        preg_split('/[,\s]+/', strtolower((string) $get($setting)), -1, PREG_SPLIT_NO_EMPTY);
    $disabledToolTypes = $readToolTypes('tools_disabled_items');
    if ($disabledToolTypes) {
        $disabledToolTypes = array_fill_keys($disabledToolTypes, true);
        foreach ($toolGroups as $key => $items) {
            $toolGroups[$key] = array_filter($items, static fn ($item) => !isset($disabledToolTypes[strtolower($item->getType())]));
        }
    }
    $toolDisplay = $get('tools_display');
    $showToolIcons = in_array($toolDisplay, ['icon', 'both'], true);
    $readToolAssignments = static function (string $setting) use ($get): array {
        $assignments = [];
        foreach (preg_split('/[|\r\n]+/', (string) $get($setting)) as $entry) {
            [$type, $value] = array_map(trim(...), array_pad(explode('=', $entry, 2), 2, ''));
            if ($type !== '' && $value !== '') $assignments[strtolower($type)] = $value;
        }
        return $assignments;
    };
    $customGroupLabels = array_filter(
        array_diff_key($readToolAssignments('tools_custom_groups'), $toolGroups),
        static fn ($key) => preg_match('/^[a-z][a-z0-9_-]*$/D', $key),
        ARRAY_FILTER_USE_KEY
    );
    $toolGroupLabels = $customGroupLabels + array_intersect_key($readToolAssignments('tools_group_labels'), $toolGroups);
    $groupAssignments = $readToolAssignments('tools_group_assignments');
    if ($customGroupLabels && $groupAssignments) {
        $customGroups = array_fill_keys(array_keys($customGroupLabels), []);
        foreach ($toolGroups as $key => $items) {
            foreach ($items as $index => $item) {
                $target = strtolower($groupAssignments[strtolower($item->getType())] ?? '');
                if (!isset($customGroups[$target])) continue;
                $customGroups[$target][] = $item;
                unset($toolGroups[$key][$index]);
            }
        }
        $toolGroups += $customGroups;
    }
    $toolGroups = array_filter($toolGroups);
    $toolGroupOrder = array_fill_keys($readToolTypes('tools_group_order'), true);
    $toolGroups = array_replace(array_intersect_key($toolGroupOrder, $toolGroups), $toolGroups);
    $toolLabels = $readToolAssignments('tools_item_labels');
    $toolIcons = $showToolIcons ? $readToolAssignments('tools_item_icons') : [];
    $toolIconFiles = [
        'calendar' => 'calendar-clock.svg',
        'folder' => 'folder-multiple-image.svg',
        'document' => '04-show_file-document.svg',
        'history' => '07-revisions_history.svg',
        'link' => '08-backlink_link-variant.svg',
        'arrow' => '10-top_arrow-up.svg',
        'settings' => 'settings.svg',
    ];
    $toolOrder = array_flip(array_unique($readToolTypes('tools_item_order')));
    if ($toolOrder) {
        foreach (array_keys($toolGroups) as $key) {
            usort($toolGroups[$key], static fn ($a, $b) =>
                ($toolOrder[strtolower($a->getType())] ?? PHP_INT_MAX)
                <=> ($toolOrder[strtolower($b->getType())] ?? PHP_INT_MAX));
        }
    }
    return compact('toolGroups', 'toolDisplay', 'showToolIcons', 'toolGroupLabels', 'toolLabels', 'toolIcons', 'toolIconFiles');
}

function canvasRenderNavigationTools(array $tools, bool $preview = false): void
{
    global $lang;
    [
        'toolGroups' => $toolGroups,
        'toolDisplay' => $toolDisplay,
        'showToolIcons' => $showToolIcons,
        'toolGroupLabels' => $toolGroupLabels,
        'toolLabels' => $toolLabels,
        'toolIcons' => $toolIcons,
        'toolIconFiles' => $toolIconFiles,
    ] = $tools;
    require __DIR__ . '/navigation-tools.php';
}
