<?php

/**
 * Vergleicht und übernimmt Schriftressourcen aus Profilpaketen.
 */


require_once __DIR__ . '/design-profile-package-review.php';
require_once __DIR__ . '/font-decoder.php';

function canvasPackageStageFontCut(ZipArchive $zip, array $resource, string $staging, string $cut, int &$total): string
{
    $stream = $zip->getStream($resource['path']);
    if ($stream === false) return 'font_check_failed';
    $source = tempnam(sys_get_temp_dir(), 'canvas-package-font-');
    try {
        if ($source === false) return 'font_check_failed';
        $target = fopen($source, 'wb');
        if ($target === false) return 'font_check_failed';
        try {
            $size = stream_copy_to_stream($stream, $target, CANVAS_PACKAGE_FILE_LIMIT + 1);
        } finally {
            fclose($target);
        }
        if ($size === false || $size < 12 || $size > CANVAS_PACKAGE_FILE_LIMIT
            || hash_file('sha256', $source) !== $resource['sha256']) {
            return 'font_check_invalid';
        }
        $extension = pathinfo($resource['path'], PATHINFO_EXTENSION);
        $signature = file_get_contents($source, false, null, 0, 4);
        if ($signature !== ($extension === 'otf' ? 'OTTO' : "\x00\x01\x00\x00")) return 'font_check_invalid';
        return canvasCheckDecodedFont($source, static function (string $output, string $format) use ($staging, $cut, &$total): string {
            $size = filesize($output);
            if ($size === false || $size < 12 || $size > CANVAS_PACKAGE_FILE_LIMIT
                || $total + $size > CANVAS_PACKAGE_RESOURCE_LIMIT) return 'font_import_storage_error';
            $total += $size;
            $name = $cut === '400-normal' ? 'font' : 'cut-' . $cut;
            return copy($output, $staging . '/' . $name . '.' . $format) ? 'font_check_decoded' : 'font_import_storage_error';
        });
    } finally {
        fclose($stream);
        if ($source !== false) unlink($source);
    }
}

function canvasPackageExistingFontMatches(string $id, array $font, string $staging): bool
{
    $record = canvasFontRecord($id);
    if ($record === null || is_link(dirname($record['path'])) || $record['name'] !== $font['name']
        || $record['license'] !== $font['license'] || ($record['face'] ?? null) != ($font['face'] ?? null)
        || ($record['cut_faces'] ?? []) != ($font['cut_faces'] ?? [])
        || ($record['license_text'] ?? '') !== ($font['license_text'] ?? '')) return false;
    $installed = canvasFontCuts($record);
    $decoded = canvasFontCuts(['path' => $staging . '/font.' . $font['format']]);
    foreach ($font['cuts'] as $cut => $resource) {
        if (!isset($installed[$cut], $decoded[$cut]) || is_link($installed[$cut])) return false;
        $hash = hash_file('sha256', $installed[$cut]);
        if ($hash === false || ($hash !== $resource['sha256'] && $hash !== hash_file('sha256', $decoded[$cut]))) return false;
    }
    return true;
}

function canvasPackageInstallFont(string $path, string $id, array $font): string
{
    if (!preg_match('/^uploaded_([a-f0-9]{64})$/D', $id, $match)
        || !canvasPackageValidLabel($font['name'] ?? null, 120)
        || !canvasPackageValidLabel($font['license'] ?? null, 240)
        || preg_match('/\p{C}/u', $font['name'] . $font['license'])) {
        return 'font_import_metadata_invalid';
    }
    $directory = canvasFontLibraryDirectory();
    $failure = 'font_import_storage_error';
    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) return $failure;
    if (is_link($directory)) return $failure;

    $zip = new ZipArchive();
    if ($zip->open($path, ZipArchive::RDONLY | ZipArchive::CHECKCONS) !== true) return 'font_check_failed';
    $staging = null;
    try {
        $candidate = $directory . '/.profile-font-' . bin2hex(random_bytes(16));
        if (!@mkdir($candidate, 0700)) return $failure;
        $staging = $candidate;
        $total = 0;
        foreach ($font['cuts'] as $cut => $resource) {
            $result = canvasPackageStageFontCut($zip, $resource, $staging, $cut, $total);
            if ($result !== 'font_check_decoded') return $result;
        }
        $font['format'] = is_file($staging . '/font.otf') ? 'otf' : 'ttf';
        $metadata = canvasPackageFontMetadata($font);
        if (file_put_contents($staging . '/info.json', $metadata) !== strlen($metadata)) return $failure;
        $destination = $directory . '/' . $match[1];
        return canvasWithFontSelectionLock(static function () use ($destination, $staging, $id, $font, $failure): string {
            if (file_exists($destination) || is_link($destination)) {
                return canvasPackageExistingFontMatches($id, $font, $staging) ? 'font_import_exists' : 'profile_package_font_conflict';
            }
            return @rename($staging, $destination) ? 'font_import_saved' : $failure;
        }, $failure);
    } finally {
        $zip->close();
        if ($staging !== null && is_dir($staging)) {
            foreach (glob($staging . '/*') ?: [] as $file) unlink($file);
            rmdir($staging);
        }
    }
}

function canvasPackageFontMetadata(array $font): string
{
    $metadata = array_intersect_key($font, array_flip(['name', 'license', 'format', 'face', 'cut_faces', 'license_text']));
    return json_encode($metadata, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
}
