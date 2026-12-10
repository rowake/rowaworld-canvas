<?php

/**
 * Erstellt, liest und listet lokale Sicherungen der Template-Konfiguration.
 */


require_once __DIR__ . '/design-profile-scope.php';

const CANVAS_BACKUP_SECTIONS = ['general', ...CANVAS_DESIGN_PROFILE_SECTIONS];
const CANVAS_BACKUP_AREAS = [...CANVAS_BACKUP_SECTIONS, 'design_registry'];
const CANVAS_BACKUP_KIND_LABELS = [
    'manual' => 'backup_kind_manual',
    'before_restore' => 'backup_kind_before_restore',
    'before_profile' => 'backup_kind_before_profile',
    'before_save' => 'backup_kind_before_save',
    'before_reset' => 'backup_kind_before_reset',
    'imported' => 'backup_kind_imported',
];
const CANVAS_BACKUP_SORTS = ['newest', 'oldest', 'name_asc', 'name_desc', 'size_desc', 'size_asc'];
const CANVAS_AUTOMATIC_BACKUP_KINDS = ['before_save', 'before_profile', 'before_restore', 'before_reset'];
const CANVAS_AUTOMATIC_BACKUP_DEFAULT_LIMIT = 10;
const CANVAS_BACKUP_FILE_PREFIX = "<?php exit; __halt_compiler();\n";

class CanvasAutomaticBackupException extends RuntimeException
{
}

function canvasBackupKeys(): array
{
    $grouped = array_fill_keys(CANVAS_BACKUP_SECTIONS, []);
    $profileSections = canvasDesignProfileKeys();
    $profileKeys = [];
    foreach ($profileSections as $section => $keys) {
        foreach ($keys as $key) $profileKeys[$key] = $section;
    }

    $conf = [];
    require __DIR__ . '/../conf/default.php';
    foreach (array_keys($conf) as $key) {
        $section = $profileKeys[$key] ?? match (true) {
            str_starts_with($key, 'color_') => 'colors',
            str_starts_with($key, 'sidebar_') => 'sidebar',
            str_starts_with($key, 'footer_') => 'footer',
            $key === 'page_areas' => 'layout',
            preg_match('/^(?:search|toc|breadcrumb|sitemap|tools|navigation)_/', $key) === 1 => 'navigation',
            default => 'general',
        };
        $grouped[$section][] = $key;
    }
    return $grouped;
}

function canvasBackupTemplateVersion(): string
{
    $info = file_get_contents(__DIR__ . '/../template.info.txt');
    if ($info === false || !preg_match('/^version\h+(\S+)\h*\r?$/m', $info, $match)) {
        throw new RuntimeException('Template version unavailable');
    }
    return $match[1];
}

function canvasBackupPayload(string $name, string $description, array $sections, string $kind = 'manual'): array
{
    $name = canvasBackupValidName($name);
    $description = trim($description);
    if (utf8_strlen($description) > 500) {
        throw new InvalidArgumentException('Invalid backup metadata');
    }
    foreach ($sections as $section) {
        if (!is_string($section) || !in_array($section, CANVAS_BACKUP_AREAS, true)) {
            throw new InvalidArgumentException('Unknown backup section');
        }
    }
    if (!$sections) throw new InvalidArgumentException('No backup sections selected');

    $settings = [];
    foreach (canvasBackupKeys() as $section => $keys) {
        if (!in_array($section, $sections, true)) continue;
        $settings[$section] = [];
        foreach ($keys as $key) {
            $value = tpl_getConf($key, null);
            if (is_string($value) || is_int($value) || is_bool($value)) {
                $settings[$section][$key] = $value;
            }
        }
    }

    $payload = [
        'format_version' => 1,
        'template' => 'rowaworld_canvas',
        'template_version' => canvasBackupTemplateVersion(),
        'kind' => $kind,
        'created_at' => gmdate(DATE_ATOM),
        'name' => $name,
        'description' => $description,
        'settings' => $settings,
    ];
    if (in_array('design_registry', $sections, true)) {
        require_once __DIR__ . '/design-profiles.php';
        $payload['design_registry'] = canvasReadProfileRegistry();
    }
    return $payload;
}

function canvasBackupValidName(string $name): string
{
    $name = trim($name);
    if ($name === '' || utf8_strlen($name) > 120) throw new InvalidArgumentException('Invalid backup name');
    return $name;
}

function canvasBackupDirectory(): string
{
    return $GLOBALS['conf']['metadir'] . '/rowaworld_canvas/backups';
}

