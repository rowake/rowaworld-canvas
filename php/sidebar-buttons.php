<?php
/**
 * Rendert Bedienelemente zum Öffnen und Schließen der Seitenleiste.
 */
?>
<button class="btn btn-sm btn-outline-secondary" type="button" data-canvas-sidebar-button hidden
        data-bs-toggle="offcanvas" data-bs-target="#rowaworld-canvas-sidebar"
        <?php if ($sidebarToggleTooltip): ?>data-canvas-tooltip="<?= $sidebarToggleText ?>" title="<?= $sidebarToggleText ?>"<?php endif ?>
        aria-controls="rowaworld-canvas-sidebar" aria-haspopup="dialog" aria-expanded="false">
    <?= $sidebarToggleLabel ?>
</button>
<?php if (tpl_getConf('sidebar_allow_toggle')): ?>
    <button id="rowaworld-canvas-sidebar-toggle" class="btn btn-sm btn-outline-secondary" data-canvas-sidebar-button hidden
            <?php if ($sidebarToggleTooltip): ?>data-canvas-tooltip="<?= $sidebarToggleText ?>" title="<?= $sidebarToggleText ?>"<?php endif ?>
            type="button" aria-controls="rowaworld-canvas-sidebar" aria-expanded="true">
        <?= $sidebarToggleLabel ?>
    </button>
<?php endif ?>
