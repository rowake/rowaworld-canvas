<?php

/**
 * Bereitet Einstellungen für die Vorschau eines Designprofils auf.
 */


require_once __DIR__ . '/design-profiles.php';
require_once __DIR__ . '/layout-breakpoints.php';

function canvasProfilePreviewWidth(string $device, array $settings = []): int
{
    $breakpoints = canvasValidateBreakpoints(
        $settings['layout_breakpoint_tablet'] ?? tpl_getConf('layout_breakpoint_tablet'),
        $settings['layout_breakpoint_desktop'] ?? tpl_getConf('layout_breakpoint_desktop')
    ) ?? CANVAS_DEFAULT_BREAKPOINTS;

    return match ($device) {
        'mobile' => min(390, $breakpoints['tablet'] - 1),
        'tablet' => max($breakpoints['tablet'], min(900, $breakpoints['desktop'] - 1)),
        'desktop' => max(1200, $breakpoints['desktop']),
    };
}

function canvasProfilePreviewTheme(string $target, string $theme): string
{
    global $ACT, $conf, $INPUT;
    header('Cache-Control: private, no-store');
    header("Content-Security-Policy: frame-ancestors 'self'; form-action 'none'");
    if ($ACT !== 'show' || $INPUT->server->str('REQUEST_METHOD') !== 'GET' || !auth_isadmin()) {
        http_status(403);
        exit;
    }
    if (!in_array($theme, ['light', 'dark'], true)) {
        http_status(400);
        exit;
    }
    if ($target !== 'current') {
        try {
            $profile = canvasReadProfileRegistry()['profiles'][$target] ?? null;
        } catch (RuntimeException | JsonException $exception) {
            http_status(500);
            exit;
        }
        if ($profile === null) {
            http_status(404);
            exit;
        }
        tpl_getConf('layout_max_width');
        $values = canvasSelectDesignProfileSettings($profile['settings'], CANVAS_DESIGN_PROFILE_SECTIONS);
        $conf['tpl']['rowaworld_canvas'] = array_replace($conf['tpl']['rowaworld_canvas'], $values);
    }
    return $theme;
}

function canvasProfilePreviewContent(): void
{
    ?>
    <article class="py-3">
        <h1 id="canvas-preview-heading"><?= hsc(tpl_getLang('profile_preview_heading')) ?></h1>
        <p><?= hsc(tpl_getLang('profile_preview_description')) ?></p>
        <h2 id="canvas-preview-components"><?= hsc(tpl_getLang('profile_preview_components')) ?></h2>
        <p><a href="#"><?= hsc(tpl_getLang('profile_preview_link')) ?></a></p>
        <div class="alert alert-info"><?= hsc(tpl_getLang('profile_preview_notice')) ?></div>
        <button type="button" class="btn btn-primary"><?= hsc(tpl_getLang('profile_preview_button')) ?></button>
    </article>
    <?php
}
