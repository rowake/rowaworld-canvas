<?php

/**
 * Prüft Sicherungen, plant Änderungen und schreibt ausgewählte Einstellungen zurück.
 */


use dokuwiki\plugin\config\core\Configuration;
use dokuwiki\plugin\config\core\Setting\SettingNumeric;
use dokuwiki\plugin\config\core\Setting\SettingOnoff;
use dokuwiki\plugin\config\core\Setting\SettingString;

require_once __DIR__ . '/design-profiles.php';
require_once __DIR__ . '/config-backup-rotation.php';
require_once __DIR__ . '/config-backup-profiles.php';
require_once __DIR__ . '/design-logo.php';
require_once __DIR__ . '/layout-breakpoints.php';
require_once __DIR__ . '/footer-layout.php';
require_once __DIR__ . '/widgets.php';
require_once __DIR__ . '/navigation-menus.php';

/**
 * Liest den Sicherungsdatensatz und prüft Version, Format und zulässige Felder.
 *
 * @param string $json Inhalt der JSON-Sicherung.
 * @param array<string, list<string>>|null $allowed Erlaubte Schlüssel je Bereich. Ohne Vorgabe gilt der aktuelle Sicherungsumfang.
 * @return array Validierter Datensatz mit der ursprünglichen Versionsangabe.
 * @throws UnexpectedValueException Wenn Template, Format oder Version nicht unterstützt werden.
 * @throws InvalidArgumentException Wenn Daten oder Einstellungsschlüssel ungültig sind.
 * @throws JsonException Wenn der Inhalt kein gültiges JSON ist.
 */
function canvasRestoreRecord(string $json, ?array $allowed = null): array
{
    $record = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    $currentVersion = canvasBackupTemplateVersion();
    // Diese Versionen verwenden dasselbe Sicherungsformat und kompatible Einstellungen.
    $compatibleVersions = match ($currentVersion) {
        '1.1.4' => ['1.1.4', '1.1.3', '1.1.2', '1.1.1', '1.1.0', '1.0.6', '1.0.5', '1.0.4', '1.0.3', '1.0.2'],
        '1.1.3' => ['1.1.3', '1.1.2', '1.1.1', '1.1.0', '1.0.6', '1.0.5', '1.0.4', '1.0.3', '1.0.2'],
        '1.1.2' => ['1.1.2', '1.1.1', '1.1.0', '1.0.6', '1.0.5', '1.0.4', '1.0.3', '1.0.2'],
        '1.1.1' => ['1.1.1', '1.1.0', '1.0.6', '1.0.5', '1.0.4', '1.0.3', '1.0.2'],
        '1.1.0' => ['1.1.0', '1.0.6', '1.0.5', '1.0.4', '1.0.3', '1.0.2'],
        '1.0.6' => ['1.0.6', '1.0.5', '1.0.4', '1.0.3', '1.0.2'],
        '1.0.5' => ['1.0.5', '1.0.4', '1.0.3', '1.0.2'],
        '1.0.4' => ['1.0.4', '1.0.3', '1.0.2'],
        '1.0.3' => ['1.0.3', '1.0.2'],
        default => [$currentVersion],
    };
    if (!is_array($record) || ($record['format_version'] ?? null) !== 1
        || ($record['template'] ?? null) !== 'rowaworld_canvas'
        || !in_array($record['template_version'] ?? null, $compatibleVersions, true)) {
        throw new UnexpectedValueException('Incompatible backup');
    }
    if (!is_string($record['name'] ?? null)
        || !is_array($record['settings'] ?? null) || (!$record['settings'] && !isset($record['design_registry']))) {
        throw new InvalidArgumentException('Invalid backup data');
    }

    canvasValidateGroupedSettings($record['settings'], $allowed ?? canvasBackupKeys());
    if (array_key_exists('design_registry', $record)) canvasValidateBackupProfileRegistry($record['design_registry']);
    return $record;
}

