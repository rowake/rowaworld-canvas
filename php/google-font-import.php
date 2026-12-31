<?php

require_once __DIR__ . '/google-font-catalog.php';
require_once __DIR__ . '/font-decoder.php';
require_once __DIR__ . '/font-library.php';

function canvasGoogleFontSource(string $path, int $limit): ?string
{
    $context = stream_context_create(['http' => ['timeout' => 6, 'follow_location' => 0]]);
    $data = @file_get_contents('https://raw.githubusercontent.com/google/fonts/main/' . $path,
        false, $context, 0, $limit + 1);
    return $data !== false && $data !== '' && strlen($data) <= $limit ? $data : null;
}

function canvasImportGoogleFont(string $family): string
{
    if (!in_array($family, canvasGoogleFontCatalog()['families'], true)) return 'google_fonts_invalid_family';
    $slug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $family));
    if ($slug === '') return 'google_fonts_import_failed';

    $licenses = ['ofl' => ['SIL OFL 1.1', 'OFL.txt'], 'apache' => ['Apache 2.0', 'LICENSE.txt'],
        'ufl' => ['Ubuntu Font Licence', 'UFL.txt']];
    foreach ($licenses as $category => [$license, $licenseFile]) {
        $directory = $category . '/' . $slug . '/';
        $metadata = canvasGoogleFontSource($directory . 'METADATA.pb', 65536);
        if ($metadata === null) continue;
        if (!preg_match('/^name:\s*"([^"]+)"\s*$/m', $metadata, $match) || $match[1] !== $family) continue;
        $licenseText = canvasGoogleFontSource($directory . $licenseFile, 16384);
        if ($licenseText === null || !preg_match('//u', $licenseText)) return 'google_fonts_import_failed';
        preg_match_all('/^\s*filename:\s*"([A-Za-z0-9._,\[\]-]+\.(?:ttf|otf))"\s*$/mi', $metadata, $matches);
        $files = array_values(array_unique($matches[1]));
        if (!$files || count($files) > 18) return 'google_fonts_import_failed';
        return canvasInstallGoogleFontFiles($family, $directory, $files, $license, $licenseText);
    }

    return 'google_fonts_import_failed';
}

function canvasInstallGoogleFontFiles(string $family, string $directory, array $files, string $license, string $licenseText): string
{
    $staged = $faces = [];
    $total = 0;
    try {
        $input = tempnam(sys_get_temp_dir(), 'canvas-google-source-');
        if ($input === false) return 'font_import_storage_error';
        $staged[] = $input;
        foreach ($files as $file) {
            $data = canvasGoogleFontSource($directory . rawurlencode($file), 8 * 1024 * 1024);
            if ($data === null) return 'google_fonts_import_failed';
            $signature = strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'otf' ? 'OTTO' : "\x00\x01\x00\x00";
            if (!str_starts_with($data, $signature)) return 'font_check_invalid';
            if (@file_put_contents($input, $data) !== strlen($data)) return 'font_import_storage_error';
            $result = canvasCheckDecodedFont($input, static function (string $output, string $format)
                use (&$staged, &$faces, &$total): string {
                    $face = array_intersect_key(canvasReadFontFace($output), ['weight' => true, 'style' => true]);
                    if (!canvasValidFontFace($face)) return 'font_check_invalid';
                    $size = filesize($output);
                    if ($size === false || $total + $size > 32 * 1024 * 1024) return 'font_import_storage_error';
                    $total += $size;
                    $path = tempnam(sys_get_temp_dir(), 'canvas-google-face-');
                    if ($path === false) return 'font_import_storage_error';
                    $staged[] = $path;
                    if (!copy($output, $path)) return 'font_import_storage_error';
                    $faces[] = ['path' => $path, 'format' => $format, 'face' => $face];
                    return 'font_check_decoded';
                });
            if ($result !== 'font_check_decoded') return $result;
        }

        usort($faces, static function (array $a, array $b): int {
            $rank = static fn (array $face): array => [
                $face['style'] !== 'normal',
                max(0, $face['weight'][0] - 400, 400 - $face['weight'][1]),
            ];
            return $rank($a['face']) <=> $rank($b['face']);
        });
        $primary = array_shift($faces);
        $cuts = [];
        foreach ($faces as $entry) {
            $face = $entry['face'];
            $weight = max(100, min(900, (int) round(max($face['weight'][0], min(400, $face['weight'][1])) / 100) * 100));
            $style = $face['style'] === 'normal' ? 'normal' : 'italic';
            $cut = $weight . '-' . $style;
            if ($cut === '400-normal' || isset($cuts[$cut])) return 'google_fonts_import_failed';
            $cuts[$cut] = $entry;
        }
        ksort($cuts);
        return canvasStoreDecodedFont($primary['path'], $primary['format'], $family, $license, $primary['face'], $cuts, $licenseText);
    } finally {
        foreach ($staged as $path) unlink($path);
    }
}
