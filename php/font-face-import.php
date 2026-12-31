<?php

require_once __DIR__ . '/font-decoder.php';
require_once __DIR__ . '/font-face.php';
require_once __DIR__ . '/font-library.php';
require_once __DIR__ . '/font-upload.php';

/** Preview an uploaded font or import selected faces from a fresh upload. */
function canvasProcessFontFaces(array $file, ?array $selection, string $license): array
{
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_NO_FILE) return ['font_check_missing', []];
    if (in_array($error, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) return ['font_check_too_large', []];
    $source = $file['tmp_name'] ?? null;
    $name = $file['name'] ?? null;
    if ($error !== UPLOAD_ERR_OK || !is_string($source) || !is_string($name) || !is_uploaded_file($source)) {
        return ['font_check_failed', []];
    }
    $data = file_get_contents($source, false, null, 0, CANVAS_FONT_UPLOAD_LIMIT + 1);
    if ($data === false) return ['font_check_failed', []];
    if (strlen($data) > CANVAS_FONT_UPLOAD_LIMIT) return ['font_check_too_large', []];
    $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if (!canvasFontContainerMatches($extension, $data, $count)) return ['font_check_invalid', []];
    // Each face requires a separate sanitizer process. Bound work per request.
    if ($count > 32) return ['font_collection_too_many_faces', []];
    if ($selection !== null && (!preg_match('/^[^\p{C}]{0,240}$/uD', $license) || !$selection || count($selection) > $count)) {
        return ['font_face_selection_invalid', []];
    }

    $indices = [];
    foreach ($selection ?? range(0, $count - 1) as $value) {
        $index = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => $count - 1]]);
        if ($index === false || isset($indices[$index])) return ['font_face_selection_invalid', []];
        $indices[$index] = true;
    }

    $collection = substr($data, 4, 4) === 'ttcf';
    $faces = $staged = [];
    $total = 0;
    try {
        foreach (array_keys($indices) as $index) {
            $message = canvasCheckDecodedFont($source, static function (string $output, string $format)
                use ($index, $selection, &$faces, &$staged, &$total): string {
                    $face = canvasReadFontFace($output);
                    if (!canvasValidFontFace($face)) return 'font_check_invalid';
                    $faces[$index] = ['index' => $index] + $face;
                    if ($selection === null) return 'font_check_decoded';
                    $size = filesize($output);
                    if ($size === false || $size < 12 || $total + $size > 32 * 1024 * 1024) return 'font_import_storage_error';
                    $total += $size;
                    $path = tempnam(sys_get_temp_dir(), 'canvas-font-face-');
                    if ($path === false) return 'font_import_storage_error';
                    $staged[$index] = [$path, $format];
                    return copy($output, $path) ? 'font_check_decoded' : 'font_import_storage_error';
                }, $collection ? $index : null);
            if ($message !== 'font_check_decoded') return [$message, []];
        }
        if ($selection === null) return ['font_check_decoded', array_values($faces)];

        $saved = false;
        foreach ($staged as $index => [$path, $format]) {
            $face = $faces[$index];
            $name = trim($face['family'] . ' ' . $face['name']);
            if ($name === '') $name = 'Font ' . ($index + 1);
            $name = utf8_substr($name, 0, 120);
            $message = canvasStoreDecodedFont($path, $format, $name, $license,
                ['weight' => $face['weight'], 'style' => $face['style']]);
            if (!in_array($message, ['font_import_saved', 'font_import_exists'], true)) return [$message, []];
            $saved = $saved || $message === 'font_import_saved';
        }
        return [$saved ? 'font_import_saved' : 'font_import_exists', []];
    } finally {
        foreach ($staged as [$path]) unlink($path);
    }
}
