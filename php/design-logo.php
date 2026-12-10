<?php

/**
 * Validiert und speichert hochgeladene Logos und bereitet sie für die Ausgabe vor.
 */


const CANVAS_DESIGN_LOGO_LIMIT = 2 * 1024 * 1024;
const CANVAS_DESIGN_LOGO_PREFIX = "<?php exit; __halt_compiler();\n";

function canvasDesignLogoDirectory(): string
{
    return $GLOBALS['conf']['metadir'] . '/rowaworld_canvas/logos';
}

function canvasDesignLogoRecord(string $id): ?array
{
    if (!preg_match('/^logo_[a-f0-9]{64}$/D', $id)) return null;
    $path = canvasDesignLogoDirectory() . '/' . $id . '.php';
    if (!is_file($path) || is_link($path)) return null;
    $data = @file_get_contents($path, false, null, 0, 3 * CANVAS_DESIGN_LOGO_LIMIT);
    if ($data === false || !str_starts_with($data, CANVAS_DESIGN_LOGO_PREFIX)) return null;
    $payload = substr($data, strlen(CANVAS_DESIGN_LOGO_PREFIX));
    if (!hash_equals($id, 'logo_' . hash('sha256', $payload))) return null;
    $record = json_decode($payload, true);
    return is_array($record) && in_array($record['format'] ?? null, ['svg', 'png'], true) && is_string($record['image'] ?? null)
        ? $record : null;
}

function canvasDesignLogoDataUrl(string $id): ?string
{
    $record = canvasDesignLogoRecord($id);
    if ($record === null) return null;
    $mime = $record['format'] === 'svg' ? 'image/svg+xml' : 'image/png';
    return 'data:' . $mime . ';base64,' . $record['image'];
}

function canvasDesignLogoValid(string $bytes, string $format): bool
{
    if ($bytes === '' || strlen($bytes) > CANVAS_DESIGN_LOGO_LIMIT) return false;
    if ($format === 'png') {
        $image = @getimagesizefromstring($bytes);
        return is_array($image) && $image[2] === IMAGETYPE_PNG && $image[0] <= 4096 && $image[1] <= 4096;
    }
    if ($format !== 'svg' || !class_exists(DOMDocument::class) || preg_match('//u', $bytes) !== 1) return false;

    // XML is parsed without loading resources. The bytes are used only in an img data URL.
    $document = new DOMDocument();
    return @$document->loadXML($bytes, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)
        && $document->doctype === null
        && $document->documentElement?->localName === 'svg'
        && $document->documentElement->namespaceURI === 'http://www.w3.org/2000/svg';
}

function canvasDesignLogoPayload(string $bytes, string $format, string $license, string $notices): string
{
    if (!canvasDesignLogoValid($bytes, $format)) throw new InvalidArgumentException('Invalid logo image');
    return json_encode(['format' => $format, 'license' => trim($license), 'notices' => trim($notices), 'image' => base64_encode($bytes)],
        JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function canvasStoreDesignLogo(string $bytes, string $format, string $license, string $notices, ?string $expectedId = null): string
{
    $payload = canvasDesignLogoPayload($bytes, $format, $license, $notices);
    $id = 'logo_' . hash('sha256', $payload);
    if ($expectedId !== null && !hash_equals($expectedId, $id)) throw new InvalidArgumentException('Logo identity mismatch');
    $directory = canvasDesignLogoDirectory();
    return canvasWithDesignLogoLock(static function () use ($directory, $id, $payload): string {
        $target = $directory . '/' . $id . '.php';
        $staging = $directory . '/.pending-' . bin2hex(random_bytes(16)) . '.php';
        $contents = CANVAS_DESIGN_LOGO_PREFIX . $payload;
        if (canvasDesignLogoRecord($id) !== null) return $id;
        try {
            if (@file_put_contents($staging, $contents) !== strlen($contents)
                || (!@rename($staging, $target) && canvasDesignLogoRecord($id) === null)) {
                throw new RuntimeException('Could not store logo');
            }
        } finally {
            if (is_file($staging)) unlink($staging);
        }
        return $id;
    });
}

function canvasWithDesignLogoLock(callable $operation): string
{
    $directory = canvasDesignLogoDirectory();
    if (is_link($directory) || (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory))) {
        throw new RuntimeException('Logo storage unavailable');
    }
    $path = $directory . '/.store.lock.php';
    $lock = is_link($path) ? false : @fopen($path, 'c');
    if ($lock === false) throw new RuntimeException('Logo lock unavailable');
    try {
        if (!flock($lock, LOCK_EX)) throw new RuntimeException('Could not lock logo storage');
        return $operation();
    } finally {
        fclose($lock);
    }
}