function canvasValidateGroupedSettings(array $groups, array $allowed): void
{
    foreach ($groups as $section => $values) {
        if (!isset($allowed[$section]) || !is_array($values)) throw new InvalidArgumentException('Unknown backup section');
        foreach ($values as $key => $value) {
            if (!in_array($key, $allowed[$section], true)
                || !(is_string($value) || is_int($value) || is_bool($value))) {
                throw new InvalidArgumentException('Invalid backup setting');
            }
        }
    }
}

function canvasValidateImportedSettings(array $values, array $settings): void
{
    if (!$values) throw new InvalidArgumentException('No settings to import');
    foreach ($values as $key => $value) {
        $setting = $settings['tpl____rowaworldcanvas____' . $key] ?? null;
        if ($setting === null && $key === 'copyright' && is_string($value)) continue;
        $input = is_bool($value) ? (string) (int) $value : (string) $value;
        if ($setting === null || ($setting instanceof SettingNumeric && !preg_match('/^(?:0|[1-9][0-9]{0,9})$/D', $input))
            || ($setting instanceof SettingOnoff && $input !== '0' && $input !== '1')) {
            throw new InvalidArgumentException('Invalid imported setting');
        }
        $current = tpl_getConf($key, null);
        $current = is_bool($current) ? (string) (int) $current : $current;
        if ($current !== null && (string) $current === $input) continue;

        $validator = clone $setting;
        $validator->initialize('canvas-import-validation');
        if (!$validator->update($input) || $validator->hasError()) {
            throw new InvalidArgumentException('Invalid imported value');
        }
    }
    canvasRestoreValidateChanges($values, false);
}

function canvasRestoreConfigPath(): string
{
    $files = $GLOBALS['config_cascade']['main']['local'];
    $path = end($files);
    if (!is_string($path) || $path === '') throw new RuntimeException('Configuration file unavailable');
    return $path;
}

function canvasRestoreFileHash(string $path): ?string
{
    clearstatcache(true, $path);
    if (is_link($path)) throw new RuntimeException('Configuration file is a symbolic link');
    if (!file_exists($path)) return null;
    $hash = is_file($path) ? @hash_file('sha256', $path) : false;
    if ($hash === false) throw new RuntimeException('Configuration file unreadable');
    return $hash;
}

/**
 * Erstellt eine Prüfkennung aus der Sicherung und ihren aktuellen Zieldateien.
 *
 * Beim Anwenden lässt sich damit erkennen, ob sich die Konfiguration seit der Vorschau geändert hat.
 */
function canvasRestoreRevision(string $json, bool $includeRegistry = false): string
{
    $cascade = $GLOBALS['config_cascade']['main'];
    $revisions = [];
    foreach ([...$cascade['local'], ...$cascade['protected']] as $path) {
        $revisions[] = canvasRestoreFileHash($path);
    }
    if ($includeRegistry) $revisions[] = canvasRestoreFileHash(canvasProfileRegistryPath());
    return hash('sha256', $json . json_encode($revisions, JSON_THROW_ON_ERROR));
}

/**
 * Vergleicht die gesicherten Werte mit der aktiven Konfiguration.
 *
 * @return array Plan je Bereich mit geänderten Werten und schreibgeschützten Schlüsseln.
 */
function canvasRestoreChanges(array $groups, Configuration $configuration): array
{
    $result = [];
    $settings = $configuration->getSettings() + $configuration->getUndefined();
    foreach ($groups as $section => $values) {
        $result[$section] = ['changes' => [], 'protected' => []];
        foreach ($values as $key => $value) {
            $setting = $settings['tpl____rowaworldcanvas____' . $key] ?? null;
            if ($setting?->isProtected()) {
                $result[$section]['protected'][] = $key;
            } else {
                $current = tpl_getConf($key, null);
                if ($current === null || (string) (is_bool($current) ? (int) $current : $current)
                    !== (string) (is_bool($value) ? (int) $value : $value)) {
                    $result[$section]['changes'][$key] = $value;
                }
            }
        }
    }
    return $result;
}

