<?php

/**
 * Verwaltet vorhandene Konfigurationssicherungen und ihre Schutzkennzeichen.
 */


require_once __DIR__ . '/config-backups.php';

function canvasManageBackups(string $operation, array $ids, string $name, bool $confirmed): string
{
    if (!$ids || ($operation === 'delete' ? !$confirmed : count($ids) !== 1)) {
        throw new InvalidArgumentException('Selection or confirmation missing');
    }
    return canvasWithBackupManagementLock(static function (string $directory) use ($operation, $ids, $name): string {
        $records = [];
        foreach ($ids as $id) {
            if (!is_string($id)) throw new InvalidArgumentException('Invalid backup ID');
            $json = canvasBackupRead($id);
            $record = $json !== null ? canvasBackupParseRecord($json) : null;
            if ($record === null) throw new InvalidArgumentException('Backup unavailable');
            if ($operation === 'delete' && ($record['protected'] ?? false) === true) {
                throw new DomainException('Protected backup');
            }
            $records[$id] = $record;
        }

        if ($operation === 'delete') return canvasDeleteBackupFiles($directory, array_keys($records));

        $id = array_key_first($records);
        $record = $records[$id];
        switch ($operation) {
            case 'rename':
                $record['name'] = canvasBackupValidName($name);
                $notice = 'backup_renamed';
                break;
            case 'protect':
            case 'unprotect':
                $record['protected'] = $operation === 'protect';
                $notice = $record['protected'] ? 'backup_protected' : 'backup_unprotected';
                break;
            default:
                throw new InvalidArgumentException('Unknown backup management operation');
        }
        canvasBackupWrite($id, $record);
        return $notice;
    });
}

function canvasWithBackupManagementLock(callable $operation): mixed
{
    $directory = canvasBackupDirectory();
    $lockPath = $directory . '/.management.lock.php';
    if ((!is_dir($directory) && !io_mkdir_p($directory)) || is_link($lockPath)) {
        throw new RuntimeException('Backup directory unavailable');
    }
    $lock = @fopen($lockPath, 'c');
    if ($lock === false) throw new RuntimeException('Backup lock unavailable');
    try {
        if (!flock($lock, LOCK_EX)) throw new RuntimeException('Could not lock backup management');
        return $operation($directory);
    } finally {
        fclose($lock);
    }
}

function canvasDeleteBackupFiles(string $directory, array $ids): string
{
    $batch = bin2hex(random_bytes(16));
    $staged = [];
    foreach ($ids as $id) {
        $source = $directory . '/' . $id . '.php';
        $pending = $directory . '/deleted-' . $batch . '-' . $id . '.php';
        if (!@rename($source, $pending)) {
            $restored = true;
            foreach ($staged as $original => $file) {
                if (!@rename($file, $original)) $restored = false;
            }
            throw new RuntimeException($restored ? 'Backup deletion canceled' : 'Backup deletion rollback failed');
        }
        $staged[$source] = $pending;
    }

    $cleaned = true;
    foreach ($staged as $path) {
        if (!@unlink($path)) $cleaned = false;
    }
    return $cleaned ? 'backup_deleted' : 'backup_delete_cleanup';
}
