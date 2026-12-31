<?php

/**
 * Prüft und speichert hochgeladene Schriftdateien.
 */


const CANVAS_FONT_UPLOAD_LIMIT = 8 * 1024 * 1024;

/** Check the upload container before any processing or storage. */
function canvasFontContainerMatches(string $extension, string $data, ?int &$faces = null): bool
{
    $faces = 1;
    $size = strlen($data);
    if ($size > CANVAS_FONT_UPLOAD_LIMIT) return false;

    $signature = substr($data, 0, 4);
    if ($extension === 'ttf') {
        if ($signature !== "\x00\x01\x00\x00" || $size < 12) return false;
        $count = unpack('n', $data, 4)[1];
        return canvasCheckFontTableRanges($data, 12, 16, $count, false);
    }

    $headerSize = match ($extension) {
        'woff' => 44,
        'woff2' => 48,
        default => 0,
    };
    if (!$headerSize || $size < $headerSize || $signature !== ($extension === 'woff' ? 'wOFF' : 'wOF2')) return false;
    $flavor = substr($data, 4, 4);
    $collection = $extension === 'woff2' && $flavor === 'ttcf';
    if (!$collection && !in_array($flavor, ["\x00\x01\x00\x00", 'OTTO'], true)) return false;

    $header = unpack('Nlength/ncount/nreserved/Nexpanded', $data, 8);
    if ($header['length'] !== $size || !$header['count'] || $header['reserved'] !== 0
        || $header['expanded'] < 12 + 16 * $header['count']) return false;

    if ($extension === 'woff') return canvasCheckFontTableRanges($data, 44, 20, $header['count'], true);

    return canvasCheckWoff2Directory($data, $header['count'], $collection, $faces);

}

function canvasCheckFontTableRanges(string $data, int $start, int $stride, int $count, bool $woff): bool
{
    $size = strlen($data);
    $end = $start + $stride * $count;
    if (!$count || $end > $size) return false;

    $tags = [];
    $ranges = [];
    for ($index = 0; $index < $count; $index++) {
        $entry = $start + $index * $stride;
        $tag = substr($data, $entry, 4);
        if (isset($tags[$tag])) return false;
        $tags[$tag] = true;

        if ($woff) {
            $range = unpack('Noffset/Nlength/Noriginal', $data, $entry + 4);
            if ($range['length'] > $range['original']) return false;
        } else {
            $range = unpack('Noffset/Nlength', $data, $entry + 8);
        }
        if ($range['offset'] < $end || $range['offset'] > $size || $range['length'] > $size - $range['offset']) return false;
        if ($range['length'] > 0) $ranges[] = [$range['offset'], $range['length']];
    }

    if ($woff && !canvasAddFontAuxiliaryRanges($data, 24, $ranges)) return false;
    return isset($tags['head'], $tags['cmap'], $tags['maxp'], $tags['name'])
        && canvasFontRangesDisjoint($ranges, $end, $size);
}