function canvasBackupStore(array $payload): string
{
    $directory = canvasBackupDirectory();
    if (!is_dir($directory) && !io_mkdir_p($directory)) {
        throw new RuntimeException('Backup directory unavailable');
    }

    $id = bin2hex(random_bytes(16));
    if (in_array($payload['kind'] ?? '', CANVAS_AUTOMATIC_BACKUP_KINDS, true)) $payload['created_precise'] = microtime(true);
    canvasBackupWrite($id, $payload);
    return $id;
}

function canvasBackupWrite(string $id, array $payload): void
{
    if (!preg_match('/^[a-f0-9]{32}$/D', $id)) throw new InvalidArgumentException('Invalid backup ID');
    $directory = canvasBackupDirectory();
    $target = $directory . '/' . $id . '.php';
    $pending = $directory . '/pending-' . bin2hex(random_bytes(16)) . '.php';
    $contents = CANVAS_BACKUP_FILE_PREFIX
        . json_encode($payload, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        . "\n";
    $file = @fopen($pending, 'xb');
    if ($file === false) throw new RuntimeException('Could not open backup file');
    try {
        try {
            $written = fwrite($file, $contents);
        } finally {
            fclose($file);
        }
        if ($written !== strlen($contents) || !@rename($pending, $target)) {
            throw new RuntimeException('Could not save backup file');
        }
    } finally {
        if (is_file($pending)) @unlink($pending);
    }
}

function canvasBackupRead(string $id): ?string
{
    if (!preg_match('/^[a-f0-9]{32}$/D', $id)) return null;
    $path = canvasBackupDirectory() . '/' . $id . '.php';
    if (!is_file($path) || is_link($path)) return null;
    $file = @file_get_contents($path);
    return is_string($file) && str_starts_with($file, CANVAS_BACKUP_FILE_PREFIX)
        ? substr($file, strlen(CANVAS_BACKUP_FILE_PREFIX))
        : null;
}

function canvasBackupParseRecord(string $contents): ?array
{
    $record = json_decode($contents, true);
    return is_array($record) && is_string($record['name'] ?? null) && is_string($record['created_at'] ?? null)
        && is_string($record['template_version'] ?? null) && is_array($record['settings'] ?? null) ? $record : null;
}

function canvasBackupList(): array
{
    $backups = [];
    foreach (glob(canvasBackupDirectory() . '/*.php') ?: [] as $path) {
        $id = basename($path, '.php');
        $contents = canvasBackupRead($id);
        if ($contents === null) continue;
        $record = canvasBackupParseRecord($contents);
        if ($record === null) continue;
        $timestamp = strtotime($record['created_at']);
        $precise = $record['created_precise'] ?? null;
        $backups[$id] = [
            'name' => $record['name'],
            'description' => is_string($record['description'] ?? null) ? $record['description'] : '',
            'kind' => is_string($record['kind'] ?? null) ? $record['kind'] : 'manual',
            'created_at' => $record['created_at'],
            'timestamp' => $timestamp,
            'created_precise' => is_numeric($precise) && (int) $precise === $timestamp ? (float) $precise : (float) $timestamp,
            'size' => strlen(CANVAS_BACKUP_FILE_PREFIX) + strlen($contents),
            'protected' => ($record['protected'] ?? false) === true,
            'template_version' => $record['template_version'],
            'sections' => isset($record['design_registry']) ? [...array_keys($record['settings']), 'design_registry'] : array_keys($record['settings']),
        ];
    }
    return $backups;
}

function canvasFilterBackups(array $backups, string $search, string $kind, string $section, string $sort): array
{
    $needle = utf8_strtolower($search);
    $matches = array_filter($backups, static fn (array $backup): bool =>
        ($needle === '' || str_contains(utf8_strtolower($backup['name']), $needle)
            || str_contains(utf8_strtolower($backup['description']), $needle))
        && ($kind === '' || $backup['kind'] === $kind)
        && ($section === '' || in_array($section, $backup['sections'], true))
    );
    uasort($matches, static function (array $a, array $b) use ($sort): int {
        $timeA = $a['timestamp'] === false ? PHP_INT_MIN : $a['timestamp'];
        $timeB = $b['timestamp'] === false ? PHP_INT_MIN : $b['timestamp'];
        $newestFirst = $timeB <=> $timeA;
        $order = match ($sort) {
            'oldest' => $timeA <=> $timeB,
            'name_asc' => strnatcmp(utf8_strtolower($a['name']), utf8_strtolower($b['name'])),
            'name_desc' => strnatcmp(utf8_strtolower($b['name']), utf8_strtolower($a['name'])),
            'size_asc' => $a['size'] <=> $b['size'],
            'size_desc' => $b['size'] <=> $a['size'],
            default => $newestFirst,
        };
        return $order ?: $newestFirst;
    });
    return $matches;
}
