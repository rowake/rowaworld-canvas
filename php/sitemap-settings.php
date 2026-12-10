<?php

/**
 * Prüft Einstellungen für Übersicht und Seitenbaum.
 */


const CANVAS_SITEMAP_FIELDS = [
    'sitemap_max_depth' => 'number',
    'sitemap_excluded_namespaces' => 'text',
    'sitemap_excluded_pages' => 'text',
    'sitemap_labels' => ['native', 'title', 'id'],
    'sitemap_sort' => ['id', 'title'],
    'sitemap_icons' => null,
    'sitemap_hide_empty' => null,
    'sitemap_remember_branches' => null,
];

function canvasNavigationInputValid(mixed $value, array|string|null $kind, ?array $range = null): bool
{
    if (!is_string($value)) return false;
    return match ($kind) {
        'number' => preg_match('/^(?:0|[1-9][0-9]*)$/D', $value) === 1
            && filter_var($value, FILTER_VALIDATE_INT, ['options' => $range ?? ['min_range' => 0]]) !== false,
        'text' => true,
        default => in_array($value, $kind ?? ['0', '1'], true),
    };
}

function canvasSitemapOptions(?array $overrides = null): array
{
    $get = static fn (string $key): mixed => $overrides[$key] ?? tpl_getConf($key);
    $readExclusions = static function (string $value): array {
        $entries = preg_split('/[,\r\n]+/', $value);
        $ids = array_map(static fn ($entry) => cleanID(trim($entry)), $entries);
        return array_fill_keys(array_filter($ids, static fn ($id) => $id !== ''), true);
    };
    $labels = $get('sitemap_labels');

    return [
        filter_var($get('sitemap_max_depth'), FILTER_VALIDATE_INT, ['options' => ['default' => 0, 'min_range' => 0]]),
        $readExclusions((string) $get('sitemap_excluded_namespaces')),
        $readExclusions((string) $get('sitemap_excluded_pages')),
        in_array($labels, ['title', 'id'], true) ? $labels : 'native',
        $get('sitemap_sort') === 'title',
        (bool) $get('sitemap_icons'),
        (bool) $get('sitemap_hide_empty'),
        (bool) $get('sitemap_remember_branches'),
    ];
}

function canvasRenderSitemap(array $options, string $ID, string $IDX, bool $showIntro = true): void
{
    global $conf;
    [$sitemapMaxDepth, $sitemapExcludedNamespaces, $sitemapExcludedPages, $sitemapLabels,
        $sitemapSortByTitle, $sitemapIcons, $sitemapHideEmpty, $sitemapRememberBranches] = $options;
    require __DIR__ . '/sitemap.php';
}