function canvasCheckWoff2Directory(string $data, int $count, bool $collection = false, ?int &$faces = null): bool
{
    $faces = 1;
    // W3C WOFF2 known tags, in flag order. Trailing spaces are part of the tags.
    $known = [
        'cmap', 'head', 'hhea', 'hmtx', 'maxp', 'name', 'OS/2', 'post',
        'cvt ', 'fpgm', 'glyf', 'loca', 'prep', 'CFF ', 'VORG', 'EBDT',
        'EBLC', 'gasp', 'hdmx', 'kern', 'LTSH', 'PCLT', 'VDMX', 'vhea',
        'vmtx', 'BASE', 'GDEF', 'GPOS', 'GSUB', 'EBSC', 'JSTF', 'MATH',
        'CBDT', 'CBLC', 'COLR', 'CPAL', 'SVG ', 'sbix', 'acnt', 'avar',
        'bdat', 'bloc', 'bsln', 'cvar', 'fdsc', 'feat', 'fmtx', 'fvar',
        'gvar', 'hsty', 'just', 'lcar', 'mort', 'morx', 'opbd', 'prop',
        'trak', 'Zapf', 'Silf', 'Glat', 'Gloc', 'Feat', 'Sill',
    ];
    $size = strlen($data);
    $compressed = unpack('N', $data, 20)[1];
    if (!$compressed || $compressed > $size - 48 - 2 * $count) return false;

    $offset = 48;
    $limit = $size - $compressed;
    $tags = [];
    for ($index = 0; $index < $count; $index++) {
        if ($offset >= $limit) return false;
        $flags = ord($data[$offset++]);
        $tagIndex = $flags & 63;
        if ($tagIndex === 63) {
            if ($offset + 4 > $limit) return false;
            $tag = substr($data, $offset, 4);
            $offset += 4;
        } else {
            $tag = $known[$tagIndex];
        }
        if (!$collection && isset($tags[$tag])) return false;
        $version = $flags >> 6;
        $tags[$tag] = $version;
        $isOutline = $tag === 'glyf' || $tag === 'loca';
        $nullVersion = $isOutline ? 3 : 0;
        $transformVersion = $isOutline ? 0 : ($tag === 'hmtx' ? 1 : null);
        if ($version !== $nullVersion && $version !== $transformVersion) return false;
        if (canvasReadFontBase128($data, $offset, $limit) === null) return false;
        if ($version !== $nullVersion) {
            $length = canvasReadFontBase128($data, $offset, $limit);
            if ($length === null || ($tag === 'loca' && $length !== 0)) return false;
        }
    }

    if ($collection) {
        if ($offset + 4 > $limit || !in_array(unpack('N', $data, $offset)[1], [0x10000, 0x20000], true)) return false;
        $offset += 4;
        $faces = canvasReadWoff2UInt16($data, $offset, $limit);
        if (!$faces) return false;
        for ($face = 0; $face < $faces; $face++) {
            $tables = canvasReadWoff2UInt16($data, $offset, $limit);
            if (!$tables || $tables > $count || $offset + 4 > $limit
                || !in_array(substr($data, $offset, 4), ["\x00\x01\x00\x00", 'OTTO'], true)) return false;
            $offset += 4;
            $indices = [];
            for ($table = 0; $table < $tables; $table++) {
                $index = canvasReadWoff2UInt16($data, $offset, $limit);
                if ($index === null || $index >= $count || isset($indices[$index])) return false;
                $indices[$index] = true;
            }
        }
    } elseif (($tags['glyf'] ?? null) !== ($tags['loca'] ?? null)) {
        return false;
    }
    $ranges = [[$offset, $compressed]];
    return isset($tags['head'], $tags['cmap'], $tags['maxp'], $tags['name'])
        && canvasAddFontAuxiliaryRanges($data, 28, $ranges)
        && canvasFontRangesDisjoint($ranges, $offset, $size);
}

function canvasReadWoff2UInt16(string $data, int &$offset, int $limit): ?int
{
    if ($offset >= $limit) return null;
    $marker = ord($data[$offset++]);
    if ($marker < 253) return $marker;
    if ($marker === 253) {
        if ($offset + 2 > $limit) return null;
        $value = unpack('n', $data, $offset)[1];
        $offset += 2;
        return $value;
    }
    if ($offset >= $limit) return null;
    return ord($data[$offset++]) + ($marker === 254 ? 506 : 253);
}

function canvasReadFontBase128(string $data, int &$offset, int $limit): ?int
{
    $value = 0;
    for ($index = 0; $index < 5 && $offset < $limit; $index++) {
        $byte = ord($data[$offset++]);
        if (($index === 0 && $byte === 0x80) || $value > 0x01ffffff) return null;
        $value = ($value << 7) | ($byte & 0x7f);
        if ($byte < 0x80) return $value;
    }

    return null;
}

function canvasAddFontAuxiliaryRanges(string $data, int $offset, array &$ranges): bool
{
    $sections = unpack('NmetaOffset/NmetaLength/NmetaOriginal/NprivateOffset/NprivateLength', $data, $offset);
    $hasMetadata = $sections['metaOffset'] > 0;
    if ($hasMetadata !== ($sections['metaLength'] > 0) || $hasMetadata !== ($sections['metaOriginal'] > 0)) return false;
    if (($sections['privateOffset'] > 0) !== ($sections['privateLength'] > 0)) return false;
    if ($hasMetadata) $ranges[] = [$sections['metaOffset'], $sections['metaLength']];
    if ($sections['privateLength']) $ranges[] = [$sections['privateOffset'], $sections['privateLength']];
    return true;
}

function canvasFontRangesDisjoint(array $ranges, int $minimum, int $size): bool
{
    sort($ranges);
    foreach ($ranges as [$offset, $length]) {
        if ($offset < $minimum || $offset > $size || $length > $size - $offset) return false;
        $minimum = $offset + $length;
    }

    return true;
}
