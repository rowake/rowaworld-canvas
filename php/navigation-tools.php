<?php
/**
 * Rendert die verfügbaren DokuWiki-Werkzeuge mit den gewählten Beschriftungen und Symbolen.
 */
?>
<?php if (!defined('DOKU_INC')) exit; ?>
<?php foreach ($toolGroups as $key => $items): ?>
    <details class="rowaworld-canvas-sidebar-details border-top py-2"
             data-tool-group="<?= hsc($key) ?>" <?= $preview ? 'open' : '' ?>>
        <summary class="fw-semibold"><?= hsc($toolGroupLabels[$key] ?? $lang[$key]) ?></summary>
        <ul class="list-unstyled mb-0 ps-3">
            <?php foreach ($items as $item): ?>
                <li class="py-1" data-tool-type="<?= hsc($item->getType()) ?>">
                    <?php
                    $toolType = strtolower($item->getType());
                    $iconFile = $toolIconFiles[strtolower($toolIcons[$toolType] ?? '')] ?? null;
                    $toolIcon = $iconFile === null ? false : inlineSVG(DOKU_INC . 'lib/images/menu/' . $iconFile);
                    if ($showToolIcons && !$toolIcon) $toolIcon = inlineSVG($item->getSvg());
                    $customLabel = $toolLabels[$toolType] ?? null;
                    $iconOnly = $toolIcon && $toolDisplay === 'icon';
                    ?>
                    <?php if ($preview || $item instanceof CanvasPrintTool): ?>
                        <?php if (!$preview): ?>
                            <button type="button" class="btn btn-link p-0 text-start" data-canvas-print-page hidden
                                    title="<?= hsc($customLabel ?? $item->getLabel()) ?>"
                                    <?php if ($iconOnly): ?>data-canvas-tooltip="<?= hsc($customLabel ?? $item->getLabel()) ?>"<?php endif ?>>
                        <?php endif ?>
                        <span class="d-inline-flex align-items-center gap-2">
                            <?php if ($toolIcon): ?>
                                <span class="canvas-tool-icon" aria-hidden="true"><?= $toolIcon ?></span>
                            <?php endif ?>
                            <span<?= $toolIcon && $toolDisplay === 'icon' ? ' class="visually-hidden"' : '' ?>><?= hsc($customLabel ?? $item->getLabel()) ?></span>
                        </span>
                        <?php if (!$preview): ?>
                            </button>
                        <?php endif ?>
                    <?php elseif ($toolIcon || $customLabel !== null): ?>
                        <?php
                        $toolAttributes = $item->getLinkAttributes($toolIcon ? 'd-inline-flex align-items-center gap-2 ' : false);
                        if ($iconOnly) {
                            if ($customLabel !== null) {
                                $toolAttributes['title'] = $customLabel . (isset($toolAttributes['accesskey'])
                                    ? ' [' . $toolAttributes['accesskey'] . ']' : '');
                            }
                            $toolAttributes['data-canvas-tooltip'] = $toolAttributes['title'];
                        }
                        ?>
                        <a <?= buildAttributes($toolAttributes) ?>>
                            <?php if ($toolIcon): ?>
                                <span class="canvas-tool-icon" aria-hidden="true"><?= $toolIcon ?></span>
                            <?php endif ?>
                            <span<?= $toolIcon && $toolDisplay === 'icon' ? ' class="visually-hidden"' : '' ?>><?= hsc($customLabel ?? $item->getLabel()) ?></span>
                        </a>
                    <?php else: ?>
                        <?= $item->asHtmlLink(false, false) ?>
                    <?php endif ?>
                </li>
            <?php endforeach ?>
        </ul>
    </details>
<?php endforeach ?>
