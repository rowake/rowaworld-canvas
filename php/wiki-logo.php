<?php

/**
 * Definiert die Mediennamen, unter denen DokuWiki nach dem Wiki-Logo sucht.
 */


const CANVAS_WIKI_LOGO_CANDIDATES = [
    ':wiki:logo.svg', ':logo.svg', ':wiki:logo.png', ':logo.png', 'images/logo.svg', 'images/logo.png',
];

function canvasMediaLogoUrl(string $id): ?string
{
    if ($id === '' || cleanID($id) !== $id || auth_quickaclcheck(mediaAclPath($id)) < AUTH_READ) return null;
    [, $mime] = mimetype($id, false);
    if (!str_starts_with((string) $mime, 'image/')) return null;
    if (!is_file(mediaFN($id))) return null;
    return ml($id, ['cache' => 'recache'], true, '&');
}

function canvasWikiLogoUrl(): ?string
{
    return canvasMediaLogoUrl((string) tpl_getConf('media_logo'))
        ?? canvasDesignLogoDataUrl((string) tpl_getConf('design_logo'))
        ?? (tpl_getMediaFile(CANVAS_WIKI_LOGO_CANDIDATES, fallback: false) ?: null);
}

function canvasWikiLogoReference(): ?string
{
    foreach (CANVAS_WIKI_LOGO_CANDIDATES as $reference) {
        $path = str_starts_with($reference, ':') ? mediaFN($reference) : tpl_incdir() . $reference;
        if (is_file($path) && is_readable($path)) return $reference;
    }
    return null;
}
