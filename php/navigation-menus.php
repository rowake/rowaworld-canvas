<?php

/**
 * Prüft Navigationsmenüs, löst Linkziele auf und rendert die Links.
 */


require_once __DIR__ . '/sidebar-module-order.php';

function canvasNavigationIconUrl(mixed $icon): string
{
    $file = is_string($icon) ? (CANVAS_SIDEBAR_MODULE_ICONS[$icon] ?? '') : '';
    return $file === '' ? '' : DOKU_BASE . 'lib/images/menu/' . $file;
}

const CANVAS_NAVIGATION_DEVICES = ['mobile', 'tablet', 'desktop'];
const CANVAS_NAVIGATION_AREAS = ['header', 'sidebar', 'footer'];
const CANVAS_FOOTER_NAVIGATION_LAYOUTS = [
    'vertical' => ['grid', 'minmax(0, 1fr)'],
    'horizontal' => ['flex', 'none'],
    'columns' => ['grid', 'repeat(auto-fit, minmax(min(100%, 12rem), 1fr))'],
];
const CANVAS_FOOTER_NAVIGATION_ALIGNMENTS = ['start', 'center', 'end'];

function canvasFooterNavigationLayoutStyle(): string
{
    $style = [];
    foreach (CANVAS_NAVIGATION_DEVICES as $device) {
        $mode = (string) tpl_getConf('footer_navigation_layout_' . $device);
        [$display, $columns] = CANVAS_FOOTER_NAVIGATION_LAYOUTS[$mode] ?? CANVAS_FOOTER_NAVIGATION_LAYOUTS['vertical'];
        $align = (string) tpl_getConf('footer_navigation_align_' . $device);
        if (!in_array($align, CANVAS_FOOTER_NAVIGATION_ALIGNMENTS, true)) $align = 'start';
        $style[] = "--canvas-footer-nav-display-{$device}:{$display}";
        $style[] = "--canvas-footer-nav-columns-{$device}:{$columns}";
        $style[] = "--canvas-footer-nav-align-{$device}:{$align}";
    }
    return implode(';', $style);
}

function canvasNavigationParentAllowed(array $parents, string $entryId, string $parent): bool
{
    $visited = [$entryId => true];
    while ($parent !== '') {
        if (isset($visited[$parent]) || !isset($parents[$parent])) return false;
        $visited[$parent] = true;
        $parent = $parents[$parent];
    }
    return true;
}

function canvasNavigationParents(array $entries): array
{
    $parents = [];
    foreach ($entries as $entry) {
        $parents[$entry['id']] = $entry['parent'] ?? '';
    }
    return $parents;
}

function canvasNavigationBranches(array $entries): array
{
    $branches = [];
    foreach ($entries as $entry) {
        $branches[$entry['parent'] ?? ''][] = $entry;
    }
    return $branches;
}

function canvasReadNavigationMenus(?string $json = null): array
{
    $menus = json_decode($json ?? (string) tpl_getConf('navigation_menus'), true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($menus) || !array_is_list($menus)) {
        throw new \UnexpectedValueException('Invalid navigation menu list');
    }
    foreach ($menus as $menu) {
        if (!is_array($menu) || !is_string($menu['id'] ?? null) || !is_string($menu['title'] ?? null)) {
            throw new \UnexpectedValueException('Invalid navigation menu');
        }
        foreach (['active', ...CANVAS_NAVIGATION_AREAS, 'footer_active'] as $field) {
            if (array_key_exists($field, $menu) && !is_bool($menu[$field])) {
                throw new \UnexpectedValueException('Invalid navigation menu activation');
            }
        }
        if (array_key_exists('visible_devices', $menu) && !canvasNavigationValidDevices($menu['visible_devices'])) {
            throw new \UnexpectedValueException('Invalid navigation menu devices');
        }
        if (array_key_exists('placement_devices', $menu)) {
            if (!is_array($menu['placement_devices'])) throw new \UnexpectedValueException('Invalid navigation menu placements');
            foreach ($menu['placement_devices'] as $area => $devices) {
                if (!in_array($area, CANVAS_NAVIGATION_AREAS, true) || !canvasNavigationValidDevices($devices)) {
                    throw new \UnexpectedValueException('Invalid navigation menu placement devices');
                }
            }
        }
        $entries = $menu['entries'] ?? [];
        if (!is_array($entries) || !array_is_list($entries)) {
            throw new \UnexpectedValueException('Invalid navigation entries');
        }
        foreach ($entries as $entry) {
            if (!is_array($entry) || !is_string($entry['id'] ?? null) || !is_string($entry['label'] ?? null)
                || !in_array($entry['type'] ?? null, ['wiki', 'external'], true) || !is_string($entry['target'] ?? null)
                || (array_key_exists('parent', $entry) && !is_string($entry['parent']))) {
                throw new \UnexpectedValueException('Invalid navigation entry');
            }
        }
        $parents = canvasNavigationParents($entries);
        if (isset($parents['']) || count($parents) !== count($entries)) {
            throw new \UnexpectedValueException('Invalid navigation entry identifiers');
        }
        foreach ($entries as $entry) {
            if (!canvasNavigationParentAllowed($parents, $entry['id'], $parents[$entry['id']])) {
                throw new \UnexpectedValueException('Invalid navigation entry hierarchy');
            }
        }
    }
    return $menus;
}

