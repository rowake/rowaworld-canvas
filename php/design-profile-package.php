<?php

/**
 * Erstellt ZIP-Pakete für Designprofile und verpackt die gewählten Ressourcen.
 */


require_once __DIR__ . '/design-profile-exchange.php';
require_once __DIR__ . '/font-face.php';
require_once __DIR__ . '/wiki-logo.php';

const CANVAS_PACKAGE_FILE_LIMIT = 32 * 1024 * 1024;
const CANVAS_PACKAGE_RESOURCE_LIMIT = 64 * 1024 * 1024;

function canvasPackageAddResource(ZipArchive $zip, string $entry, string $path, int &$total): array
{
    if (is_link($path) || !is_file($path) || !is_readable($path)) {
        throw new RuntimeException('Resource unavailable');
    }
    $bytes = file_get_contents($path, false, null, 0, CANVAS_PACKAGE_FILE_LIMIT + 1);
    if ($bytes === false || $bytes === '' || strlen($bytes) > CANVAS_PACKAGE_FILE_LIMIT
        || $total + strlen($bytes) > CANVAS_PACKAGE_RESOURCE_LIMIT) {
        throw new RuntimeException('Resource size exceeds package limits');
    }
    if (!$zip->addFromString($entry, $bytes)) throw new RuntimeException('Resource could not be archived');
    $total += strlen($bytes);
    return ['path' => $entry, 'sha256' => hash('sha256', $bytes)];
}

function canvasPackageLogo(ZipArchive $zip, string $license, int &$total, string &$notices): array
{
    if ($license === '') throw new InvalidArgumentException('Wiki logo license required');
    $id = (string) tpl_getConf('design_logo');
    if ($id !== '') {
        $record = canvasDesignLogoRecord($id);
        $bytes = $record !== null ? base64_decode($record['image'], true) : false;
        if ($bytes === false) throw new InvalidArgumentException('Profile logo unavailable');
        $entry = 'resources/logo/logo.' . $record['format'];
        if (!$zip->addFromString($entry, $bytes)) throw new RuntimeException('Logo could not be archived');
        $total += strlen($bytes);
        if ($notices === '') $notices = $record['notices'];
        return ['path' => $entry, 'sha256' => hash('sha256', $bytes), 'reference' => $id, 'license' => $license];
    }

    $reference = canvasWikiLogoReference();
    if ($reference === null) throw new InvalidArgumentException('Local logo unavailable');
    if (str_starts_with($reference, ':')) {
        if (auth_quickaclcheck(getNS($reference) . ':*') < AUTH_READ) {
            throw new InvalidArgumentException('Local logo unavailable');
        }
        $path = mediaFN($reference);
    } else {
        $path = tpl_incdir('rowaworld_canvas') . $reference;
    }
    $entry = 'resources/logo/logo.' . pathinfo($reference, PATHINFO_EXTENSION);
    return canvasPackageAddResource($zip, $entry, $path, $total) + [
        'reference' => $reference,
        'license' => $license,
    ];
}

function canvasPackageStoredLogos(ZipArchive $zip, array $ids, int &$total, bool $skipMissing = false): array
{
    $logos = [];
    foreach ($ids as $id) {
        $record = canvasDesignLogoRecord($id);
        if ($record === null && $skipMissing) continue;
        $bytes = $record !== null ? base64_decode($record['image'], true) : false;
        if ($bytes === false || $total + strlen($bytes) > CANVAS_PACKAGE_RESOURCE_LIMIT) {
            throw new InvalidArgumentException('Profile logo unavailable or package too large');
        }
        $path = 'resources/logos/' . $id . '.' . $record['format'];
        if (!$zip->addFromString($path, $bytes)) throw new RuntimeException('Logo could not be archived');
        $total += strlen($bytes);
        $logos[$id] = [
            'path' => $path,
            'sha256' => hash('sha256', $bytes),
            'license' => $record['license'],
            'notices' => $record['notices'],
        ];
    }
    return $logos;
}

/** Apply the same local availability and license checks in the admin form and ZIP export. */
function canvasPackageFontRecord(string $id, bool $allowEmptyLicense = false): ?array
{
    $record = canvasFontRecord($id);
    if ($record === null || is_link(dirname($record['path'])) || is_link($record['path'])
        || (!$allowEmptyLicense && trim($record['license']) === '')) return null;
    return $record;
}