function canvasRestoreMissingFonts(array $changes): array
{
    return array_keys(array_filter(
        canvasDesignProfileFontDependencies($changes),
        static fn (array $font): bool => !$font['available']
    ));
}

function canvasRestoreValidateChanges(array $changes, bool $requireResources = true): void
{
    if (isset($changes['backup_automatic_limit']) && canvasBackupAutomaticLimit($changes['backup_automatic_limit']) === null) {
        throw new InvalidArgumentException('Invalid automatic backup limit');
    }
    $effective = static fn (string $key): mixed => $changes[$key] ?? tpl_getConf($key);
    if (isset($changes['layout_breakpoint_tablet']) || isset($changes['layout_breakpoint_desktop'])) {
        if (canvasValidateBreakpoints($effective('layout_breakpoint_tablet'), $effective('layout_breakpoint_desktop')) === null) {
            throw new InvalidArgumentException('Invalid layout boundaries');
        }
    }
    if ((isset($changes['footer_copyright_year_mode']) || isset($changes['footer_copyright_start_year']))
        && $effective('footer_copyright_year_mode') === 'range'
        && !canvasFooterCopyrightYearValid((string) $effective('footer_copyright_start_year'), (int) date('Y'))) {
        throw new InvalidArgumentException('Invalid copyright start year');
    }
    foreach (['footer_copyright_url', 'footer_tagline_url'] as $key) {
        if (isset($changes[$key]) && $changes[$key] !== '' && !canvasExternalNavigationUrl((string) $changes[$key])) {
            throw new InvalidArgumentException('Invalid footer URL');
        }
    }
    if (isset($changes['widgets'])) canvasReadWidgets((string) $changes['widgets'], validateContent: true);
    if (isset($changes['color_palette_library'])) {
        require_once __DIR__ . '/base-colors.php';
        try {
            canvasReadColorPalettes((string) $changes['color_palette_library']);
        } catch (JsonException $exception) {
            throw new InvalidArgumentException('Invalid palette library', 0, $exception);
        }
    }
    if (isset($changes['widget_templates'])) canvasReadWidgetTemplates((string) $changes['widget_templates']);
    if (isset($changes['navigation_menus'])) canvasReadNavigationMenus((string) $changes['navigation_menus']);
    foreach (array_keys(CANVAS_SIDEBAR_ASSIGNED_DEFAULTS) as $option) {
        $key = 'sidebar_assigned_module_' . $option;
        if (isset($changes[$key]) && canvasSidebarAssignedValues((string) $changes[$key], $option) === null) {
            throw new InvalidArgumentException('Invalid assigned sidebar value');
        }
    }
    if (isset($changes['footer_widget_order'])) {
        $order = json_decode((string) $changes['footer_widget_order'], true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($order) || !array_is_list($order) || count(array_filter($order, 'is_string')) !== count($order)
            || count(array_unique($order)) !== count($order)) {
            throw new InvalidArgumentException('Invalid widget order');
        }
    }
    if ($requireResources && canvasRestoreMissingFonts($changes)) throw new InvalidArgumentException('Required fonts are missing');
    if ($requireResources && isset($changes['design_logo']) && $changes['design_logo'] !== ''
        && canvasDesignLogoRecord((string) $changes['design_logo']) === null) {
        throw new InvalidArgumentException('Required logo is missing');
    }
}

function canvasWriteRestoredConfig(string $path, string $contents, ?string $before): void
{
    $stage = $path . '.canvas-restore-' . bin2hex(random_bytes(12)) . '.php';
    $file = @fopen($stage, 'xb');
    if ($file === false) throw new RuntimeException('Could not stage configuration');
    try {
        try {
            $written = fwrite($file, $contents);
            if ($written !== strlen($contents) || !fflush($file)) {
                throw new RuntimeException('Could not write staged configuration');
            }
        } finally {
            fclose($file);
        }
        $permissions = $before === null ? ($GLOBALS['conf']['fperm'] ?? 0) : fileperms($path);
        if ($permissions && !@chmod($stage, $permissions & 0777)) {
            throw new RuntimeException('Could not preserve configuration permissions');
        }
        if (canvasRestoreFileHash($path) !== $before || !@rename($stage, $path)) {
            throw new RuntimeException('Could not replace the configuration');
        }
    } finally {
        if (is_file($stage)) @unlink($stage);
    }
    if (function_exists('opcache_invalidate')) @opcache_invalidate($path, true);
}

