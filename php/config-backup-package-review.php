<?php

/**
 * Prüft ZIP-Sicherungen, ihre Dateiliste und die referenzierten Ressourcen.
 */


require_once __DIR__ . '/config-backup-import.php';
require_once __DIR__ . '/config-backup-package.php';
require_once __DIR__ . '/design-profile-package-review.php';

function canvasReviewBackupPackage(string $path): array
{
    if (!class_exists(ZipArchive::class)) throw new RuntimeException('ZIP unavailable');
    $size = filesize($path);
    if ($size === false || $size > CANVAS_PACKAGE_RESOURCE_LIMIT + 2 * CANVAS_BACKUP_IMPORT_LIMIT) {
        throw new InvalidArgumentException('Oversized ZIP package');
    }

    $zip = new ZipArchive();
    if ($zip->open($path, ZipArchive::RDONLY | ZipArchive::CHECKCONS) !== true) {
        throw new InvalidArgumentException('Unreadable ZIP package');
    }
    try {
        $entries = canvasPackageIndex($zip);
        $manifest = json_decode(canvasPackageReadText($zip, $entries, 'resources.json', CANVAS_PACKAGE_MANIFEST_LIMIT), true, 32, JSON_THROW_ON_ERROR);
        if (!is_array($manifest) || ($manifest['format_version'] ?? null) !== 1
            || ($manifest['kind'] ?? null) !== 'template_backup_resources') {
            throw new UnexpectedValueException('Incompatible resource manifest');
        }
        $backup = canvasImportBackupRecord(canvasPackageReadText($zip, $entries, 'backup.json', CANVAS_BACKUP_IMPORT_LIMIT));
        $notices = isset($entries['LICENSES.txt']) ? canvasPackageReadText($zip, $entries, 'LICENSES.txt', CANVAS_PACKAGE_NOTICES_LIMIT) : '';
        $references = canvasBackupResourceReferences($backup);
        $logos = $manifest['logos'] ?? null;
        $fonts = $manifest['fonts'] ?? null;
        if (!is_array($logos) || !is_array($fonts) || (!$logos && !$fonts)) {
            throw new InvalidArgumentException('Invalid backup resources');
        }
        $total = 0;
        canvasPackageVerifyStoredResources($zip, $entries, $logos, $fonts,
            array_fill_keys($references['logos'], true), array_fill_keys($references['fonts'], true), $total);
        canvasValidateBackupOmissions($manifest['omitted_logo_references'] ?? null, $references['logos'], $logos);
        canvasValidateBackupOmissions($manifest['omitted_font_references'] ?? null, $references['fonts'], $fonts);
        if ($entries) throw new InvalidArgumentException('Unlisted ZIP entries');

        return [
            'backup' => $backup,
            'logos' => $logos,
            'fonts' => $fonts,
            'notices' => $notices,
            'external_logos' => array_values(array_diff($references['logos'], array_keys($logos))),
            'external_fonts' => array_values(array_diff($references['fonts'], array_keys($fonts))),
        ];
    } finally {
        $zip->close();
    }
}

function canvasValidateBackupOmissions(mixed $omitted, array $references, array $included): void
{
    if (!is_array($omitted) || !array_is_list($omitted)) {
        throw new InvalidArgumentException('Invalid omitted references');
    }
    $remaining = array_fill_keys(array_diff($references, array_keys($included)), true);
    foreach ($omitted as $id) {
        if (!is_string($id) || !isset($remaining[$id])) {
            throw new InvalidArgumentException('Invalid omitted reference');
        }
        unset($remaining[$id]);
    }
}
