<?php

require_once __DIR__ . '/font-face.php';

/**
 * Liest die lokale Schriftbibliothek und verwaltet Dateien für zusätzliche Schriftschnitte.
 */


function canvasFontLibraryDirectory(): string
{
    return $GLOBALS['conf']['metadir'] . '/rowaworld_canvas/fonts';
}

function canvasFontRecord(string $id): ?array
{
    if (!preg_match('/^uploaded_([a-f0-9]{64})$/D', $id, $match)) return null;
    $directory = canvasFontLibraryDirectory() . '/' . $match[1];
    $json = @file_get_contents($directory . '/info.json', false, null, 0, 65536);
    if ($json === false) return null;
    $record = json_decode($json, true);
    if (!is_string($record['name'] ?? null) || !is_string($record['license'] ?? null)
        || !in_array($record['format'] ?? null, ['ttf', 'otf'], true)) return null;
    $record['path'] = $directory . '/font.' . $record['format'];
    return is_file($record['path']) && is_readable($record['path']) ? $record : null;
}

function canvasFontLibrary(): array
{
    $records = [];
    foreach (glob(canvasFontLibraryDirectory() . '/[a-f0-9]*/info.json') ?: [] as $path) {
        $id = 'uploaded_' . basename(dirname($path));
        $record = canvasFontRecord($id);
        if ($record !== null) $records[$id] = $record;
    }

    return $records;
}

function canvasFontCuts(array $record): array
{
    $cuts = ['400-normal' => $record['path']];
    foreach (glob(dirname($record['path']) . '/cut-*') ?: [] as $path) {
        if (preg_match('/^cut-([1-9]00-(?:normal|italic))\.(?:ttf|otf)$/D', basename($path), $match)
            && !isset($cuts[$match[1]]) && is_file($path) && !is_link($path)) {
            $cuts[$match[1]] = $path;
        }
    }
    ksort($cuts);
    return $cuts;
}

function canvasStoreFontCut(string $source, string $extension, string $id, string $cut): string
{
    if ($cut === '400-normal' || !preg_match('/^[1-9]00-(normal|italic)$/D', $cut)
        || !in_array($extension, ['ttf', 'otf'], true)) return 'font_cut_invalid';
    $failure = 'font_import_storage_error';
    return canvasWithFontSelectionLock(static function () use ($source, $extension, $id, $cut, $failure): string {
        $record = canvasFontRecord($id);
        if ($record === null) return 'font_cut_invalid';
        if (isset(canvasFontCuts($record)[$cut]) || canvasFontBaseFaceCoversCut($record, $cut)) return 'font_cut_exists';
        $size = filesize($source);
        if ($size === false || $size < 12 || $size > 32 * 1024 * 1024) return $failure;
        $staging = canvasFontLibraryDirectory() . '/.cut-' . bin2hex(random_bytes(16));
        $destination = dirname($record['path']) . '/cut-' . $cut . '.' . $extension;
        try {
            return @copy($source, $staging) && @rename($staging, $destination) ? 'font_cut_saved' : $failure;
        } finally {
            if (is_file($staging)) unlink($staging);
        }
    }, $failure);
}

function canvasWithFontSelectionLock(callable $operation, string $failure): string
{
    $lock = @fopen(canvasFontLibraryDirectory() . '/.selection.lock', 'c');
    if ($lock === false) return $failure;
    try {
        return flock($lock, LOCK_EX) ? $operation() : $failure;
    } finally {
        fclose($lock);
    }
}

function canvasDeleteStoredFont(string $id): string
{
    $record = canvasFontRecord($id);
    if ($record === null) return 'font_delete_missing';
    $directory = dirname($record['path']);
    $files = array_map('basename', canvasFontCuts($record));
    $files[] = 'info.json';
    $expected = array_merge(['.', '..'], $files);
    sort($expected, SORT_STRING);
    $failure = 'font_delete_failed';
    if (is_link($directory) || @scandir($directory) !== $expected) return $failure;
    foreach ($files as $file) {
        if (is_link($directory . '/' . $file)) return $failure;
    }
    $removed = canvasFontLibraryDirectory() . '/.delete-' . bin2hex(random_bytes(16));
    if (!@rename($directory, $removed)) return $failure;
    foreach ($files as $file) {
        if (!@unlink($removed . '/' . $file)) return $failure;
    }
    return @rmdir($removed) ? 'font_delete_done' : $failure;
}

function canvasStoreDecodedFont(string $source, string $extension, string $name, string $license, ?array $face = null,
    array $cuts = [], string $licenseText = ''): string
{
    $size = filesize($source);
    if ($size === false || $size < 12 || $size > 32 * 1024 * 1024) return 'font_import_storage_error';
    $record = ['name' => $name, 'license' => $license, 'format' => $extension];
    if ($face !== null) $record['face'] = $face;
    if ($licenseText !== '') $record['license_text'] = $licenseText;
    $cutHashes = [];
    foreach ($cuts as $cut => $entry) {
        $cutHashes[$cut] = hash_file('sha256', $entry['path']);
        if ($cutHashes[$cut] === false) return 'font_import_storage_error';
        $record['cut_faces'][$cut] = $entry['face'];
    }
    $metadata = json_encode($record, JSON_UNESCAPED_UNICODE);
    $hash = hash_file('sha256', $source);
    if ($metadata === false || $hash === false) return 'font_import_storage_error';
    $directory = canvasFontLibraryDirectory();
    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
        return 'font_import_storage_error';
    }

    $identity = $hash . ':' . $metadata;
    if ($cutHashes) $identity .= ':' . implode(':', $cutHashes);
    $destination = $directory . '/' . hash('sha256', $identity);
    if (is_dir($destination)) return 'font_import_exists';
    $staging = $directory . '/.import-' . bin2hex(random_bytes(16));
    if (!@mkdir($staging, 0700)) return 'font_import_storage_error';
    $font = $staging . '/font.' . $extension;
    $info = $staging . '/info.json';
    try {
        if (!@copy($source, $font) || @file_put_contents($info, $metadata) !== strlen($metadata)) {
            return 'font_import_storage_error';
        }
        foreach ($cuts as $cut => $entry) {
            if (!@copy($entry['path'], $staging . '/cut-' . $cut . '.' . $entry['format'])) return 'font_import_storage_error';
        }
        if (@rename($staging, $destination)) return 'font_import_saved';
        return is_dir($destination) ? 'font_import_exists' : 'font_import_storage_error';
    } finally {
        if (is_dir($staging)) {
            foreach (glob($staging . '/*') ?: [] as $file) unlink($file);
            rmdir($staging);
        }
    }
}
