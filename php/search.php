<?php

/**
 * Bereitet das Suchfeld, das Suchsymbol und die Einstellungen für Live-Vorschläge vor.
 */


if (!defined('DOKU_INC')) {
    exit;
}

?>
<div class="mw-100 <?= $searchVisibility ?>">
    <?php if ($searchIcon): ?>
        <details class="canvas-search-disclosure"<?= $ACT === 'search' ? ' open' : '' ?>>
            <summary class="btn btn-sm btn-outline-secondary" title="<?= hsc($lang['btn_search']) ?>"
                     data-canvas-tooltip="<?= hsc($lang['btn_search']) ?>">
                <?= canvasUiIcon('search') ?>
                <span class="visually-hidden"><?= hsc($lang['btn_search']) ?></span>
            </summary>
    <?php endif ?>
    <div class="canvas-search">
        <label class="visually-hidden" for="qsearch__in"><?= hsc($lang['btn_search']) ?></label>
        <?php tpl_searchform(false, false) ?>
        <?php if ($showSearchSuggestions): ?>
            <div class="visually-hidden" role="status" data-canvas-search-status
                 data-available-message="<?= hsc(tpl_getLang('search_suggestions_available')) ?>"></div>
            <div id="canvas-search-results" hidden
                 data-endpoint="<?= hsc(DOKU_BASE . 'lib/exe/ajax.php') ?>"
                 data-min="<?= $searchMinChars ?>" data-max="<?= $searchMaxSuggestions ?>"></div>
        <?php endif ?>
    </div>
    <?php if ($searchIcon): ?>
        </details>
    <?php endif ?>
</div>