function canvasExternalNavigationUrl(string $target): bool
{
    return preg_match('~^https?://~i', $target) && filter_var($target, FILTER_VALIDATE_URL) !== false
        && !str_contains($target, '\\');
}

function canvasAssignedSidebarMenus(): array
{
    return canvasAssignedNavigationMenus('sidebar');
}

function canvasAssignedNavigationMenus(string $area): array
{
    try {
        $menus = canvasReadNavigationMenus();
    } catch (\Exception) {
        return [];
    }

    $assigned = [];
    foreach ($menus as $menu) {
        if ($menu[$area] ?? false) $assigned['menu-' . strtolower($menu['id'])] = $menu;
    }
    if ($area !== 'footer') return $assigned;

    $ordered = array_intersect_key(array_flip(canvasSidebarModuleKeys((string) tpl_getConf('footer_navigation_order'))), $assigned);
    return array_replace($ordered, $assigned);
}

function canvasVisibleNavigationLinks(array $branches, string $parent = ''): array
{
    $links = [];
    foreach ($branches[$parent] ?? [] as $entry) {
        $target = $entry['target'];
        $id = null;
        if ($entry['type'] === 'wiki') {
            $id = cleanID($target);
            if ($id === '' || auth_quickaclcheck($id) < AUTH_READ) continue;
            $href = wl($id, '', false, '&');
        } else {
            if (!canvasExternalNavigationUrl($target)) continue;
            $href = $target;
        }
        $links[] = ['label' => $entry['label'], 'href' => $href, 'page_id' => $id,
            'icon_url' => canvasNavigationIconUrl($entry['icon'] ?? null),
            'children' => canvasVisibleNavigationLinks($branches, $entry['id'])];
    }
    return $links;
}

function canvasVisibleNavigationMenus(string $area, ?array $columnAssignments = null): array
{
    $visible = [];
    $limit = $area === 'footer' && $columnAssignments === null ? (int) tpl_getConf('footer_navigation_limit') : 0;
    $deviceCounts = array_fill_keys(CANVAS_NAVIGATION_DEVICES, 0);
    $menus = canvasAssignedNavigationMenus($area);
    if ($columnAssignments !== null) {
        $menus = [];
        try {
            foreach (canvasReadNavigationMenus() as $menu) {
                $key = 'menu-' . strtolower($menu['id']);
                if (isset($columnAssignments[$key])) $menus[$key] = $menu;
            }
        } catch (Exception) {
            $menus = [];
        }
    }
    foreach ($menus as $key => $menu) {
        $devices = $columnAssignments === null ? canvasNavigationMenuDevices($menu, $area) : CANVAS_NAVIGATION_DEVICES;
        if (!($menu['active'] ?? true) || !$devices) continue;
        if ($area === 'footer' && $columnAssignments === null && !($menu['footer_active'] ?? true)) continue;
        $links = canvasVisibleNavigationLinks(canvasNavigationBranches($menu['entries'] ?? []));
        if (!$links) continue;
        if ($limit > 0) {
            $available = [];
            foreach (CANVAS_NAVIGATION_DEVICES as $device) {
                if (in_array($device, $devices, true) && $deviceCounts[$device] < $limit) {
                    $available[] = $device;
                    ++$deviceCounts[$device];
                }
            }
            $devices = $available;
        }
        if ($devices) $visible[$key] = ['title' => $menu['title'], 'links' => $links, 'visible_devices' => $devices];
    }
    return $visible;
}

