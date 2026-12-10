<?php

/**
 * Verarbeitet die Einstellungen und Ausgabe der Seitenleistenmodule.
 */


if (!defined('DOKU_INC')) {
    exit;
}

require_once __DIR__ . '/sidebar-module-order.php';
$moduleDividerKeys = canvasSidebarModuleKeys((string) tpl_getConf('sidebar_module_dividers'));
$assignedSpacing = canvasSidebarAssignedValues((string) tpl_getConf('sidebar_assigned_module_spacing'), 'spacing') ?? [];
$assignedTitles = canvasSidebarAssignedValues((string) tpl_getConf('sidebar_assigned_module_title'), 'title') ?? [];
$assignedIcons = canvasSidebarAssignedValues((string) tpl_getConf('sidebar_assigned_module_icon'), 'icon') ?? [];
$assignedCollapsible = canvasSidebarAssignedValues((string) tpl_getConf('sidebar_assigned_module_collapsible'), 'collapsible') ?? [];
foreach (canvasSidebarModuleOrder((string) tpl_getConf('sidebar_module_order'), array_keys($sidebarMenus + $sidebarWidgets)) as $module):
    $moduleSpacing = ($assignedSpacing[$module] ?? '0') === '0' ? '' : ' pt-' . $assignedSpacing[$module];
    $assignedTitle = trim($assignedTitles[$module] ?? '');
    $assignedIcon = $assignedIcons[$module] ?? '';
    $assignedCanCollapse = ($assignedCollapsible[$module] ?? '0') === '1';
    if (isset($sidebarWidgets[$module])):
        $widget = $sidebarWidgets[$module];
        $deviceClasses = ' ' . canvasWidgetDeviceClasses($widget, 'sidebar');
?>
        <section class="rowaworld-canvas-sidebar-details mt-3<?= hsc($moduleSpacing . $deviceClasses) ?>" data-canvas-widget-id="<?= hsc($widget['id']) ?>">
            <?php if (in_array($module, $moduleDividerKeys, true)): ?><hr class="my-2"><?php endif ?>
            <?php if ($assignedCanCollapse): ?><details data-sidebar-module-content open><?php endif ?>
            <?php $headingTag = $assignedCanCollapse ? 'summary' : 'h3'; ?>
            <<?= $headingTag ?> class="<?= $assignedCanCollapse ? 'fw-semibold' : 'h6' ?>"<?= $assignedTitle === '' ? '' : ' data-widget-sidebar-title' ?>>
                <?php if ($assignedIcon !== ''): ?>
                    <img src="<?= hsc(canvasNavigationIconUrl($assignedIcon)) ?>" width="16" height="16" class="me-2" alt="">
                <?php endif ?>
                <span data-widget-sidebar-label><?= hsc($assignedTitle === '' ? $widget['name'] : $assignedTitle) ?></span>
            </<?= $headingTag ?>>
            <?php canvasRenderWidgetContent($widget) ?>
            <?php if ($assignedCanCollapse): ?></details><?php endif ?>
        </section>
        <?php continue ?>
    <?php endif;
    if (isset($sidebarMenus[$module])):
        $navigationMenu = $sidebarMenus[$module];
        if ($assignedTitle !== '') $navigationMenu['title'] = $assignedTitle;
        canvasRenderNavigationMenu($navigationMenu, 'rowaworld-canvas-sidebar-details' . $moduleSpacing,
            showDivider: in_array($module, $moduleDividerKeys, true), headingIcon: $assignedIcon,
            collapsible: $assignedCanCollapse);
        continue;
    endif;

    $moduleTitle = trim((string) tpl_getConf('sidebar_module_title_' . $module));
    $iconFile = CANVAS_SIDEBAR_MODULE_ICONS[(string) tpl_getConf('sidebar_module_icon_' . $module)] ?? '';
    if ($module === 'sitemap' && $iconFile === '') {
        $iconFile = CANVAS_SIDEBAR_MODULE_ICONS['tree'];
    }
    $icon = $iconFile === '' ? '' : '<img src="' . hsc(DOKU_BASE . 'lib/images/menu/' . $iconFile)
        . '" width="16" height="16" alt=""' . ($module === 'sitemap' ? '' : ' class="me-2"') . '>';
    $spacing = (string) tpl_getConf('sidebar_module_spacing_' . $module);
    $moduleHeading = in_array($spacing, ['1', '2', '3', '4'], true)
        ? '<div class="pt-' . $spacing . ' rowaworld-canvas-sidebar-details" aria-hidden="true"></div>' : '';
    if (in_array($module, $moduleDividerKeys, true)) {
        $moduleHeading .= '<hr class="my-2 rowaworld-canvas-sidebar-details">';
    }
    $collapsible = $module !== 'sitemap' && (string) tpl_getConf('sidebar_module_collapsible_' . $module) === '1';
    if ($collapsible) {
        $summary = $moduleTitle !== '' ? $moduleTitle : tpl_getLang('sidebar_module_' . $module . '_summary');
        $moduleHeading .= '<details class="rowaworld-canvas-sidebar-details" data-sidebar-module-content open>'
            . '<summary class="fw-semibold">' . $icon . hsc($summary) . '</summary>';
    } elseif ($moduleTitle !== '' || ($module !== 'sitemap' && $icon !== '')) {
        $heading = $moduleTitle !== '' ? $moduleTitle : tpl_getLang('sidebar_module_' . $module . '_summary');
        $moduleHeading .= '<h3 class="h6 rowaworld-canvas-sidebar-details">'
            . ($module === 'sitemap' ? '' : $icon) . hsc($heading) . '</h3>';
    }
    $shown = match ($module) {
        'toc' => $tocInSidebar && $pageToc !== '',
        'sitemap' => $showSidebarSitemap,
        'wiki_page' => (bool) $sidebarPage,
        'tools' => $showSidebarTools && $toolGroups,
    };
    if (!$shown) continue;
    $display = $module === 'toc' ? $tocDisplay['sidebar'] : $sidebarModuleDisplay[$module];
