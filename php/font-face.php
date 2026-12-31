<?php

/** Read metadata from a single SFNT face produced by OpenType Sanitizer. */
function canvasReadFontFace(string $path): array
{
    $stream = fopen($path, 'rb');
    if ($stream === false) return [];
    try {
        $header = fread($stream, 12);
        if ($header === false || strlen($header) !== 12) return [];
        $count = unpack('n', $header, 4)[1];
        $tables = [];
        for ($i = 0; $i < $count; $i++) {
            $entry = fread($stream, 16);
            if ($entry === false || strlen($entry) !== 16) return [];
            $tag = substr($entry, 0, 4);
            if (in_array($tag, ['name', 'OS/2', 'fvar'], true)) {
                $tables[$tag] = unpack('Noffset/Nlength', $entry, 8);
            }
        }
        $read = static function (string $tag) use ($stream, $tables): string {
            $table = $tables[$tag] ?? null;
            if ($table === null || !$table['length'] || $table['length'] > 1048576
                || fseek($stream, $table['offset']) !== 0) return '';
            return fread($stream, $table['length']) ?: '';
        };
        $names = canvasFontFaceNames($read('name'));
        $os2 = $read('OS/2');
        $weight = strlen($os2) >= 6 ? unpack('n', $os2, 4)[1] : 400;
        $selection = strlen($os2) >= 64 ? unpack('n', $os2, 62)[1] : 0;
        $style = $selection & 1 ? 'italic' : ($selection & 512 ? 'oblique' : 'normal');
        $axes = canvasFontVariationAxes($read('fvar'));
        $weight = max(1, min(1000, $weight));
        $range = $axes['wght'] ?? [$weight, $weight];
        return [
            'family' => $names[16] ?? $names[1] ?? $names[6] ?? '',
            'name' => $names[17] ?? $names[2] ?? '',
            'weight' => [max(1, min(1000, $range[0])), max(1, min(1000, $range[1]))],
            'style' => $style,
            'axes' => $axes,
        ];
    } finally {
        fclose($stream);
    }
}

function canvasFontFaceNames(string $data): array
{
    if (strlen($data) < 6) return [];
    $header = unpack('nformat/ncount/nstrings', $data);
    $names = $scores = [];
    for ($i = 0; $i < $header['count']; $i++) {
        $offset = 6 + 12 * $i;
        if ($offset + 12 > strlen($data)) break;
        $record = unpack('nplatform/nencoding/nlanguage/nid/nlength/noffset', $data, $offset);
        if (!in_array($record['id'], [1, 2, 6, 16, 17], true)) continue;
        $unicode = $record['platform'] === 0 || ($record['platform'] === 3 && in_array($record['encoding'], [1, 10], true));
        $mac = $record['platform'] === 1 && $record['encoding'] === 0;
        if (!$unicode && !$mac) continue;
        $score = ($unicode ? 2 : 0) + (in_array($record['language'], [0, 0x409], true) ? 1 : 0);
        $id = $record['id'];
        if (($scores[$id] ?? -1) >= $score) continue;
        $start = $header['strings'] + $record['offset'];
        if ($start + $record['length'] > strlen($data)) continue;
        $value = @iconv($unicode ? 'UTF-16BE' : 'MACINTOSH', 'UTF-8',
            substr($data, $start, $record['length']));
        if (!is_string($value) || !preg_match('/^[^\p{C}]{1,120}$/uD', trim($value))) continue;
        $names[$id] = trim($value);
        $scores[$id] = $score;
    }
    return $names;
}

function canvasFontVariationAxes(string $data): array
{
    if (strlen($data) < 16) return [];
    $header = unpack('nmajor/nminor/noffset/nreserved/ncount/nsize', $data);
    if ($header['major'] !== 1 || $header['size'] < 20) return [];
    $axes = [];
    $fixed = static fn (int $value): float => ($value >= 0x80000000 ? $value - 0x100000000 : $value) / 65536;
    for ($i = 0; $i < $header['count']; $i++) {
        $offset = $header['offset'] + $i * $header['size'];
        if ($offset + 20 > strlen($data)) return [];
        $tag = substr($data, $offset, 4);
        $axis = unpack('Nmin/Ndefault/Nmax', $data, $offset + 4);
        $min = $fixed($axis['min']);
        $max = $fixed($axis['max']);
        if (preg_match('/^[A-Za-z0-9 ]{4}$/D', $tag) && $min <= $max) $axes[$tag] = [$min, $max];
    }
    return $axes;
}

/** Validate face metadata before using it in generated CSS or a package. */
function canvasValidFontFace(mixed $face): bool
{
    if (!is_array($face) || !in_array($face['style'] ?? null, ['normal', 'italic', 'oblique'], true)) return false;
    $weights = $face['weight'] ?? null;
    if (!is_array($weights) || array_keys($weights) !== [0, 1]) return false;
    foreach ($weights as $weight) {
        if ((!is_int($weight) && !is_float($weight)) || !is_finite($weight) || $weight < 1 || $weight > 1000) return false;
    }
    return $weights[0] <= $weights[1];
}

function canvasFontBaseFaceCoversCut(array $record, string $cut): bool
{
    $face = $record['face'] ?? null;
    if (!canvasValidFontFace($face)) return false;
    [$weight, $style] = explode('-', $cut, 2);
    return $style === $face['style'] && (int) $weight >= $face['weight'][0] && (int) $weight <= $face['weight'][1];
}