function canvasNavigationValidDevices(mixed $devices): bool
{
    if (!is_array($devices) || !array_is_list($devices)) return false;
    foreach ($devices as $device) {
        if (!in_array($device, CANVAS_NAVIGATION_DEVICES, true)) return false;
    }
    return true;
}

function canvasNavigationMenuDevices(array $menu, string $area): array
{
    if (isset($menu['placement_devices'][$area])) return $menu['placement_devices'][$area];
    $devices = $menu['visible_devices'] ?? CANVAS_NAVIGATION_DEVICES;
    if ($area !== 'sidebar') return $devices;
    $legacy = canvasSidebarAssignedValues((string) tpl_getConf('sidebar_assigned_module_devices'), 'devices') ?? [];
    return canvasSidebarModuleVisibleDevices($legacy['menu-' . strtolower($menu['id'])] ?? '', $devices);
}

function canvasRenderNavigationMenu(
    array $navigationMenu,
    string $class = '',
    bool $showHeading = true,
    bool $showIcons = true,
    bool $showDivider = false,
    string $headingIcon = '',
    bool $collapsible = false
): void
{
    global $ACT, $ID;
    $currentPage = $ACT === 'show' ? $ID : null;
    $hiddenDevices = array_diff(CANVAS_NAVIGATION_DEVICES, $navigationMenu['visible_devices']);
    $visibilityClasses = array_map(static fn (string $device): string => 'canvas-device-hide-' . $device, $hiddenDevices);
    $headingIconUrl = canvasNavigationIconUrl($headingIcon);
    $collapsible = $collapsible && $showHeading;
    $headingTag = $collapsible ? 'summary' : 'h3';
?>
    <nav class="mt-3 <?= hsc($class) ?> <?= hsc(implode(' ', $visibilityClasses)) ?>"
         data-canvas-navigation-menu aria-label="<?= hsc($navigationMenu['title']) ?>">
        <?php if ($showDivider): ?><hr class="my-2"><?php endif ?>
        <?php if ($collapsible): ?><details data-sidebar-module-content open><?php endif ?>
        <?php if ($showHeading): ?>
            <<?= $headingTag ?> class="<?= $collapsible ? 'fw-semibold' : 'h6' ?>">
                <?php if ($headingIconUrl !== ''): ?>
                    <img src="<?= hsc($headingIconUrl) ?>" width="16" height="16" class="me-2" alt="">
                <?php endif ?>
                <?= hsc($navigationMenu['title']) ?>
            </<?= $headingTag ?>>
        <?php endif ?>
        <?php canvasRenderNavigationLinks($navigationMenu['links'], $showIcons, $currentPage) ?>
        <?php if ($collapsible): ?></details><?php endif ?>
    </nav>
<?php
}

function canvasRenderNavigationLinks(array $links, bool $showIcons, ?string &$currentPage, bool $nested = false): void
{
?>
    <ul class="list-unstyled mb-0<?= $nested ? ' ps-3' : '' ?>">
        <?php foreach ($links as $link): ?>
            <?php
            $isCurrent = $currentPage !== null && ($link['page_id'] ?? null) === $currentPage;
            if ($isCurrent) $currentPage = null;
            ?>
            <li>
                <a href="<?= hsc($link['href']) ?>"<?= $link['page_id'] === null ? ' target="_blank" rel="noopener" data-canvas-external-link' : '' ?><?= $isCurrent ? ' aria-current="page" class="fw-semibold text-decoration-underline"' : '' ?>>
                    <?php if ($showIcons && $link['icon_url'] !== ''): ?>
                        <img src="<?= hsc($link['icon_url']) ?>" width="16" height="16" class="me-1" alt="">
                    <?php endif ?>
                    <?= hsc($link['label']) ?>
                </a>
                <?php if ($link['children']): ?>
                    <?php canvasRenderNavigationLinks($link['children'], $showIcons, $currentPage, true) ?>
                <?php endif ?>
            </li>
        <?php endforeach ?>
    </ul>
<?php
}
