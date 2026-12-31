<?php

/**
 * Prüft Bestandteile und Ressourcen eines ZIP-Profilpakets vor der Übernahme.
 */


require_once __DIR__ . '/design-profile-package.php';

const CANVAS_PACKAGE_MANIFEST_LIMIT = 256 * 1024;
const CANVAS_PACKAGE_ENTRY_LIMIT = 2048;
const CANVAS_PACKAGE_NOTICES_LIMIT = 64 * 1024;

function canvasPackageIndex(ZipArchive $zip): array
{
    if ($zip->numFiles > CANVAS_PACKAGE_ENTRY_LIMIT) throw new InvalidArgumentException('Too many ZIP entries');
    $entries = [];
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $stat = $zip->statIndex($i);
        if ($stat === false || isset($entries[$stat['name']])
            || ($stat['encryption_method'] ?? ZipArchive::EM_NONE) !== ZipArchive::EM_NONE
            || !$zip->getExternalAttributesIndex($i, $system, $attributes)
            || ($system === ZipArchive::OPSYS_UNIX && !in_array(($attributes >> 16) & 0170000, [0, 0100000], true))) {
            throw new InvalidArgumentException('Unsupported ZIP entry');
        }
        $entries[$stat['name']] = $stat['size'];
    }
    return $entries;
}

function canvasPackageReadText(ZipArchive $zip, array &$entries, string $name, int $limit): string
{
    $size = $entries[$name] ?? 0;
    if ($size < 1 || $size > $limit) throw new InvalidArgumentException('Missing or oversized package document');
    $text = $zip->getFromName($name, $size);
    if ($text === false || strlen($text) !== $size || preg_match('//u', $text) !== 1) {
        throw new InvalidArgumentException('Unreadable package document');
    }
    unset($entries[$name]);
    return $text;
}

function canvasPackageVerifyResource(ZipArchive $zip, array &$entries, array $resource, string $path, int &$total): void
{
    $size = $entries[$path] ?? 0;
    if (($resource['path'] ?? null) !== $path || !is_string($resource['sha256'] ?? null)
        || !preg_match('/^[a-f0-9]{64}$/D', $resource['sha256'])
        || $size < 1 || $size > CANVAS_PACKAGE_FILE_LIMIT || $total + $size > CANVAS_PACKAGE_RESOURCE_LIMIT) {
        throw new InvalidArgumentException('Invalid package resource');
    }
    $stream = $zip->getStream($path);
    if ($stream === false) throw new InvalidArgumentException('Unreadable resource');
    try {
        $hash = hash_init('sha256');
        $read = hash_update_stream($hash, $stream, $size + 1);
        if ($read !== $size || !hash_equals($resource['sha256'], hash_final($hash))) {
            throw new InvalidArgumentException('Resource checksum mismatch');
        }
    } finally {
        fclose($stream);
    }
    unset($entries[$path]);
    $total += $size;
}

function canvasPackageReview(string $path): array
{
    if (!class_exists(ZipArchive::class)) throw new RuntimeException('ZIP unavailable');
    $size = filesize($path);
    if ($size === false || $size > CANVAS_PACKAGE_RESOURCE_LIMIT + 2 * CANVAS_PROFILE_IMPORT_LIMIT) {
        throw new InvalidArgumentException('Oversized ZIP package');
    }
    $zip = new ZipArchive();
    if ($zip->open($path, ZipArchive::RDONLY | ZipArchive::CHECKCONS) !== true) {
        throw new InvalidArgumentException('Unreadable ZIP package');
    }
    try {
        $entries = canvasPackageIndex($zip);
        $json = canvasPackageReadText($zip, $entries, 'profiles.json', CANVAS_PROFILE_IMPORT_LIMIT);
        $profiles = canvasImportDesignProfiles($json);
        $manifest = json_decode(canvasPackageReadText($zip, $entries, 'resources.json', CANVAS_PACKAGE_MANIFEST_LIMIT), true, 32, JSON_THROW_ON_ERROR);
        if (!is_array($manifest) || !in_array($manifest['format_version'] ?? null, [1, 2], true)) {
            throw new UnexpectedValueException('Incompatible resource manifest');
        }
        $notices = isset($entries['LICENSES.txt']) ? canvasPackageReadText($zip, $entries, 'LICENSES.txt', CANVAS_PACKAGE_NOTICES_LIMIT) : '';
        $resources = canvasPackageReviewResources($zip, $entries, $manifest, $profiles);
        return ['json' => $json, 'profiles' => $profiles, 'resources' => $resources + ['notices' => $notices]];
    } finally {
        $zip->close();
    }
}