/**
 * Wendet die ausgewählten Bereiche oder Einzelwerte nach der Vorschau an.
 *
 * @return bool Ob Einstellungen oder die Profilregistrierung geändert wurden.
 */
function canvasRestoreApply(
    string $json,
    array $sections,
    string $revision,
    string $backupName,
    string $backupKind = 'before_restore',
    ?array $allowed = null,
    ?string $activeProfile = null,
    array $individual = []
): bool
{
    $record = canvasRestoreRecord($json, $allowed);
    $restoreRegistry = in_array('design_registry', $sections, true);
    if ($restoreRegistry && !isset($record['design_registry'])) throw new InvalidArgumentException('Design registry missing');
    $lock = $restoreRegistry ? canvasLockProfileRegistry() : null;
    try {
        $registry = null;
        if ($restoreRegistry) {
            $current = canvasReadProfileRegistry();
            $snapshot = canvasRestoreProfileRegistry($record['design_registry'], $current);
            if ($current !== $snapshot) $registry = $snapshot;
            $sections = array_values(array_filter($sections, static fn (mixed $section): bool => $section !== 'design_registry'));
        }
        return canvasApplyRestoreRecord($json, $record, $sections, $revision, $backupName, $backupKind, $activeProfile, $individual,
            $registry, $restoreRegistry);
    } finally {
        if ($lock !== null) fclose($lock);
    }
}

