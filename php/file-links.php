<?php

/**
 * Ergänzt lesbare lokale Dateiverweise um konfigurierbare Angaben zu Format oder Größe.
 */


function canvasRenderFileLinks(string $html): string
{
    if (!str_contains($html, ' mediafile ')) return $html;

    $showFormat = tpl_getConf('file_link_show_format');
    $showSize = tpl_getConf('file_link_show_size');

    // DokuWiki writes these attributes in this order in its XHTML renderer.
    // Apply the media ACL when displaying the output, including cached pages.
    $pattern = '~(<a href="([^"]*)" class="media mediafile mf_[\w-]+(?: wikilink2)?"'
        . '(?: target="[^"]*")?) title="[^"]*"([^>]*>.*?)</a>~s';
    return preg_replace_callback($pattern, static function (array $link) use ($showFormat, $showSize): string {
        $url = parse_url(html_entity_decode($link[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($url === false || isset($url['host']) || isset($url['scheme'])) return $link[0];
        $path = $url['path'] ?? '';
        parse_str($url['query'] ?? '', $query);
        $fetch = DOKU_BASE . 'lib/exe/fetch.php';
        $rewrite = DOKU_BASE . '_media/';
        if ($path === $fetch) {
            $id = $query['media'] ?? '';
        } elseif (str_starts_with($path, $fetch . '/') || str_starts_with($path, $rewrite)) {
            $prefix = str_starts_with($path, $rewrite) ? $rewrite : $fetch . '/';
            $id = rawurldecode(substr($path, strlen($prefix)));
        } else {
            return $link[0];
        }
        if (!is_string($id) || $id === '' || media_isexternal($id)) return $link[0];

        $id = cleanID(strtr($id, ['/' => ':', ';' => ':']));
        $anchor = $link[1] . ' title="' . hsc($id) . '"' . $link[3];
        if ((!$showSize && !$showFormat) || auth_quickaclcheck(mediaAclPath($id)) < AUTH_READ) {
            return $anchor . '</a>';
        }

        $revision = $query['rev'] ?? '';
        $path = mediaFN($id, is_string($revision) && ctype_digit($revision) ? $revision : '');
        if (!is_file($path) || !is_readable($path)) return $anchor . '</a>';

        $details = [];
        [$extension] = mimetype($id, false);
        if ($showFormat && $extension !== false) $details[] = strtoupper($extension);
        if ($showSize) {
            $size = @filesize($path);
            if ($size !== false) $details[] = filesize_h($size);
        }
        if ($details) {
            $anchor .= ' <span class="canvas-file-link-details">(' . hsc(implode(', ', $details)) . ')</span>';
        }
        return $anchor . '</a>';
    }, $html) ?? $html;
}
