<?php

/**
 * Prüft und verarbeitet die in einer Konfigurationssicherung enthaltene Profilregistrierung.
 */


require_once __DIR__ . '/design-profiles.php';

function canvasValidateBackupProfileRegistry(mixed $registry): void
{
    if (!is_array($registry) || !is_array($registry['profiles'] ?? null) || !is_array($registry['templates'] ?? null)
        || !array_key_exists('default', $registry)) {
        throw new InvalidArgumentException('Invalid design registry');
    }
    $default = $registry['default'];
    if ($default !== null && (!is_string($default) || !isset($registry['profiles'][$default]))) {
        throw new InvalidArgumentException('Invalid default profile');
    }
    $allowed = array_fill_keys(array_merge(...array_values(canvasDesignProfileKeys())), true);
    foreach (['profiles', 'templates'] as $group) {
        foreach ($registry[$group] as $id => $entry) {
            if (!preg_match('/^[a-f0-9]{32}$/D', (string) $id) || !is_array($entry)
                || !is_string($entry['name'] ?? null) || trim($entry['name']) === '' || utf8_strlen($entry['name']) > 120
                || !is_string($entry['description'] ?? null) || utf8_strlen($entry['description']) > 500
                || !is_string($entry['image'] ?? null) || ($entry['image'] !== '' && !canvasProfileImageIdValid($entry['image']))
                || !is_string($entry['template_version'] ?? null) || !preg_match('/^[a-zA-Z0-9._+-]{1,40}$/D', $entry['template_version'])
                || !is_array($entry['settings'] ?? null) || !$entry['settings']
                || ($group === 'profiles' && !is_bool($entry['protected'] ?? null))) {
                throw new InvalidArgumentException('Invalid saved design');
            }
            foreach ($entry['settings'] as $key => $value) {
                if (!isset($allowed[$key]) || !(is_string($value) || is_int($value) || is_bool($value))) {
                    throw new InvalidArgumentException('Invalid design setting');
                }
            }
        }
    }
}

function canvasRestoreProfileRegistry(array $snapshot, array $current): array
{
    $protected = array_filter($current['profiles'], static fn (array $profile): bool => $profile['protected']);
    return [
        'default' => $snapshot['default'],
        'profiles' => array_replace($snapshot['profiles'], $protected),
        'templates' => $snapshot['templates'],
    ];
}
