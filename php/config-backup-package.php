<?php

/**
 * Ermittelt die in einer Sicherung verwendeten Logos und Schriften und erzeugt das ZIP-Paket.
 */


require_once __DIR__ . '/design-profile-package.php';
require_once __DIR__ . '/config-restore.php';

function canvasBackupResourceReferences(array $record): array
{
    $groups = array_values($record['settings']);
    $registry = $record['design_registry'] ?? ['profiles' => [], 'templates' => []];
    foreach ([...$registry['profiles'], ...$registry['templates']] as $entry) $groups[] = $entry['settings'];
    $logos = [];
    $fonts = [];
    foreach ($groups as $values) {
        $logo = $values['design_logo'] ?? '';
        if (is_string($logo) && preg_match('/^logo_[a-f0-9]{64}$/D', $logo)) $logos[$logo] = true;
        $fonts += canvasDesignProfileFontDependencies($values);
    }
    return ['logos' => array_keys($logos), 'fonts' => array_keys($fonts)];
}

function canvasExportBackupPackage(string $id, bool $includeLogos, bool $includeFonts, bool $confirmed, string $notices): string
{
    $notices = trim($notices);
    if (!$confirmed || (!$includeLogos && !$includeFonts) || utf8_strlen($notices) > 16000) {
        throw new InvalidArgumentException('Resource selection and license confirmation required');
    }
    $json = canvasBackupRead($id);
    if ($json === null) throw new InvalidArgumentException('Backup unavailable');
    $references = canvasBackupResourceReferences(canvasRestoreRecord($json));
    $logoIds = $includeLogos ? $references['logos'] : [];
    $fontIds = $includeFonts ? $references['fonts'] : [];
    return canvasBuildResourceZip('backup.json', $json, $notices, static function (ZipArchive $zip) use ($logoIds, $fontIds): array {
        $total = 0;
        $logos = canvasPackageStoredLogos($zip, $logoIds, $total, true);
        [$fonts, $skippedFonts] = canvasPackageFonts($zip, $fontIds, $total);
        if (!$logos && !$fonts) throw new InvalidArgumentException('No exportable backup resources found');
        return [
            'format_version' => 1,
            'kind' => 'template_backup_resources',
            'logos' => (object) $logos,
            'fonts' => (object) $fonts,
            'omitted_logo_references' => array_values(array_diff($logoIds, array_keys($logos))),
            'omitted_font_references' => $skippedFonts,
        ];
    });
}
