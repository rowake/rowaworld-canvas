<?php

/**
 * Definiert die Mediennamen, unter denen DokuWiki nach dem Wiki-Logo sucht.
 */


const CANVAS_WIKI_LOGO_CANDIDATES = [
    ':wiki:logo.svg', ':logo.svg', ':wiki:logo.png', ':logo.png', 'images/logo.svg', 'images/logo.png',
];

function canvasWikiLogoReference(): ?string
{
    foreach (CANVAS_WIKI_LOGO_CANDIDATES as $reference) {
        $path = str_starts_with($reference, ':') ? mediaFN($reference) : tpl_incdir() . $reference;
        if (is_file($path) && is_readable($path)) return $reference;
    }
    return null;
}
