<?php

/**
 * Wertet Sichtbarkeitsregeln für Seiten, Namensräume und Benutzergruppen aus.
 */


const CANVAS_CONTEXT_FILTERS = ['pages', 'namespaces', 'groups'];

function canvasHiddenInContext(string $id, array $groups, string $prefix, string $suffix = ''): bool
{
    $rules = [];
    foreach (CANVAS_CONTEXT_FILTERS as $key) $rules[$key] = (string) tpl_getConf($prefix . $key . $suffix);
    return canvasHiddenByContextRules($id, $groups, $rules);
}

function canvasHiddenByContextRules(string $id, array $groups, array $rules): bool
{
    $read = static fn (string $key): array => array_filter(
        array_map('trim', explode(',', $rules[$key] ?? '')),
        static fn (string $value): bool => $value !== ''
    );

    if (in_array($id, array_map('cleanID', $read('pages')), true)) return true;
    foreach ($read('namespaces') as $entry) {
        $namespace = cleanID($entry);
        if ($namespace !== '' && str_starts_with($id, $namespace . ':')) return true;
    }

    $patterns = array_map(static fn (string $group): string => '@' . ltrim($group, '@'), $read('groups'));
    return $patterns && auth_isMember(implode(',', $patterns), '', $groups);
}
