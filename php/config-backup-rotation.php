<?php

/**
 * Erstellt Vorsicherungen für Konfigurationsänderungen und begrenzt den Bestand automatischer Sicherungen.
 */


require_once __DIR__ . '/config-backup-management.php';

function canvasBackupAutomaticLimit(mixed $value): ?int
{
    $limit = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $limit === false ? null : $limit;
}

function canvasWithAutomaticBackup(string $name, string $kind, callable $apply, ?int $limit = null): void
{
    $created = false;
    try {
        canvasWithBackupManagementLock(static function (string $directory) use ($name, $kind, $apply, $limit, &$created): void {
            $id = canvasBackupStore(canvasBackupPayload($name, '', CANVAS_BACKUP_AREAS, $kind));
            $created = true;
            $apply();
            if ($kind !== 'before_reset') {
                canvasRotateAutomaticBackups($directory, $limit ?? canvasBackupAutomaticLimit(tpl_getConf('backup_automatic_limit'))
                    ?? CANVAS_AUTOMATIC_BACKUP_DEFAULT_LIMIT, $id);
            }
        });
    } catch (Exception $exception) {
        if ($created) throw $exception;
        throw new CanvasAutomaticBackupException('Could not create automatic backup', 0, $exception);
    }
}

function canvasRotateAutomaticBackups(string $directory, int $limit, ?string $keep = null): void
{
    $automatic = array_filter(canvasBackupList(), static fn (array $backup): bool =>
        in_array($backup['kind'], CANVAS_AUTOMATIC_BACKUP_KINDS, true));
    $excess = count($automatic) - $limit;
    if ($excess <= 0) return;

    $eligible = array_filter($automatic, static fn (array $backup, string $id): bool =>
        !$backup['protected'] && $backup['timestamp'] !== false && $id !== $keep,
        ARRAY_FILTER_USE_BOTH);
    uasort($eligible, static fn (array $a, array $b): int => $a['created_precise'] <=> $b['created_precise']);
    $ids = array_slice(array_keys($eligible), 0, $excess);
    if (!$ids) return;
    try {
        if (canvasDeleteBackupFiles($directory, $ids) === 'backup_delete_cleanup') {
            msg(tpl_getLang('backup_rotation_failed'), -1);
        }
    } catch (RuntimeException $exception) {
        msg(tpl_getLang('backup_rotation_failed'), -1);
    }
}
