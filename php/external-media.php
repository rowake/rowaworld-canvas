<?php

/**
 * Verarbeitet externe Medien und die Platzhalter vor ihrer Freigabe.
 */


function canvasExternalMediaUrl(string $url): ?array
{
    $parts = parse_url($url);
    if (!$parts || !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
        || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])
        || preg_match('/[\x00-\x20\\\\]/', $url)) return null;

    return ['url' => $url, 'host' => $parts['host']];
}

function canvasProviderVideo(string $url): ?array
{
    if (canvasExternalMediaUrl($url) === null) return null;
    $parts = parse_url($url);
    if (strtolower($parts['scheme']) !== 'https' || isset($parts['port'])) return null;

    $host = strtolower($parts['host']);
    $path = $parts['path'] ?? '';
    $video = '';
    if (in_array($host, ['youtube.com', 'www.youtube.com'], true) && $path === '/watch') {
        parse_str($parts['query'] ?? '', $query);
        $video = $query['v'] ?? '';
    } elseif ($host === 'youtu.be') {
        $video = substr($path, 1);
    } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'www.youtube-nocookie.com'], true)
        && str_starts_with($path, '/embed/')) {
        $video = substr($path, strlen('/embed/'));
    }

    if (is_string($video) && preg_match('/^[A-Za-z0-9_-]{11}$/D', $video)) {
        return [
            'url' => 'https://www.youtube-nocookie.com/embed/' . $video . '?autoplay=0',
            'host' => 'www.youtube-nocookie.com',
        ];
    }

    $vimeoPath = $host === 'player.vimeo.com' ? '/video/' : '/';
    if (in_array($host, ['vimeo.com', 'www.vimeo.com', 'player.vimeo.com'], true)
        && preg_match('~^' . $vimeoPath . '([0-9]{1,15})/?$~D', $path, $match)) {
        return [
            'url' => 'https://player.vimeo.com/video/' . $match[1] . '?autoplay=0&dnt=1',
            'host' => 'player.vimeo.com',
        ];
    }
    return null;
}

function canvasExternalMediaAttributes(string $markup): array
{
    preg_match_all('~(?:^|\s)(class|src|alt|title|width|height)="([^"]*)"~', $markup, $matches, PREG_SET_ORDER);
    $attrs = [];
    foreach ($matches as $match) {
        $attrs[$match[1]] = html_entity_decode($match[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
    return $attrs;
}

function canvasExternalMediaPlaceholder(string $tag, array $remote, array $attrs): string
{
    $label = $attrs['alt'] ?? $attrs['title'] ?? tpl_getLang('external_media_title');
    $provider = sprintf(tpl_getLang('external_media_provider'), $remote['host']);
    $notice = sprintf(tpl_getLang('external_media_confirmation'), $remote['host']);
    $width = (int) ($attrs['width'] ?? 0);
    $height = (int) ($attrs['height'] ?? 0);
    return '<span class="canvas-external-media" data-canvas-external-media="' . hsc($tag)
        . '" data-canvas-media-url="' . hsc($remote['url']) . '" data-canvas-media-label="' . hsc($label)
        . '" data-canvas-media-width="' . $width . '" data-canvas-media-height="' . $height
        . '" data-canvas-media-cancelled="' . hsc(tpl_getLang('external_media_cancelled'))
        . '" data-canvas-media-approved="' . hsc(tpl_getLang('external_media_approved')) . '">'
        . '<span data-canvas-media-placeholder><strong>' . hsc($label ?: tpl_getLang('external_media_title')) . '</strong>'
        . '<span class="d-block">' . hsc($provider) . '</span>'
        . '<button type="button" class="btn btn-outline-secondary btn-sm d-print-none" data-canvas-media-open hidden>'
        . hsc(tpl_getLang('external_media_open')) . '</button>'
        . '<span data-canvas-media-confirmation hidden><span class="d-block" data-canvas-media-notice>' . hsc($notice) . '</span>'
        . '<button type="button" class="btn btn-primary btn-sm" data-canvas-media-confirm>'
        . hsc(tpl_getLang('external_media_confirm')) . '</button> '
        . '<button type="button" class="btn btn-outline-secondary btn-sm" data-canvas-media-cancel>'
        . hsc(tpl_getLang('external_media_cancel')) . '</button></span></span>'
        . '<span class="visually-hidden" role="status" aria-atomic="true" data-canvas-media-status></span></span>';
}

function canvasProtectExternalMedia(string $html): string
{
    $html = preg_replace_callback('~<(video|audio)\b([^>]*)>(.*?)</\1>~s', static function (array $block): string {
        if (!preg_match('~<source\b[^>]*>~', $block[3], $source)) return $block[0];
        $url = canvasExternalMediaAttributes($source[0])['src'] ?? '';
        if (!preg_match('~^https?://~i', $url)) return $block[0];
        $remote = canvasExternalMediaUrl($url);
        return $remote === null ? '' : canvasExternalMediaPlaceholder($block[1], $remote, canvasExternalMediaAttributes($block[2]));
    }, $html) ?? $html;

    // Include the optional native media link so it cannot intercept the first click.
    return preg_replace_callback('~(?:(?<link><a\b[^>]*>)\s*)?(?<image><img\b[^>]*>)(?(link)\s*</a>)~',
        static function (array $block): string {
            $attrs = canvasExternalMediaAttributes($block['image']);
            $src = $attrs['src'] ?? '';
            if (!preg_match('/(?:^|\s)media(?:left|right|center)?(?:\s|$)/', $attrs['class'] ?? '')) return $block[0];
            $path = parse_url($src, PHP_URL_PATH);
            if ($path === DOKU_BASE . 'lib/exe/fetch.php') {
                parse_str(parse_url($src, PHP_URL_QUERY) ?? '', $query);
                $src = is_string($query['media'] ?? null) ? $query['media'] : '';
            }
            if (!preg_match('~^https?://~i', $src)) return $block[0];
            $remote = canvasExternalMediaUrl($src);
            return $remote === null ? '' : canvasExternalMediaPlaceholder('img', $remote, $attrs);
        }, $html) ?? $html;
}