?>
    <?php if ($display !== ''): ?><div class="<?= hsc($display) ?>"><?php endif ?>
    <?php if ($module === 'toc'): ?>
        <div id="canvas-sidebar-toc" class="rowaworld-canvas-sidebar-details">
            <?= $moduleHeading ?>
            <div class="mb-2"><?= $renderToc('sidebar') ?></div>
            <?php if ($collapsible): ?></details><?php endif ?>
        </div>
    <?php elseif ($module === 'sitemap'): ?>
        <?= $moduleHeading ?>
        <a class="btn btn-sm d-flex align-items-center gap-2 canvas-sidebar-sitemap-link"
           href="<?= hsc(wl($ID, ['do' => 'index'], false, '&')) ?>"
           title="<?= hsc($lang['btn_index']) ?>" aria-label="<?= hsc($lang['btn_index']) ?>">
            <?= $icon ?>
            <span class="rowaworld-canvas-sidebar-label"><?= hsc($lang['btn_index']) ?></span>
        </a>
    <?php elseif ($module === 'wiki_page'): ?>
        <div class="rowaworld-canvas-sidebar-details mt-3">
            <?= $moduleHeading ?>
            <?php tpl_include_page($sidebarPage) ?>
            <?php if ($collapsible): ?></details><?php endif ?>
        </div>
    <?php elseif ($module === 'tools'): ?>
        <div id="canvas-tool-groups" class="<?= $toolVisibility ?>">
            <?= $moduleHeading ?>
            <?php canvasRenderNavigationTools($navigationTools) ?>
            <?php if ($collapsible): ?></details><?php endif ?>
        </div>
    <?php endif ?>
    <?php if ($display !== ''): ?></div><?php endif ?>
<?php endforeach ?>
