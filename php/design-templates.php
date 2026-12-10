<?php

/**
 * Verarbeitet wiederverwendbare Vorlagen für Designprofile.
 */


require_once __DIR__ . '/design-profile-scope.php';

function canvasBundledDesignTemplates(): array
{
    $conf = [];
    require __DIR__ . '/../conf/default.php';
    $standard = canvasSelectDesignProfileSettings($conf, CANVAS_DESIGN_PROFILE_SECTIONS);
    return [
        'standard' => $standard,
        'compact' => array_replace($standard, [
            'layout_max_width' => 1200,
            'content_max_width' => 960,
        ]),
    ];
}
