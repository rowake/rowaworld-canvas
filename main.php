<?php

/**
 * Erstellt die Wiki-Seite aus dem DokuWiki-Seitenkontext, der Template-Konfiguration und den zugeordneten Inhaltselementen.
 */


use dokuwiki\File\PageResolver;
use dokuwiki\Extension\Event;
use dokuwiki\Menu\Item\Edit;
use dokuwiki\Menu\UserMenu;

if (!defined('DOKU_INC')) {
    exit;
}

require_once __DIR__ . '/php/ui-icons.php';

$profilePreview = $INPUT->get->str('canvas_profile_frame');
$profilePreviewTheme = null;
if ($profilePreview !== '') {
    require_once __DIR__ . '/php/design-profile-preview.php';
    $profilePreviewTheme = canvasProfilePreviewTheme($profilePreview, $INPUT->get->str('canvas_preview_theme'));
}

$wikiErrorStatus = match (true) {
    $profilePreviewTheme !== null => null,
    $ACT === 'denied' => 403,
    $ACT === 'show' && !$INFO['exists'] => 404,
    default => null,
};
if ($wikiErrorStatus !== null) {
    http_status($wikiErrorStatus);
}

$start = cleanID($conf['start']);
$breadcrumbHomeDisplay = tpl_getConf('breadcrumb_home_display');
$breadcrumbHomeHasIcon = in_array($breadcrumbHomeDisplay, ['icon', 'both'], true);
$breadcrumbLabel = static function (string $page, string $escapedLabel) use ($start, $breadcrumbHomeDisplay, $breadcrumbHomeHasIcon): string {
    if ($page !== $start || !$breadcrumbHomeHasIcon) {
        return $escapedLabel;
    }

    $icon = '<span class="canvas-breadcrumb-home-icon" aria-hidden="true">' . canvasUiIcon('home') . '</span>';
    return $breadcrumbHomeDisplay === 'icon'
        ? $icon . '<span class="visually-hidden">' . $escapedLabel . '</span>'
        : $icon . ' ' . $escapedLabel;
};
$showBreadcrumbPath = (bool) tpl_getConf('breadcrumb_path');
$showCurrentBreadcrumb = (bool) tpl_getConf('breadcrumb_show_current');
$breadcrumbs = [];
if ($showBreadcrumbPath && $ID !== $start) {
    $resolver = new PageResolver('root');
    $breadcrumbs[] = [$start, $conf['title']];
    $namespace = '';
    $parts = explode(':', $ID);
    array_pop($parts);
    foreach ($parts as $segment) {
        $namespace .= $segment . ':';
        $page = $resolver->resolveId($namespace);
        if ($page !== $ID) {
            $breadcrumbs[] = [$page, $segment];
        }
    }
}
$breadcrumbHistory = tpl_getConf('breadcrumb_history') && $conf['breadcrumbs'] > 0
    ? array_filter(breadcrumbs(), static fn ($page) => page_exists($page)
        && !isHiddenPage($page) && auth_quickaclcheck($page) >= AUTH_READ, ARRAY_FILTER_USE_KEY)
    : [];
if (!$showCurrentBreadcrumb) {
    unset($breadcrumbHistory[$ID]);
}
$showBreadcrumbPath = $showBreadcrumbPath && ($showCurrentBreadcrumb || $breadcrumbs);
$edit = $profilePreviewTheme === null && $ACT === 'show' && $INFO['exists'] && $INFO['writable'] && actionOK('edit')
    ? new Edit()
    : null;
$create = $wikiErrorStatus === 404 && $INFO['writable'] && actionOK('edit') ? new Edit() : null;
$sidebarPage = $profilePreviewTheme === null && $ACT === 'show' && !empty($conf['sidebar'])
    ? page_findnearest($conf['sidebar'])
    : false;
require_once __DIR__ . '/php/layout-breakpoints.php';
$pageAreas = canvasPageAreaSettings();
$sitemapAssigned = empty($pageAreas['content']['hidden']['sitemap']);
$showSitemap = $sitemapAssigned && actionOK('index');
$sitemapRememberBranches = false;
if ($ACT === 'index' && !$sitemapAssigned) {
    $EVENT_HANDLER->register_hook('TPL_ACT_RENDER', 'BEFORE', null, static function (Event $event): void {
        if ($event->data !== 'index') return;
        global $ID, $lang;
        $event->preventDefault();
        tpl_link(wl($ID), hsc($lang['btn_show']));
    });
} elseif ($ACT === 'index' && $showSitemap) {
    require_once __DIR__ . '/php/sitemap-settings.php';
    $sitemapOptions = canvasSitemapOptions();
    $sitemapRememberBranches = $sitemapOptions[7];
    if ($sitemapOptions !== [0, [], [], 'native', false, false, false, false]) {
        $EVENT_HANDLER->register_hook('TPL_ACT_RENDER', 'BEFORE', null,
            static function (Event $event) use ($sitemapOptions): void {
                if ($event->data !== 'index') return;
                global $ID, $IDX;

                $event->preventDefault();
                canvasRenderSitemap($sitemapOptions, (string) $ID, (string) $IDX);
            });
    }
}
$readDeviceVisibility = static fn (string $prefix): array => array_map(
    static fn (string $device): bool => (bool) tpl_getConf($prefix . '_visible_' . $device),
    ['mobile', 'tablet', 'desktop']
);
$deviceDisplayClasses = static function (array $devices): string {
    [$mobile, $tablet, $desktop] = $devices;
    if (!$mobile && !$tablet && !$desktop) return '';

    return 'canvas-device-visibility'
        . ($mobile ? '' : ' canvas-device-hide-mobile')
        . ($tablet ? '' : ' canvas-device-hide-tablet')
        . ($desktop ? '' : ' canvas-device-hide-desktop');
};
$deviceVisibility = static fn (string $prefix): string => $deviceDisplayClasses($readDeviceVisibility($prefix));
$headerVisibilityClass = static function (string $element) use ($pageAreas): string {
    $devices = $pageAreas['header']['visibility'][$element] ?? CANVAS_PAGE_AREA_DEVICES;
    if (!is_array($devices)) $devices = CANVAS_PAGE_AREA_DEVICES;
    if (!$devices) return 'd-none';
    return implode(' ', array_map(static fn (string $device): string => 'canvas-device-hide-' . $device,
        array_diff(CANVAS_PAGE_AREA_DEVICES, array_filter($devices, 'is_string'))));
};
$areaDevices = static fn (string $area): array => canvasPageAreaDevices($pageAreas, $area);
$areaClasses = static function (string $area) use ($areaDevices): string {
    return implode(' ', array_map(static fn (string $device): string => 'canvas-device-hide-' . $device,
        array_diff(CANVAS_PAGE_AREA_DEVICES, $areaDevices($area))));
};
$toolVisibility = $deviceVisibility('tools');
require_once __DIR__ . '/php/navigation-tool-settings.php';
$navigationTools = $toolVisibility !== '' ? canvasNavigationTools(primaryPageAction: $edit ?? $create) : [];
$toolGroups = $navigationTools['toolGroups'] ?? [];
$sidebarRight = tpl_getConf('sidebar_position') === 'right';
$sidebarInitialTablet = tpl_getConf('sidebar_initial_tablet') === 'expanded' ? 'expanded' : 'compact';
$sidebarInitialDesktop = tpl_getConf('sidebar_initial_desktop') === 'compact' ? 'compact' : 'expanded';
$sidebarModeTablet = tpl_getConf('sidebar_mode_tablet');
$sidebarModeDesktop = tpl_getConf('sidebar_mode_desktop');
if (in_array($sidebarModeTablet, ['expanded', 'compact'], true)) $sidebarInitialTablet = $sidebarModeTablet;
if (in_array($sidebarModeDesktop, ['expanded', 'compact'], true)) $sidebarInitialDesktop = $sidebarModeDesktop;
$sidebarCollapsedDisplay = tpl_getConf('sidebar_collapsed_display') === 'hidden' ? 'hidden' : 'compact';
$sidebarAnimationMs = filter_var(tpl_getConf('sidebar_animation_ms'), FILTER_VALIDATE_INT,
    ['options' => ['default' => 0, 'min_range' => 0, 'max_range' => 1000]]);
