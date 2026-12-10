<?php

/**
 * Prüft HTML und CSS für Widgets und beschränkt die Gestaltung auf ihren Ausgabebereich.
 */


require_once __DIR__ . '/navigation-menus.php';

function canvasHtmlWidgetMarkup(string $html, string $css): ?string
{
    if (!class_exists(DOMDocument::class) || trim($html) === '' || strlen($html) > 16000 || utf8_strlen($html) > 4000
        || strlen($css) > 2000 || str_contains($html, '<!')) return null;

    $document = new DOMDocument();
    if (!@$document->loadXML('<widget>' . $html . '</widget>', LIBXML_NONET) || $document->doctype !== null) return null;
    $output = '';
    foreach ($document->documentElement->childNodes as $node) {
        $part = canvasHtmlWidgetNode($node);
        if ($part === null) return null;
        $output .= $part;
    }

    $style = canvasHtmlWidgetStyle($css);
    if ($style === null) return null;
    return '<div class="overflow-auto text-break"' . ($style === '' ? '' : ' style="' . hsc($style) . '"') . '>' . $output . '</div>';
}

function canvasHtmlWidgetNode(DOMNode $node, int $depth = 0): ?string
{
    if ($node instanceof DOMText) return hsc($node->nodeValue);
    if (!$node instanceof DOMElement || $depth >= 32 || $node->namespaceURI !== null) return null;
    $tag = $node->tagName;
    if (!in_array($tag, ['a', 'blockquote', 'br', 'code', 'div', 'em', 'h4', 'h5', 'h6', 'li', 'ol', 'p', 'pre', 'span', 'strong', 'ul'], true)) {
        return null;
    }
    $attributes = '';
    if ($tag === 'a') {
        $href = $node->getAttribute('href');
        if ($node->attributes->length !== 1 || !canvasExternalNavigationUrl($href)) return null;
        $attributes = ' href="' . hsc($href) . '"';
    } elseif ($node->hasAttributes()) {
        return null;
    }
    if ($tag === 'br') return $node->hasChildNodes() ? null : '<br>';

    $content = '';
    foreach ($node->childNodes as $child) {
        $part = canvasHtmlWidgetNode($child, $depth + 1);
        if ($part === null) return null;
        $content .= $part;
    }
    return '<' . $tag . $attributes . '>' . $content . '</' . $tag . '>';
}

function canvasHtmlWidgetStyle(string $css): ?string
{
    $patterns = [
        'color' => '/^#[a-f0-9]{6}$/D',
        'background-color' => '/^#[a-f0-9]{6}$/D',
        'font-size' => '/^(?:1[2-9]|2[0-9]|3[0-2])px$/D',
        'font-weight' => '/^(?:normal|bold|[1-9]00)$/D',
        'text-align' => '/^(?:start|end|left|right|center)$/D',
        'padding' => '/^(?:0|(?:[1-9]|[12][0-9]|3[0-2])px)$/D',
    ];
    $styles = [];
    foreach (explode(';', trim($css)) as $declaration) {
        if (trim($declaration) === '') continue;
        [$property, $value] = array_pad(explode(':', strtolower($declaration), 2), 2, '');
        $property = trim($property);
        $value = trim($value);
        if (!isset($patterns[$property]) || !preg_match($patterns[$property], $value)) return null;
        $styles[$property] = $property . ': ' . $value;
    }
    return implode('; ', $styles);
}
