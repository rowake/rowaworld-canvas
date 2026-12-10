<?php

/**
 * Verarbeitet Logoressourcen aus Profilpaketen.
 */


require_once __DIR__ . '/design-profile-package-review.php';

function canvasPackageInstallLogo(string $path, array $logo, string $notices, ?string $expectedId = null): string
{
    $zip = new ZipArchive();
    if ($zip->open($path, ZipArchive::RDONLY | ZipArchive::CHECKCONS) !== true) {
        throw new InvalidArgumentException('Unreadable ZIP package');
    }
    try {
        $image = $zip->getFromName($logo['path'], CANVAS_DESIGN_LOGO_LIMIT + 1);
        if ($image === false || !hash_equals($logo['sha256'], hash('sha256', $image))) {
            throw new InvalidArgumentException('Invalid packaged logo');
        }
        return canvasStoreDesignLogo($image, pathinfo($logo['path'], PATHINFO_EXTENSION), $logo['license'], $notices, $expectedId);
    } finally {
        $zip->close();
    }
}