$sidebarToggleText = hsc($lang['sidebar']);
$sidebarToggleTooltip = (bool) tpl_getConf('sidebar_toggle_tooltip');
$sidebarTogglePosition = tpl_getConf('sidebar_toggle_position');
if (!in_array($sidebarTogglePosition, ['start', 'end'], true)) $sidebarTogglePosition = 'default';
$sidebarToggleIcon = '<span class="canvas-sidebar-toggle-icon" aria-hidden="true">' . canvasUiIcon('menu') . '</span>';
$sidebarToggleLabel = match (tpl_getConf('sidebar_toggle_display')) {
    'icon' => $sidebarToggleIcon . '<span class="visually-hidden">' . $sidebarToggleText . '</span>',
    'both' => $sidebarToggleIcon . ' ' . $sidebarToggleText,
    default => $sidebarToggleText,
};
$sidebarScrollMode = tpl_getConf('sidebar_scroll_mode') === 'page' ? 'page' : 'fixed';
$sidebarKeepToggle = (bool) tpl_getConf('sidebar_scroll_keep_toggle');
$sidebarDeviceScrollModes = [];
foreach (['tablet', 'desktop'] as $device) {
    $mode = tpl_getConf('sidebar_scroll_mode_' . $device);
    $sidebarDeviceScrollModes[$device] = in_array($mode, ['fixed', 'page'], true) ? $mode : $sidebarScrollMode;
}
$sidebarWidth = static function (string $key, int $default, int $minimum, int $maximum): array {
    $read = static fn (string $setting, int $fallback): int => filter_var(tpl_getConf($setting), FILTER_VALIDATE_INT,
        ['options' => ['default' => $fallback, 'min_range' => $minimum, 'max_range' => $maximum]]);
    $lower = $read($key . '_min', $minimum);
    $upper = $read($key . '_max', $maximum);
    $width = $read($key, $default);
    if ($lower > $upper) {
        $lower = $minimum;
        $upper = $maximum;
    }
    return [max($lower, min($upper, $width)), $lower, $upper];
};
[$expandedWidth, $expandedMinimum, $expandedMaximum] = $sidebarWidth('sidebar_width_expanded', 280, 180, 480);
[$collapsedWidth] = $sidebarWidth('sidebar_width_collapsed', 48, 48, 160);
$contentWidth = filter_var(tpl_getConf('content_max_width'), FILTER_VALIDATE_INT,
    ['options' => ['default' => 1200, 'min_range' => 320, 'max_range' => 2560]]);
$contentWidthCss = tpl_getConf('content_full_width') ? 'none' : $contentWidth . 'px';
$layoutMaxWidth = filter_var(tpl_getConf('layout_max_width'), FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 320, 'max_range' => 2560]]);
$layoutWidthCss = $layoutMaxWidth === false ? 'none' : $layoutMaxWidth . 'px';
$deviceWidth = static function (string $setting, string $fallback): string {
    $value = tpl_getConf($setting);
    if ($value === 'full') return 'none';
    $width = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 320, 'max_range' => 2560]]);
    return $width === false ? $fallback : $width . 'px';
};
$contentMargin = static fn (string $device): string => match (tpl_getConf('content_align_' . $device)) {
    'left' => '0 auto 0 0',
    'right' => '0 0 0 auto',
    default => '0 auto',
};
$layoutSpacing = static function (string $area, array $fields): string {
    $rules = [];
    $steps = ['0', '0.25', '0.5', '1', '1.5', '3'];
    foreach (['mobile', 'tablet', 'desktop'] as $device) {
        foreach ($fields as $field) {
            $step = (string) tpl_getConf("{$area}_{$field}_{$device}");
            if (isset($steps[$step])) {
                $property = str_replace('_', '-', $field);
                $rules[] = "--canvas-{$area}-{$property}-{$device}: " . $steps[$step] . 'rem;';
            }
        }
    }
    return implode(' ', $rules);
};
$breadcrumbVisibility = $deviceVisibility('breadcrumb');
$breadcrumbSticky = (bool) tpl_getConf('breadcrumb_sticky');
$showBreadcrumbs = $breadcrumbVisibility !== '' && ($showBreadcrumbPath || $breadcrumbHistory);
$breadcrumbCompact = (bool) tpl_getConf('breadcrumb_compact');
$breadcrumbSeparator = match (tpl_getConf('breadcrumb_separator')) {
    'chevron' => 'chevron',
    'dot' => 'dot',
    default => 'slash',
};
$sidebarHiddenDevices = array_filter(
    ['mobile', 'tablet', 'desktop'],
    static fn (string $device): bool => tpl_getConf('sidebar_mode_' . $device) === 'hidden'
        || !in_array($device, $areaDevices('sidebar'), true)
);
$searchDevices = $readDeviceVisibility('search');
$searchVisibility = $deviceDisplayClasses($searchDevices);
$showSearch = actionOK('search') && $searchVisibility !== '';
require_once __DIR__ . '/php/sidebar-module-order.php';
$userGroups = (array) ($INFO['userinfo']['grps'] ?? []);
$sidebarEnabled = (bool) tpl_getConf('sidebar_enabled')
    && count($sidebarHiddenDevices) < 3
    && ($ACT !== 'show' || !canvasSidebarHiddenInContext($ID, $userGroups));
$visibleSearchDevices = array_filter($searchDevices);
$sidebarSearchDevices = array_diff_key($visibleSearchDevices, $sidebarHiddenDevices);
$searchInSidebar = $sidebarEnabled && $showSearch && tpl_getConf('search_position') === 'sidebar'
    && $sidebarSearchDevices !== [];
$headerSearchEnabled = empty($pageAreas['header']['hidden']['search']);
$searchMovesBetweenAreas = $headerSearchEnabled && $searchInSidebar && $sidebarSearchDevices !== $visibleSearchDevices;
$searchIcon = tpl_getConf('search_display') === 'icon';
$searchPlaceholder = trim((string) tpl_getConf('search_placeholder'));
if ($showSearch && $searchPlaceholder !== '') {
    $EVENT_HANDLER->register_hook('FORM_QUICKSEARCH_OUTPUT', 'AFTER', null,
        static function (Event $event) use ($searchPlaceholder): void {
            $position = $event->data->findPositionByAttribute('id', 'qsearch__in');
            if ($position !== false) {
                $event->data->getElementAt($position)->attr('placeholder', $searchPlaceholder);
            }
        });
}
$showSearchSuggestions = $showSearch && tpl_getConf('search_suggestions');
$searchMinChars = filter_var(tpl_getConf('search_min_chars'), FILTER_VALIDATE_INT,
    ['options' => ['default' => 3, 'min_range' => 1, 'max_range' => 20]]);
$searchMaxSuggestions = filter_var(tpl_getConf('search_max_suggestions'), FILTER_VALIDATE_INT,
    ['options' => ['default' => 8, 'min_range' => 1, 'max_range' => 50]]);
$showPrintHeader = $profilePreviewTheme === null && $ACT === 'show' && $INFO['exists'] && auth_quickaclcheck($ID) >= AUTH_READ;
require_once __DIR__ . '/php/wiki-logo.php';
require_once __DIR__ . '/php/design-logo.php';
$wikiLogo = canvasWikiLogoUrl();
$designLogo = $profilePreviewTheme !== null ? canvasDesignLogoDataUrl((string) tpl_getConf('design_logo')) : null;
$showPrintLogo = $showPrintHeader && tpl_getConf('print_show_logo');
$printLogo = $showPrintLogo
    ? $wikiLogo
    : false;
