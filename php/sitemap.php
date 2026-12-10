<?php

/**
 * Rendert den Seitenbaum mit den für die aktuelle Ansicht freigegebenen Einträgen.
 */


use dokuwiki\Ui\Index;
use dokuwiki\Utf8\Sort;

$namespace = $IDX === '' ? (string) getNS($ID) : cleanID($IDX);
if ($sitemapMaxDepth > 0) {
    $namespace = implode(':', array_slice(explode(':', $namespace), 0, $sitemapMaxDepth));
}
$index = new Index();
$entries = [];
$scanAllBranches = $sitemapHideEmpty || $sitemapRememberBranches;

search($entries, $conf['datadir'],
    static function (&$data, $base, $file, $type, $level, $options)
        use ($sitemapMaxDepth, $sitemapExcludedNamespaces, $sitemapExcludedPages, $scanAllBranches, $conf): bool {
        if ($type === 'd') {
            if ($sitemapMaxDepth > 0 && $level > $sitemapMaxDepth) return false;
            if ($sitemapExcludedNamespaces && isset($sitemapExcludedNamespaces[pathID($file, true)])) return false;
        } elseif ($sitemapExcludedPages && isset($sitemapExcludedPages[pathID($file)])) {
            return false;
        }
        if ($scanAllBranches) {
            return search_universal($data, $base, $file, $type, $level, [
                'pagesonly' => true,
                'listdirs' => true,
                'listfiles' => true,
                'sneakyacl' => $conf['sneaky_index'],
            ]);
        }
        return search_index($data, $base, $file, $type, $level, $options);
    },
    ['ns' => utf8_encodeFN(str_replace(':', '/', $namespace))]
);

if ($sitemapHideEmpty) {
    $nonEmptyNamespaces = [];
    foreach (array_reverse($entries) as $item) {
        // The traversal lists a namespace before its children.
        if ($item['type'] === 'f' || isset($nonEmptyNamespaces[$item['id']])) {
            $nonEmptyNamespaces[(string) $item['ns']] = true;
        }
    }
}

if ($scanAllBranches) {
    $expandedNamespaces = ['' => true];
    for ($branch = $namespace; $branch !== ''; $branch = (string) getNS($branch)) {
        $expandedNamespaces[$branch] = true;
    }

    $visibleEntries = [];
    foreach ($entries as $item) {
        if (!$sitemapRememberBranches && !isset($expandedNamespaces[(string) $item['ns']])) continue;
        if ($item['type'] === 'd') {
            if ($sitemapHideEmpty && !isset($nonEmptyNamespaces[$item['id']])) continue;
            $item['open'] = isset($expandedNamespaces[$item['id']]);
        }
        $visibleEntries[] = $item;
    }
    $entries = $visibleEntries;
}

$itemTitle = static function (array $item) use ($conf, $sitemapExcludedPages): string {
    $id = $item['id'];
    $titlePage = $id;
    if ($item['type'] === 'd') {
        $titlePage .= ':' . $conf['start'];
        if (isset($sitemapExcludedPages[$titlePage]) || isHiddenPage($titlePage)
            || auth_quickaclcheck($titlePage) < AUTH_READ || !page_exists($titlePage)) {
            return noNS($id);
        }
    }
    $heading = p_get_first_heading($titlePage);
    return $heading !== null && trim($heading) !== '' ? $heading : noNS($id);
};

if ($sitemapSortByTitle) {
    $siblings = [];
    foreach ($entries as $item) {
        $item['sort_title'] = $itemTitle($item);
        $siblings[(string) $item['ns']][] = $item;
    }

    $entries = [];
    $appendBranch = static function (string $parent) use (&$appendBranch, &$entries, $siblings): void {
        $branch = $siblings[$parent] ?? [];
        usort($branch, static fn ($a, $b) => ($a['type'] <=> $b['type'])
            ?: Sort::strcmp($a['sort_title'], $b['sort_title']) ?: strcmp($a['id'], $b['id']));
        foreach ($branch as $item) {
            $entries[] = $item;
            if ($item['type'] === 'd') $appendBranch($item['id']);
        }
    };
    $appendBranch('');
}

$formatItem = static function (array $item) use ($index, $ID, $sitemapLabels, $itemTitle, $sitemapRememberBranches): string {
    $id = $item['id'];
    $isNamespace = $item['type'] === 'd';
    if (!$isNamespace && $sitemapLabels === 'native') return $index->formatListItem($item);

    $label = $sitemapLabels === 'title' ? ($item['sort_title'] ?? $itemTitle($item)) : noNS($id);
    if (!$isNamespace) return html_wikilink(':' . $id, $label);

    $target = $item['open'] ? getNS($id) : $id;
    $url = wl($ID, ['do' => 'index', 'idx' => $target ?: ':'], false, '&');
    $branchAttribute = $sitemapRememberBranches ? ' data-branch="' . hsc($id) . '"' : '';
    return '<a href="' . hsc($url) . '" class="idx_dir" rel="nofollow"' . $branchAttribute . '><strong>'
        . hsc($label) . '</strong></a>';
};

$tagItem = static function (array $item) use ($index, $ID): string {
    if ($item['type'] === 'f' && $item['id'] === $ID) {
        return '<li id="scroll__here" class="level' . (int) $item['level'] . '" aria-current="page">';
    }

    return $index->tagListItem($item);
};

$renderItem = static function (array $item) use ($formatItem, $sitemapIcons): string {
    $icon = $item['type'] === 'd' ? 'folder' : 'page';
    return ($sitemapIcons ? '<span class="canvas-sitemap-icon canvas-sitemap-icon-' . $icon
        . '" aria-hidden="true"></span>' : '') . $formatItem($item);
};

if ($showIntro) echo p_locale_xhtml('index');
?>
<div id="canvas-sitemap-tree" class="index__tree"<?= $sitemapRememberBranches ? ' data-remember-branches' : '' ?>>
    <?= html_buildlist($entries, 'idx', $renderItem, $tagItem) ?>
</div>
