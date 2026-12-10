<?php
/**
 * Bereitet Wiki-Fehleransichten mit Links zurück zur Navigation vor.
 */
?>
<?php if (!defined('DOKU_INC')) exit; ?>
<section class="card mt-3 mb-4" aria-label="<?= hsc(tpl_getLang('wiki_error_title_' . $wikiErrorStatus)) ?>">
    <div class="card-body">
        <?php if ($wikiErrorStatus === 403): ?>
            <p class="fw-semibold">HTTP 403</p>
            <?php tpl_content(false) ?>
        <?php else: ?>
            <h1 class="h3">404 · <?= hsc(tpl_getLang('wiki_error_title_404')) ?></h1>
            <p><?= hsc(tpl_getLang('wiki_error_missing_page')) ?></p>
            <?php if ($create): ?>
                <?= $create->asHtmlLink('btn btn-outline-primary mb-3 ', false) ?>
            <?php endif ?>
        <?php endif ?>
        <nav class="d-flex flex-wrap gap-2 mt-3" aria-label="<?= hsc(tpl_getLang('wiki_error_navigation')) ?>">
            <a class="btn btn-primary" href="<?= hsc(wl($start, '', false, '&')) ?>">
                <?= hsc(tpl_getLang('wiki_error_home')) ?>
            </a>
            <button type="button" class="btn btn-outline-secondary" data-canvas-error-back hidden>
                <?= hsc(tpl_getLang('wiki_error_back')) ?>
            </button>
        </nav>
    </div>
</section>
<script src="<?= hsc(tpl_basedir()) ?>errors/back.js" defer></script>
