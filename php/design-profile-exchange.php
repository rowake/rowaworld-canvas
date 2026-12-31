<?php

/**
 * Verarbeitet den JSON-Austausch von Designprofilen.
 */


use dokuwiki\plugin\config\core\Configuration;

require_once __DIR__ . '/config-restore.php';

const CANVAS_PROFILE_IMPORT_LIMIT = 2 * 1024 * 1024;

function canvasExportDesignProfiles(array $ids): string
{
    if (!$ids) throw new InvalidArgumentException('No profiles selected');

    $registry = canvasReadProfileRegistry();
    $profiles = [];
    foreach ($ids as $id) {
        if (!is_string($id) || !preg_match('/^[a-f0-9]{32}$/D', $id) || !isset($registry['profiles'][$id])) {
            throw new InvalidArgumentException('Unknown profile');
        }
        if (isset($profiles[$id])) continue;
        $profile = $registry['profiles'][$id];
        $settings = canvasSelectDesignProfileSettings($profile['settings'], CANVAS_DESIGN_PROFILE_SECTIONS);
        $fonts = canvasDesignProfileFontDependencies($settings);
        $profiles[$id] = [
            'name' => $profile['name'],
            'description' => $profile['description'],
            'preview_image' => $profile['image'],
            'template_version' => $profile['template_version'],
            'settings' => canvasProfileSections($settings),
            'font_references' => array_keys($fonts),
        ];
    }

    return json_encode([
        'format_version' => 1,
        'template' => 'rowaworld_canvas',
        'kind' => 'design_profiles',
        'profiles' => array_values($profiles),
    ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
}

function canvasDesignProfileUploadPath(array $file): string
{
    $path = $file['tmp_name'] ?? null;
    if (($file['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($path) || !is_uploaded_file($path)) {
        throw new InvalidArgumentException('Upload unavailable');
    }
    return $path;
}

function canvasImportDesignProfiles(string $json): array
{
    if (strlen($json) > CANVAS_PROFILE_IMPORT_LIMIT) throw new InvalidArgumentException('Profile file too large');
    $document = json_decode($json, true, 32, JSON_THROW_ON_ERROR);
    if (!is_array($document) || ($document['template'] ?? null) !== 'rowaworld_canvas'
        || ($document['format_version'] ?? null) !== 1 || ($document['kind'] ?? null) !== 'design_profiles') {
        throw new UnexpectedValueException('Incompatible profile format');
    }
    $profiles = $document['profiles'] ?? null;
    if (!is_array($profiles) || !$profiles || !array_is_list($profiles)) {
        throw new InvalidArgumentException('Invalid profile list');
    }

    $configuration = new Configuration();
    $settings = $configuration->getSettings();
    $allowed = canvasDesignProfileKeys();
    $version = canvasBackupTemplateVersion();
    $compatibleVersions = match ($version) {
        '1.1.4' => ['1.1.4', '1.1.3', '1.1.2', '1.1.1', '1.1.0', '1.0.6', '1.0.5', '1.0.4', '1.0.3'],
        '1.1.3' => ['1.1.3', '1.1.2', '1.1.1', '1.1.0', '1.0.6', '1.0.5', '1.0.4', '1.0.3'],
        '1.1.2' => ['1.1.2', '1.1.1', '1.1.0', '1.0.6', '1.0.5', '1.0.4', '1.0.3'],
        '1.1.1' => ['1.1.1', '1.1.0', '1.0.6', '1.0.5', '1.0.4', '1.0.3'],
        '1.1.0' => ['1.1.0', '1.0.6', '1.0.5', '1.0.4', '1.0.3'],
        '1.0.6' => ['1.0.6', '1.0.5', '1.0.4', '1.0.3'],
        '1.0.5' => ['1.0.5', '1.0.4', '1.0.3'],
        '1.0.4' => ['1.0.4', '1.0.3'],
        default => [$version],
    };
    $result = [];
    foreach ($profiles as $profile) {
        if (!is_array($profile) || !is_string($profile['name'] ?? null)
            || !is_string($profile['description'] ?? null) || !is_string($profile['preview_image'] ?? null)
            || !is_array($profile['settings'] ?? null) || !$profile['settings']) {
            throw new InvalidArgumentException('Invalid profile fields');
        }
        if (!in_array($profile['template_version'] ?? null, $compatibleVersions, true)) {
            throw new UnexpectedValueException('Incompatible template version');
        }
        $details = canvasProfileDetails($profile['name'], $profile['description'], '');
        $image = $profile['preview_image'];
        if ($image !== '' && !canvasProfileImageIdValid($image)) throw new InvalidArgumentException('Invalid preview image ID');

        canvasValidateGroupedSettings($profile['settings'], $allowed);
        $values = [];
        foreach ($profile['settings'] as $group) {
            foreach ($group as $key => $value) {
                if (array_key_exists($key, $values) && $values[$key] !== $value) {
                    throw new InvalidArgumentException('Conflicting setting values');
                }
                $values[$key] = $value;
            }
        }
        canvasValidateImportedSettings($values, $settings);
        $details['image'] = $image;
        $result[] = $details + ['template_version' => $version, 'settings' => $values];
    }
    return $result;
}
