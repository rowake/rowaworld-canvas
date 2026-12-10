<?php

/**
 * Erstellt aus den Standardwerten einen Datensatz für die Rücksetzvorschau.
 */


require_once __DIR__ . '/config-restore.php';

function canvasFactoryResetRecord(): string
{
    $conf = [];
    require __DIR__ . '/../conf/default.php';
    $defaults = array_filter($conf, static fn (mixed $value): bool => is_string($value) || is_int($value) || is_bool($value));
    $groups = [];
    foreach (canvasBackupKeys() as $section => $keys) {
        $groups[$section] = array_intersect_key($defaults, array_fill_keys($keys, true));
    }
    return json_encode([
        'format_version' => 1,
        'template' => 'rowaworld_canvas',
        'template_version' => canvasBackupTemplateVersion(),
        'name' => 'Factory settings',
        'settings' => $groups,
    ], JSON_THROW_ON_ERROR);
}