function canvasPackageFonts(ZipArchive $zip, array $ids, int &$total, bool $allowEmptyLicense = false): array
{
    $fonts = [];
    foreach ($ids as $id) {
        $record = canvasPackageFontRecord($id, $allowEmptyLicense);
        if ($record === null) continue;
        $cuts = [];
        foreach (canvasFontCuts($record) as $cut => $path) {
            $extension = pathinfo($path, PATHINFO_EXTENSION);
            $entry = 'resources/fonts/' . $id . '/' . $cut . '.' . $extension;
            $cuts[$cut] = canvasPackageAddResource($zip, $entry, $path, $total);
        }
        $fonts[$id] = ['name' => $record['name'], 'license' => $record['license'], 'cuts' => $cuts];
        if (canvasValidFontFace($record['face'] ?? null)) $fonts[$id]['face'] = $record['face'];
        foreach (['cut_faces', 'license_text'] as $key) {
            if (isset($record[$key])) $fonts[$id][$key] = $record[$key];
        }
    }
    return [$fonts, array_values(array_diff($ids, array_keys($fonts)))];
}

function canvasExportDesignProfilePackage(
    array $ids,
    bool $includeLogo,
    bool $includeFonts,
    bool $confirmed,
    string $logoLicense,
    string $notices
): string {
    $logoLicense = trim($logoLicense);
    $notices = trim($notices);
    if (!$confirmed || (!$includeLogo && !$includeFonts)
        || utf8_strlen($logoLicense) > 240 || utf8_strlen($notices) > 16000) {
        throw new InvalidArgumentException('Resource selection and license confirmation required');
    }
    $json = canvasExportDesignProfiles($ids);
    $profiles = json_decode($json, true, 32, JSON_THROW_ON_ERROR)['profiles'];
    $logoIds = $includeLogo ? array_unique(array_filter(array_map(
        static fn (array $profile): string => (string) ($profile['settings']['layout']['design_logo'] ?? ''),
        $profiles
    ))) : [];
    $fontIds = $includeFonts ? array_unique(array_merge(...array_column($profiles, 'font_references'))) : [];
    return canvasBuildResourceZip('profiles.json', $json, $notices,
        static function (ZipArchive $zip, string &$notices) use ($logoIds, $fontIds, $includeLogo, $logoLicense): array {
            $total = 0;
            $logos = canvasPackageStoredLogos($zip, $logoIds, $total);
            $logo = $includeLogo && !$logos ? canvasPackageLogo($zip, $logoLicense, $total, $notices) : null;
            [$fonts, $skipped] = canvasPackageFonts($zip, $fontIds, $total);
            if ($logo === null && !$logos && !$fonts) throw new InvalidArgumentException('No exportable resources found');
            $manifest = [
                'format_version' => $logos ? 2 : 1,
                'fonts' => (object) $fonts,
                'omitted_font_references' => $skipped,
            ];
            return $manifest + ($logos ? ['logos' => $logos] : ['logo' => $logo]);
        });
}

function canvasBuildResourceZip(string $document, string $json, string $notices, callable $collect): string
{
    if (!class_exists(ZipArchive::class)) throw new RuntimeException('ZIP unavailable');
    $path = tempnam(sys_get_temp_dir(), 'canvas-package-');
    if ($path === false) throw new RuntimeException('Could not stage ZIP');
    $zip = new ZipArchive();
    $ready = false;
    try {
        if ($zip->open($path, ZipArchive::OVERWRITE) !== true) throw new RuntimeException('Could not open ZIP');
        try {
            $manifest = json_encode($collect($zip, $notices), JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if (!$zip->addFromString($document, $json) || !$zip->addFromString('resources.json', $manifest . "\n")
                || ($notices !== '' && !$zip->addFromString('LICENSES.txt', $notices . "\n"))) {
                throw new RuntimeException('Could not write ZIP');
            }
        } finally {
            $closed = @$zip->close();
        }
        if (!$closed) throw new RuntimeException('Could not write ZIP');
        $ready = true;
        return $path;
    } finally {
        if (!$ready && is_file($path)) @unlink($path);
    }
}
