<?php

/**
 * Ermittelt Einstellungen und Darstellung für Seitenpfad und zuletzt besuchte Seiten.
 */

$breadcrumbLinkAttributes = static function (string $page, string $label) use ($start, $breadcrumbHomeDisplay): string {
    if ($page !== $start || $breadcrumbHomeDisplay !== 'icon') return '';

    $name = sprintf(tpl_getLang('breadcrumb_home_link'), $label);
    return buildAttributes(['aria-label' => $name, 'data-canvas-tooltip' => $name, 'title' => $name]);
};
?>
<div id="canvas-breadcrumbs" class="<?= $breadcrumbVisibility ?><?= $breadcrumbCompact ? ' canvas-breadcrumbs-compact' : '' ?><?= $breadcrumbSticky ? '' : ' py-2 border-bottom' ?>"
     <?= $breadcrumbSticky ? '' : 'data-canvas-layout-color="navigation"' ?> data-separator="<?= $breadcrumbSeparator ?>">
    <?php if ($showBreadcrumbPath): ?>
        <nav id="canvas-breadcrumb-path" aria-label="<?= hsc($lang['youarehere']) ?>">
            <ol class="breadcrumb mb-0">
                <?php foreach ($breadcrumbs as [$page, $label]): ?>
                    <li class="breadcrumb-item">
                        <?php if (page_exists($page) && auth_quickaclcheck($page) >= AUTH_READ): ?>
                            <?php if ($page === $start && $breadcrumbHomeHasIcon): ?>
                                <?php tpl_link(wl($page), $breadcrumbLabel($page, hsc($label)), $breadcrumbLinkAttributes($page, $label)) ?>
                            <?php else: ?>
                                <?php tpl_pagelink(':' . $page, $label) ?>
                            <?php endif ?>
                        <?php else: ?>
                            <?= $breadcrumbLabel($page, hsc($label)) ?>
                        <?php endif ?>
                    </li>
                <?php endforeach ?>
                <?php if ($showCurrentBreadcrumb): ?>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="visually-hidden"><?= hsc(tpl_getLang('breadcrumb_current_page')) ?> </span><?= $breadcrumbLabel($ACT === 'show' ? $ID : '', tpl_pagetitle(null, true)) ?>
                    </li>
                <?php endif ?>
            </ol>
        </nav>
    <?php endif ?>
    <?php if ($breadcrumbHistory): ?>
        <nav id="canvas-breadcrumb-history" class="<?= $showBreadcrumbPath ? 'mt-1' : '' ?>" aria-label="<?= hsc($lang['breadcrumb']) ?>">
            <ol class="breadcrumb mb-0">
                <?php foreach ($breadcrumbHistory as $page => $label): ?>
                    <li class="breadcrumb-item">
                        <?php if ((string) $page === $ID): ?>
                            <span aria-current="page">
                                <span class="visually-hidden"><?= hsc(tpl_getLang('breadcrumb_current_page')) ?> </span><?= $breadcrumbLabel((string) $page, hsc($label)) ?>
                            </span>
                        <?php else: ?>
                            <?php tpl_link(wl($page), $breadcrumbLabel((string) $page, hsc($label)),
                                $breadcrumbLinkAttributes((string) $page, $label)) ?>
                        <?php endif ?>
                    </li>
                <?php endforeach ?>
            </ol>
        </nav>
    <?php endif ?>
</div>