function canvasApplyRestoreRecord(
    string $json,
    array $record,
    array $sections,
    string $revision,
    string $backupName,
    string $backupKind,
    ?string $activeProfile,
    array $individual,
    ?array $registry,
    bool $restoreRegistry
): bool {
    foreach ($sections as $section) {
        if (!is_string($section) || !array_key_exists($section, $record['settings'])) {
            throw new InvalidArgumentException('Unknown restore section');
        }
    }
    if (!$sections && !$individual && !$restoreRegistry) throw new InvalidArgumentException('No restore settings selected');

    if ($individual) {
        $keys = array_merge(...array_values($record['settings']));
        foreach ($individual as $key) {
            if (!is_string($key) || !array_key_exists($key, $keys)) {
                throw new InvalidArgumentException('Unknown restore setting');
            }
        }
    }

    $path = canvasRestoreConfigPath();
    $before = canvasRestoreFileHash($path);
    $includeRegistry = isset($record['design_registry']);
    if (!hash_equals(canvasRestoreRevision($json, $includeRegistry), $revision)) throw new RuntimeException('Preview is outdated');
    $configuration = new Configuration();

    $selected = array_intersect_key($record['settings'], array_flip($sections));
    if ($individual) {
        $wanted = array_fill_keys($individual, true);
        foreach (array_diff_key($record['settings'], $selected) as $section => $values) {
            $values = array_intersect_key($values, $wanted);
            if ($values) $selected[$section] = $values;
        }
    }
    $plan = canvasRestoreChanges($selected, $configuration);
    $changes = array_merge(...array_column($plan, 'changes'));
    if ($activeProfile !== null) {
        $profileValues = array_merge(...array_values($record['settings']));
        $effectiveValues = array_replace(canvasCurrentProfileSettings(), $changes);
        if (!canvasProfileSettingsMatch($profileValues, $effectiveValues)) {
            throw new InvalidArgumentException('Profile cannot be fully applied');
        }
        if (tpl_getConf('active_design_profile', '') !== $activeProfile) {
            $changes['active_design_profile'] = $activeProfile;
        }
    }
    if (!$changes && $registry === null) return false;
    if ($changes && $configuration->isLocked()) throw new RuntimeException('Configuration is read-only');
    canvasRestoreValidateChanges($changes);

    // Old backups store widget display options in the global page information settings.
    if (isset($changes['widgets'])) {
        $widgets = canvasReadWidgets((string) $changes['widgets'], validateContent: true);
        $migrated = canvasMigrateWidgetPageInfo($widgets, canvasPageInfoOptionsFromConfig($changes));
        if ($migrated !== $widgets) {
            $changes['widgets'] = json_encode($migrated, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        }
    }

    $settings = $configuration->getSettings() + $configuration->getUndefined();
    foreach ($changes as $key => $value) {
        $name = 'tpl____rowaworldcanvas____' . $key;
        if ($key === 'copyright' && !isset($settings[$name])) {
            $settings[$name] = new SettingString($name);
            $settings[$name]->initialize(null, (string) $value);
            continue;
        }
        if (!isset($settings[$name])) throw new InvalidArgumentException('Setting is not supported');
        $setting = $settings[$name];
        if ($setting instanceof SettingOnoff && !in_array($value, [false, true, 0, 1, '0', '1'], true)) {
            throw new InvalidArgumentException('Invalid toggle setting');
        }
        $input = is_bool($value) ? (string) (int) $value : (string) $value;
        if (!$setting->update($input) || $setting->hasError()) throw new InvalidArgumentException('Invalid setting value');
    }

    $contents = null;
    if ($changes) {
        $contents = "<?php\n// Generated by RoWaWorld Canvas configuration restore.\n";
        foreach ($settings as $key => $setting) {
            if ($setting->shouldBeSaved() || ($key === 'tpl____rowaworldcanvas____copyright' && array_key_exists('copyright', $changes))) {
                $contents .= $setting->out('conf', 'php');
            }
        }
    }
    if (!hash_equals(canvasRestoreRevision($json, $includeRegistry), $revision)) throw new RuntimeException('Preview is outdated');
    $limit = canvasBackupAutomaticLimit($changes['backup_automatic_limit'] ?? tpl_getConf('backup_automatic_limit'));
    canvasWithAutomaticBackup($backupName, $backupKind,
        static fn () => canvasWriteRestoration($path, $contents, $before, $registry), $limit);
    return true;
}

/**
 * Schreibt die wiederhergestellte Konfiguration und bei Bedarf die Profilregistrierung.
 *
 * Scheitert anschließend das Schreiben der Konfiguration, wird die Registrierungsänderung rückgängig gemacht.
 */
function canvasWriteRestoration(string $path, ?string $contents, ?string $before, ?array $registry): void
{
    $registryPath = canvasProfileRegistryPath();
    $registryBefore = null;
    $original = null;
    $replacementHash = null;
    if ($registry !== null) {
        $registryBefore = canvasRestoreFileHash($registryPath);
        if ($registryBefore !== null) {
            $original = @file_get_contents($registryPath);
            if ($original === false || hash('sha256', $original) !== $registryBefore) {
                throw new RuntimeException('Could not read design registry');
            }
        }
        $replacement = canvasProfileRegistryContents($registry);
        canvasWriteRestoredConfig($registryPath, $replacement, $registryBefore);
        $replacementHash = hash('sha256', $replacement);
    }
    try {
        if ($contents !== null) canvasWriteRestoredConfig($path, $contents, $before);
    } catch (RuntimeException $exception) {
        if ($replacementHash !== null) {
            if ($registryBefore === null) {
                if (canvasRestoreFileHash($registryPath) !== $replacementHash || !@unlink($registryPath)) {
                    throw new RuntimeException('Design registry rollback failed', 0, $exception);
                }
            } else {
                canvasWriteRestoredConfig($registryPath, $original, $replacementHash);
            }
        }
        throw $exception;
    }
}
