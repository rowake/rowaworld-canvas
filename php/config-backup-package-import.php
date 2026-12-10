<?php

/**
 * Übernimmt geprüfte ZIP-Sicherungen und deren enthaltene Ressourcen.
 */


require_once __DIR__ . '/config-backup-package-review.php';
require_once __DIR__ . '/design-profile-package-fonts.php';

function canvasImportBackupPackage(string $path, string $expectedHash): string
{
    if (!preg_match('/^[a-f0-9]{64}$/D', $expectedHash) || hash_file('sha256', $path) !== $expectedHash) {
        throw new InvalidArgumentException('Backup package differs from reviewed upload');
    }
    $review = canvasReviewBackupPackage($path);
    $zip = new ZipArchive();
    if ($zip->open($path, ZipArchive::RDONLY | ZipArchive::CHECKCONS) !== true) {
        throw new InvalidArgumentException('Unreadable ZIP package');
    }
    $stagedFonts = [];
    $stagedLogos = [];
    try {
        foreach ($review['logos'] as $id => $logo) {
            $bytes = $zip->getFromName($logo['path'], CANVAS_DESIGN_LOGO_LIMIT + 1);
            if ($bytes === false || hash('sha256', $bytes) !== $logo['sha256']) {
                throw new InvalidArgumentException('Invalid packaged logo');
            }
            $payload = canvasDesignLogoPayload($bytes, pathinfo($logo['path'], PATHINFO_EXTENSION), $logo['license'], $logo['notices']);
            if ($id !== 'logo_' . hash('sha256', $payload)) throw new InvalidArgumentException('Logo identity mismatch');
            $directory = canvasDesignLogoDirectory();
            canvasBackupPackageEnsureDirectory($directory);
            $stage = $directory . '/.pending-' . bin2hex(random_bytes(16)) . '.php';
            $stagedLogos[$id] = $stage;
            $contents = CANVAS_DESIGN_LOGO_PREFIX . $payload;
            if (@file_put_contents($stage, $contents) !== strlen($contents)) {
                throw new RuntimeException('Could not stage logo');
            }
        }
        $total = 0;
        foreach ($review['fonts'] as $id => $font) {
            if (preg_match('/\p{C}/u', $font['name'] . $font['license'])) {
                throw new InvalidArgumentException('Invalid font metadata');
            }
            $directory = canvasFontLibraryDirectory();
            canvasBackupPackageEnsureDirectory($directory);
            $stage = $directory . '/.backup-font-' . bin2hex(random_bytes(16));
            if (!@mkdir($stage, 0700)) throw new RuntimeException('Could not stage font');
            $stagedFonts[$id] = $stage;
            foreach ($font['cuts'] as $cut => $resource) {
                $result = canvasPackageStageFontCut($zip, $resource, $stage, $cut, $total);
                if ($result !== 'font_check_decoded') throw new DomainException($result);
            }
            $font['format'] = is_file($stage . '/font.otf') ? 'otf' : 'ttf';
            $review['fonts'][$id] = $font;
            $metadata = json_encode(['name' => $font['name'], 'license' => $font['license'], 'format' => $font['format']],
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            if (@file_put_contents($stage . '/info.json', $metadata) !== strlen($metadata)) {
                throw new RuntimeException('Could not stage font metadata');
            }
        }
        $publish = static fn (): string => canvasPublishBackupPackage($review, $stagedLogos, $stagedFonts);
        $withLogoLock = static fn (): string => $stagedLogos ? canvasWithDesignLogoLock($publish) : $publish();
        $withBackupLock = static fn (): string => canvasWithBackupManagementLock($withLogoLock);
        $result = $stagedFonts ? canvasWithFontSelectionLock($withBackupLock, '') : $withBackupLock();
        if ($result === '') throw new RuntimeException('Font library lock unavailable');
        return $result;
    } finally {
        $zip->close();
        foreach ($stagedLogos as $stage) {
            if (is_file($stage)) @unlink($stage);
        }
        foreach ($stagedFonts as $stage) canvasRemoveStagedBackupFont($stage);
    }
}

function canvasBackupPackageEnsureDirectory(string $directory): void
{
    if (is_link($directory) || (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory))) {
        throw new RuntimeException('Resource storage unavailable');
    }
}

function canvasRemoveStagedBackupFont(string $directory): bool
{
    if (!is_dir($directory)) return true;
    foreach (glob($directory . '/*') ?: [] as $file) @unlink($file);
    return @rmdir($directory);
}

function canvasPublishBackupPackage(array $review, array $logos, array $fonts): string
{
    $installedFonts = [];
    $installedLogos = [];
    try {
        foreach ($fonts as $id => $stage) {
            $target = canvasFontLibraryDirectory() . '/' . substr($id, strlen('uploaded_'));
            if (!file_exists($target) && !is_link($target) && @rename($stage, $target)) {
                $installedFonts[] = $target;
            } elseif (!canvasPackageExistingFontMatches($id, $review['fonts'][$id], $stage)) {
                throw new DomainException('profile_package_font_conflict');
            }
        }
        foreach ($logos as $id => $stage) {
            $target = canvasDesignLogoDirectory() . '/' . $id . '.php';
            if (!file_exists($target) && !is_link($target) && @rename($stage, $target)) {
                $installedLogos[] = $target;
            } elseif (canvasDesignLogoRecord($id) === null) {
                throw new RuntimeException('Could not publish logo');
            }
        }
        return canvasBackupStore($review['backup']);
    } catch (Throwable $exception) {
        $cleaned = true;
        foreach ($installedLogos as $target) $cleaned = @unlink($target) && $cleaned;
        foreach ($installedFonts as $target) $cleaned = canvasRemoveStagedBackupFont($target) && $cleaned;
        if (!$cleaned) throw new RuntimeException('Backup resource rollback failed', 0, $exception);
        throw $exception;
    }
}