function canvasPackageReviewResources(ZipArchive $zip, array $entries, array $manifest, array $profiles): array
{
    $logo = $manifest['logo'] ?? null;
    $logos = $manifest['logos'] ?? [];
    $fonts = $manifest['fonts'] ?? null;
    $omitted = $manifest['omitted_font_references'] ?? null;
    if (!is_array($fonts) || !is_array($omitted) || !array_is_list($omitted) || !is_array($logos)
        || ($manifest['format_version'] === 1 && ($logos || ($logo === null && !$fonts)))
        || ($manifest['format_version'] === 2 && ($logo !== null || !$logos))) {
        throw new InvalidArgumentException('Invalid resource manifest');
    }
    $total = 0;
    if ($logo !== null) {
        if (!is_array($logo) || !is_string($logo['reference'] ?? null) || !is_string($logo['path'] ?? null)
            || !canvasPackageValidLabel($logo['license'] ?? null, 240)) {
            throw new InvalidArgumentException('Invalid logo information');
        }
        $reference = $logo['reference'];
        $extension = in_array($reference, CANVAS_WIKI_LOGO_CANDIDATES, true) ? pathinfo($reference, PATHINFO_EXTENSION) : '';
        if (preg_match('/^logo_[a-f0-9]{64}$/D', $reference)) $extension = pathinfo($logo['path'], PATHINFO_EXTENSION);
        if (!in_array($extension, ['png', 'svg'], true)) throw new InvalidArgumentException('Invalid logo format');
        $name = 'resources/logo/logo.' . $extension;
        canvasPackageVerifyResource($zip, $entries, $logo, $name, $total);
    }
    $logoIds = array_fill_keys(array_filter(array_column(array_column($profiles, 'settings'), 'design_logo')), true);
    $references = [];
    foreach ($profiles as $profile) {
        $references += canvasDesignProfileFontDependencies($profile['settings']);
    }
    canvasPackageVerifyStoredResources($zip, $entries, $logos, $fonts, $logoIds, $references, $total);
    foreach ($omitted as $id) {
        if (!is_string($id) || !isset($references[$id]) || isset($fonts[$id])) {
            throw new InvalidArgumentException('Invalid omitted font reference');
        }
    }
    if ($entries) throw new InvalidArgumentException('Unlisted ZIP entries');
    return ['logo' => $logo, 'logos' => $logos, 'fonts' => $fonts, 'omitted' => $omitted];
}

function canvasPackageVerifyStoredResources(
    ZipArchive $zip,
    array &$entries,
    array $logos,
    array $fonts,
    array $logoIds,
    array $references,
    int &$total,
    bool $allowEmptyFontLicense = false
): void {
    foreach ($logos as $id => $resource) {
        if (!preg_match('/^logo_[a-f0-9]{64}$/D', (string) $id) || !isset($logoIds[$id])
            || !is_array($resource) || !is_string($resource['path'] ?? null)
            || !canvasPackageValidLabel($resource['license'] ?? null, 240) || !is_string($resource['notices'] ?? null)
            || utf8_strlen($resource['notices']) > 16000) {
            throw new InvalidArgumentException('Invalid profile logo information');
        }
        $extension = pathinfo($resource['path'], PATHINFO_EXTENSION);
        if (!in_array($extension, ['png', 'svg'], true)) throw new InvalidArgumentException('Invalid logo format');
        canvasPackageVerifyResource($zip, $entries, $resource, 'resources/logos/' . $id . '.' . $extension, $total);
    }

    foreach ($fonts as $id => $font) {
        if (!isset($references[$id]) || !is_array($font)
            || !canvasPackageValidLabel($font['name'] ?? null, 120)
            || (!canvasPackageValidLabel($font['license'] ?? null, 240)
                && !($allowEmptyFontLicense && ($font['license'] ?? null) === ''))
            || !is_array($font['cuts'] ?? null) || !isset($font['cuts']['400-normal'])
            || (array_key_exists('face', $font) && !canvasValidFontFace($font['face']))
            || (array_key_exists('license_text', $font)
                && (!is_string($font['license_text']) || strlen($font['license_text']) > 16384))
            || (array_key_exists('cut_faces', $font) && !is_array($font['cut_faces']))) {
            throw new InvalidArgumentException('Invalid font information');
        }
        foreach ($font['cut_faces'] ?? [] as $cut => $face) {
            if ($cut === '400-normal' || !isset($font['cuts'][$cut]) || !canvasValidFontFace($face)) {
                throw new InvalidArgumentException('Invalid font face information');
            }
        }
        foreach ($font['cuts'] as $cut => $resource) {
            if (!preg_match('/^[1-9]00-(?:normal|italic)$/D', (string) $cut) || !is_array($resource) || !is_string($resource['path'] ?? null)) {
                throw new InvalidArgumentException('Invalid font cut');
            }
            $extension = pathinfo($resource['path'], PATHINFO_EXTENSION);
            if (!in_array($extension, ['ttf', 'otf'], true)) throw new InvalidArgumentException('Invalid font extension');
            canvasPackageVerifyResource($zip, $entries, $resource, 'resources/fonts/' . $id . '/' . $cut . '.' . $extension, $total);
        }
    }
}

function canvasPackageValidLabel(mixed $value, int $limit): bool
{
    return is_string($value) && trim($value) !== '' && utf8_strlen($value) <= $limit;
}