$printPageHeading = $showPrintHeader ? (string) p_get_first_heading($ID) : '';
$printTitle = $showPrintHeader ? ($printPageHeading ?: ($ID === $start ? $conf['title'] : $ID)) : '';
$markRepeatedPrintTitle = static function (string $html) use ($printPageHeading): string {
    if ($html === '' || !class_exists(DOMDocument::class)) return $html;

    $document = new DOMDocument();
    if (!$document->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) {
        return $html;
    }

    $unused = null;
    $nativeId = preg_quote(sectionID($printPageHeading, $unused), '~');
    $xpath = new DOMXPath($document);
    $headings = $xpath->query('//*[self::h1 or self::h2 or self::h3 or self::h4 or self::h5 or self::h6][@id]'
        . '[not(ancestor::*[contains(concat(" ", normalize-space(@class), " "), " plugin_include_content ")])]');
    foreach ($headings as $heading) {
        $id = $heading->getAttribute('id');
        if (trim($heading->textContent) !== $printPageHeading || !preg_match('~^' . $nativeId . '[0-9]*$~D', $id)) continue;

        // Keep the original HTML intact apart from the one unambiguous heading marker.
        $tag = $heading->tagName;
        $opening = '~<' . $tag . '\b(?=[^>]*\sid="' . preg_quote(hsc($id), '~') . '")([^>]*)>~';
        if (preg_match_all($opening, $html) !== 1) return $html;
        return preg_replace($opening, '<' . $tag . '$1 data-canvas-print-repeated-title>', $html) ?? $html;
    }

    return $html;
};
$tocDevices = $readDeviceVisibility('toc');
$pageToc = $showPrintHeader && tpl_getConf('toc_enabled') && in_array(true, $tocDevices, true) ? tpl_toc(true) : '';
if ($profilePreviewTheme !== null && tpl_getConf('toc_enabled') && in_array(true, $tocDevices, true)) {
    $pageToc = html_TOC([
        html_mktocitem('canvas-preview-heading', tpl_getLang('profile_preview_heading'), 1),
        html_mktocitem('canvas-preview-components', tpl_getLang('profile_preview_components'), 2),
    ]);
}
$hiddenSidebarModules = canvasSidebarModuleKeys((string) tpl_getConf('sidebar_hidden_modules'));
$sidebarModuleDevices = [];
$sidebarModuleDisplay = [];
foreach (canvasSidebarModuleOrder('') as $module) {
    $devices = $readDeviceVisibility('sidebar_module_' . $module);
    $sidebarModuleDevices[$module] = $devices;
    $sidebarModuleDisplay[$module] = $devices === [true, true, true] ? '' : $deviceDisplayClasses($devices);
    if (!in_array(true, $devices, true)) $hiddenSidebarModules[] = $module;
}
if ($sidebarEnabled && $ACT === 'show') {
    foreach (canvasSidebarModuleOrder('') as $module) {
        if (canvasSidebarHiddenInContext($ID, $userGroups, $module)) $hiddenSidebarModules[] = $module;
    }
    $hiddenSidebarModules = array_merge($hiddenSidebarModules, canvasSidebarAssignedHiddenInContext($ID, $userGroups));
}
$sidebarPage = in_array('wiki_page', $hiddenSidebarModules, true) ? false : $sidebarPage;
$showSidebarSitemap = $showSitemap && !in_array('sitemap', $hiddenSidebarModules, true);
$showSidebarTools = !in_array('tools', $hiddenSidebarModules, true);
$headerUserToolVisibility = $deviceDisplayClasses(array_map(
    static fn (string $device): bool => !$sidebarEnabled || !$showSidebarTools
        || in_array($device, $sidebarHiddenDevices, true),
    ['mobile', 'tablet', 'desktop']
));
$tocPositions = ['content' => [], 'sidebar' => [], 'overlay' => []];
$tocDefaultPosition = (string) tpl_getConf('toc_position');
$tocSidebarAvailable = $sidebarEnabled && !in_array('toc', $hiddenSidebarModules, true);
foreach (['mobile', 'tablet', 'desktop'] as $index => $device) {
    $position = (string) tpl_getConf('toc_position_' . $device);
    if (!isset($tocPositions[$position])) $position = $tocDefaultPosition;
    if (!isset($tocPositions[$position]) || ($position === 'sidebar'
        && (!$tocSidebarAvailable || isset($sidebarHiddenDevices[$index]) || !$sidebarModuleDevices['toc'][$index]))) {
        $position = 'overlay';
    }
    foreach (array_keys($tocPositions) as $slot) {
        $tocPositions[$slot][] = $pageToc !== '' && $tocDevices[$index] && $slot === $position;
    }
}
$tocDisplay = array_map($deviceDisplayClasses, $tocPositions);
$tocAboveContent = $tocDisplay['content'] !== '';
$tocInSidebar = $tocDisplay['sidebar'] !== '';
$tocOverlay = $tocDisplay['overlay'] !== '';
$stickyContentToc = $tocAboveContent && tpl_getConf('toc_content_sticky');
$nativeTocSlot = $tocAboveContent ? 'content' : ($tocInSidebar ? 'sidebar' : 'overlay');
$renderToc = static function (string $slot) use ($nativeTocSlot, $pageToc, $lang): string {
    $id = $slot === $nativeTocSlot ? 'dw__toc' : 'canvas-toc-' . $slot . '-content';
    return str_replace('id="dw__toc"', 'id="' . $id . '" role="navigation" aria-label="' . hsc($lang['toc']) . '"', $pageToc);
};
$tocOverlayState = tpl_getConf('toc_overlay_state');
require_once __DIR__ . '/php/navigation-menus.php';
$headerMenus = canvasVisibleNavigationMenus('header');
$sidebarMenus = $sidebarEnabled ? array_diff_key(canvasVisibleNavigationMenus('sidebar'), array_flip($hiddenSidebarModules)) : [];
$layoutVariants = [];
foreach (CANVAS_PAGE_AREA_DEVICES as $device) {
    $layoutVariants[$device] = canvasLayoutVariant($device);
}
require_once __DIR__ . '/php/footer-layout.php';
$areaCopyright = canvasFooterCopyrightText(
    (string) tpl_getConf('footer_copyright_text'),
    (string) tpl_getConf('footer_copyright_year_mode'),
    (string) tpl_getConf('footer_copyright_start_year'),
    (int) date('Y')
);
$footerCopyright = tpl_getConf('footer_copyright_enabled') ? $areaCopyright : '';
$areaElementValues = [
    'logo' => $wikiLogo,
    'copyright' => $areaCopyright,
    'tagline' => trim((string) $conf['tagline']),
];
$areaElements = [];
$footerColumnSettings = canvasFooterColumns();
$managedFooter = !empty($footerColumnSettings['managed']);
$footerAssignments = $managedFooter ? $footerColumnSettings['assignments'] : null;
foreach (CANVAS_PAGE_AREAS as $area) {
    $areaElements[$area] = [];
    foreach ($areaElementValues as $key => $value) {
        $devices = $area === 'footer' && $managedFooter
            ? (isset($footerAssignments[$key]) ? CANVAS_PAGE_AREA_DEVICES : [])
            : canvasPageAreaElementDevices($pageAreas, $area, $key);
        if ($value && $devices) $areaElements[$area][$key] = $devices;
    }
}
$renderAreaElements = static function (string $area, ?string $only = null) use ($areaElements, $areaElementValues, $conf): void {
    foreach ($areaElements[$area] as $key => $devices) {
        if ($only !== null && $only !== $key) continue;
        $classes = implode(' ', array_map(static fn (string $device): string => 'canvas-device-hide-' . $device,
            array_diff(CANVAS_PAGE_AREA_DEVICES, $devices)));
        if ($area === 'footer' && $key !== 'logo') {
            canvasRenderFooterNotice($key, $areaElementValues[$key], trim((string) tpl_getConf('footer_' . $key . '_url')), $classes);
            continue;
        }
        echo '<div class="d-print-none ' . hsc($classes) . '" data-canvas-area-element="' . hsc($key) . '">';
        if ($key === 'logo') {
            $logo = '<img class="canvas-area-logo img-fluid" src="' . hsc($areaElementValues[$key]) . '" alt="' . hsc($conf['title']) . '">';
            if ($area === 'header') {
                tpl_link(wl($conf['start']), $logo);
            }
        } elseif ($key === 'tagline' && $area === 'header') {
            $url = trim((string) tpl_getConf('footer_tagline_url'));
            echo '<div data-canvas-header-tagline>';
            echo canvasExternalNavigationUrl($url) ? '<a href="' . hsc($url) . '">' . hsc($areaElementValues[$key]) . '</a>' : hsc($areaElementValues[$key]);
            echo '</div>';
        } else {
            canvasRenderFooterNotice($key, $areaElementValues[$key], trim((string) tpl_getConf('footer_' . $key . '_url')));
        }
        echo '</div>';
    }
};
$printDetails = ['header' => [], 'after' => []];
if ($showPrintHeader) {
    $printCopyright = trim((string) tpl_getConf('copyright'));
    $printValues = [
        'date' => tpl_getConf('print_show_date') && $INFO['lastmod'] ? $lang['lastmod'] . ' ' . dformat($INFO['lastmod']) : '',
        'source' => tpl_getConf('print_show_source') ? wl($ID, '', true, '&') : '',
        'copyright' => $printCopyright !== '' ? $printCopyright : ($footerCopyright !== '' ? $footerCopyright : '© ' . $conf['title']),
    ];
    foreach ($printValues as $field => $value) {
        if ($value === '') continue;
        $position = tpl_getConf('print_' . $field . '_position') === 'after' ? 'after' : 'header';
        $printDetails[$position][$field] = $value;
    }
}
$footerDevices = $readDeviceVisibility('footer');
foreach (array_values($layoutVariants) as $index => $variant) {
    if ($variant === 'without-footer' || !in_array(CANVAS_PAGE_AREA_DEVICES[$index], $areaDevices('footer'), true)) $footerDevices[$index] = false;
}
$footerEnabled = (bool) tpl_getConf('footer_enabled') && in_array(true, $footerDevices, true)
    && ($ACT !== 'show' || !canvasHiddenInContext($ID, $userGroups, 'footer_hide_'));
$footerMenus = $footerEnabled && ($managedFooter || tpl_getConf('footer_area_navigation'))
    ? canvasVisibleNavigationMenus('footer', $footerAssignments) : [];
$footerMenuDevices = array_merge(...array_column($footerMenus, 'visible_devices'));
$footerMenuAreaVisibility = implode(' ', array_map(
    static fn (string $device): string => 'canvas-device-hide-' . $device,
    array_diff(CANVAS_NAVIGATION_DEVICES, $footerMenuDevices)
));
$footerCollapsible = $footerMenus && tpl_getConf('footer_navigation_collapsible_mobile');
require_once __DIR__ . '/php/widgets.php';
$breakpoints = canvasLayoutBreakpoints();
require_once __DIR__ . '/php/color-modes.php';
require_once __DIR__ . '/php/base-colors.php';
require_once __DIR__ . '/php/signal-colors.php';
require_once __DIR__ . '/php/element-colors.php';
require_once __DIR__ . '/php/typography.php';
$fontPreview = $ACT === 'admin' && $INPUT->str('page') === 'rowaworldcanvasadmin' && $INPUT->str('canvas_tab') === 'typography' && auth_isadmin();
$typographyCss = canvasTypographyCss($fontPreview);
$showBundledFonts = $fontPreview || in_array(CANVAS_SOURCE_SANS, canvasUsedFontFamilies(), true);
$paletteCss = canvasBaseColorCss() . canvasLayoutColorCss() . canvasSignalColorCss() . canvasElementColorCss();
$enabledColorModes = canvasEnabledColorModes();
$colorMode = $profilePreviewTheme ?? canvasDefaultColorMode($enabledColorModes);
$allowColorModeChoice = $profilePreviewTheme === null && (bool) tpl_getConf('color_mode_allow_user') && count($enabledColorModes) > 1;
$showColorModeSwitch = $allowColorModeChoice && tpl_getConf('color_mode_show_switch');
$widgetPage = $showPrintHeader ? $ID : '';
$sidebarWidgets = $sidebarEnabled ? array_diff_key(canvasSidebarWidgets($widgetPage, $userGroups), array_flip($hiddenSidebarModules)) : [];
$footerWidgets = $footerEnabled && ($managedFooter || tpl_getConf('footer_area_widgets'))
    ? canvasOrderFooterWidgets(canvasWidgetsForArea('footer', $widgetPage, $userGroups, $footerAssignments))
    : [];
