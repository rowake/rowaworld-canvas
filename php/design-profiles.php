<?php

/**
 * Verwaltet Sammlung, Auswahl und Speicherung von Designprofilen und Vorlagen.
 */


require_once __DIR__ . '/config-backups.php';
require_once __DIR__ . '/design-templates.php';

function canvasProfileRegistryPath(): string
{
    return $GLOBALS['conf']['metadir'] . '/rowaworld_canvas/design-profiles.php';
}

function canvasReadProfileRegistry(): array
{
    $path = canvasProfileRegistryPath();
    if (is_link($path)) throw new RuntimeException('Unexpected profile storage');
    if (!is_file($path)) return ['default' => null, 'profiles' => [], 'templates' => []];
    $contents = @file_get_contents($path);
    if (!is_string($contents) || !str_starts_with($contents, CANVAS_BACKUP_FILE_PREFIX)) {
        throw new RuntimeException('Unreadable profile storage');
    }
    $registry = json_decode(substr($contents, strlen(CANVAS_BACKUP_FILE_PREFIX)), true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($registry) || !array_key_exists('default', $registry) || !is_array($registry['profiles'] ?? null)) {
        throw new RuntimeException('Invalid profile storage');
    }
    if (array_key_exists('templates', $registry) && !is_array($registry['templates'])) {
        throw new RuntimeException('Invalid design template storage');
    }
    return $registry + ['templates' => []];
}

function canvasCurrentProfileSettings(): array
{
    $values = [];
    foreach (canvasDesignProfileKeys() as $keys) {
        foreach ($keys as $key) $values[$key] = tpl_getConf($key);
    }
    return canvasSelectDesignProfileSettings($values, CANVAS_DESIGN_PROFILE_SECTIONS);
}

function canvasMatchingProfile(array $registry): ?string
{
    if (!$registry['profiles']) return null;
    $current = canvasCurrentProfileSettings();
    foreach ($registry['profiles'] as $id => $profile) {
        if (canvasProfileSettingsMatch($profile['settings'], $current)) return $id;
    }
    return null;
}

function canvasActiveProfile(array $registry): ?string
{
    $id = (string) tpl_getConf('active_design_profile', '');
    if (!isset($registry['profiles'][$id])) return null;
    return canvasProfileSettingsMatch($registry['profiles'][$id]['settings'], canvasCurrentProfileSettings())
        ? $id : null;
}

function canvasProfileSettingsMatch(array $profile, array $effective): bool
{
    if (!array_key_exists('design_logo', $profile)) unset($effective['design_logo']);
    $scalar = static fn (mixed $value): string => is_bool($value) ? (string) (int) $value : (string) $value;
    return array_map($scalar, $profile) == array_map($scalar, $effective);
}

function canvasProfileSections(array $settings): array
{
    $sections = [];
    foreach (canvasDesignProfileKeys() as $section => $keys) {
        $values = array_intersect_key($settings, array_fill_keys($keys, true));
        if ($values) $sections[$section] = $values;
    }
    return $sections;
}

function canvasProfileRestoreRecord(string $id, array $profile): string
{
    return json_encode([
        'format_version' => 1,
        'template' => 'rowaworld_canvas',
        'template_version' => $profile['template_version'],
        'name' => $profile['name'],
        'profile_id' => $id,
        'settings' => canvasProfileSections($profile['settings']),
    ], JSON_THROW_ON_ERROR);
}

function canvasProfileImageAvailable(string $image): bool
{
    if (!canvasProfileImageIdValid($image)) return false;
    $path = mediaFN($image);
    return auth_quickaclcheck(getNS($image) . ':*') >= AUTH_READ && is_file($path) && is_readable($path);
}

function canvasProfileImageIdValid(string $image): bool
{
    return preg_match('/\.(?:png|jpe?g|gif|webp)$/iD', $image) === 1 && cleanID($image) === $image;
}

function canvasConflictingProfileNames(array $existing, array $incoming): array
{
    $normalizeName = static fn (array $profile): string => utf8_strtolower(trim($profile['name']));
    $names = array_map($normalizeName, $incoming);
    $counts = array_count_values($names);
    $used = array_fill_keys(array_map($normalizeName, $existing), true);
    return array_keys(array_filter($names, static fn (string $name): bool => isset($used[$name]) || $counts[$name] > 1));
}

function canvasProfileDetails(string $name, string $description, string $image, string $existingImage = ''): array
{
    $name = trim($name);
    $description = trim($description);
    $rawImage = trim($image);
    $image = cleanID($rawImage);
    if ($name === '' || utf8_strlen($name) > 120 || utf8_strlen($description) > 500
        || ($rawImage !== '' && !canvasProfileImageAvailable($image)
            && ($image !== $existingImage || !canvasProfileImageIdValid($image)))) {
        throw new InvalidArgumentException('Invalid profile details');
    }
    return ['name' => $name, 'description' => $description, 'image' => $image];
}

