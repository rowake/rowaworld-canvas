<?php

/**
 * Liest JSON-Sicherungen ein und prüft Metadaten sowie Werte vor dem Speichern.
 */


use dokuwiki\plugin\config\core\Configuration;

require_once __DIR__ . '/config-restore.php';

const CANVAS_BACKUP_IMPORT_LIMIT = 8 * 1024 * 1024;

function canvasReadBackupUpload(array $file): string
{
    $path = $file['tmp_name'] ?? null;
    if (($file['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($path) || !is_uploaded_file($path)) {
        throw new InvalidArgumentException('Backup upload unavailable');
    }
    $json = file_get_contents($path, false, null, 0, CANVAS_BACKUP_IMPORT_LIMIT + 1);
    if ($json === false || strlen($json) > CANVAS_BACKUP_IMPORT_LIMIT) {
        throw new InvalidArgumentException('Unreadable or oversized backup');
    }
    return $json;
}

function canvasImportBackupRecord(string $json): array
{
    $record = canvasRestoreRecord($json);
    $name = canvasBackupValidName($record['name']);
    $description = $record['description'] ?? '';
    $createdAt = $record['created_at'] ?? null;
    $protected = $record['protected'] ?? false;
    if (!is_string($description) || utf8_strlen($description) > 500 || !is_bool($protected)
        || !is_string($createdAt) || !preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:Z|[+-]\d{2}:\d{2})$/D', $createdAt)) {
        throw new InvalidArgumentException('Invalid backup metadata');
    }
    $date = DateTimeImmutable::createFromFormat(DATE_ATOM, $createdAt);
    $errors = DateTimeImmutable::getLastErrors();
    $expectedDate = str_ends_with($createdAt, 'Z') ? substr($createdAt, 0, -1) . '+00:00' : $createdAt;
    if ($date === false || ($errors['warning_count'] ?? 0) || ($errors['error_count'] ?? 0)
        || $date->format(DATE_ATOM) !== $expectedDate) {
        throw new InvalidArgumentException('Invalid backup date');
    }

    $configuration = new Configuration();
    try {
        $settings = $configuration->getSettings() + $configuration->getUndefined();
        $values = array_merge(...array_values($record['settings']));
        if ($values) canvasValidateImportedSettings($values, $settings);
        elseif (!isset($record['design_registry'])) throw new InvalidArgumentException('No settings to import');
        if (isset($record['design_registry'])) {
            foreach ([...$record['design_registry']['profiles'], ...$record['design_registry']['templates']] as $entry) {
                canvasValidateImportedSettings($entry['settings'], $settings);
            }
        }
    } catch (UnexpectedValueException $exception) {
        throw new InvalidArgumentException('Invalid imported settings', 0, $exception);
    }

    $origin = $record['original_kind'] ?? $record['kind'] ?? 'manual';
    $payload = [
        'format_version' => $record['format_version'],
        'template' => $record['template'],
        'template_version' => $record['template_version'],
        'name' => $name,
        'description' => $description,
        'kind' => 'imported',
        'original_kind' => is_string($origin) && isset(CANVAS_BACKUP_KIND_LABELS[$origin]) ? $origin : 'manual',
        'created_at' => $date->format(DATE_ATOM),
        'protected' => $protected,
        'settings' => $record['settings'],
    ];
    if (isset($record['design_registry'])) $payload['design_registry'] = $record['design_registry'];
    return $payload;
}