$footerInfoAssigned = $managedFooter ? isset($footerAssignments['info']) : (bool) tpl_getConf('footer_area_info');
$footerInfoEntries = $footerEnabled && $footerInfoAssigned && $showPrintHeader
    ? canvasFooterInfoEntries(p_get_first_heading($ID) ?: $ID, $INFO, $lang)
    : [];
$showFooterInfo = $footerEnabled && $footerInfoAssigned && (
    trim($conf['title']) !== ''
    || array_filter(array_keys($footerInfoEntries), static fn (string $key): bool => (bool) tpl_getConf('page_info_' . $key))
);
$footerWidgetDevices = array_merge(...array_map(static fn (array $widget): array =>
    array_diff(CANVAS_NAVIGATION_DEVICES, explode(' ', $widget['footer_hidden_devices'] ?? '')), $footerWidgets));
$footerAreaSettings = [];
$footerContentDevices = [];
foreach (array_keys($layoutVariants) as $index => $device) {
    $areas = $footerAreaSettings[$device] = canvasFooterAreaDeviceSettings($device);
    $footerContentDevices[] = $footerDevices[$index] && (
        array_filter($areaElements['footer'], static fn (array $devices): bool => in_array($device, $devices, true))
        || ($showFooterInfo && $areas['info'] === '1')
        || ($areas['widgets'] === '1' && in_array($device, $footerWidgetDevices, true))
        || ($areas['navigation'] === '1' && in_array($device, $footerMenuDevices, true))
    );
}
if ($footerEnabled && $footerColumnSettings) {
    $footerContentDevices = [false, false, false];
    $addFooterItem = static function (string $key, string $type, mixed $value, array $devices) use (
        &$footerColumnSettings, &$footerContentDevices, $footerDevices, $footerAreaSettings, $managedFooter
    ): void {
        if ($managedFooter && !isset($footerColumnSettings['assignments'][$key])) return;
        $column = (int) ($footerColumnSettings['assignments'][$key] ?? 1);
        if (!isset($footerColumnSettings['columns'][$column])) $column = 1;
        $visible = [];
        foreach (array_keys($footerAreaSettings) as $index => $device) {
            $itemDevices = $managedFooter ? ($footerColumnSettings['visibility'][$key] ?? CANVAS_PAGE_AREA_DEVICES) : $devices;
            $visible[$index] = $footerDevices[$index] && is_array($itemDevices) && in_array($device, $itemDevices, true)
                && in_array($device, $footerColumnSettings['columns'][$column]['devices'], true)
                && ($managedFooter || ($footerAreaSettings[$device][$type] ?? '1') === '1');
            $footerContentDevices[$index] = $footerContentDevices[$index] || $visible[$index];
        }
        if (in_array(true, $visible, true)) $footerColumnSettings['columns'][$column]['items'][] = [$type, $key, $value, $visible];
    };
    $allDevices = array_keys($footerAreaSettings);
    foreach ($areaElements['footer'] as $key => $devices) $addFooterItem($key, 'notice', null, $devices);
    if ($showFooterInfo) $addFooterItem('info', 'info', $footerInfoEntries, $allDevices);
    foreach ($footerMenus as $key => $menu) $addFooterItem($key, 'navigation', $menu, $menu['visible_devices']);
    foreach ($footerWidgets as $widget) {
        if ($managedFooter) $widget['footer_hidden_devices'] = '';
        $addFooterItem('widget-' . $widget['id'], 'widgets', $widget, array_diff($allDevices, explode(' ', $widget['footer_hidden_devices'] ?? '')));
    }
    if ($managedFooter) {
        $positions = array_flip(array_keys($footerAssignments));
        foreach ($footerColumnSettings['columns'] as &$column) {
            usort($column['items'], static fn (array $a, array $b): int => $positions[$a[1]] <=> $positions[$b[1]]);
        }
        unset($column);
    }
}
$footerVisibility = $footerEnabled ? $deviceDisplayClasses($footerContentDevices) : '';
$footerHasContent = $footerVisibility !== '';
$footerSticky = $footerHasContent && tpl_getConf('footer_mode') === 'sticky';
$footerFrame = $ACT === 'show' && $INPUT->get->bool('canvas_footer_frame') && auth_isadmin();
$footerPreview = $ACT === 'admin' && $INPUT->str('page') === 'rowaworldcanvasadmin'
    && (in_array($INPUT->str('canvas_tab'), ['areas', 'sidebar', 'footer'], true)
        || ($INPUT->str('canvas_tab') === 'elements' && in_array($INPUT->str('canvas_section'), ['sidebar', 'footer'], true)))
    && auth_isadmin();
$showSidebar = $sidebarEnabled && ($sidebarMenus || $sidebarWidgets || $sidebarPage || $showSidebarSitemap || $areaElements['sidebar'] || ($showSidebarTools && $toolGroups) || $searchInSidebar
    || ($tocInSidebar && $pageToc !== ''));

$sidebarInteractive = $showSidebar;
$loadBootstrap = $profilePreviewTheme !== null || $ACT !== 'show' || $sidebarInteractive || $tocOverlay
    || ($headerSearchEnabled && $showSearch && $searchIcon && !$searchInSidebar);
$bootstrapScript = tpl_basedir() . 'vendor/bootstrap/bootstrap.bundle.min.js';

?><!doctype html>
<html lang="<?= hsc($conf['lang']) ?>" dir="<?= hsc($lang['direction']) ?>"
      data-bs-theme="<?= $colorMode === 'dark' ? 'dark' : 'light' ?>"
      data-canvas-color-default="<?= hsc($colorMode) ?>"
      <?php if ($allowColorModeChoice): ?>
          data-canvas-color-modes="<?= hsc(implode(' ', $enabledColorModes)) ?>"
          data-canvas-color-storage="<?= hsc('rowaworldcanvas.colorMode.' . DOKU_BASE) ?>"
      <?php endif ?>
      data-canvas-tablet-breakpoint="<?= $breakpoints['tablet'] ?>"
      data-canvas-desktop-breakpoint="<?= $breakpoints['desktop'] ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $favicon = tpl_getMediaFile([':wiki:favicon.ico', ':favicon.ico', 'images/favicon.ico'], false, fallback: false); ?>
    <?php if ($favicon !== false): ?>
        <link rel="icon" href="<?= $favicon ?>">
    <?php endif ?>
    <?php if ($colorMode === 'auto' || $allowColorModeChoice): ?>
        <script src="<?= hsc(tpl_basedir()) ?>js/color-mode.js?v=<?= filemtime(__DIR__ . '/js/color-mode.js') ?>"></script>
    <?php endif ?>
    <title><?php tpl_pagetitle() ?> [<?= hsc($conf['title']) ?>]</title>
    <?php if ($profilePreviewTheme === null): ?>
        <?php tpl_metaheaders() ?>
    <?php else: ?>
        <link rel="stylesheet" href="<?= hsc(DOKU_BASE . 'lib/exe/css.php?t=rowaworldcanvas') ?>">
    <?php endif ?>
    <link rel="stylesheet" href="<?= hsc(tpl_basedir()) ?>vendor/bootstrap/bootstrap.min.css">
    <?php if ($showBundledFonts): ?>
        <link rel="stylesheet" href="<?= hsc(tpl_basedir() . CANVAS_SOURCE_SANS_DIR . 'fonts.css') ?>">
    <?php endif ?>
    <?php if ($typographyCss !== ''): ?>
        <style><?= $typographyCss ?></style>
    <?php endif ?>
    <?php if ($paletteCss !== ''): ?>
        <style>@media screen { <?= $paletteCss ?> }</style>
    <?php endif ?>
    <?php if ($breakpoints === CANVAS_DEFAULT_BREAKPOINTS): ?>
        <link rel="stylesheet" href="<?= hsc(tpl_basedir()) ?>css/layout.css?v=<?= filemtime(__DIR__ . '/css/layout.css') ?>">
    <?php else: ?>
        <style><?= strtr(file_get_contents(__DIR__ . '/css/layout.css'), [
            '768px' => $breakpoints['tablet'] . 'px',
            '992px' => $breakpoints['desktop'] . 'px',
        ]) ?></style>
    <?php endif ?>
    <?php if ($ACT === 'admin'): ?>
        <link rel="stylesheet" media="screen" href="<?= hsc(tpl_basedir()) ?>css/admin.css?v=<?= filemtime(__DIR__ . '/css/admin.css') ?>">
    <?php endif ?>
    <?php if ($footerFrame): ?>
        <style>#dokuwiki__site > a, #dokuwiki__top > :not(#dokuwiki__footer, #canvas-footer-frame-empty) { display: none !important; }</style>
    <?php endif ?>
    <?php if ($ACT === 'media'): ?>
        <link rel="stylesheet" media="screen" href="<?= hsc(tpl_basedir()) ?>css/media-manager.css?v=<?= filemtime(__DIR__ . '/css/media-manager.css') ?>">
    <?php endif ?>
    <link rel="stylesheet" media="print" href="<?= hsc(tpl_basedir()) ?>css/print.css?v=<?= filemtime(__DIR__ . '/css/print.css') ?>">
    <?php if ($loadBootstrap): ?>
        <script src="<?= hsc($bootstrapScript) ?>" defer></script>
    <?php endif ?>
    <?php if ($sidebarInteractive): ?>
        <script src="<?= hsc(tpl_basedir()) ?>js/sidebar.js?v=<?= filemtime(__DIR__ . '/js/sidebar.js') ?>" defer></script>
    <?php endif ?>
    <?php if ($footerHasContent || $footerPreview): ?>
        <script src="<?= hsc(tpl_basedir()) ?>js/footer-navigation.js?v=<?= filemtime(__DIR__ . '/js/footer-navigation.js') ?>" defer></script>
    <?php endif ?>
    <?php if ($profilePreviewTheme === null && ($showSearchSuggestions || ($ACT === 'admin' && $INPUT->str('page') === 'rowaworldcanvasadmin'
        && in_array($INPUT->str('canvas_tab'), ['navigation', 'elements', 'page-layout'], true)))): ?>
        <script src="<?= hsc(tpl_basedir()) ?>js/search.js?v=<?= filemtime(__DIR__ . '/js/search.js') ?>" defer></script>
    <?php endif ?>
    <?php if ($pageToc !== '' && tpl_getConf('toc_highlight_active')): ?>
        <script src="<?= hsc(tpl_basedir()) ?>js/toc.js?v=<?= filemtime(__DIR__ . '/js/toc.js') ?>" defer></script>
    <?php endif ?>
    <?php if ($pageToc !== '' && tpl_getConf('toc_smooth_scroll')): ?>
        <script src="<?= hsc(tpl_basedir()) ?>js/toc-scroll.js?v=<?= filemtime(__DIR__ . '/js/toc-scroll.js') ?>" defer></script>
    <?php endif ?>
    <?php if ($stickyContentToc): ?>
        <script src="<?= hsc(tpl_basedir()) ?>js/toc-sticky.js?v=<?= filemtime(__DIR__ . '/js/toc-sticky.js') ?>" defer></script>
    <?php endif ?>
    <?php if ($tocOverlay && in_array($tocOverlayState, ['open', 'remember'], true)): ?>
        <script src="<?= hsc(tpl_basedir()) ?>js/toc-overlay.js?v=<?= filemtime(__DIR__ . '/js/toc-overlay.js') ?>" defer></script>
    <?php endif ?>
    <?php if ($profilePreviewTheme === null) tpl_includeFile('meta.html') ?>