function canvasLockProfileRegistry()
{
    $path = canvasProfileRegistryPath();
    $directory = dirname($path);
    if (!is_dir($directory) && !io_mkdir_p($directory)) throw new RuntimeException('Profile directory unavailable');
    $lockPath = $path . '.lock.php';
    if (is_link($lockPath)) throw new RuntimeException('Unexpected profile lock');
    $lock = @fopen($lockPath, 'c');
    if ($lock === false) throw new RuntimeException('Profile lock unavailable');
    if (!flock($lock, LOCK_EX)) {
        fclose($lock);
        throw new RuntimeException('Profile registry busy');
    }
    return $lock;
}

function canvasProfileRegistryContents(array $registry): string
{
    return CANVAS_BACKUP_FILE_PREFIX . json_encode($registry, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE) . "\n";
}

function canvasUpdateProfileRegistry(string $operation, string $id, array $fields): void
{
    $lock = canvasLockProfileRegistry();
    try {
        $registry = canvasReadProfileRegistry();
        $profiles =& $registry['profiles'];
        $templates =& $registry['templates'];
        $templateOperation = in_array($operation, ['template_edit', 'template_delete', 'template_use'], true);
        $entries = $templateOperation ? $templates : $profiles;
        if (!in_array($operation, ['create', 'import', 'bundled_template_use'], true) && !isset($entries[$id])) {
            throw new InvalidArgumentException('Unknown profile');
        }
        switch ($operation) {
            case 'create':
                $profiles[bin2hex(random_bytes(16))] = $fields + [
                    'protected' => false,
                    'template_version' => canvasBackupTemplateVersion(),
                    'settings' => canvasCurrentProfileSettings(),
                ];
                break;
            case 'import':
                if (!$fields || canvasConflictingProfileNames($profiles, $fields)) {
                    throw new DomainException('Conflicting profile names');
                }
                foreach ($fields as $profile) {
                    $profiles[bin2hex(random_bytes(16))] = $profile + ['protected' => false];
                }
                break;
            case 'edit':
                $profiles[$id] = array_replace($profiles[$id], $fields);
                break;
            case 'update_settings':
                if ($id !== (string) tpl_getConf('active_design_profile', '')
                    || !hash_equals(hash('sha256', serialize($profiles[$id])), $fields['revision'] ?? '')) {
                    throw new InvalidArgumentException('Active profile has changed');
                }
                $profiles[$id]['settings'] = canvasCurrentProfileSettings();
                $profiles[$id]['template_version'] = canvasBackupTemplateVersion();
                break;
            case 'copy':
                $profiles[bin2hex(random_bytes(16))] = $fields + ['protected' => false] + $profiles[$id];
                break;
            case 'template_create':
                $templates[bin2hex(random_bytes(16))] = $fields + [
                    'template_version' => $profiles[$id]['template_version'],
                    'settings' => $profiles[$id]['settings'],
                ];
                break;
            case 'template_edit':
                $templates[$id] = array_replace($templates[$id], $fields);
                break;
            case 'template_use':
                $profiles[bin2hex(random_bytes(16))] = $fields + ['protected' => false] + $templates[$id];
                break;
            case 'bundled_template_use':
                $settings = canvasBundledDesignTemplates()[$id] ?? null;
                if ($settings === null) throw new InvalidArgumentException('Unknown bundled design template');
                $profiles[bin2hex(random_bytes(16))] = $fields + [
                    'protected' => false,
                    'template_version' => canvasBackupTemplateVersion(),
                    'settings' => $settings,
                ];
                break;
            case 'template_delete':
                unset($templates[$id]);
                break;
            case 'protect':
                $profiles[$id]['protected'] = !$profiles[$id]['protected'];
                break;
            case 'default':
                $registry['default'] = $registry['default'] === $id ? null : $id;
                break;
            case 'delete':
                if ($profiles[$id]['protected']) throw new InvalidArgumentException('Profile is protected');
                unset($profiles[$id]);
                if ($registry['default'] === $id) $registry['default'] = null;
                break;
            default:
                throw new InvalidArgumentException('Unknown profile operation');
        }

        $contents = canvasProfileRegistryContents($registry);
        $path = canvasProfileRegistryPath();
        $stage = $path . '.' . bin2hex(random_bytes(12)) . '.php';
        try {
            if (@file_put_contents($stage, $contents) !== strlen($contents) || !@rename($stage, $path)) {
                throw new RuntimeException('Could not save profiles');
            }
        } finally {
            if (is_file($stage)) @unlink($stage);
        }
    } finally {
        fclose($lock);
    }
}