</head>
<?php
$featureScripts = [];
if ($profilePreviewTheme === null) {
    if (!$loadBootstrap) {
        $featureScripts['bootstrap'] = $bootstrapScript;
    }
    $features = ['external-links', 'tooltips', 'external-media'];
    if ($ACT === 'show' && $INFO['exists']) {
        $features = array_merge($features, ['gallery-dialog', 'code-blocks', 'tables']);
    }
    if ($sitemapRememberBranches) {
        $features[] = 'sitemap';
    }
    foreach ($features as $feature) {
        $path = "js/$feature.js";
        $featureScripts[$feature] = tpl_basedir() . $path . '?v=' . filemtime(__DIR__ . '/' . $path);
    }
}
?>
<body<?php if ($featureScripts): ?> data-canvas-feature-scripts="<?= hsc(json_encode($featureScripts, JSON_THROW_ON_ERROR)) ?>"<?php endif ?>>
    <div id="dokuwiki__site" <?= $profilePreviewTheme !== null ? 'inert' : '' ?>>
        <a class="visually-hidden-focusable d-print-none position-fixed top-0 start-0 z-3 p-2 bg-body text-body"
           href="#dokuwiki__content"><?= hsc(tpl_getLang('skip_to_content')) ?></a>
        <div id="dokuwiki__top" class="site d-flex min-vh-100 flex-column <?= hsc(tpl_classes()) ?>"
             <?php foreach ($sidebarHiddenDevices as $sidebarDevice): ?>
                 data-sidebar-hidden-<?= $sidebarDevice ?>
             <?php endforeach ?>
             style="--canvas-layout-width-mobile: <?= $deviceWidth('layout_width_mobile', $layoutWidthCss) ?>;
                    --canvas-layout-width-tablet: <?= $deviceWidth('layout_width_tablet', $layoutWidthCss) ?>;
                    --canvas-layout-width-desktop: <?= $deviceWidth('layout_width_desktop', $layoutWidthCss) ?>">
            <header id="dokuwiki__header" class="border-bottom d-print-none <?= hsc($areaClasses('header')) ?>" data-canvas-layout-color="header"
                    style="<?= hsc($layoutSpacing('header', ['padding_x', 'padding_y', 'margin_x', 'margin_y'])) ?>">
                <?php
                $savedHeaderOrder = $pageAreas['header']['order'] ?? [];
                $headerFlow = canvasHeaderLayoutFlow($pageAreas);
                $customHeaderOrder = $headerFlow !== 'default' || (is_array($savedHeaderOrder) && $savedHeaderOrder !== []);
                $headerDirection = $headerFlow === 'vertical'
                    ? 'flex-column align-items-stretch' : 'flex-wrap align-items-center justify-content-between';
                $headerParts = [];
                $headerTitleGrows = canvasHeaderFontValues('title')['align'] !== ''
                    || (trim((string) $conf['tagline']) !== '' && canvasHeaderFontValues('tagline')['align'] !== '');

                if (empty($pageAreas['header']['hidden']['title'])) {
                    ob_start();
                    $titleVisibility = $headerVisibilityClass('title');
                    tpl_link(wl($conf['start']), hsc($conf['title']),
                        'class="canvas-header-title ' . ($titleVisibility === 'd-none' ? '' : 'd-block ')
                        . 'text-decoration-none ' . hsc($titleVisibility) . '" data-canvas-header-title');
                    $headerParts['title'] = ob_get_clean();
                }
                foreach ($areaElements['header'] as $element => $devices) {
                    ob_start();
                    $renderAreaElements('header', $element);
                    $headerParts[$element] = ob_get_clean();
                }
                ?>
                <?php if ($headerSearchEnabled && ($searchMovesBetweenAreas || ($showSearch && !$searchInSidebar))): ?>
                    <?php ob_start() ?>
                    <?php if ($searchMovesBetweenAreas): ?>
                        <div class="mw-100 <?= hsc($searchVisibility . ' ' . $headerVisibilityClass('search')) ?>" data-canvas-header-search>
                            <?php require __DIR__ . '/php/search.php' ?>
                        </div>
                    <?php else: ?>
                        <?php if ($headerVisibilityClass('search') === ''): ?>
                            <?php require __DIR__ . '/php/search.php' ?>
                        <?php else: ?>
                            <div class="mw-100 <?= hsc($headerVisibilityClass('search')) ?>"><?php require __DIR__ . '/php/search.php' ?></div>
                        <?php endif ?>
                    <?php endif ?>
                    <?php $headerParts['search'] = ob_get_clean() ?>
                <?php endif ?>
                <?php $signedInUser = $INPUT->server->str('REMOTE_USER'); ?>
                <?php if ($profilePreviewTheme === null && $signedInUser !== '' && tpl_getConf('header_show_signed_in_user')): ?>
                    <?php ob_start() ?>
                    <span class="text-break <?= hsc($headerVisibilityClass('sign-in')) ?>" data-canvas-signed-in-user><?= hsc($lang['loggedinas']) ?> <?= hsc($signedInUser) ?></span>
                    <?php $headerParts['sign-in'] = ob_get_clean() ?>
                <?php endif ?>
                <?php $headerWidgets = canvasWidgetsForArea('header', $widgetPage, $userGroups); ?>
                <?php foreach ($headerWidgets as $widget): ?>
                    <?php ob_start() ?>
                    <section class="<?= $customHeaderOrder ? ($headerFlow === 'horizontal' ? 'mw-100' : 'w-100') : 'container' ?> pb-3 <?= hsc(canvasWidgetDeviceClasses($widget, 'header')) ?>"
                             data-canvas-widget-id="<?= hsc($widget['id']) ?>"
                             <?= $customHeaderOrder ? 'data-canvas-header-item="' . hsc('widget-' . $widget['id']) . '"' : '' ?>>
                        <h3 class="h6"><?= hsc($widget['name']) ?></h3>
                        <?php canvasRenderWidgetContent($widget) ?>
                    </section>
                    <?php $headerParts['widget-' . $widget['id']] = ob_get_clean() ?>
                <?php endforeach ?>

                <?php
                $headerOrder = canvasHeaderLayoutOrder(array_keys($headerParts), $pageAreas);
                $headerIdentityOrder = array_values(array_intersect($headerOrder, ['logo', 'title']));
                ?>
                <div class="container canvas-header-row d-flex <?= hsc($headerDirection) ?> gap-3" data-canvas-header-flow="<?= hsc($headerFlow) ?>">
                    <?php if ($customHeaderOrder): ?>
                        <?php foreach ($headerOrder as $key): ?>
                            <?php if (count($headerIdentityOrder) === 2 && in_array($key, $headerIdentityOrder, true)): ?>
                                <?php if ($key === $headerIdentityOrder[0]): ?>
                                    <div class="canvas-header-identity d-flex align-items-center gap-2 text-break<?= $headerTitleGrows && $headerFlow === 'default' ? ' flex-grow-1' : '' ?>">
                                        <?php foreach ($headerIdentityOrder as $identityKey): ?>
                                            <?= $headerParts[$identityKey] ?>
                                        <?php endforeach ?>
                                    </div>
                                <?php endif ?>
                            <?php elseif (str_starts_with($key, 'widget-')): ?>
                                <?= $headerParts[$key] ?>
                            <?php else: ?>
                                <?php
                                $classes = match ($key) {
                                    'title', 'tagline' => $headerTitleGrows && $headerFlow === 'default' ? 'text-break flex-grow-1' : 'text-break',
                                    'search' => 'mw-100 ' . $searchVisibility,
                                    default => 'text-break',
                                };
                                if (isset($areaElements['header'][$key])) $classes .= ' ' . $deviceDisplayClasses(array_map(
                                    static fn (string $device): bool => in_array($device, $areaElements['header'][$key], true), CANVAS_PAGE_AREA_DEVICES));
                                ?>
                                <div class="<?= hsc($classes) ?>" data-canvas-header-item="<?= hsc($key) ?>"><?= $headerParts[$key] ?></div>
                            <?php endif ?>
                        <?php endforeach ?>
                    <?php else: ?>
                        <div class="text-break<?= $headerTitleGrows ? ' flex-grow-1' : '' ?>">
                            <div class="canvas-header-identity d-flex align-items-center gap-2">
                                <?= $headerParts['logo'] ?? '' ?>
                                <?= $headerParts['title'] ?? '' ?>
                            </div>
                            <?php foreach ($areaElements['header'] as $key => $_): ?>
                                <?php if ($key === 'logo') continue ?>
                                <?= $headerParts[$key] ?>
                            <?php endforeach ?>
                        </div>
                        <?= $headerParts['search'] ?? '' ?>
                        <?= $headerParts['sign-in'] ?? '' ?>
                    <?php endif ?>
                    <?php if ($headerUserToolVisibility !== ''): ?>
                        <?php foreach ((new UserMenu())->getItems() as $item): ?>
                            <?php if (in_array($item->getType(), ['admin', 'login', 'logout'], true)): ?>
                                <?= $item->asHtmlLink($headerUserToolVisibility . ' ', false) ?>
                            <?php endif ?>
                        <?php endforeach ?>
                    <?php endif ?>
                    <?php if ($showSidebar && !$sidebarKeepToggle): ?>
                        <?php require __DIR__ . '/php/sidebar-buttons.php' ?>
                    <?php endif ?>
                </div>
                <?php if (!$customHeaderOrder): ?>
                    <?php foreach ($headerWidgets as $widget): ?>
                        <?= $headerParts['widget-' . $widget['id']] ?>
                    <?php endforeach ?>
                <?php endif ?>
            </header>
            <?php if ($headerMenus || $areaElements['headnav']): ?>
                <?php $headnavFlow = canvasHeaderLayoutFlow($pageAreas, 'headnav'); ?>
                <div id="canvas-head-navigation" class="border-bottom d-print-none <?= hsc($areaClasses('headnav')) ?>" data-canvas-layout-color="headnav">
                    <?php if ($headnavFlow !== 'default' || !empty($pageAreas['headnav']['order'])): ?>
                        <?php $headnavItems = canvasHeaderLayoutOrder(
                            [...array_keys($areaElements['headnav']), ...array_keys($headerMenus)], $pageAreas, 'headnav'); ?>
                        <div class="container d-flex gap-2 <?= $headnavFlow === 'horizontal' ? 'flex-wrap align-items-center' : 'flex-column' ?>"
                             data-canvas-headnav-flow="<?= hsc($headnavFlow) ?>">
                            <?php foreach ($headnavItems as $key): ?>
                                <?php if (isset($headerMenus[$key])): ?>
                                    <?php canvasRenderNavigationMenu($headerMenus[$key], 'canvas-header-navigation pb-2', showHeading: false) ?>
                                <?php else: ?>
                                    <?php $renderAreaElements('headnav', $key) ?>
                                <?php endif ?>
                            <?php endforeach ?>
                        </div>
                    <?php else: ?>
                        <?php if ($areaElements['headnav']): ?>
                            <div class="container"><?php $renderAreaElements('headnav') ?></div>
                        <?php endif ?>
                        <?php foreach ($headerMenus as $headerMenu): ?>
                            <?php canvasRenderNavigationMenu($headerMenu, 'container canvas-header-navigation pb-2', showHeading: false) ?>
                        <?php endforeach ?>
                    <?php endif ?>
                </div>
            <?php endif ?>
            <?php if ($showBreadcrumbs && !$breadcrumbSticky): ?>
                <div class="container d-print-none <?= hsc($areaClasses('info')) ?>" data-canvas-layout-color="info">
                    <?php require __DIR__ . '/php/breadcrumbs.php' ?>
                </div>
            <?php endif ?>
            <div id="rowaworld-canvas-sticky-info" class="sticky-top d-print-none">
                <?php
                $infoFlow = canvasHeaderLayoutFlow($pageAreas, 'info');
                $infoDirection = match ($infoFlow) {
                    'vertical' => 'flex-column align-items-start',
                    'horizontal' => 'flex-wrap align-items-center',
                    default => 'flex-wrap align-items-center justify-content-between',
                };
                ?>
                <div id="rowaworld-canvas-info" class="border-bottom <?= hsc($areaClasses('info')) ?>" data-canvas-layout-color="info"
                     style="<?= hsc($layoutSpacing('info', ['padding_x', 'padding_y', 'margin_x', 'margin_y'])) ?>">
                    <div class="container canvas-info-row d-flex <?= hsc($infoDirection) ?> gap-2" data-canvas-info-flow="<?= hsc($infoFlow) ?>">
                        <?php foreach (canvasHeaderLayoutOrder(array_keys($areaElements['info']), $pageAreas, 'info') as $key): ?>
                            <?php $renderAreaElements('info', $key) ?>
                        <?php endforeach ?>
                        <?php if ($showSidebar && $sidebarKeepToggle && $sidebarTogglePosition === 'start'): ?>
                            <?php require __DIR__ . '/php/sidebar-buttons.php' ?>
                        <?php endif ?>
                        <?php if ($showBreadcrumbs && $breadcrumbSticky): ?>
                            <?php require __DIR__ . '/php/breadcrumbs.php' ?>
                        <?php endif ?>
                        <?php if ($showSidebar && $sidebarKeepToggle && $sidebarTogglePosition === 'default'): ?>
                            <?php require __DIR__ . '/php/sidebar-buttons.php' ?>
                        <?php endif ?>
                        <?php if ($edit): ?>
                            <?= $edit->asHtmlLink('btn btn-sm btn-outline-primary ', false) ?>
                        <?php endif ?>
                        <?php if ($showColorModeSwitch): ?>
                            <label class="align-items-center gap-2 mb-0" data-canvas-color-control hidden>
                                <span><?= hsc(tpl_getLang('color_mode_label')) ?></span>
                                <select class="form-select form-select-sm w-auto" data-canvas-color-select>
                                    <option value=""><?= hsc(tpl_getLang('color_mode_use_default')) ?></option>
                                    <?php foreach ($enabledColorModes as $option): ?>
                                        <option value="<?= hsc($option) ?>"><?= hsc(tpl_getLang('color_mode_' . $option)) ?></option>
                                    <?php endforeach ?>
                                </select>
                            </label>
                        <?php endif ?>
                        <?php if ($showSidebar && $sidebarKeepToggle && $sidebarTogglePosition === 'end'): ?>
                            <?php require __DIR__ . '/php/sidebar-buttons.php' ?>
                        <?php endif ?>
                    </div>
                </div>
                <?php if ($tocOverlay): ?>
                    <div class="container d-flex justify-content-end canvas-toc-overlay-row">
                        <div class="dropdown canvas-toc-overlay-anchor ms-auto <?= hsc($tocDisplay['overlay']) ?>">
                            <button id="canvas-toc-toggle" class="btn btn-sm btn-outline-secondary dropdown-toggle<?= $tocOverlayState === 'open' ? ' show' : '' ?>"
                                    type="button" data-bs-toggle="dropdown" data-bs-display="static"
                                    data-canvas-toc-state="<?= hsc($tocOverlayState) ?>"
                                    aria-expanded="<?= $tocOverlayState === 'open' ? 'true' : 'false' ?>" aria-controls="canvas-toc-panel">
                                <?= hsc($lang['toc']) ?>
                            </button>
                            <div id="canvas-toc-panel" class="dropdown-menu dropdown-menu-end p-3<?= $tocOverlayState === 'open' ? ' show' : '' ?>"
                                 aria-labelledby="canvas-toc-toggle">
                                <?= $renderToc('overlay') ?>
                            </div>
                        </div>
                    </div>
                <?php endif ?>
            </div>
            <?php if ($profilePreviewTheme === null): ?>
                <?php
                ob_start();
                html_msgarea();
                $messages = ob_get_clean();
                $focusMessages = $messages !== '' && $ACT === 'admin' && $INPUT->str('page') === 'rowaworldcanvasadmin';
                ?>
                <?php if ($focusMessages): ?>
                    <div tabindex="-1" data-canvas-configuration-feedback role="group"
                         aria-labelledby="canvas-configuration-messages">
                <?php endif ?>
                <?php if ($messages !== ''): ?>
                    <div class="container canvas-messages d-print-none" data-canvas-info-messages<?= $focusMessages ? ' id="canvas-configuration-messages"' : '' ?>><?= $messages ?></div>
                <?php endif ?>
                <?php if ($focusMessages): ?>
                    </div>
                    <script src="<?= hsc(tpl_basedir()) ?>js/configuration-feedback.js?v=<?= filemtime(__DIR__ . '/js/configuration-feedback.js') ?>" defer></script>
                <?php endif ?>
            <?php endif ?>
            <div class="canvas-layout-row d-flex d-print-block<?= !$footerHasContent || $footerSticky ? ' flex-grow-1' : '' ?>"
                 style="--canvas-expanded-width: <?= $expandedWidth ?>px; --canvas-collapsed-width: <?= $collapsedWidth ?>px;
                        <?= hsc($layoutSpacing('sidebar', ['padding_x', 'padding_y', 'margin_x', 'margin_y'])) ?>">
                <?php if ($showSidebar): ?>
                    <?php $sidebarMobileMode = match (tpl_getConf('sidebar_mode_mobile')) {
                        'expanded' => 'expanded', 'compact' => 'compact', default => 'offcanvas',
                    }; ?>
                    <aside id="rowaworld-canvas-sidebar" data-canvas-layout-color="sidebar"
                           class="canvas-sidebar-pending<?= $sidebarMobileMode !== 'offcanvas' ? ' canvas-sidebar-mobile-inline' : '' ?>
                               <?= $sidebarRight ? 'offcanvas-end border-start' : 'offcanvas-start border-end' ?> d-print-none"
                           <?php foreach (CANVAS_PAGE_AREA_DEVICES as $device): ?>
                               <?php $position = canvasSidebarPositionChoice($pageAreas, $device) ?>
                               data-variant-sidebar-<?= hsc($device) ?>="<?= hsc($position === 'standard' ? ($sidebarRight ? 'right' : 'left') : $position) ?>"
                           <?php endforeach ?>
                           data-offcanvas-effect="<?= tpl_getConf('sidebar_offcanvas_effect') === 'push' ? 'push' : 'overlay' ?>"
                           data-mobile-mode="<?= $sidebarMobileMode ?>"
                           data-offcanvas-tablet="<?= $sidebarModeTablet === 'offcanvas' ? 'true' : 'false' ?>"
                           data-offcanvas-desktop="<?= $sidebarModeDesktop === 'offcanvas' ? 'true' : 'false' ?>"
                           data-offcanvas-close-link="<?= tpl_getConf('sidebar_offcanvas_close_link') ? 'true' : 'false' ?>"
                           <?= tpl_getConf('sidebar_offcanvas_close_outside') ? '' : 'data-bs-backdrop="static"' ?>
                           data-scroll-mode-tablet="<?= $sidebarDeviceScrollModes['tablet'] ?>"
                           data-scroll-mode-desktop="<?= $sidebarDeviceScrollModes['desktop'] ?>"
                           data-scroll-fit-height="<?= tpl_getConf('sidebar_scroll_fit_height') ? 'true' : 'false' ?>"
                           data-initial-tablet="<?= $sidebarInitialTablet ?>" data-initial-desktop="<?= $sidebarInitialDesktop ?>"
                           data-collapsed-display-tablet="<?= $sidebarModeTablet === 'compact' ? 'compact' : $sidebarCollapsedDisplay ?>"
                           data-collapsed-display-desktop="<?= $sidebarModeDesktop === 'compact' ? 'compact' : $sidebarCollapsedDisplay ?>"
                           data-animation-ms="<?= $sidebarAnimationMs ?>"
                           data-remember-state="<?= $profilePreviewTheme === null && tpl_getConf('sidebar_remember_state') ? 'true' : 'false' ?>"
                           tabindex="-1" aria-labelledby="rowaworld-canvas-sidebar-title">
                        <div class="offcanvas-header">
                            <h2 id="rowaworld-canvas-sidebar-title" class="offcanvas-title h5">
                                <?= hsc($lang['sidebar']) ?>
                            </h2>
                            <button type="button" class="btn-close"
                                    data-bs-dismiss="offcanvas" data-bs-target="#rowaworld-canvas-sidebar"
                                    aria-label="<?= hsc($lang['js']['mediaclose']) ?>"></button>
                        </div>
                        <div class="offcanvas-body flex-column">
                            <?php if (tpl_getConf('sidebar_allow_resize') && $expandedMinimum < $expandedMaximum): ?>
                                <div class="canvas-sidebar-resize rowaworld-canvas-sidebar-details mb-2" hidden>
                                    <label for="canvas-sidebar-width"><?= hsc(tpl_getLang('sidebar_resize_width')) ?></label>
                                    <input id="canvas-sidebar-width" class="form-range" type="range"
                                           min="<?= $expandedMinimum ?>" max="<?= $expandedMaximum ?>" value="<?= $expandedWidth ?>">
                                    <output id="canvas-sidebar-width-value" for="canvas-sidebar-width" aria-live="off"><?= $expandedWidth ?> px</output>
                                </div>
                            <?php endif ?>
                            <?php if ($searchInSidebar): ?>
                                <div class="rowaworld-canvas-sidebar-details mb-2<?= tpl_getConf('sidebar_scroll_keep_search') ? ' canvas-sidebar-search-sticky' : '' ?>"
                                     <?= $searchMovesBetweenAreas ? 'data-canvas-sidebar-search hidden' : '' ?>>
                                    <?php if (!$searchMovesBetweenAreas) require __DIR__ . '/php/search.php' ?>
                                </div>
                            <?php endif ?>
                            <?php $renderAreaElements('sidebar') ?>
                            <?php require __DIR__ . '/php/sidebar-modules.php' ?>
                        </div>
                    </aside>
                <?php endif ?>
                <div class="canvas-content-frame d-flex d-print-block"
                     style="<?= hsc($layoutSpacing('content', ['padding_x', 'padding_y', 'margin_x', 'margin_y'])) ?>">
                <main id="dokuwiki__content" tabindex="-1" class="container flex-grow-1" data-canvas-layout-color="content" <?= $ACT === 'show' ? 'data-canvas-page-content' : '' ?>
                      <?= $ACT === 'admin' ? 'data-canvas-admin' : '' ?>
                      <?= $ACT === 'media' ? 'data-canvas-media' : '' ?>
                      <?= $ACT === 'admin' && $INPUT->str('page') === 'rowaworldcanvasadmin' ? 'data-canvas-admin-content' : '' ?>
                      data-canvas-console-command="<?= hsc(tpl_getLang('console_command_label')) ?>"
                      data-canvas-console-output="<?= hsc(tpl_getLang('console_output_label')) ?>"
                      data-canvas-table-region="<?= hsc(tpl_getLang('table_scroll_region')) ?>"
                      data-canvas-table-filter="<?= hsc(tpl_getLang('table_filter_label')) ?>"
                      data-canvas-table-results="<?= hsc(tpl_getLang('table_filter_results')) ?>"
                      data-canvas-table-no-results="<?= hsc(tpl_getLang('table_filter_no_results')) ?>"
                      data-canvas-table-sort-ascending="<?= hsc(tpl_getLang('table_sort_ascending')) ?>"
                      data-canvas-table-sort-descending="<?= hsc(tpl_getLang('table_sort_descending')) ?>"
                      <?= $ACT !== 'admin' ? 'data-canvas-form-content' : '' ?>
                      style="--canvas-content-width-mobile: <?= $deviceWidth('content_width_mobile', $contentWidthCss) ?>;
                             --canvas-content-width-tablet: <?= $deviceWidth('content_width_tablet', $contentWidthCss) ?>;
                             --canvas-content-width-desktop: <?= $deviceWidth('content_width_desktop', $contentWidthCss) ?>;
                             --canvas-content-margin-mobile: <?= $contentMargin('mobile') ?>;
                             --canvas-content-margin-tablet: <?= $contentMargin('tablet') ?>;
                             --canvas-content-margin-desktop: <?= $contentMargin('desktop') ?>">
                    <?php if ($showPrintHeader): ?>
                        <header class="canvas-print-header d-none d-print-block">
                            <?php if ($printLogo): ?>
                                <img src="<?= hsc($printLogo) ?>" alt="<?= hsc($conf['title']) ?>">
                            <?php elseif ($showPrintLogo && $printTitle !== $conf['title']): ?>
                                <div><?= hsc($conf['title']) ?></div>
                            <?php endif ?>
                            <h1 class="canvas-print-title m-0"><?= hsc($printTitle) ?></h1>
                            <?php foreach ($printDetails['header'] as $field => $value): ?>
                                <div class="text-break canvas-print-<?= hsc($field) ?>"><?= hsc($value) ?></div>
                            <?php endforeach ?>
                        </header>
                    <?php endif ?>
                    <?php if ($pageToc !== '' && $tocAboveContent): ?>
                        <div class="<?= hsc($tocDisplay['content']) ?> d-print-none<?= $stickyContentToc ? ' canvas-toc-sticky' : '' ?>"><?= $renderToc('content') ?></div>
                    <?php endif ?>
                    <?php if ($profilePreviewTheme !== null): ?>
                        <?php if ($designLogo !== null): ?>
                            <img src="<?= hsc($designLogo) ?>" alt="<?= hsc($conf['title']) ?>" width="120" data-canvas-profile-logo>
                        <?php endif ?>
                        <?php canvasProfilePreviewContent() ?>
                    <?php elseif ($wikiErrorStatus !== null): ?>
                        <?php require __DIR__ . '/php/wiki-error.php' ?>
                    <?php else: ?>
                        <?php
                        if ($printPageHeading !== '') ob_start($markRepeatedPrintTitle);
                        tpl_content(!$showPrintHeader);
                        if ($printPageHeading !== '') ob_end_flush();
                        ?>
                    <?php endif ?>
                    <?php if ($printDetails['after']): ?>
                        <div class="canvas-print-details d-none d-print-block">
                            <?php foreach ($printDetails['after'] as $field => $value): ?>
                                <div class="text-break canvas-print-<?= hsc($field) ?>"><?= hsc($value) ?></div>
                            <?php endforeach ?>
                        </div>
                    <?php endif ?>
                    <?php if ($profilePreviewTheme === null && $ACT === 'show' && $INFO['exists'] && auth_quickaclcheck($ID) >= AUTH_READ): ?>
                        <?php
                        $contentWidgets = [];
                        foreach (canvasWidgetsForArea('content', $widgetPage, $userGroups) as $widget) {
                            $contentWidgets['widget-' . $widget['id']] = $widget;
                        }
                        $contentItems = canvasHeaderLayoutOrder(
                            [...array_keys($areaElements['content']), ...array_keys($contentWidgets)], $pageAreas, 'content');
                        $contentFlow = canvasHeaderLayoutFlow($pageAreas, 'content');
                        ?>
                        <?php if ($contentItems && $contentFlow !== 'default'): ?>
                            <div class="d-flex gap-3 <?= $contentFlow === 'horizontal' ? 'flex-wrap align-items-start' : 'flex-column' ?>"
                                 data-canvas-content-flow="<?= hsc($contentFlow) ?>">
                        <?php endif ?>
                        <?php foreach ($contentItems as $key): ?>
                            <?php if (isset($contentWidgets[$key])): ?>
                                <?php $widget = $contentWidgets[$key]; ?>
                                <section class="mt-3 mw-100 d-print-none <?= hsc(canvasWidgetDeviceClasses($widget, 'content') . ' ' . $areaClasses('content')) ?>" data-canvas-widget-id="<?= hsc($widget['id']) ?>">
                                    <h3 class="h6"><?= hsc($widget['name']) ?></h3>
                                    <?php canvasRenderWidgetContent($widget) ?>
                                </section>
                            <?php else: ?>
                                <?php $renderAreaElements('content', $key) ?>
                            <?php endif ?>
                        <?php endforeach ?>
                        <?php if ($contentItems && $contentFlow !== 'default'): ?></div><?php endif ?>
                    <?php endif ?>
                </main>
                </div>
            </div>
            <?php if ($footerHasContent): ?>
            <footer id="dokuwiki__footer" class="border-top d-print-none <?= hsc($footerVisibility) ?>" data-canvas-layout-color="footer"
                    style="<?= hsc($layoutSpacing('footer', ['padding_x', 'padding_y', 'margin_x', 'margin_y'])) ?>">
                <div class="container canvas-footer-row">
                    <?php if ($footerColumnSettings): ?>
                    <div class="canvas-footer-columns<?= $managedFooter ? ' canvas-footer-columns-managed' : '' ?>">
                        <?php foreach ($footerColumnSettings['columns'] as $number => $column): ?>
                            <?php
                            $visible = [false, false, false];
                            foreach ($column['items'] as [, , , $itemDevices]) {
                                foreach ($itemDevices as $index => $shown) $visible[$index] = $visible[$index] || $shown;
                            }
                            if (!in_array(true, $visible, true)) continue;
                            ?>
                            <div data-footer-column="<?= $number ?>" class="<?= hsc($deviceDisplayClasses($visible)) ?>">
                                <?php foreach ($column['items'] as [$type, $key, $value, $itemDevices]): ?>
                                    <div class="<?= hsc($deviceDisplayClasses($itemDevices)) ?>">
                                        <?php if ($type === 'notice'): ?>
                                            <?php $renderAreaElements('footer', $key) ?>
                                        <?php elseif ($type === 'info'): ?>
                                            <?= hsc($conf['title']) ?>
                                            <?php canvasRenderFooterInfo($value) ?>
                                        <?php elseif ($type === 'navigation'): ?>
                                            <div class="canvas-footer-navigation" <?= $footerCollapsible ? 'data-canvas-footer-disclosures' : '' ?>>
                                                <?php canvasRenderNavigationMenu($value, showHeading: (bool) tpl_getConf('footer_navigation_headings'),
                                                    showIcons: (bool) tpl_getConf('footer_navigation_icons')) ?>
                                            </div>
                                        <?php else: ?>
                                            <?php canvasRenderFooterWidgets([$value]) ?>
                                        <?php endif ?>
                                    </div>
                                <?php endforeach ?>
                            </div>
                        <?php endforeach ?>
                    </div>
                    <?php else: ?>
                    <?php $renderAreaElements('footer', 'logo') ?>
                    <?php if (isset($areaElements['footer']['copyright']) || isset($areaElements['footer']['tagline'])): ?>
                        <div class="canvas-footer-notices" data-footer-notices
                             <?php foreach (['mobile', 'tablet', 'desktop'] as $device): ?>
                                 <?php foreach (array_keys(CANVAS_FOOTER_NOTICE_OPTIONS) as $option): ?>
                                     data-notice-<?= hsc($option . '-' . $device) ?>="<?= hsc(canvasFooterNoticeSetting($option, $device)) ?>"
                                 <?php endforeach ?>
                             <?php endforeach ?>>
                            <?php foreach (explode('-', canvasFooterNoticeSetting('order', 'desktop')) as $key): ?>
                                <?php $renderAreaElements('footer', $key) ?>
                            <?php endforeach ?>
                        </div>
                    <?php endif ?>
                    <?php $footerRows = tpl_getConf('footer_rows') === 'single' ? 'single' : 'stacked'; ?>
                    <div class="canvas-footer-areas" data-footer-rows="<?= hsc($footerRows) ?>" data-footer-areas
                         data-footer-base-rows="<?= hsc($footerRows) ?>" data-footer-base-order="<?= hsc(implode('-', canvasFooterAreaOrder())) ?>"
                         <?php foreach ($footerAreaSettings as $device => $areas): ?>
                             data-footer-<?= hsc($device) ?>="<?= hsc(json_encode($areas, JSON_THROW_ON_ERROR)) ?>"
                         <?php endforeach ?>>
                        <?php foreach (canvasFooterAreaOrder() as $footerArea): ?>
                            <?php if ($footerArea === 'info' && $showFooterInfo): ?>
                                <div data-footer-area="info">
                                    <?= hsc($conf['title']) ?>
                                    <?php canvasRenderFooterInfo($footerInfoEntries) ?>
                                </div>
                            <?php elseif ($footerArea === 'navigation' && $footerMenus): ?>
                                <div class="canvas-footer-navigation <?= hsc($footerMenuAreaVisibility) ?>" data-footer-area="navigation"
                                     style="<?= hsc(canvasFooterNavigationLayoutStyle()) ?>"
                                     <?= $footerCollapsible ? 'data-canvas-footer-disclosures' : '' ?>>
                                    <?php foreach ($footerMenus as $footerMenu): ?>
                                        <?php canvasRenderNavigationMenu(
                                            $footerMenu,
                                            showHeading: (bool) tpl_getConf('footer_navigation_headings'),
                                            showIcons: (bool) tpl_getConf('footer_navigation_icons')
                                        ) ?>
                                    <?php endforeach ?>
                                </div>
                            <?php elseif ($footerArea === 'widgets' && $footerWidgets): ?>
                                <div class="canvas-footer-widgets" data-footer-area="widgets" data-widget-layout="<?= hsc(canvasFooterWidgetLayout()) ?>">
                                    <?php canvasRenderFooterWidgets($footerWidgets) ?>
                                </div>
                            <?php endif ?>
                        <?php endforeach ?>
                    </div>
                    <?php endif ?>
                </div>
            </footer>
            <?php elseif ($footerFrame): ?>
                <p id="canvas-footer-frame-empty" class="container py-3"><?= hsc(tpl_getLang('footer_frame_empty')) ?></p>
            <?php endif ?>
        </div>
    </div>
    <?php if ($profilePreviewTheme === null && $ACT === 'show' && $INFO['exists']): ?>
        <dialog class="canvas-gallery-dialog d-print-none" aria-label="<?= hsc(tpl_getLang('gallery_dialog_label')) ?>"
                data-canvas-gallery-dialog>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <button type="button" class="btn btn-secondary" data-gallery-close autofocus><?= hsc(tpl_getLang('gallery_dialog_close')) ?></button>
                <button type="button" class="btn btn-outline-secondary" data-gallery-previous hidden><?= hsc(tpl_getLang('gallery_dialog_previous')) ?></button>
                <button type="button" class="btn btn-outline-secondary" data-gallery-next hidden><?= hsc(tpl_getLang('gallery_dialog_next')) ?></button>
            </div>
            <figure class="mb-0">
                <img data-gallery-original alt="">
                <figcaption class="canvas-image-caption" data-gallery-caption></figcaption>
            </figure>
            <p class="mb-0 visually-hidden" role="status" data-gallery-status
               data-position="<?= hsc(tpl_getLang('gallery_dialog_position')) ?>"
               data-message="<?= hsc(tpl_getLang('gallery_dialog_error')) ?>"></p>
        </dialog>
    <?php endif ?>
    <?php if ($profilePreviewTheme === null) tpl_indexerWebBug() ?>
</body>
</html>
